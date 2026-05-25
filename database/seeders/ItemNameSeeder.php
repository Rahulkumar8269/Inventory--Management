<?php

namespace Database\Seeders;

use App\Models\ItemName;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemNameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $rows = [
            ['FSR', 'M.S.Round',    39311, 'Round Remark'],
            ['FSR', 'M.S.Square',   39311, 'Square Remark'],
            ['FSR', 'M.S.Flat',     39311, 'Flat Remark'],
            ['Light Channel', 'M.S.Light Channel',  38511, 'Channel Remark'],
            ['Heavy Channel', 'M.S.Heavy Channel', 45311, 'Channels Remark'],
            ['Heavy Channel', 'M.S.Beam',     45311, 'Beam Remark'],

        ];

        foreach ($rows as [$group, $name, $price, $remark]) {
            $date = date('Y-m-d'); // Use current date for all items
            ItemName::create([
                'item_group'   => $group,
                'name'   => $name,
                'price'  => $price,
                'date'   => date('Y-m-d', strtotime($date)), // Use current date for all items
                'remark' => $remark,
            ]);
        }
    }
}
