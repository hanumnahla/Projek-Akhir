<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@event.com',
            ],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'mobile_number' => '081234567890',
                'password' => 'Admin12345',
                'role' => 'Admin',
            ]
        );
    }
}
