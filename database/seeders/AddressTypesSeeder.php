<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AddressType;

class AddressTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AddressType::firstOrCreate([
            'name' => 'Residential Address',
        ], [
            'name' => 'Residential Address',
            'status' => 1,
        ]);

        AddressType::firstOrCreate([
            'name' => 'Correspondence Address',
        ], [
            'name' => 'Correspondence Address',
            'status' => 1,
        ]);
    }
}
