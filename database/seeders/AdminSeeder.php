<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'Admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@prediksijurusan.test',
                'password' => Hash::make('Admin123'),
            ]
        );
    }
}