<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemSizeSeeder extends Seeder
{
    public function run(): void
    {
        $items = [];

        // ROUND
        $roundGroups = [
            ['sizes' => '20,22,23,25,26', 'price' => 6000, 'weight' => 250.000],
            ['sizes' => '28,30,32,34,36,38,40,42,45,50', 'price' => 5500, 'weight' => 325.000],
            ['sizes' => '53,56,63,65', 'price' => 6500, 'weight' => 400.000],
        ];

        foreach ($roundGroups as $group) {
            foreach (explode(',', $group['sizes']) as $size) {
                $items[] = [
                    'item_name_id' => 1,
                    'size' => trim($size),
                    'price' => $group['price'],
                    'remark' => null,
                ];
            }
        }

        // FLAT
        $flatGroups = [
            ['sizes' => '50x6',   'price' => 6000, 'weight' => 320.000],
            ['sizes' => '35x12',  'price' => 6000, 'weight' => 320.000],
            ['sizes' => '38x12',  'price' => 6000, 'weight' => 320.000],

            ['sizes' => '40x10', 'price' => 5500, 'weight' => 330.000],
            ['sizes' => '40x12', 'price' => 5500, 'weight' => 330.000],
            ['sizes' => '40x16', 'price' => 5500, 'weight' => 330.000],
            ['sizes' => '40x20', 'price' => 5500, 'weight' => 330.000],
            ['sizes' => '40x25', 'price' => 5500, 'weight' => 330.000],

            ['sizes' => '50x8', 'price' =>  5500, 'weight' => 340.000],
            ['sizes' => '50x10', 'price' => 5500, 'weight' => 340.000],
            ['sizes' => '50x12', 'price' => 5500, 'weight' => 340.000],
            ['sizes' => '50x16', 'price' => 5500, 'weight' => 340.000],
            ['sizes' => '50x20', 'price' => 5500, 'weight' => 340.000],
            ['sizes' => '50x25', 'price' => 5500, 'weight' => 340.000],

            ['sizes' => '65x6',  'price' => 5500, 'weight' => 360.000],
            ['sizes' => '65x8',  'price' => 5500, 'weight' => 360.000],
            ['sizes' => '65x10', 'price' => 5500, 'weight' => 360.000],
            ['sizes' => '65x12', 'price' => 5500, 'weight' => 360.000],
            ['sizes' => '65x16', 'price' => 5500, 'weight' => 360.000],
            ['sizes' => '65x20', 'price' => 5500, 'weight' => 360.000],
            ['sizes' => '65x25', 'price' => 5500, 'weight' => 360.000],

            ['sizes' => '75x6',  'price' => 5500, 'weight' => 380.000],
            ['sizes' => '75x8',  'price' => 5500, 'weight' => 380.000],
            ['sizes' => '75x10', 'price' => 5500, 'weight' => 380.000],
            ['sizes' => '75x12', 'price' => 5500, 'weight' => 380.000],
            ['sizes' => '75x16', 'price' => 5500, 'weight' => 380.000],
            ['sizes' => '75x20', 'price' => 5500, 'weight' => 380.000],
            ['sizes' => '75x25', 'price' => 5500, 'weight' => 380.000],

            ['sizes' => '100x6',  'price' => 5500, 'weight' => 400.000],
            ['sizes' => '100x8',  'price' => 5500, 'weight' => 400.000],
            ['sizes' => '100x10', 'price' => 5500, 'weight' => 400.000],
            ['sizes' => '100x12', 'price' => 5500, 'weight' => 400.000],
            ['sizes' => '100x16', 'price' => 5500, 'weight' => 400.000],
            ['sizes' => '100x20', 'price' => 5500, 'weight' => 400.000],
            ['sizes' => '100x25', 'price' => 5500, 'weight' => 400.000],

            ['sizes' => '65x32', 'price' => 6500, 'weight' => 410.000],
            ['sizes' => '65x40', 'price' => 6500, 'weight' => 410.000],
            ['sizes' => '65x50', 'price' => 6500, 'weight' => 410.000],
            ['sizes' => '60x8',  'price' => 6500, 'weight' => 410.000],

            ['sizes' => '75x32', 'price' => 6500, 'weight' => 420.000],
            ['sizes' => '75x40', 'price' => 6500, 'weight' => 420.000],
            ['sizes' => '75x50', 'price' => 6500, 'weight' => 420.000],
            ['sizes' => '80x6',  'price' => 6500, 'weight' => 420.000],

            ['sizes' => '100x32', 'price' => 6500, 'weight' => 430.000],
            ['sizes' => '100x40', 'price' => 6500, 'weight' => 430.000],
            ['sizes' => '100x50', 'price' => 6500, 'weight' => 430.000],

            ['sizes' => '125x6', 'price' => 6500, 'weight' => 450.000],
            ['sizes' => '125x8', 'price' => 6500, 'weight' => 450.000],
            ['sizes' => '125x10', 'price' => 6500, 'weight' => 450.000],
            ['sizes' => '125x12', 'price' => 6500, 'weight' => 450.000],
            ['sizes' => '125x16', 'price' => 6500, 'weight' => 450.000],

            ['sizes' => '120x16', 'price' => 6500, 'weight' => 460.000],

            ['sizes' => '150x6', 'price' => 6500, 'weight' => 470.000],
            ['sizes' => '150x8', 'price' => 6500, 'weight' => 470.000],
            ['sizes' => '150x10', 'price' => 6500, 'weight' => 470.000],
            ['sizes' => '150x12', 'price' => 6500, 'weight' => 470.000],
            ['sizes' => '150x16', 'price' => 6500, 'weight' => 470.000],

            ['sizes' => '200x6', 'price' => 7500, 'weight' => 500.000],
            ['sizes' => '200x8', 'price' => 7500, 'weight' => 500.000],
            ['sizes' => '200x10', 'price' => 7500, 'weight' => 500.000],
            ['sizes' => '200x12', 'price' => 7500, 'weight' => 500.000],
            ['sizes' => '200x16', 'price' => 7500, 'weight' => 500.000],

            ['sizes' => '180x12', 'price' => 7500, 'weight' => 480.000],
            ['sizes' => '180x16', 'price' => 7500, 'weight' => 480.000],

            ['sizes' => '175x8', 'price' => 7500, 'weight' => 470.000],
            ['sizes' => '175x10', 'price' => 7500, 'weight' => 470.000],
            ['sizes' => '175x16', 'price' => 7500, 'weight' => 470.000],

            ['sizes' => '160x6', 'price' => 7500, 'weight' => 460.000],
            ['sizes' => '160x16', 'price' => 7500, 'weight' => 460.000],

            ['sizes' => '250x6', 'price' => 9000, 'weight' => 550.000],
            ['sizes' => '250x8', 'price' => 9000, 'weight' => 550.000],
            ['sizes' => '250x10', 'price' => 9000, 'weight' => 550.000],
            ['sizes' => '250x12', 'price' => 9000, 'weight' => 550.000],
            ['sizes' => '250x16', 'price' => 9000, 'weight' => 550.000],
        ];

        foreach ($flatGroups as $group) {
            foreach (explode(',', $group['sizes']) as $size) {
                $items[] = [
                    'item_name_id' => 3,
                    'size' => trim($size),
                    'price' => $group['price'],
                    'remark' => null,
                ];
            }
        }

        // SQUARE
        $squareGroups = [
            ['sizes' => '20', 'price' => 6000, 'weight' => 270.000],
            ['sizes' => '25', 'price' => 6000, 'weight' => 270.000],
            ['sizes' => '27', 'price' => 6000, 'weight' => 270.000],

            ['sizes' => '32', 'price' => 5500, 'weight' => 320.000],
            ['sizes' => '40', 'price' => 5500, 'weight' => 320.000],
            ['sizes' => '45', 'price' => 5500, 'weight' => 320.000],
            ['sizes' => '50', 'price' => 5500, 'weight' => 320.000],

            ['sizes' => '42', 'price' => 6500, 'weight' => 350.000],
            ['sizes' => '52', 'price' => 6500, 'weight' => 350.000],
        ];

        foreach ($squareGroups as $group) {
            foreach (explode(',', $group['sizes']) as $size) {
                $items[] = [
                    'item_name_id' => 2,
                    'size' => trim($size),
                    'price' => $group['price'],
                    'remark' => null,
                ];
            }
        }

        // CHANNEL (Set 1)
        $channelSet1 = [
            ['size' => '100x50 (8.5 kg)', 'weight' => 8.5, 'price' => 6100],
            ['size' => '100x50 (8 kg)', 'weight' => 8.0, 'price' => 7000],
            ['size' => '100x50 (9.5 kg)', 'weight' => 9.5, 'price' => 6600],
            ['size' => '75x40 (5.8 kg)', 'weight' => 5.8, 'price' => 6400],
            ['size' => '75x40 (7 kg)', 'weight' => 7.0, 'price' => 6900],
            ['size' => '95x45 (6 kg)', 'weight' => 6.0, 'price' => 7200],
            ['size' => '70x35 (4 kg)', 'weight' => 4.0, 'price' => 7200],
            ['size' => '75x40 (5 kg)', 'weight' => 5.0, 'price' => 7200],
        ];

        foreach ($channelSet1 as $item) {
            $items[] = [
                'item_name_id' => 4,
                'size' => $item['size'],
                'price' => $item['price'],
                'remark' => null,
            ];
        }

        // CHANNEL (Set 2)
        $channelSet2 = [
            ['size' => '125x65 (13 kg)', 'weight' => 13.0, 'price' => 0],
            ['size' => '150x75 (16 kg)', 'weight' => 16.0, 'price' => 0],
            ['size' => '125x65 (10 kg)', 'weight' => 10.0, 'price' => 1800],
            ['size' => '200x75 (22 kg)', 'weight' => 22.0, 'price' => 1100],
            ['size' => '200x75 (18 kg)', 'weight' => 18.5, 'price' => 2800],
            ['size' => '200x75 (19 kg)', 'weight' => 18.5, 'price' => 2800],
        ];

        foreach ($channelSet2 as $item) {
            $items[] = [
                'item_name_id' => 5,
                'size' => $item['size'],
                'price' => $item['price'],
                'remark' => null,
            ];
        }

        // BEAM
        $beamItems = [
            ['size' => '125x70 (13 kg)', 'weight' => 13.0, 'price' => 0],
            ['size' => '120x70 (8.5 kg)', 'weight' => 8.5, 'price' => 1100],
            ['size' => '150x75 (15 kg)', 'weight' => 15.0, 'price' => 0],
            ['size' => '100x50 (8 kg)', 'weight' => 8.0, 'price' => 300],
            ['size' => '100x60 (7 kg)', 'weight' => 7.0, 'price' => 800],
            ['size' => '200x100 (26 kg)', 'weight' => 26.0, 'price' => 500],
        ];

        foreach ($beamItems as $item) {
            $items[] = [
                'item_name_id' => 6,
                'size' => $item['size'],
                'price' => $item['price'],
                'remark' => null,
            ];
        }

        // ✅ Insert all at once
        DB::table('item_sizes')->insert($items);
    }
}