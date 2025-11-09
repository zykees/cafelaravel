<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Province;
use App\Models\District;
use App\Models\SubDistrict;
use Illuminate\Support\Facades\DB;

class ImportThailandAddressData extends Command
{
    protected $signature = 'import:thailand-address';
    protected $description = 'Import Thailand provinces, districts, and sub-districts data from API';

    public function handle()
    {
        $this->info('Starting import Thailand address data...');

        try {
            // Import all data from single API endpoint
            $this->info('Fetching data from API...');
            $data = Http::get('https://raw.githubusercontent.com/kongvut/thai-province-data/refs/heads/master/api/latest/province_with_district_and_sub_district.json')->json();
            
            // Clear existing data
            $this->info('Clearing existing data...');
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            SubDistrict::truncate();
            District::truncate();
            Province::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
            
            DB::beginTransaction();
            
            foreach ($data as $province) {
                // Create province
                $newProvince = Province::create([
                    'id' => $province['id'],
                    'name_th' => $province['name_th'],
                    'name_en' => $province['name_en'],
                    'geography_id' => $province['geography_id'],
                ]);
                $this->info("Imported province: {$province['name_th']}");

                // Create districts
                foreach ($province['districts'] as $district) {
                    $newDistrict = District::create([
                        'id' => $district['id'],
                        'province_id' => $province['id'],
                        'name_th' => $district['name_th'],
                        'name_en' => $district['name_en'],
                    ]);
                    $this->info("Imported district: {$district['name_th']}");

                    // Create sub-districts
                    foreach ($district['sub_districts'] as $subDistrict) {
                        SubDistrict::create([
                            'id' => $subDistrict['id'],
                            'district_id' => $district['id'],
                            'name_th' => $subDistrict['name_th'],
                            'name_en' => $subDistrict['name_en'],
                            'zip_code' => $subDistrict['zip_code'],
                        ]);
                        $this->info("Imported sub-district: {$subDistrict['name_th']}");
                    }
                }
            }

            DB::commit();
            $this->info('Import completed successfully!');

        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            $this->error('Import failed: ' . $e->getMessage());
            return 1;
        }
    }
}
