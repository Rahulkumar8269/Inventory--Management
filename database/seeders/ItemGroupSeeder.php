<?php

namespace Database\Seeders;

use App\Models\ItemGroup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $groups = [];

        $roundGroups = [
            [
                'name' => 'Round-1',
                'ids' => '1,2,3,4,5',
                'rate' => 6000,
            ],
            [
                'name' => 'Round-2',
                'ids' => '6,7,8,9,10,11,12,13,14,15',
                'rate' => 5500,
            ],
            [
                'name' => 'Round-3',
                'ids' => '16,17,18,19',
                'rate' => 6500,
            ],
        ];

        foreach ($roundGroups as $group) {
            $groups[] = [
                'name' => $group['name'],
                'item_name_id' => 1,
                'item_master_id' => json_encode(array_map('trim', explode(',', $group['ids']))), // 👈 convert to JSON
                'price' => 39311,
                'rate' => $group['rate'],
                'remark' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Square Items  
        $squareGroups = [
            ['name' => 'Square-1', 'ids' => '94,95,96', 'rate' => 6000],
            ['name' => 'Square-2', 'ids' => '97,98,99,100', 'rate' => 5500],
            ['name' => 'Square-3', 'ids' => '101,102', 'rate' => 6500],
        ];

        foreach ($squareGroups as $group) {
            $groups[] = [
                'name' => $group['name'],
                'item_name_id' => 2, // Square
                'item_master_id' => json_encode(array_map('trim', explode(',', $group['ids']))),
                'price' => 39311,
                'rate' => $group['rate'],
                'remark' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Flat Items (Basic Price: 39311)
        $flatGroups = [
            ['name' => 'Flat-1', 'ids' => [20, 21, 22], 'rate' => 6000], //	50x6, 35x12, 38x12
            ['name' => 'Flat-2', 'ids' => [23, 24, 25, 26, 27], 'rate' => 5500], // 	40x10, 12, 16, 20, 25
            ['name' => 'Flat-3', 'ids' => [28, 29, 30, 31, 32, 33], 'rate' => 5500], // 50x8, 10, 12, 16, 20, 25
            ['name' => 'Flat-4', 'ids' => [34, 35, 36, 37, 38, 39, 40], 'rate' => 5500], // 	65x6, 8, 10, 12, 16, 20, 25
            ['name' => 'Flat-5', 'ids' => [41, 42, 43, 44, 45, 46, 47], 'rate' => 5500], // 	75x6, 8, 10, 12, 16, 20, 25
            ['name' => 'Flat-6', 'ids' => [48, 49, 50, 51, 52, 53, 54], 'rate' => 6500], //100x6, 8, 10, 12, 16, 20, 25


            ['name' => 'Flat-7', 'ids' => [55, 56, 57, 58], 'rate' => 6500],                    // 65x32,40,50 and 60x8
            ['name' => 'Flat-8', 'ids' => [59, 60, 61, 62], 'rate' => 6500],                    // 75x32,40,50, 80x6
            ['name' => 'Flat-9', 'ids' => [63, 64, 65], 'rate' => 6500],                        // 100x32,40,50
            ['name' => 'Flat-10', 'ids' => [66, 67, 68, 69, 70], 'rate' => 6500],                // 125x6,8,10,12,16
            ['name' => 'Flat-11', 'ids' => [71], 'rate' => 6500],                               // 120x16
            ['name' => 'Flat-12', 'ids' => [72, 73, 74, 75, 76], 'rate' => 6500],               // 150x6, 8,10,12,16

            ['name' => 'Flat-13', 'ids' => [77, 78, 79, 80, 81], 'rate' => 7500], // 200x 6,8,10,12,16
            ['name' => 'Flat-14', 'ids' => [82, 83], 'rate' => 7500], // 180x12, 180x16
            ['name' => 'Flat-15', 'ids' => [84, 85, 86], 'rate' => 7500], // 175x8,10,16
            ['name' => 'Flat-16', 'ids' => [87, 88], 'rate' => 7500], // 160x6, 16
            ['name' => 'Flat-17', 'ids' => [89, 90, 91, 92, 93], 'rate' => 9000], // 250x6,8,10,12,16
        ];

        foreach ($flatGroups as $group) {
            $groups[] = [
                'name' => $group['name'],
                'item_name_id' => 3, // Flat
                'item_master_id' => json_encode($group['ids']),
                'price' => 39311,
                'rate' => $group['rate'],
                'remark' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // channel
        $channelGroups = [
            ['name' => 'Channel 100x50 (8.5 kg)', 'id' => 103, 'rate' => 6100],
            ['name' => 'Channel 100x50 (8 kg)', 'id' => 104, 'rate' => 7000],
            ['name' => 'Channel 100x50 (9.5 kg)', 'id' => 105, 'rate' => 6600],
            ['name' => 'Channel 75x40 (5.8 kg)', 'id' => 106, 'rate' => 6400],
            ['name' => 'Channel 75x40 (7 kg)', 'id' => 107, 'rate' => 6900],
            ['name' => 'Channel 95x45 (6 kg)', 'id' => 108, 'rate' => 7200],
            ['name' => 'Channel 70x35 (4 kg)', 'id' => 109, 'rate' => 7200],
            ['name' => 'Channel 75x40 (5 kg)', 'id' => 110, 'rate' => 7200],
        ];


        foreach ($channelGroups as $group) {
            $groups[] = [
                'name' => $group['name'],
                'item_name_id' => 4, // Channel
                'item_master_id' => json_encode([$group['id']]), // Single size ID
                'price' => 38511,
                'rate' => $group['rate'],
                'remark' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // channels
        $channelsGroups = [
            ['name' => 'Channels 125x65 (13 kg)', 'id' => 111, 'rate' => 0],
            ['name' => 'Channels 150x75 (16 kg)', 'id' => 112, 'rate' => 0],
            ['name' => 'Channels 125x65 (10 kg)', 'id' => 113, 'rate' => 1800],
            ['name' => 'Channels 200x75 (22 kg)', 'id' => 114, 'rate' => 1100],
            ['name' => 'Channels 200x75 (18 kg)', 'id' => 115, 'rate' => 2800],
            ['name' => 'Channels 200x75 (19 kg)', 'id' => 116, 'rate' => 2800],
        ];



        foreach ($channelsGroups as $group) {
            $groups[] = [
                'name' => $group['name'],
                'item_name_id' => 5, // Channels
                'item_master_id' => json_encode([$group['id']]), // Single size ID
                'price' => 45311,
                'rate' => $group['rate'],
                'remark' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Beam
        $beamGroups = [
            ['name' => 'Beam 125x70 (13 kg)', 'id' => 117, 'rate' => 0],
            ['name' => 'Beam 120x70 (8.5 kg)', 'id' => 118, 'rate' => 1100],
            ['name' => 'Beam 150x75 (15 kg)', 'id' => 119, 'rate' => 0],
            ['name' => 'Beam 100x50 (8 kg)', 'id' => 120, 'rate' => 300],
            ['name' => 'Beam 100x60 (7 kg)', 'id' => 121, 'rate' => 800],
            ['name' => 'Beam 200x100 (26 kg)', 'id' => 122, 'rate' => 500],
        ];



        foreach ($beamGroups as $group) {
            $groups[] = [
                'name' => $group['name'],
                'item_name_id' => 6, // Channel
                'item_master_id' => json_encode([$group['id']]), // Single size ID
                'price' => 45311,
                'rate' => $group['rate'],
                'remark' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }


        // Insert as raw JSON-safe array
        ItemGroup::insert($groups);
    }
}
