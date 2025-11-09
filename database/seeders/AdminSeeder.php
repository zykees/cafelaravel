<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // สร้าง Admin หลัก
        Admin::create([
            'name' => 'Admin',
            'email' => 'admin@childrenscafe.com',
            'password' => Hash::make('password123'),
        ]);

        // สร้าง Admin เพิ่มเติม (ถ้าต้องการ)
        Admin::create([
            'name' => 'Manager',
            'email' => 'manager@childrenscafe.com',
            'password' => Hash::make('password123'),
        ]);
    }
}