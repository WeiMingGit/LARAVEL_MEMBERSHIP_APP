<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ReferralHistory;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'referral_code',
        'referred_by_id',
        'profile_image_path',
        'username',
        'password',
        'role',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    protected $hidden = [
        'password',
    ];

    // Relationships
    public function referrer()
    {
        return $this->belongsTo(Member::class, 'referred_by_id');
    }

    public function referrals()
    {
        return $this->hasMany(Member::class, 'referred_by_id');
    }

    public function referralHistories()
    {
        return $this->hasMany(ReferralHistory::class, 'referrer_id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function rewardAchievers()
    {
        return $this->hasMany(RewardAchiever::class);
    }

    // Query Scopes
    public function scopeSearch($query, $search)
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('referral_code', 'like', "%{$search}%")
              ->orWhereHas('referrer', function ($q) use ($search) {
                  $q->where('referral_code', $search);
              });
        });
    }
}
