<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'Tala', 'email' => 'tala@example.com', 'password' => '12345678', 'status' => 'pending'],
            ['name' => 'Nour',  'email' => 'nour@example.com', 'password' => '12345678', 'status' => 'rejected'],
            ['name' => 'Sara',  'email' => 'sara@example.com', 'password' => '12345678', 'status' => 'approved'],
            ['name' => 'Hala',  'email' => 'hala@example.com', 'password' => '12345678', 'status' => 'pending'],
        ];

        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => $user['password']
            ]);
        }
    }
}
