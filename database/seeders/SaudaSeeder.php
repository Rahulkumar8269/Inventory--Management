<?php

namespace Database\Seeders;

use App\Models\Sauda;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SaudaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('saudas')->truncate();

        DB::table('saudas')->insert([
            [
                'id' => 1,
                'customer_id' => 1,
                'created_by' => 1,
                'sauda_number' => 'SD_2526_0001',
                'date' => '2025-08-07',
                'delivery_date' => null,
                'remark' => 'd',
                'status' => 'Pending',
                'payment_type' => 'Next Day',
                'other_payment_type' => null,
                'sauda_quantity' => 50.000,
                'total_quantity' => 40.000,
                'total_basic_price' => 0.00,
                'total_rate' => 0.00,
                'total_price_mt' => 0.00,
                'grand_total_amount' => 1812440.00,
                'created_at' => Carbon::parse('2025-08-06 18:32:58'),
                'updated_at' => Carbon::parse('2025-08-06 18:32:58'),
            ],
            [
                'id' => 2,
                'customer_id' => 7,
                'created_by' => 1,
                'sauda_number' => 'SD_2526_0002',
                'date' => '2025-08-07',
                'delivery_date' => null,
                'remark' => '433',
                'status' => 'Pending',
                'payment_type' => 'Advanced',
                'other_payment_type' => null,
                'sauda_quantity' => 334.000,
                'total_quantity' => 68.000,
                'total_basic_price' => 0.00,
                'total_rate' => 0.00,
                'total_price_mt' => 0.00,
                'grand_total_amount' => 132717436.00,
                'created_at' => Carbon::parse('2025-08-06 18:33:51'),
                'updated_at' => Carbon::parse('2025-08-06 18:33:51'),
            ],
            [
                'id' => 3,
                'customer_id' => 6,
                'created_by' => 1,
                'sauda_number' => 'SD_2526_0003',
                'date' => '2025-08-07',
                'delivery_date' => null,
                'remark' => null,
                'status' => 'Pending',
                'payment_type' => 'Onloading',
                'other_payment_type' => null,
                'sauda_quantity' => 50.000,
                'total_quantity' => 434.000,
                'total_basic_price' => 0.00,
                'total_rate' => 0.00,
                'total_price_mt' => 0.00,
                'grand_total_amount' => 19664974.00,
                'created_at' => Carbon::parse('2025-08-06 18:34:50'),
                'updated_at' => Carbon::parse('2025-08-06 18:34:50'),
            ],
        ]);
    }
}
