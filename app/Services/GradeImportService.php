<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class GradeImportService
{
    private $students = [];
    private $errors = [];
    private $warnings = [];
    private $subjects = [];
    private $subjectMap = [];

    public function parse(UploadedFile $file): array
    {
        $this->reset();

        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        if (count($rows) < 2) {
            throw new \InvalidArgumentException('File Excel kosong atau tidak memiliki data.');
        }

        $headers = array_map('strtolower', array_map('trim', $rows[1]));
        $this->buildSubjectMap($headers);
        $this->validateHeaders($headers);

        for ($i = 2; $i <= count($rows); $i++) {
            $row = $rows[$i] ?? [];
            $this->parseRow($row, $i, $headers);
        }

        return [
            'students' => $this->students,
            'errors' => $this->errors,
            'warnings' => $this->warnings,
            'total_rows' => count($this->students),
            'total_errors' => count($this->errors),
            'total_warnings' => count($this->warnings),
        ];
    }

    private function buildSubjectMap(array $headers): void
    {
        $this->subjects = Subject::orderBy('name')->get();
        $this->subjectMap = [];

        foreach ($this->subjects as $subject) {
            $normalized = strtolower(trim($subject->name));
            foreach ($headers as $colIndex => $header) {
                if (strtolower(trim($header)) === $normalized) {
                    $this->subjectMap[$colIndex] = $subject;
                    break;
                }
            }
        }
    }

    private function validateHeaders(array $headers): void
    {
        $requiredMeta = ['student_code', 'nama', 'kelas'];
        $normalizedHeaders = array_map('strtolower', array_map('trim', $headers));

        foreach ($requiredMeta as $meta) {
            if (!in_array($meta, $normalizedHeaders)) {
                throw new \InvalidArgumentException("Kolom wajib '{$meta}' tidak ditemukan.");
            }
        }

        $subjectNames = $this->subjects->pluck('name')->map(fn($n) => strtolower(trim($n)))->toArray();
        $matchedSubjects = array_intersect($subjectNames, $normalizedHeaders);
        $missingSubjects = array_diff($subjectNames, $matchedSubjects);

        if (!empty($missingSubjects)) {
            $originalNames = $this->subjects->pluck('name')->filter(fn($n) => in_array(strtolower(trim($n)), $missingSubjects))->implode(', ');
            throw new \InvalidArgumentException("Kolom mata pelajaran belum lengkap. Yang belum ada: {$originalNames}");
        }

        $knownCols = array_merge(['student_code', 'nama', 'kelas'], $subjectNames);
        foreach ($normalizedHeaders as $header) {
            if (!in_array($header, $knownCols)) {
                $this->warnings[] = "Kolom '{$header}' tidak dikenali dan akan diabaikan.";
            }
        }

        $subjectHeaders = array_diff($normalizedHeaders, ['student_code', 'nama', 'kelas']);
        if (count($subjectHeaders) !== count(array_unique($subjectHeaders))) {
            throw new \InvalidArgumentException('Kolom mata pelajaran duplikat ditemukan.');
        }
    }

    private function parseRow(array $row, int $rowIndex, array $headers): void
    {
        $normalizedHeaders = array_map('strtolower', array_map('trim', $headers));

        $codeIdx = array_search('student_code', $normalizedHeaders);
        $nameIdx = array_search('nama', $normalizedHeaders);
        $classIdx = array_search('kelas', $normalizedHeaders);

        $studentCode = trim($row[$codeIdx] ?? '');
        $excelName = trim($row[$nameIdx] ?? '');
        $excelClass = trim($row[$classIdx] ?? '');

        if (empty($studentCode)) {
            $this->errors[] = [
                'row' => $rowIndex,
                'student_code' => '-',
                'column' => 'student_code',
                'message' => 'Student code kosong.',
            ];
            return;
        }

        if (isset($this->students[$studentCode])) {
            $this->errors[] = [
                'row' => $rowIndex,
                'student_code' => $studentCode,
                'column' => 'student_code',
                'message' => 'Duplicate student_code ditemukan pada file.',
            ];
            return;
        }

        $student = Student::where('student_code', $studentCode)->first();
        if (!$student) {
            $this->errors[] = [
                'row' => $rowIndex,
                'student_code' => $studentCode,
                'column' => 'student_code',
                'message' => 'Student code tidak ditemukan.',
            ];
            return;
        }

        if (!empty($excelName) && $excelName !== $student->name) {
            $this->warnings[] = "Baris {$rowIndex} ({$studentCode}): Nama pada Excel berbeda dengan data siswa.";
        }

        $grades = [];
        $filledCount = 0;

        foreach ($this->subjectMap as $colIdx => $subject) {
            $value = $row[$colIdx] ?? null;

            if ($value === null || $value === '' || $value === null) {
                continue;
            }

            $numericVal = is_numeric($value) ? (float) $value : null;

            if ($numericVal === null) {
                $this->errors[] = [
                    'row' => $rowIndex,
                    'student_code' => $studentCode,
                    'column' => $subject->name,
                    'message' => "Nilai harus berupa angka. Ditemukan: '{$value}'",
                ];
                continue;
            }

            if ($numericVal < 0 || $numericVal > 100) {
                $this->errors[] = [
                    'row' => $rowIndex,
                    'student_code' => $studentCode,
                    'column' => $subject->name,
                    'message' => "Nilai harus berada antara 0-100. Ditemukan: {$numericVal}",
                ];
                continue;
            }

            $grades[$subject->id] = $numericVal;
            $filledCount++;
        }

        $this->students[$studentCode] = [
            'student_code' => $studentCode,
            'student_name' => $student->name,
            'student_class' => $student->class,
            'excel_name' => $excelName,
            'excel_class' => $excelClass,
            'student_id' => $student->id,
            'grades' => $grades,
            'filled_count' => $filledCount,
            'total_subjects' => $this->subjects->count(),
        ];
    }

    public function executeImport(array $parsedData): array
    {
        $added = 0;
        $updated = 0;

        DB::transaction(function () use ($parsedData, &$added, &$updated) {
            foreach ($parsedData['students'] as $studentCode => $data) {
                foreach ($data['grades'] as $subjectId => $score) {
                    $existing = Grade::where('student_id', $data['student_id'])
                        ->where('subject_id', $subjectId)
                        ->first();

                    if ($existing) {
                        $existing->update(['score' => $score]);
                        $updated++;
                    } else {
                        Grade::create([
                            'student_id' => $data['student_id'],
                            'subject_id' => $subjectId,
                            'score' => $score,
                        ]);
                        $added++;
                    }
                }
            }
        });

        return [
            'processed' => count($parsedData['students']),
            'added' => $added,
            'updated' => $updated,
        ];
    }

    public function generateTemplate(): \PhpOffice\PhpSpreadsheet\Spreadsheet
    {
        $subjects = Subject::orderBy('name')->get();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = array_merge(['student_code', 'nama', 'kelas'], $subjects->pluck('name')->toArray());
        foreach ($headers as $col => $header) {
            $cell = $sheet->getCellByColumnAndRow($col + 1, 1);
            $cell->setValue($header);
            $cell->getStyle()->getFont()->setBold(true);
        }

        return $spreadsheet;
    }

    private function reset(): void
    {
        $this->students = [];
        $this->errors = [];
        $this->warnings = [];
        $this->subjects = [];
        $this->subjectMap = [];
    }
}
