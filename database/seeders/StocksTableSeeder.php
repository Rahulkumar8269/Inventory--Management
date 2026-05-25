<?php

namespace Database\Seeders;

use App\Models\Stock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StocksTableSeeder extends Seeder
{
    public function run(): void
    {
        $stocks = [
            [
                'item_id'       => 1,
                'size_id'            => 1,
                'length' => 18,
                'sunil_sponge' => 100,
                'created_at'         => now(),
            ],
            [
                'item_id'       => 1,
                'size_id'            => 2,
                'length' => 20,
                'sunil_steel' => 100,
                'created_at'         => now(),
            ],
            [
                'item_id'       => 1,
                'size_id'            => 3,
                'length' => 22,
                'sunil_steel' => 100,
                'created_at'         => now(),
            ],
        ];

        foreach ($stocks as $data) {
            Stock::create($data);
        }
    }
}
