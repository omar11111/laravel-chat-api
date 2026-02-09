<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // مستخدم رقم 1
        User::create([
            'name' => 'Ahmed User',
            'email' => 'ahmed@example.com',
            'password' => Hash::make('123456'),
        ]);

        // مستخدم رقم 2 (عشان تبعتله رسايل)
        User::create([
            'name' => 'Mohamed User',
            'email' => 'mohamed@example.com',
            'password' => Hash::make('123456'),
        ]);
    }
}
