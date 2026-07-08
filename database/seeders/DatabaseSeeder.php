<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin if not exists
        if (!User::where('email', 'admin@hospital.com')->exists()) {
            User::create([
                'name'     => 'Hospital Admin',
                'email'    => 'admin@hospital.com',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]);
        }
    }
}
