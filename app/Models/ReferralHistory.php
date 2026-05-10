<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferralHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'referrer_id',
        'referred_member_id',
        'referred_at',
    ];

    protected $casts = [
        'referred_at' => 'datetime',
    ];

    public function referrer()
    {
        return $this->belongsTo(Member::class, 'referrer_id');
    }

    public function referredMember()
    {
        return $this->belongsTo(Member::class, 'referred_member_id');
    }
}
