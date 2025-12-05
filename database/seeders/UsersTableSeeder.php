<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin12345'),
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        User::create([
            'username' => 'user1',
            'password' => Hash::make('user12345'),
            'email' => 'user1@example.com',
            'role' => 'user',
        ]);
    }
}
