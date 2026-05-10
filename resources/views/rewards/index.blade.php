@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>🏆 Reward Report</h1>
                <p class="text-muted mb-0">View and track member rewards</p>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
            <h5 class="mb-0" style="color: #1e7e34;">🔍 Filter Rewards</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="mb-0">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3 mb-md-0">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3 mb-md-0">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3 mb-md-0">
                            <label class="form-label">Member</label>
                            <select name="member_id" class="form-control">
                                <option value="">-- All Members --</option>
                                @foreach($members as $member)
                                <option value="{{ $member->id }}" {{ request('member_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->first_name }} {{ $member->last_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3 mb-md-0">
                            <label class="form-label">Promotion</label>
                            <select name="promotion_id" class="form-control">
                                <option value="">-- All Promotions --</option>
                                @foreach($promotions as $promotion)
                                <option value="{{ $promotion->id }}" {{ request('promotion_id') == $promotion->id ? 'selected' : '' }}>
                                    {{ $promotion->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">
                        🔍 Apply Filter
                    </button>
                    <a href="{{ route('rewards.export', request()->query()) }}" class="btn btn-success">
                        📥 Export to CSV
                    </a>
                    <a href="{{ route('rewards.index') }}" class="btn btn-outline-secondary">
                        🔄 Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Summary -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Rewards</h6>
                    <h2 style="color: #1e7e34;">{{ $rewards->total() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Amount</h6>
                    <h2 style="color: #1e7e34;">
                        ${{ number_format($rewards->sum('amount'), 2) }}
                    </h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Referrals</h6>
                    <h2 style="color: #1e7e34;">{{ $rewards->sum('referral_count') }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Rewards Table -->
    <div class="card">
        <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
            <h5 class="mb-0" style="color: #1e7e34;">📊 Reward Details</h5>
        </div>
        <div class="card-body p-0">
            @if($rewards->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background-color: #f0fdf4;">
                        <tr>
                            <th style="color: #1e7e34; font-weight: 600;">Member</th>
                            <th style="color: #1e7e34; font-weight: 600;">Promotion</th>
                            <th style="color: #1e7e34; font-weight: 600;">Tier</th>
                            <th style="color: #1e7e34; font-weight: 600;">Referral Count</th>
                            <th style="color: #1e7e34; font-weight: 600;">Amount</th>
                            <th style="color: #1e7e34; font-weight: 600;">Earned At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rewards as $reward)
                        <tr>
                            <td>
                                <strong>{{ $reward->member->first_name }} {{ $reward->member->last_name }}</strong>
                            </td>
                            <td>{{ $reward->promotion->name }}</td>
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
            @else
            <div class="alert alert-light border-1 border-success m-4" role="alert">
                📭 No rewards found matching your filters
            </div>
            @endif
        </div>
    </div>

    <!-- Pagination -->
    @if($rewards->hasPages())
    <div class="mt-4">
        {{ $rewards->links() }}
    </div>
    @endif
</div>

<style>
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