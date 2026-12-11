<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@college.test'],
            ['name' => 'Admin', 'password' => 'password123']
        );

        $admin->roles()->firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin', 'is_active' => true]
        );
    }
}