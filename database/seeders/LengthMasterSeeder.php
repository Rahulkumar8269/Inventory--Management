<?php

namespace Database\Seeders;

use App\Models\LengthMaster;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LengthMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lengths = ['R', '18', '20', '22', 'SL', 'FL'];

        foreach ($lengths as $length) {
            LengthMaster::Create([
                'length' => $length,
                'date' => now(),
            ]);
        }
    }
}
