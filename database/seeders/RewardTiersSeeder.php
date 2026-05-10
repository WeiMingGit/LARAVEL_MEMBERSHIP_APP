<?php

namespace Database\Seeders;

use App\Models\RewardTier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RewardTiersSeeder extends Seeder
{
    public function run(): void
    {
        $tiers = [
            [
                'name' => 'Tier 1 - 10 Referrals',
                'min_referrals' => 10,
                'max_referrals' => 49,
                'reward_amount' => 100.00,
                'description' => 'Earn $100 USD when you reach 10 referrals',
                'is_active' => true,
            ],
            [
                'name' => 'Tier 2 - 50 Referrals',
                'min_referrals' => 50,
                'max_referrals' => 99,
                'reward_amount' => 500.00,
                'description' => 'Earn $500 USD when you reach 50 referrals',
                'is_active' => true,
            ],
            [
                'name' => 'Tier 3 - 100 Referrals',
                'min_referrals' => 100,
                'max_referrals' => null,
                'reward_amount' => 1000.00,
                'description' => 'Earn $1000 USD when you reach 100 referrals',
                'is_active' => true,
            ],
            [
                'name' => 'Tier 4 - Every 10 Beyond 100',
                'min_referrals' => 100,
                'max_referrals' => null,
                'reward_amount' => 150.00,
                'description' => 'Earn $150 USD for every 10 referrals beyond 100',
                'is_active' => true,
            ],
        ];

        foreach ($tiers as $tier) {
            RewardTier::create($tier);
        }

        $this->command->info('Reward tiers seeded successfully!');
    }
}
