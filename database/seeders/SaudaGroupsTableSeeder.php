<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SaudaGroupsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sauda_groups')->truncate();

        DB::table('sauda_groups')->insert([
            [
                'id' => 1,
                'sauda_id' => 1,
                'sauda_group' => 'FSR',
                'sauda_basic_price' => 39311.00,
                'agreed_basic_price' => 39311.00,
                'sauda_remark' => null,
                'created_at' => Carbon::parse('2025-08-06 18:32:58'),
                'updated_at' => Carbon::parse('2025-08-06 18:32:58'),
            ],
            [
                'id' => 2,
                'sauda_id' => 1,
                'sauda_group' => 'Light Channel',
                'sauda_basic_price' => 38511.00,
                'agreed_basic_price' => 38511.00,
                'sauda_remark' => null,
                'created_at' => Carbon::parse('2025-08-06 18:32:58'),
                'updated_at' => Carbon::parse('2025-08-06 18:32:58'),
            ],
            [
                'id' => 3,
                'sauda_id' => 1,
                'sauda_group' => 'Heavy Channel',
                'sauda_basic_price' => 45311.00,
                'agreed_basic_price' => 45311.00,
                'sauda_remark' => null,
                'created_at' => Carbon::parse('2025-08-06 18:32:58'),
                'updated_at' => Carbon::parse('2025-08-06 18:32:58'),
            ],
            [
                'id' => 4,
                'sauda_id' => 2,
                'sauda_group' => 'FSR',
                'sauda_basic_price' => 39311.00,
                'agreed_basic_price' => 39311.00,
                'sauda_remark' => '43',
                'created_at' => Carbon::parse('2025-08-06 18:33:51'),
                'updated_at' => Carbon::parse('2025-08-06 18:33:51'),
            ],
            [
                'id' => 5,
                'sauda_id' => 2,
                'sauda_group' => 'Light Channel',
                'sauda_basic_price' => 38511.00,
                'agreed_basic_price' => 3851143.00,
                'sauda_remark' => null,
                'created_at' => Carbon::parse('2025-08-06 18:33:51'),
                'updated_at' => Carbon::parse('2025-08-06 18:33:51'),
            ],
            [
                'id' => 6,
                'sauda_id' => 2,
                'sauda_group' => 'Heavy Channel',
                'sauda_basic_price' => 45311.00,
                'agreed_basic_price' => 45311.00,
                'sauda_remark' => null,
                'created_at' => Carbon::parse('2025-08-06 18:33:51'),
                'updated_at' => Carbon::parse('2025-08-06 18:33:51'),
            ],
            [
                'id' => 7,
                'sauda_id' => 3,
                'sauda_group' => 'Heavy Channel',
                'sauda_basic_price' => 45311.00,
                'agreed_basic_price' => 45311.00,
                'sauda_remark' => null,
                'created_at' => Carbon::parse('2025-08-06 18:34:50'),
                'updated_at' => Carbon::parse('2025-08-06 18:34:50'),
            ],
            [
                'id' => 8,
                'sauda_id' => 3,
                'sauda_group' => 'Light Channel',
                'sauda_basic_price' => 38511.00,
                'agreed_basic_price' => 38511.00,
                'sauda_remark' => null,
                'created_at' => Carbon::parse('2025-08-06 18:34:50'),
                'updated_at' => Carbon::parse('2025-08-06 18:34:50'),
            ],
            [
                'id' => 9,
                'sauda_id' => 3,
                'sauda_group' => 'FSR',
                'sauda_basic_price' => 39311.00,
                'agreed_basic_price' => 39311.00,
                'sauda_remark' => null,
                'created_at' => Carbon::parse('2025-08-06 18:34:50'),
                'updated_at' => Carbon::parse('2025-08-06 18:34:50'),
            ],
        ]);
    }
}
