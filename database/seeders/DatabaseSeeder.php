<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            UserSeeder::class,
            PermissionSeeder::class,
            EmailSettingSeeder::class,
            CityandStateSeeder::class,
            CompanySettingSeeder::class,
            CustomersTableSeeder::class,
            // StocksTableSeeder::class,
            ItemNameSeeder::class,
            ItemSizeSeeder::class,
            ItemGroupSeeder::class,
            GstSettingSeeder::class,
            WareHouseSeeder::class,
            LengthMasterSeeder::class,
            // SaudaSeeder::class,
            // SaudaGroupsTableSeeder::class,
            // SaudaItemsTableSeeder::class,
        ]);
    }
}
