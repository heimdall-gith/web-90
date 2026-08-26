<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PredictionCategory;

class PredictionCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Teknik & Teknologi'],
            ['name' => 'Kesehatan'],
            ['name' => 'Ekonomi & Bisnis'],
            ['name' => 'Komunikasi & Sosial'],
            ['name' => 'Seni & Desain'],
        ];
        
        foreach($categories as $category) {
            PredictionCategory::create($category);
        }
    }
}
