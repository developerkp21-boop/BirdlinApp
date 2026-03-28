<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@mail.com',
                'password' => Hash::make('123456'),
                'role' => 'admin',
            ],
            [
                'name' => 'Client User',
                'email' => 'client@mail.com',
                'password' => Hash::make('123456'),
                'role' => 'client',
            ],
            [
                'name' => 'Agent User',
                'email' => 'agent@mail.com',
                'password' => Hash::make('123456'),
                'role' => 'agent',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']], // unique check
                $user
            );
        }
    }
}
