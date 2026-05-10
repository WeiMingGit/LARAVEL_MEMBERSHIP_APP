<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Promotion;

class PromotionsSeeder extends Seeder
{
    public function run(): void
    {
        Promotion::create([
            'name' => 'Referral Rewards 2026',
            'description' => 'Earn rewards based on referral milestones',
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'is_active' => true,
        ]);
    }
}
