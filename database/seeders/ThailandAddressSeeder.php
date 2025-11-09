<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Province;
use App\Models\District;
use App\Models\SubDistrict;
use Illuminate\Support\Facades\DB;

class ThailandAddressSeeder extends Seeder
{
    public function run()
    {
        // ล้างข้อมูลเก่า
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        SubDistrict::truncate();
        District::truncate();
        Province::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // ข้อมูลตัวอย่างบางส่วน (จะเพิ่มข้อมูลจริงทั้งหมดภายหลัง)
        $provinces = [
            ['name_th' => 'กรุงเทพมหานคร', 'name_en' => 'Bangkok'],
            ['name_th' => 'นนทบุรี', 'name_en' => 'Nonthaburi'],
            ['name_th' => 'ปทุมธานี', 'name_en' => 'Pathum Thani'],
        ];

        foreach ($provinces as $province) {
            Province::create($province);
        }

        // ตัวอย่างข้อมูลอำเภอ
        $districts = [
            // กรุงเทพฯ
            ['province_id' => 1, 'name_th' => 'พระนคร', 'name_en' => 'Phra Nakhon'],
            ['province_id' => 1, 'name_th' => 'ดุสิต', 'name_en' => 'Dusit'],
            ['province_id' => 1, 'name_th' => 'หนองจอก', 'name_en' => 'Nong Chok'],
            // นนทบุรี
            ['province_id' => 2, 'name_th' => 'เมืองนนทบุรี', 'name_en' => 'Mueang Nonthaburi'],
            ['province_id' => 2, 'name_th' => 'บางกรวย', 'name_en' => 'Bang Kruai'],
            // ปทุมธานี
            ['province_id' => 3, 'name_th' => 'เมืองปทุมธานี', 'name_en' => 'Mueang Pathum Thani'],
            ['province_id' => 3, 'name_th' => 'คลองหลวง', 'name_en' => 'Khlong Luang'],
        ];

        foreach ($districts as $district) {
            District::create($district);
        }

        // ตัวอย่างข้อมูลตำบล
        $subDistricts = [
            // พระนคร
            ['district_id' => 1, 'name_th' => 'พระบรมมหาราชวัง', 'name_en' => 'Phra Borom Maha Ratchawang', 'zip_code' => '10200'],
            ['district_id' => 1, 'name_th' => 'วังบูรพาภิรมย์', 'name_en' => 'Wang Burapha Phirom', 'zip_code' => '10200'],
            // ดุสิต
            ['district_id' => 2, 'name_th' => 'ดุสิต', 'name_en' => 'Dusit', 'zip_code' => '10300'],
            ['district_id' => 2, 'name_th' => 'วชิรพยาบาล', 'name_en' => 'Wachiraphayaban', 'zip_code' => '10300'],
        ];

        foreach ($subDistricts as $subDistrict) {
            SubDistrict::create($subDistrict);
        }
    }
}
