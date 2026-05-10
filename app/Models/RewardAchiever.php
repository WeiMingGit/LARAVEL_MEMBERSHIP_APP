<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RewardAchiever extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'promotion_id',
        'tier',
        'amount',
        'referral_count',
        'earned_at',
    ];

    protected $casts = [
        'earned_at' => 'date',
        'amount' => 'decimal:2',
    ];

    // Relationships
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }
}
