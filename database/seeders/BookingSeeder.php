<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\User;
use App\Models\Activity;
use App\Models\Food;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    public function run()
    {
        // สร้าง user ตัวอย่าง
        $user = User::firstOrCreate([
            'email' => 'test@example.com'
        ], [
            'name' => 'Test User',
            'google_id' => 'test_google_id'
        ]);

        // สร้างกิจกรรมตัวอย่าง
        $activity1 = Activity::firstOrCreate([
            'name' => 'ทำขนมไทย'
        ], [
            'description' => 'เรียนรู้การทำขนมไทยแบบดั้งเดิม',
            'price' => 150.00,
            'is_active' => true
        ]);

        $activity2 = Activity::firstOrCreate([
            'name' => 'ปลูกผัก'
        ], [
            'description' => 'เรียนรู้การปลูกผักออร์แกนิค',
            'price' => 100.00,
            'is_active' => true
        ]);

        // สร้างอาหารตัวอย่าง
        $food1 = Food::firstOrCreate([
            'name' => 'ข้าวผัดกุ้ง'
        ], [
            'description' => 'ข้าวผัดกุ้งสดใส่ผักใหม่',
            'price' => 80.00,
            'is_active' => true
        ]);

        // สร้างการจองตัวอย่าง 
        for ($i = 0; $i < 10; $i++) {
            $bookingDate = Carbon::today()->subDays(rand(0, 30));
            
            $booking = Booking::create([
                'user_id' => $user->id,
                'school_name' => 'โรงเรียนตัวอย่าง ' . ($i + 1),
                'province' => 'กรุงเทพมหานคร',
                'district' => 'บางรัก',
                'sub_district' => 'สีลม',
                'coordinator_name' => 'ครูใหญ่ ' . ($i + 1),
                'phone' => '081234567' . $i,
                'line_id' => 'teacher' . $i,
                'booking_date' => $bookingDate,
                'arrival_time' => '09:00',
                'student_count' => rand(20, 100),
                'grade_level' => 'ป.' . rand(1, 6),
                'teacher_count' => rand(2, 10),
                'parent_count' => rand(5, 20),
                'notes' => 'หมายเหตุการจอง ' . ($i + 1),
                'total_price' => rand(1000, 5000),
                'status' => ['pending', 'confirmed', 'cancelled'][rand(0, 2)],
                'student_entry_fee' => 50,
                'teacher_entry_fee' => 30,
                'parent_entry_fee' => 40
            ]);

            // เพิ่มกิจกรรม
            if (rand(0, 1)) {
                $booking->bookingActivities()->create([
                    'activity_id' => $activity1->id,
                    'participant_count' => rand(10, 50),
                    'price' => $activity1->price
                ]);
            }

            if (rand(0, 1)) {
                $booking->bookingActivities()->create([
                    'activity_id' => $activity2->id,
                    'participant_count' => rand(10, 50),
                    'price' => $activity2->price
                ]);
            }

            // เพิ่มอาหาร
            if (rand(0, 1)) {
                $booking->foods()->attach($food1->id, [
                    'quantity' => rand(20, 100),
                    'price' => $food1->price
                ]);
            }
        }
    }
}
