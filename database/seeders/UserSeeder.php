<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // สร้าง User Admin หลัก
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@childrenscafe.com',
            'google_id' => null,
            'avatar' => null,
            'role' => 'admin',
            'is_active' => true,
        ]);

        // สร้าง User Admin เพิ่มเติม
        User::create([
            'name' => 'Manager User',
            'email' => 'manager@childrenscafe.com',
            'google_id' => null,
            'avatar' => null,
            'role' => 'admin',
            'is_active' => true,
        ]);

        // สร้าง User ธรรมดา
        User::create([
            'name' => 'Test User',
            'email' => 'user@childrenscafe.com',
            'google_id' => null,
            'avatar' => null,
            'role' => 'user',
            'is_active' => true,
        ]);
    }
}
