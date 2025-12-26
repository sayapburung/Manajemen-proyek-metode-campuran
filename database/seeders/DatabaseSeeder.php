<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create users with different roles
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Design Staff',
            'email' => 'desain@example.com',
            'password' => Hash::make('password'),
            'role' => 'desain',
        ]);

        User::create([
            'name' => 'Printing Staff',
            'email' => 'printing@example.com',
            'password' => Hash::make('password'),
            'role' => 'printing',
        ]);

        User::create([
            'name' => 'Press Staff',
            'email' => 'press@example.com',
            'password' => Hash::make('password'),
            'role' => 'press',
        ]);

        User::create([
            'name' => 'QC Staff',
            'email' => 'qc@example.com',
            'password' => Hash::make('password'),
            'role' => 'qc',
        ]);

        User::create([
            'name' => 'Shipping Staff',
            'email' => 'pengiriman@example.com',
            'password' => Hash::make('password'),
            'role' => 'pengiriman',
        ]);
    }
}
