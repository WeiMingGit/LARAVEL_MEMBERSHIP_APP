<?php

namespace App\Http\Controllers;

use App\Models\RewardAchiever;
use App\Models\Member;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RewardController extends Controller
{
    public function index(Request $request)
    {
        $query = RewardAchiever::with(['member', 'promotion']);

        if ($request->has('start_date') && $request->start_date) {
            $query->where('earned_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('earned_at', '<=', $request->end_date);
        }

        if ($request->has('member_id') && $request->member_id) {
            $query->where('member_id', $request->member_id);
        }

        if ($request->has('promotion_id') && $request->promotion_id) {
            $query->where('promotion_id', $request->promotion_id);
        }

        $rewards = $query->paginate(10);

        $members = Member::select('id', 'first_name', 'last_name')->get();
        $promotions = Promotion::select('id', 'name')->get();

        return view('rewards.index', compact('rewards', 'members', 'promotions'));
    }

    public function export(Request $request)
    {
        $query = RewardAchiever::with(['member', 'promotion']);

        if ($request->has('start_date') && $request->start_date) {
            $query->where('earned_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('earned_at', '<=', $request->end_date);
        }

        if ($request->has('member_id') && $request->member_id) {
            $query->where('member_id', $request->member_id);
        }

        if ($request->has('promotion_id') && $request->promotion_id) {
            $query->where('promotion_id', $request->promotion_id);
        }

        $rewards = $query->get();

        $response = new StreamedResponse(function () use ($rewards) {
            $handle = fopen('php://output', 'w');

            // CSV headers
            fputcsv($handle, ['Member Name', 'Email', 'Promotion', 'Tier', 'Referral Count', 'Amount', 'Earned At']);

            foreach ($rewards as $reward) {
                fputcsv($handle, [
                    $reward->member->first_name . ' ' . $reward->member->last_name,
                    $reward->member->email,
                    $reward->promotion->name,
                    $reward->tier,
                    $reward->referral_count,
                    $reward->amount,
                    $reward->earned_at->format('Y-m-d'),
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="rewards_report.csv"');

        return $response;
    }

    /**
     * Get reward statistics
     */
    public function statistics(Request $request)
    {
        // Total rewards distributed
        $totalRewards = RewardAchiever::sum('amount');
        
        // Total number of reward achievements
        $totalAchievements = RewardAchiever::count();
        
        // Rewards by tier
        $tierStats = RewardAchiever::groupBy('tier')
            ->selectRaw('tier, COUNT(*) as count, SUM(amount) as total')
            ->get();
        
        // Top earning members
        $topMembers = RewardAchiever::with('member')
            ->groupBy('member_id')
            ->selectRaw('member_id, COUNT(*) as achievement_count, SUM(amount) as total_earned')
            ->orderByDesc('total_earned')
            ->limit(10)
            ->get();
        
        // Rewards by promotion
        $promotionStats = RewardAchiever::with('promotion')
            ->groupBy('promotion_id')
            ->selectRaw('promotion_id, COUNT(*) as count, SUM(amount) as total')
            ->get();

        return view('rewards.statistics', compact('totalRewards', 'totalAchievements', 'tierStats', 'topMembers', 'promotionStats'));
    }
}
