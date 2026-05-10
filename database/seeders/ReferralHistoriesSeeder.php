<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\ReferralHistory;

class ReferralHistoriesSeeder extends Seeder
{
    public function run(): void
    {
        $members = Member::whereNotNull('referred_by_id')->get();

        foreach ($members as $member) {
            ReferralHistory::firstOrCreate(
                [
                    'referrer_id' => $member->referred_by_id,
                    'referred_member_id' => $member->id,
                ],
                [
                    'referred_at' => $member->created_at ?? now(),
                ]
            );
        }
    }
}
