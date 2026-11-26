<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = $this->command->ask('Admin email');

        $password = $this->command->secret('Admin password');

        if (!$email || !$password || strlen($password) < 12) {
            $this->command->error(
                'Email and password of at least 12 characters are required.'
            );

            return;
        }

        if (User::withTrashed()->where('email', $email)->exists()) {
            $this->command->error('Email already exists.');

            return;
        }

        User::create([
            'name' => 'Admin',
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->command->info('Admin created successfully.');
    }
}