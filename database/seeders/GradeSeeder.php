<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Subject;
use App\Models\Student;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = Subject::pluck('id', 'name');
        $students = Student::all();

        $data = [
            ['STD-0001', 'Bahasa Indonesia', 85.00],
            ['STD-0001', 'Bahasa Inggris', 82.00],
            ['STD-0001', 'Biologi', 88.00],
            ['STD-0001', 'Fisika', 84.00],
            ['STD-0001', 'Kimia', 86.00],
            ['STD-0001', 'Matematika', 90.00],
            ['STD-0001', 'PKN', 87.00],
            ['STD-0001', 'Sejarah', 83.00],
            ['STD-0002', 'Bahasa Indonesia', 78.00],
            ['STD-0002', 'Bahasa Inggris', 75.00],
            ['STD-0002', 'Biologi', 80.00],
            ['STD-0002', 'Ekonomi', 72.00],
            ['STD-0002', 'Fisika', 76.00],
            ['STD-0002', 'Geografi', 74.00],
            ['STD-0002', 'Kimia', 79.00],
            ['STD-0002', 'Matematika', 82.00],
            ['STD-0002', 'PKN', 77.00],
            ['STD-0002', 'Sejarah', 73.00],
            ['STD-0002', 'Sosiologi', 71.00],
            ['STD-0003', 'Bahasa Indonesia', 90.00],
            ['STD-0003', 'Bahasa Inggris', 88.00],
            ['STD-0003', 'Ekonomi', 85.00],
            ['STD-0003', 'Geografi', 92.00],
            ['STD-0003', 'Matematika', 87.00],
            ['STD-0003', 'PKN', 89.00],
            ['STD-0003', 'Sosiologi', 86.00],
        ];

        foreach ($data as $row) {
            $studentCode = $row[0];
            $subjectName = $row[1];
            $score = $row[2];

            $student = Student::where('student_code', $studentCode)->first();
            $subject = Subject::where('name', $subjectName)->first();

            if ($student && $subject) {
                DB::table('grades')->upsert(
                    ['student_id' => $student->id, 'subject_id' => $subject->id, 'score' => $score],
                    ['student_id', 'subject_id']
                );
            }
        }
    }
}