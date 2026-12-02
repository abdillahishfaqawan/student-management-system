<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
{
    \App\Models\User::updateOrCreate(
        ['email' => 'admin@college.test'],
        [
            'name' => 'Admin',
            'password' => 'password123',
            'role' => 'admin',
        ]
    );
}
}
