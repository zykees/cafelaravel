<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Food::create([
            'name' => 'ข้าวผัด',
            'description' => 'ข้าวผัดหอมมะลิคุณภาพดี ผัดกับผักสด',
            'price' => 50.00,
            'category' => 'อาหารจานเดียว',
            'is_available' => true,
            'is_recommended' => true,
        ]);

        \App\Models\Food::create([
            'name' => 'ผัดไทย',
            'description' => 'ผัดไทยสูตรโบราณ รสชาติดั้งเดิม',
            'price' => 60.00,
            'category' => 'อาหารจานเดียว',
            'is_available' => true,
            'is_recommended' => true,
        ]);

        \App\Models\Food::create([
            'name' => 'น้ำส้ม',
            'description' => 'น้ำส้มคั้นสด',
            'price' => 25.00,
            'category' => 'เครื่องดื่ม',
            'is_available' => true,
            'is_recommended' => false,
        ]);
    }
}
