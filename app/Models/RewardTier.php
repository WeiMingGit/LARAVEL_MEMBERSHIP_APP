<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RewardTier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'min_referrals',
        'max_referrals',
        'reward_amount',
        'description',
        'is_active',
    ];

    protected $casts = [
        'reward_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
