<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AddressTypesSeeder::class,
            RewardTiersSeeder::class,
            PromotionsSeeder::class,
            MembersSeeder::class,
            ReferralHistoriesSeeder::class,
        ]);
    }
}
