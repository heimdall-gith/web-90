<?php

namespace Database\Seeders;

use App\Models\MlModel;
use Illuminate\Database\Seeder;

class MlModelSeeder extends Seeder
{
    public function run(): void
    {
        MlModel::updateOrCreate(
            ['algorithm' => 'C4.5', 'version' => '1.0'],
            [
                'name' => 'C4.5 Decision Tree v1.0',
                'accuracy' => 0,
                'precision' => 0,
                'recall' => 0,
                'f1_score' => 0,
                'model_file' => 'c45_rules.json',
                'is_active' => true,
            ]
        );
    }
}
