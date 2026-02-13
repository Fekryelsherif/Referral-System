<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'fname' => 'Super',
            'lname' => 'Admin',
            'email' => 'superadmin@example.com',
            'role' => 'admin',
            'password' => bcrypt('123456'),
            'code' => 'ADMIN001',
            'phone' => '1234567890',

        ]);
    }
}