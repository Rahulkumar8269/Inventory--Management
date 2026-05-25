<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanySetting::create([
            'name' => 'Inventory Management',
            'email' => 'inventory@gmail.com',
            'phone_number' => '8103912188',
            'country' => 'India',
            'pincode' => '492015',
            'state' => 'Chhattisgarh',
            'city' => 'Raipur',
            'address' => 'New Raipur, Chhattisgarh',
            'gst_no' => '00AAPFR6000D1ZB',
            'pan' => 'ABCDE0000F',
            'tan' => 'ABCDE0002F',
            'threshold' => '10',
            'ac_number' => '00005001134',
            'ifsc_code' => '00AJCPJ0000A1ZZ',
            'bank_name' => 'SBI',
            'branch' => 'Raipur',
        ]);
    }
}
