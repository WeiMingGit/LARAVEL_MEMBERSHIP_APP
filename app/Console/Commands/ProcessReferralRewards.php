<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Member;
use App\Models\Promotion;
use App\Models\RewardAchiever;
use Carbon\Carbon;

class ProcessReferralRewards extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rewards:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process referral rewards for active promotions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting referral reward processing...');

        $promotions = Promotion::where('is_active', true)
            ->where('start_date', '<=', Carbon::today())
            ->where('end_date', '>=', Carbon::today())
            ->get();

        $this->info("Found {$promotions->count()} active promotions");

        if ($promotions->isEmpty()) {
            $this->warn('No active promotions found for today.');
            $this->info('Checking for any active promotions regardless of date...');

            $anyActive = Promotion::where('is_active', true)->get();
            if ($anyActive->isEmpty()) {
                $this->error('No active promotions found at all. Please create an active promotion first.');
                return;
            }

            $this->info("Found {$anyActive->count()} active promotions total:");
            foreach ($anyActive as $promo) {
                $this->info("  - {$promo->name}: {$promo->start_date} to {$promo->end_date}");
            }
            $this->info('Using the first active promotion for processing...');
            $promotions = collect([$anyActive->first()]);
        }

        foreach ($promotions as $promotion) {
            $this->processPromotionRewards($promotion);
        }

        $this->info('Referral reward processing completed!');
    }

    /**
     * Process rewards for a specific promotion
     */
    private function processPromotionRewards($promotion)
    {
        $this->info("Processing promotion: {$promotion->name}");

        // Define reward tiers
        $tiers = [
            1 => ['min' => 10, 'max' => 49, 'amount' => 100, 'description' => 'Tier 1: 10 referrals'],
            2 => ['min' => 50, 'max' => 99, 'amount' => 500, 'description' => 'Tier 2: 50 referrals'],
            3 => ['min' => 100, 'max' => null, 'amount' => 1000, 'description' => 'Tier 3: 100 referrals'],
        ];

        // Get all members with referral relationships and history
        $members = Member::with(['referrals', 'referralHistories'])->get();

        $this->info("Checking {$members->count()} members for referrals...");

        foreach ($members as $member) {
            $referralCount = $member->referralHistories->count() ?: $member->referrals->count();

            $this->info("Member {$member->first_name} {$member->last_name} has {$referralCount} referrals");

            if ($referralCount === 0) {
                continue;
            }

            // Find the highest tier the member qualifies for
            $qualifiedTier = null;
            foreach ($tiers as $tierNumber => $tierData) {
                $min = $tierData['min'];
                $max = $tierData['max'];

                // Check if member qualifies for this tier
                $qualifies = $referralCount >= $min && ($max === null || $referralCount <= $max);

                if ($qualifies) {
                    $qualifiedTier = $tierNumber;
                }
            }

            if ($qualifiedTier) {
                $this->createRewardIfMissing(
                    $member,
                    $promotion,
                    $qualifiedTier,
                    $tiers[$qualifiedTier]['amount'],
                    $referralCount,
                    now()
                );
            }

            // Handle Tier 4+: Every 10 referrals beyond 100 = $150 each
            if ($referralCount >= 100) {
                $tier4Count = intdiv($referralCount - 100, 10);

                for ($i = 1; $i <= $tier4Count; $i++) {
                    $tier4Number = 3 + $i; // Tier 4, 5, 6, etc.
                    $referralsForThisTier = 100 + ($i * 10);

                    $this->createRewardIfMissing(
                        $member,
                        $promotion,
                        $tier4Number,
                        150,
                        $referralsForThisTier,
                        now()
                    );
                }
            }
        }
    }

    /**
     * Insert a reward into reward_achievers if it does not already exist.
     */
    private function createRewardIfMissing($member, $promotion, $tier, $amount, $referralCount, $earnedAt)
    {
        $existing = RewardAchiever::where('member_id', $member->id)
            ->where('promotion_id', $promotion->id)
            ->where('tier', $tier)
            ->first();

        if ($existing) {
            $this->info("  - Reward already exists: Member {$member->id}, Tier {$tier}");
            return;
        }

        RewardAchiever::create([
            'member_id' => $member->id,
            'promotion_id' => $promotion->id,
            'tier' => $tier,
            'amount' => $amount,
            'referral_count' => $referralCount,
            'earned_at' => $earnedAt,
        ]);

        $this->info("  ✓ Reward created: Member {$member->id}, Tier {$tier}, Amount \${$amount}");
    }
}

