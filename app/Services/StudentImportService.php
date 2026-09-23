<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Grade;
use App\Models\Subject;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;

class StudentImportService
{
    private $successCount = 0;
    private $skippedCount = 0;
    private $errorCount = 0;
    private $errors = [];

    private const HEADER_MAP = [
        'id_siswa' => 'student_code',
        'nama' => 'name',
        'kelas' => 'class',
        'bahasa_indonesia' => 'bindo',
        'bahasa_inggris' => 'binggris',
        'matematika' => 'matematika',
        'ipa' => 'ipa',
        'ips' => 'ips',
    ];

    private const SUBJECT_MAP = [
        'bindo' => 1,
        'binggris' => 2,
        'matematika' => 8,
        'ipa' => [3, 5, 7],
        'ips' => [4, 6, 11],
    ];

    public function import(UploadedFile $file): array
    {
        $this->resetCounters();

        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        $headers = array_map('strtolower', array_map('trim', $rows[1] ?? []));
        $colMap = $this->mapHeaders($headers);

        $required = ['student_code', 'name', 'class'];
        $missing = array_diff($required, array_values($colMap));
        if (!empty($missing)) {
            $labelMap = array_flip(self::HEADER_MAP);
            $missingLabels = array_map(fn($k) => $labelMap[$k] ?? $k, $missing);
            throw new \InvalidArgumentException(
                'Format Excel tidak sesuai. Header yang hilang: ' . implode(', ', $missingLabels) .
                '. Gunakan template yang disediakan.'
            );
        }

        $subjectIds = Subject::pluck('id')->toArray();

        DB::transaction(function () use ($rows, $colMap, $subjectIds) {
            for ($rowIndex = 2; $rowIndex <= count($rows); $rowIndex++) {
                $row = $rows[$rowIndex] ?? [];

                $studentCode = trim($row[$this->findCol($colMap, 'student_code')] ?? '');
                $name = trim($row[$this->findCol($colMap, 'name')] ?? '');
                $class = trim($row[$this->findCol($colMap, 'class')] ?? '');

                if (empty($studentCode) || empty($name) || empty($class)) {
                    $this->recordError($rowIndex, 'general', 'Data tidak lengkap (ID Siswa, Nama, atau Kelas kosong)');
                    continue;
                }

                if (strtoupper($class) !== 'XII') {
                    $this->recordError($rowIndex, 'kelas', "Kelas harus XII. Ditemukan: '{$class}'");
                    continue;
                }

                $scoreCols = ['bindo', 'binggris', 'matematika', 'ipa', 'ips'];
                $scores = [];
                $validRow = true;
                foreach ($scoreCols as $key) {
                    $colLetter = $this->findCol($colMap, $key);
                    $raw = $colLetter ? ($row[$colLetter] ?? null) : null;
                    if ($raw === null || $raw === '' || $raw === null) {
                        $scores[$key] = null;
                    } elseif (is_numeric($raw)) {
                        $val = (float) $raw;
                        if ($val < 0 || $val > 100) {
                            $this->recordError($rowIndex, $key, "Nilai harus 0-100. Ditemukan: {$val}");
                            $validRow = false;
                            break;
                        }
                        $scores[$key] = $val;
                    } else {
                        $this->recordError($rowIndex, $key, "Nilai harus berupa angka. Ditemukan: '{$raw}'");
                        $validRow = false;
                        break;
                    }
                }
                if (!$validRow) {
                    continue;
                }

                $existing = Student::where('student_code', $studentCode)->first();
                if ($existing) {
                    $existing->update(['name' => $name, 'class' => strtoupper($class)]);
                    $studentId = $existing->id;
                } else {
                    $student = Student::create([
                        'student_code' => $studentCode,
                        'name' => $name,
                        'class' => strtoupper($class),
                    ]);
                    $studentId = $student->id;
                }

                foreach ($scores as $key => $score) {
                    if ($score === null) {
                        continue;
                    }
                    $subjectIdsForCol = self::SUBJECT_MAP[$key];
                    if (!is_array($subjectIdsForCol)) {
                        $subjectIdsForCol = [$subjectIdsForCol];
                    }
                    foreach ($subjectIdsForCol as $subjectId) {
                        Grade::updateOrCreate(
                            ['student_id' => $studentId, 'subject_id' => $subjectId],
                            ['score' => $score]
                        );
                    }
                }

                $this->successCount++;
            }
        });

        return $this->getResults();
    }

    private function mapHeaders(array $headers): array
    {
        $map = [];
        foreach ($headers as $colLetter => $header) {
            $normalized = str_replace([' ', '_', '-'], '', strtolower(trim($header)));
            foreach (self::HEADER_MAP as $pattern => $key) {
                $normPattern = str_replace([' ', '_', '-'], '', $pattern);
                if ($normalized === $normPattern) {
                    $map[$colLetter] = $key;
                    break;
                }
            }
        }
        return $map;
    }

    private function findCol(array $colMap, string $key): ?string
    {
        foreach ($colMap as $colLetter => $mappedKey) {
            if ($mappedKey === $key) {
                return $colLetter;
            }
        }
        return null;
    }

    private function recordError(int $row, string $attribute, string $message): void
    {
        $this->errorCount++;
        $this->errors[] = [
            'row' => $row,
            'attribute' => $attribute,
            'errors' => [$message],
        ];
    }

    private function resetCounters(): void
    {
        $this->successCount = 0;
        $this->skippedCount = 0;
        $this->errorCount = 0;
        $this->errors = [];
    }

    public function getResults(): array
    {
        return [
            'success' => $this->successCount,
            'skipped' => $this->skippedCount,
            'errors' => $this->errorCount,
            'error_details' => $this->errors,
        ];
    }
}
