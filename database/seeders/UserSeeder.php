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
            ['name' => 'Tala', 'email' => 'tala@example.com', 'password' => '12345678', 'status' => 'pending' , 'is_admin' => true],
            ['name' => 'Nour',  'email' => 'nour@example.com', 'password' => '12345678', 'status' => 'rejected', 'is_admin' => false],
            ['name' => 'Sara',  'email' => 'sara@example.com', 'password' => '12345678', 'status' => 'approved', 'is_admin' => false],
            ['name' => 'Hala',  'email' => 'hala@example.com', 'password' => '12345678', 'status' => 'pending', 'is_admin' => false],
        ];

        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => $user['password'],
                'status' => $user['status'],
                'is_admin' => $user['is_admin']
            ]);
        }
    }
}
