@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>👥 Members</h1>
                <p class="text-muted mb-0">Manage all member accounts</p>
            </div>
            <div>
                <a href="{{ route('members.create') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-plus-circle"></i> Add New Member
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label">Search Members</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by name, email, or referral code..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary w-100" type="submit">🔍 Search</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Members Table -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Referral Code</th>
                        <th>Referrer</th>
                        <th style="width: 200px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                    <tr>
                        <td>
                            <strong>{{ $member->first_name }} {{ $member->last_name }}</strong>
                        </td>
                        <td>{{ $member->email }}</td>
                        <td>{{ $member->phone ?: '—' }}</td>
                        <td>
                            <code class="bg-light p-2 rounded">{{ $member->referral_code }}</code>
                        </td>
                        <td>
                            @if($member->referrer)
                                <span class="badge" style="background-color: #1e7e34;">
                                    {{ $member->referrer->first_name }} {{ $member->referrer->last_name }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('members.show', $member) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                👁 View
                            </a>
                            <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                ✎ Edit
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-item-type="member" data-item-id="{{ $member->id }}" data-member-id="{{ $member->id }}" data-member-name="{{ $member->first_name }} {{ $member->last_name }}" title="Delete">
                                🗑 Delete
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <p class="text-muted mb-0">No members found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($members->hasPages())
        <div class="card-footer bg-white">
            <div class="d-flex justify-content-center">
                {{ $members->links('pagination::bootstrap-4') }}
            </div>
        </div>
        @endif
    </div>

    <!-- Summary -->
    <div class="row mt-4 mb-4">
        <div class="col-md-12">
            <p class="text-muted text-center">
                Showing {{ $members->count() }} members
                @if($members->total() > $members->count())
                    of {{ $members->total() }}
                @endif
            </p>
        </div>
    </div>
</div>

<style>
    .table-responsive {
        border-radius: 0.375rem;
    }
    
    code {
        color: #1e7e34;
        font-weight: 500;
    }
</style>
@endsection