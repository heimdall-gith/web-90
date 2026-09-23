<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class StudentGradeSyncService
{
    private $errors = [];
    private $warnings = [];
    private $students = [];
    private $grades = [];
    private $subjects = [];
    private $subjectNameMap = [];
    private $sheetClasses = [];

    public function parse(UploadedFile $file): array
    {
        $this->reset();

        $spreadsheet = IOFactory::load($file->getRealPath());
        $allSheets = $spreadsheet->getAllSheets();

        $this->subjects = Subject::all();
        foreach ($this->subjects as $subject) {
            $normalized = $this->normalizeSubjectName($subject->name);
            $this->subjectNameMap[strtolower($normalized)] = $subject;
        }

        $totalSheets = count($allSheets);
        $validSheets = 0;
        $invalidSheets = 0;

        foreach ($allSheets as $sheet) {
            $sheetName = $sheet->getTitle();
            $className = $this->parseClassName($sheetName);

            if ($className === null) {
                $this->warnings[] = "Sheet '{$sheetName}' tidak sesuai format 'Nilai XI-X' dan akan diabaikan.";
                $invalidSheets++;
                continue;
            }

            $validSheets++;
            $this->sheetClasses[$sheetName] = $className;

            $rows = $sheet->toArray(null, true, true, true);
            if (count($rows) < 2) {
                $this->warnings[] = "Sheet '{$sheetName}' kosong dan akan diabaikan.";
                continue;
            }

            $headers = array_map('strtolower', array_map('trim', $rows[1]));
            if (!$this->validateSheetHeaders($headers, $sheetName)) {
                $invalidSheets++;
                continue;
            }

            $this->parseSheetRows($rows, $className, $sheetName);
        }

        $this->validateDuplicateGrades();
        $this->validateStudentConsistency();

        $uniqueStudentCodes = array_keys($this->students);
        $existingCodes = Student::whereIn('student_code', $uniqueStudentCodes)->pluck('student_code')->toArray();

        $newStudents = 0;
        $existingStudents = 0;
        foreach ($uniqueStudentCodes as $code) {
            if (in_array($code, $existingCodes)) {
                $existingStudents++;
            } else {
                $newStudents++;
            }
        }

        $existingGradeKeys = [];
        if (!empty($this->grades)) {
            $studentCodes = array_unique(array_column($this->grades, 'student_code'));
            $subjectIds = array_unique(array_column($this->grades, 'subject_id'));

            $studentIdMap = Student::whereIn('student_code', $studentCodes)
                ->pluck('id', 'student_code');

            if (!empty($studentIdMap) && !empty($subjectIds)) {
                $existingGrades = Grade::whereIn('student_id', $studentIdMap->values()->toArray())
                    ->whereIn('subject_id', $subjectIds)
                    ->get(['student_id', 'subject_id']);
                foreach ($existingGrades as $eg) {
                    $existingGradeKeys[$eg->student_id . '_' . $eg->subject_id] = true;
                }
            }
        }

        $newGrades = 0;
        $existingGradesCount = 0;

        $studentIdMapForCount = Student::whereIn('student_code', array_unique(array_column($this->grades, 'student_code')))
            ->pluck('id', 'student_code');

        foreach ($this->grades as $g) {
            $studentId = $studentIdMapForCount->get($g['student_code']);
            if (!$studentId) { $newGrades++; continue; }
            $key = $studentId . '_' . $g['subject_id'];
            if (isset($existingGradeKeys[$key])) {
                $existingGradesCount++;
            } else {
                $newGrades++;
            }
        }

        return [
            'file_name' => $file->getClientOriginalName(),
            'total_sheets' => $totalSheets,
            'valid_sheets' => $validSheets,
            'students' => $this->students,
            'grades' => $this->grades,
            'errors' => $this->errors,
            'warnings' => $this->warnings,
            'total_students' => count($this->students),
            'total_grades' => count($this->grades),
            'new_students' => $newStudents,
            'existing_students' => $existingStudents,
            'new_grades' => $newGrades,
            'existing_grades' => $existingGradesCount,
            'total_errors' => count($this->errors),
            'total_warnings' => count($this->warnings),
            'sheet_classes' => $this->sheetClasses,
            'class_distribution' => $this->getClassDistribution(),
            'existing_subjects' => $this->subjects->pluck('name')->toArray(),
            'error_summary' => $this->getErrorSummary(),
        ];
    }

    private function parseClassName(string $sheetName): ?string
    {
        $trimmed = trim($sheetName);
        if (preg_match('/^Nilai\s+(XI-?\d+)$/i', $trimmed, $matches)) {
            return $matches[1];
        }
        return null;
    }

    private function validateSheetHeaders(array $headers, string $sheetName): bool
    {
        $required = ['id_siswa', 'nama', 'tanggal_lahir', 'mata_pelajaran', 'nilai'];
        $found = 0;
        foreach ($required as $r) {
            if (in_array($r, $headers)) {
                $found++;
            }
        }

        if ($found < 5) {
            $this->errors[] = [
                'sheet' => $sheetName,
                'row' => '-',
                'student_code' => '-',
                'column' => '-',
                'type' => 'SHEET_HEADER_INVALID',
                'message' => "Format sheet tidak sesuai. Header harus: ID_Siswa, Nama, Tanggal_Lahir, Mata_Pelajaran, Nilai.",
            ];
            return false;
        }
        return true;
    }

    private function parseSheetRows(array $rows, string $className, string $sheetName): void
    {
        $headers = array_map('strtolower', array_map('trim', $rows[1]));
        $idIdx = array_search('id_siswa', $headers);
        $nameIdx = array_search('nama', $headers);
        $dateIdx = array_search('tanggal_lahir', $headers);
        $mapelIdx = array_search('mata_pelajaran', $headers);
        $nilaiIdx = array_search('nilai', $headers);

        for ($i = 2; $i <= count($rows); $i++) {
            $row = $rows[$i] ?? [];
            $studentCode = trim((string)($row[$idIdx] ?? ''));
            $nama = trim((string)($row[$nameIdx] ?? ''));
            $birthDateRaw = $row[$dateIdx] ?? null;
            $mataPelajaran = trim((string)($row[$mapelIdx] ?? ''));
            $nilaiRaw = $row[$nilaiIdx] ?? null;

            if (empty($studentCode)) {
                $this->errors[] = [
                    'sheet' => $sheetName,
                    'row' => $i,
                    'student_code' => '-',
                    'column' => 'ID_Siswa',
                    'type' => 'ID_KOSONG',
                    'message' => 'ID_Siswa kosong.',
                ];
                continue;
            }

            if (empty($nama)) {
                $this->errors[] = [
                    'sheet' => $sheetName,
                    'row' => $i,
                    'student_code' => $studentCode,
                    'column' => 'Nama',
                    'type' => 'NAMA_KOSONG',
                    'message' => 'Nama kosong.',
                ];
                continue;
            }

            if (empty($mataPelajaran)) {
                $this->errors[] = [
                    'sheet' => $sheetName,
                    'row' => $i,
                    'student_code' => $studentCode,
                    'column' => 'Mata_Pelajaran',
                    'type' => 'MAPEL_KOSONG',
                    'message' => 'Mata_Pelajaran kosong.',
                ];
                continue;
            }

            if ($nilaiRaw === null || $nilaiRaw === '' || $nilaiRaw === null) {
                continue;
            }

            $numericVal = is_numeric($nilaiRaw) ? (float)$nilaiRaw : null;
            if ($numericVal === null) {
                $this->errors[] = [
                    'sheet' => $sheetName,
                    'row' => $i,
                    'student_code' => $studentCode,
                    'column' => 'Nilai',
                    'type' => 'NILAI_BUKAN_ANGKA',
                    'message' => "Nilai harus berupa angka. Ditemukan: '{$nilaiRaw}'",
                ];
                continue;
            }

            if ($numericVal < 0 || $numericVal > 100) {
                $this->errors[] = [
                    'sheet' => $sheetName,
                    'row' => $i,
                    'student_code' => $studentCode,
                    'column' => 'Nilai',
                    'type' => 'NILAI_OUT_OF_RANGE',
                    'message' => "Nilai harus 0-100. Ditemukan: {$numericVal}",
                ];
                continue;
            }

            $normalizedMapel = $this->normalizeSubjectName($mataPelajaran);
            $subject = $this->subjectNameMap[strtolower($normalizedMapel)] ?? null;
            if (!$subject) {
                $this->errors[] = [
                    'sheet' => $sheetName,
                    'row' => $i,
                    'student_code' => $studentCode,
                    'column' => 'Mata_Pelajaran',
                    'type' => 'SUBJECT_TIDAK_DITEMUKAN',
                    'message' => "Mata pelajaran '{$mataPelajaran}' tidak ditemukan di database.",
                ];
                continue;
            }

            if (!isset($this->students[$studentCode])) {
                $this->students[$studentCode] = [
                    'student_code' => $studentCode,
                    'name' => $nama,
                    'birth_date' => $this->parseBirthDate($birthDateRaw),
                    'class' => $className,
                    'sheet' => $sheetName,
                ];
            } else {
                $existing = $this->students[$studentCode];
                if ($existing['name'] !== $nama) {
                    $this->errors[] = [
                        'sheet' => $sheetName,
                        'row' => $i,
                        'student_code' => $studentCode,
                        'column' => 'Nama',
                        'type' => 'NAMA_TIDAK_KONSISTEN',
                        'message' => "Nama '{$nama}' berbeda dengan data sebelumnya '{$existing['name']}'.",
                    ];
                }
            }

            $this->grades[] = [
                'student_code' => $studentCode,
                'subject_id' => $subject->id,
                'subject_name' => $subject->name,
                'score' => $numericVal,
                'sheet' => $sheetName,
                'row' => $i,
            ];
        }
    }

    private function normalizeSubjectName(string $name): string
    {
        return str_replace('_', ' ', trim($name));
    }

    private function parseBirthDate($value): ?string
    {
        if ($value === null || $value === '' || $value === null) {
            return null;
        }

        if (is_numeric($value)) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float)$value)->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }

        try {
            return \Carbon\Carbon::parse((string)$value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function validateDuplicateGrades(): void
    {
        $seen = [];
        foreach ($this->grades as $i => $g) {
            $key = $g['student_code'] . '_' . $g['subject_id'];
            if (isset($seen[$key])) {
                $this->errors[] = [
                    'sheet' => $g['sheet'],
                    'row' => $g['row'],
                    'student_code' => $g['student_code'],
                    'column' => 'Mata_Pelajaran',
                    'type' => 'NILAI_DUPLICATE',
                    'message' => "Duplicate nilai untuk '{$g['subject_name']}' (sudah ada di {$seen[$key]['sheet']} baris {$seen[$key]['row']}).",
                ];
            } else {
                $seen[$key] = ['sheet' => $g['sheet'], 'row' => $g['row']];
            }
        }
    }

    private function validateStudentConsistency(): void
    {
        $studentNames = [];
        foreach ($this->students as $code => $data) {
            if (!isset($studentNames[$code])) {
                $studentNames[$code] = [];
            }
            $studentNames[$code][$data['name']] = $data['sheet'];
        }

        foreach ($studentNames as $code => $names) {
            if (count($names) > 1) {
                $details = implode(', ', array_map(fn($n, $s) => "'{$n}' ({$s})", array_keys($names), array_values($names)));
                $this->errors[] = [
                    'sheet' => '-',
                    'row' => '-',
                    'student_code' => $code,
                    'column' => 'Nama',
                    'type' => 'NAMA_TIDAK_KONSISTEN',
                    'message' => "ID '{$code}' memiliki nama berbeda: {$details}",
                ];
            }
        }
    }

    private function getClassDistribution(): array
    {
        $dist = [];
        foreach ($this->students as $data) {
            $cls = $data['class'];
            $dist[$cls] = ($dist[$cls] ?? 0) + 1;
        }
        ksort($dist);
        return $dist;
    }

    private function getErrorSummary(): array
    {
        $labels = [
            'ID_KOSONG' => 'ID_Siswa kosong',
            'NAMA_KOSONG' => 'Nama kosong',
            'MAPEL_KOSONG' => 'Mata_Pelajaran kosong',
            'NILAI_BUKAN_ANGKA' => 'Nilai bukan angka',
            'NILAI_OUT_OF_RANGE' => 'Nilai di luar range 0-100',
            'SUBJECT_TIDAK_DITEMUKAN' => 'Mata pelajaran tidak ditemukan di database',
            'NAMA_TIDAK_KONSISTEN' => 'Nama tidak konsisten antar baris',
            'NILAI_DUPLICATE' => 'Duplicate nilai (siswa + mata pelajaran sama)',
            'SHEET_HEADER_INVALID' => 'Format header sheet tidak sesuai',
        ];

        $counts = [];
        foreach ($this->errors as $err) {
            $type = $err['type'] ?? 'UNKNOWN';
            $counts[$type] = ($counts[$type] ?? 0) + 1;
        }

        arsort($counts);

        $summary = [];
        foreach ($counts as $type => $count) {
            $summary[] = [
                'type' => $type,
                'count' => $count,
                'label' => $labels[$type] ?? $type,
            ];
        }

        return $summary;
    }

    public function executeSync(array $parsedData): array
    {
        $studentCreated = 0;
        $studentUpdated = 0;
        $gradeCreated = 0;
        $gradeUpdated = 0;

        DB::transaction(function () use ($parsedData, &$studentCreated, &$studentUpdated, &$gradeCreated, &$gradeUpdated) {
            $existingStudents = Student::all()->keyBy('student_code');

            foreach ($parsedData['students'] as $code => $data) {
                $existing = $existingStudents->get($code);

                if ($existing) {
                    $existing->update([
                        'name' => $data['name'],
                        'birth_date' => $data['birth_date'],
                        'class' => $data['class'],
                    ]);
                    $studentUpdated++;
                } else {
                    Student::create([
                        'student_code' => $code,
                        'name' => $data['name'],
                        'birth_date' => $data['birth_date'],
                        'class' => $data['class'],
                    ]);
                    $studentCreated++;
                }
            }

            $studentMap = Student::whereIn('student_code', array_column($parsedData['grades'], 'student_code'))
                ->pluck('id', 'student_code');

            $existingGrades = Grade::whereIn('student_id', $studentMap->values()->toArray())
                ->get()
                ->keyBy(fn($g) => $g->student_id . '_' . $g->subject_id);

            foreach ($parsedData['grades'] as $g) {
                $studentId = $studentMap->get($g['student_code']);
                if (!$studentId) continue;

                $key = $studentId . '_' . $g['subject_id'];
                if ($existingGrades->has($key)) {
                    $existingGrades->get($key)->update(['score' => $g['score']]);
                    $gradeUpdated++;
                } else {
                    Grade::create([
                        'student_id' => $studentId,
                        'subject_id' => $g['subject_id'],
                        'score' => $g['score'],
                    ]);
                    $gradeCreated++;
                }
            }
        });

        return [
            'student_created' => $studentCreated,
            'student_updated' => $studentUpdated,
            'grade_created' => $gradeCreated,
            'grade_updated' => $gradeUpdated,
        ];
    }

    public function generateTemplate(): \PhpOffice\PhpSpreadsheet\Spreadsheet
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Nilai XI-1');

        $headers = ['ID_Siswa', 'Nama', 'Tanggal_Lahir', 'Mata_Pelajaran', 'Nilai'];
        foreach ($headers as $col => $header) {
            $cell = $sheet->getCellByColumnAndRow($col + 1, 1);
            $cell->setValue($header);
            $cell->getStyle()->getFont()->setBold(true);
        }

        $subjects = $this->subjects->count() > 0 ? $this->subjects : Subject::orderBy('name')->get();
        $sheet->getCellByColumnAndRow(1, 2)->setValue('S001');
        $sheet->getCellByColumnAndRow(2, 2)->setValue('Nama Siswa');
        $sheet->getCellByColumnAndRow(3, 2)->setValue('');
        if ($subjects->count() > 0) {
            $sheet->getCellByColumnAndRow(4, 2)->setValue(str_replace(' ', '_', $subjects->first()->name));
            $sheet->getCellByColumnAndRow(5, 2)->setValue(85);
        }

        return $spreadsheet;
    }

    private function reset(): void
    {
        $this->errors = [];
        $this->warnings = [];
        $this->students = [];
        $this->grades = [];
        $this->subjects = [];
        $this->subjectNameMap = [];
        $this->sheetClasses = [];
    }
}
