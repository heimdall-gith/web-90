<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            'Bahasa Indonesia',
            'Bahasa Inggris',
            'Biologi',
            'Ekonomi',
            'Fisika',
            'Geografi',
            'Kimia',
            'Matematika',
            'PKN',
            'Sejarah',
            'Sosiologi',
        ];

        foreach ($subjects as $name) {
            Subject::firstOrCreate(['name' => $name]);
        }
    }
}
