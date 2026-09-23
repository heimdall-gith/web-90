<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Validators\Failure;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class StudentsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure, WithCustomValueBinder
{
    use Importable, SkipsFailures;

    private $successCount = 0;
    private $skippedCount = 0;
    private $errorCount = 0;
    private $errors = [];
    private $requiredHeaders = ['name', 'birth_date', 'class'];

    public function bindValue(Cell $cell, $value)
    {
        // Convert Excel serial dates to Y-m-d format
        if (Date::isDateTime($cell)) {
            try {
                $cell->setValueExplicit(
                    Date::excelToDateTimeObject($value)->format('Y-m-d'),
                    DataType::TYPE_STRING
                );
                return true;
            } catch (\Exception $e) {
                return false;
            }
        }
        return false;
    }

    public function headingRow(): int
    {
        return 1;
    }

    public function model(array $row)
    {
        // Get values from row (WithHeadingRow already maps by header name)
        $name = trim($row['name'] ?? '');
        $birthDate = $row['birth_date'] ?? '';
        $class = trim($row['class'] ?? '');

        // Check for empty required fields
        if (empty($name) || empty($birthDate) || empty($class)) {
            return null; // Will be caught by validation
        }

        // Validate date format (should be Y-m-d after binder conversion)
        try {
            $parsedDate = \Carbon\Carbon::parse($birthDate)->format('Y-m-d');
        } catch (\Exception $e) {
            return null; // Will be caught by validation
        }

        // Check duplicate (name + birth_date)
        $exists = Student::where('name', $name)
            ->where('birth_date', $parsedDate)
            ->exists();

        if ($exists) {
            $this->skippedCount++;
            return null;
        }

        // Generate student_code - use atomic approach
        $this->successCount++;

        return new Student([
            'name' => $name,
            'birth_date' => $parsedDate,
            'class' => $class,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date_format:Y-m-d'],
            'class' => ['required', 'string', 'max:100'],
        ];
    }

    public function customValidationMessages()
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.date_format' => 'Format tanggal lahir harus YYYY-MM-DD.',
            'class.required' => 'Kelas wajib diisi.',
        ];
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            $this->errorCount++;
            $this->errors[] = [
                'row' => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors' => $failure->errors(),
            ];
        }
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