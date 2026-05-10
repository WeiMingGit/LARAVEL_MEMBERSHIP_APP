@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>🎯 Promotions</h1>
                <p class="text-muted mb-0">Manage referral reward promotions ({{ $promotions->total() }} total)</p>
            </div>
            <div>
                <a href="{{ route('promotions.create') }}" class="btn btn-primary">
                    ➕ New Promotion
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Search Section -->
    <div class="card mb-4">
        <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
            <h5 class="mb-0" style="color: #1e7e34;">🔍 Search Promotions</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="mb-0">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by name or description..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">Search</button>
                    @if(request('search'))
                    <a href="{{ route('promotions.index') }}" class="btn btn-outline-secondary">Clear</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Promotions Table -->
    <div class="card">
        <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
            <h5 class="mb-0" style="color: #1e7e34;">📋 All Promotions</h5>
        </div>
        <div class="card-body p-0">
            @if($promotions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background-color: #f0fdf4;">
                        <tr>
                            <th style="color: #1e7e34; font-weight: 600;">Name</th>
                            <th style="color: #1e7e34; font-weight: 600;">Description</th>
                            <th style="color: #1e7e34; font-weight: 600;">Start Date</th>
                            <th style="color: #1e7e34; font-weight: 600;">End Date</th>
                            <th style="color: #1e7e34; font-weight: 600;">Status</th>
                            <th style="color: #1e7e34; font-weight: 600; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($promotions as $promotion)
                        <tr>
                            <td>
                                <strong>{{ $promotion->name }}</strong>
                            </td>
                            <td>
                                {{ Str::limit($promotion->description, 50) }}
                            </td>
                            <td>{{ $promotion->start_date->format('M d, Y') }}</td>
                            <td>{{ $promotion->end_date->format('M d, Y') }}</td>
                            <td>
                                @if($promotion->is_active)
                                <span class="badge" style="background-color: #1e7e34; padding: 6px 10px;">Active</span>
                                @else
                                <span class="badge bg-secondary" style="padding: 6px 10px;">Inactive</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <a href="{{ route('promotions.show', $promotion) }}" class="btn btn-sm btn-outline-primary" title="View">👁</a>
                                <a href="{{ route('promotions.edit', $promotion) }}" class="btn btn-sm btn-outline-warning" title="Edit">✎</a>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-item-type="promotion" data-item-id="{{ $promotion->id }}" data-item-name="{{ $promotion->name }}" title="Delete">🗑</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($promotions->hasPages())
            <div class="mt-4 ms-3 mb-3">
                {{ $promotions->links() }}
            </div>
            @endif
            @else
            <div class="alert alert-light border-1 border-success m-4" role="alert">
                📭 No promotions found
            </div>
            @endif
        </div>
    </div>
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
