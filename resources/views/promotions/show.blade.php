@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>🎯 {{ $promotion->name }}</h1>
                <p class="text-muted mb-0">Promotion Details</p>
            </div>
            <div>
                <a href="{{ route('promotions.index') }}" class="btn btn-outline-primary">
                    ← Back to Promotions
                </a>
                <a href="{{ route('promotions.edit', $promotion) }}" class="btn btn-warning">
                    ✎ Edit Promotion
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Promotion Information -->
    <div class="card mb-4">
        <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
            <h5 class="mb-0" style="color: #1e7e34;">📋 Promotion Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <p class="form-control-plaintext"><strong>{{ $promotion->name }}</strong></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <p class="form-control-plaintext">
                            @if($promotion->is_active)
                            <span class="badge" style="background-color: #1e7e34; padding: 8px 12px; font-size: 14px;">Active</span>
                            @else
                            <span class="badge bg-secondary" style="padding: 8px 12px; font-size: 14px;">Inactive</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <p class="form-control-plaintext">{{ $promotion->description ?: '—' }}</p>
            </div>
        </div>
    </div>

    <!-- Date Information -->
    <div class="card mb-4">
        <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
            <h5 class="mb-0" style="color: #1e7e34;">📅 Promotion Period</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Start Date</label>
                        <p class="form-control-plaintext"><strong>{{ $promotion->start_date->format('F d, Y') }}</strong></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">End Date</label>
                        <p class="form-control-plaintext"><strong>{{ $promotion->end_date->format('F d, Y') }}</strong></p>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Duration</label>
                <p class="form-control-plaintext">
                    {{ $promotion->start_date->diffForHumans($promotion->end_date, ['short' => true]) }} 
                    ({{ $promotion->start_date->diffInDays($promotion->end_date) }} days)
                </p>
            </div>
        </div>
    </div>

    <!-- Reward Achievers -->
    <div class="card mb-4">
        <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
            <h5 class="mb-0" style="color: #1e7e34;">🏆 Rewards Earned ({{ $promotion->rewardAchievers->count() }})</h5>
        </div>
        <div class="card-body p-0">
            @if($promotion->rewardAchievers->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background-color: #f0fdf4;">
                        <tr>
                            <th style="color: #1e7e34; font-weight: 600;">Member</th>
                            <th style="color: #1e7e34; font-weight: 600;">Tier</th>
                            <th style="color: #1e7e34; font-weight: 600;">Referrals</th>
                            <th style="color: #1e7e34; font-weight: 600;">Amount</th>
                            <th style="color: #1e7e34; font-weight: 600;">Earned Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($promotion->rewardAchievers as $reward)
                        <tr>
                            <td>
                                <a href="{{ route('members.show', $reward->member) }}" class="text-decoration-none">
                                    <strong>{{ $reward->member->first_name }} {{ $reward->member->last_name }}</strong>
                                </a>
                            </td>
                            <td>
                                <span class="badge" style="background-color: #1e7e34; padding: 6px 10px;">
                                    {{ $reward->tier }}
                                </span>
                            </td>
                            <td>{{ $reward->referral_count }}</td>
                            <td>
                                <strong style="color: #1e7e34; font-size: 16px;">
                                    ${{ number_format($reward->amount, 2) }}
                                </strong>
                            </td>
                            <td>{{ $reward->earned_at->format('M d, Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3" style="border-top: 1px solid #e0e0e0;">
                <strong>Total Rewards:</strong> 
                <span style="color: #1e7e34; font-size: 18px; font-weight: bold;">
                    ${{ number_format($promotion->rewardAchievers->sum('amount'), 2) }}
                </span>
            </div>
            @else
            <div class="alert alert-light border-1 border-success m-4" role="alert">
                📭 No rewards have been earned for this promotion yet
            </div>
            @endif
        </div>
    </div>

    <!-- Promotion Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Rewards</h6>
                    <h2 style="color: #1e7e34;">{{ $promotion->rewardAchievers->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Amount</h6>
                    <h2 style="color: #1e7e34;">${{ number_format($promotion->rewardAchievers->sum('amount'), 0) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Referrals</h6>
                    <h2 style="color: #1e7e34;">{{ $promotion->rewardAchievers->sum('referral_count') }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Unique Members</h6>
                    <h2 style="color: #1e7e34;">{{ $promotion->rewardAchievers->unique('member_id')->count() }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Button -->
    <div class="mb-4">
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-item-type="promotion" data-item-id="{{ $promotion->id }}" data-item-name="{{ $promotion->name }}">
            🗑️ Delete Promotion
        </button>
    </div>
</div>

<style>
    .form-control-plaintext {
        padding: 0.375rem 0;
        font-size: 1rem;
        line-height: 1.5;
    }

    .table-hover tbody tr:hover {
        background-color: #f0fdf4 !important;
    }

    .table th {
        border-top: none;
        border-bottom: 2px solid #1e7e34 !important;
    }

    .table td {
        vertical-align: middle;
        padding: 15px;
    }
</style>
@endsection
