<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WareHouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Warehouse::create([
            'prefix' => 'Inventory Management',
            'name' => 'Inventory Management Pvt Ltd (Raipur)',
            'gst' => '09AAACH7409R1ZZ',
            'pan' => 'AFZPK7190K',
            'address' => 'Plot 560, Raipur, Chhattisgarh, India, 492003',
            'pincode' => '492003',
            'state' => 'Chhattisgarh',
            'city' => 'Raipur',
        ]);
    }
}
