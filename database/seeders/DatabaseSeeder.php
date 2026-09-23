<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            PredictionCategorySeeder::class,
            SubjectSeeder::class,
            QuestionSeeder::class,
            MlModelSeeder::class,
        ]);
    }
}
