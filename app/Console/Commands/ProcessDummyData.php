<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Member;
use App\Models\ReferralHistory;
use Illuminate\Support\Str;

class ProcessDummyData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dummy_data:process {count=10} {referral_code=jWJUm27ZYs}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create dummy members using a referral code';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = max(1, (int) $this->argument('count'));
        $referralCode = $this->argument('referral_code');
        
        // Find the referrer member
        $referrer = Member::where('referral_code', $referralCode)->first();
        
        if (!$referrer) {
            $this->error("❌ Referral code '{$referralCode}' not found!");
            return 1;
        }

        $this->info("Creating {$count} dummy members with referral code: {$referralCode}");
        $this->info("Referrer: {$referrer->first_name} {$referrer->last_name}");
        $this->newLine();

        for ($i = 1; $i <= $count; $i++) {
            $suffix = Str::lower(Str::random(6));
            $firstName = 'Dummy';
            $lastName = 'User' . $i;
            $email = "dummy_{$i}_{$suffix}@example.com";
            $username = "dummy_user_{$i}_{$suffix}";
            $phone = '555-' . str_pad($i, 4, '0', STR_PAD_LEFT);
            $referralCodeValue = strtoupper(Str::random(10));

            $member = Member::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'phone' => $phone,
                'username' => $username,
                'password' => '123456',
                'role' => 'user',
                'referral_code' => $referralCodeValue,
                'referred_by_id' => $referrer->id,
                'date_of_birth' => '1990-01-01',
            ]);

            ReferralHistory::create([
                'referrer_id' => $referrer->id,
                'referred_member_id' => $member->id,
                'referred_at' => now(),
            ]);

            $this->info("✓ Created: {$firstName} {$lastName} ({$username})");
        }

        $this->newLine();
        $this->info("✅ Successfully created {$count} dummy members!");
        $this->info('Referrer now has ' . $referrer->refresh()->referralHistories()->count() . ' referrals');

        return 0;
    }
}
