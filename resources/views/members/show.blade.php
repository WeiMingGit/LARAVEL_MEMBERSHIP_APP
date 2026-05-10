@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>👤 {{ $member->first_name }} {{ $member->last_name }}</h1>
                <p class="text-muted mb-0">Member Details & Information</p>
            </div>
            <div>
                <a href="{{ route('members.index') }}" class="btn btn-outline-primary">
                    ← Back to List
                </a>
                <a href="{{ route('members.edit', $member) }}" class="btn btn-warning">
                    ✎ Edit Member
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Personal Details Section -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
                    <h5 class="mb-0" style="color: #1e7e34;">📋 Personal Details</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <p class="form-control-plaintext"><strong>{{ $member->first_name }} {{ $member->last_name }}</strong></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <p class="form-control-plaintext">
                            <a href="mailto:{{ $member->email }}">{{ $member->email }}</a>
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <p class="form-control-plaintext">{{ $member->phone ?: '—' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date of Birth</label>
                        <p class="form-control-plaintext">
                            {{ $member->date_of_birth ? $member->date_of_birth->format('Y-m-d') : '—' }}
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Referral Code</label>
                        <p class="form-control-plaintext">
                            <code style="background-color: #f0fdf4; padding: 5px 10px; border-radius: 5px; color: #1e7e34; font-weight: 600;">
                                {{ $member->referral_code }}
                            </code>
                        </p>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Referred By</label>
                        <p class="form-control-plaintext">
                            @if($member->referrer)
                                <span class="badge" style="background-color: #1e7e34; padding: 8px 12px; font-size: 14px;">
                                    {{ $member->referrer->first_name }} {{ $member->referrer->last_name }}
                                </span>
                            @else
                                <span class="text-muted">None (Original Member)</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Image & Documents -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
                    <h5 class="mb-0" style="color: #1e7e34;">🖼️ Profile & Documents</h5>
                </div>
                <div class="card-body">
                    @if($member->profile_image_path)
                    <div class="mb-4 text-center">
                        <label class="form-label d-block">Profile Image</label>
                        <img src="{{ asset('storage/' . $member->profile_image_path) }}" 
                             alt="Profile" class="img-thumbnail rounded" style="max-width: 150px; max-height: 150px;">
                    </div>
                    @else
                    <div class="mb-4 text-center">
                        <label class="form-label d-block">Profile Image</label>
                        <div class="alert alert-light border-1 border-success" role="alert">
                            No profile image uploaded
                        </div>
                    </div>
                    @endif

                    <div>
                        <label class="form-label d-block">Documents</label>
                        @if($member->documents->count() > 0)
                            <div class="list-group">
                                @foreach($member->documents as $doc)
                                <a href="{{ asset('storage/' . $doc->file_path) }}" 
                                   target="_blank" 
                                   class="list-group-item list-group-item-action">
                                    📄 {{ $doc->name }}
                                    <br>
                                    <small class="text-muted">{{ \Illuminate\Support\Str::kebab($doc->mime_type) }}</small>
                                </a>
                                @endforeach
                            </div>
                        @else
                        <div class="alert alert-light border-1 border-success" role="alert">
                            No documents uploaded
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Addresses Section -->
    <div class="card mb-4">
        <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
            <h5 class="mb-0" style="color: #1e7e34;">📍 Addresses</h5>
        </div>
        <div class="card-body">
            @if($member->addresses->count() > 0)
                <div class="row">
                    @foreach($member->addresses as $address)
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3" style="border-left: 4px solid #1e7e34;">
                            <h6 style="color: #1e7e34; font-weight: 600;">{{ $address->addressType->name }}</h6>
                            <p class="mb-0">
                                <strong>{{ $address->street_address }}</strong><br>
                                {{ $address->city }}@if($address->state), {{ $address->state }}@endif {{ $address->postal_code }}<br>
                                <em>{{ $address->country }}</em>
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
            <div class="alert alert-light border-1 border-success" role="alert">
                No addresses on file
            </div>
            @endif
        </div>
    </div>

    <!-- Referral Tree Section -->
    <div class="card mb-4">
        <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
            <h5 class="mb-0" style="color: #1e7e34;">🌳 Referral Hierarchy (From {{ $member->first_name }}'s View)</h5>
        </div>
        <div class="card-body">
            @if($referralTree && count($referralTree) > 0)
                <div class="referral-tree" style="font-size: 15px;">
                    @include('members.referral_tree', ['tree' => $referralTree])
                </div>
            @else
            <div class="alert alert-light border-1 border-success" role="alert">
                No referrals yet
            </div>
            @endif
        </div>
    </div>

    <!-- Member Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Referrals</h6>
                    <h2 style="color: #1e7e34;">{{ $member->referrals->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Addresses</h6>
                    <h2 style="color: #1e7e34;">{{ $member->addresses->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Documents</h6>
                    <h2 style="color: #1e7e34;">{{ $member->documents->count() }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Button -->
    <div class="mb-4">
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-item-type="member" data-item-id="{{ $member->id }}" data-member-id="{{ $member->id }}" data-member-name="{{ $member->first_name }} {{ $member->last_name }}">
            🗑️ Delete Member
        </button>
    </div>
</div>

<style>
    .form-control-plaintext {
        padding: 0.375rem 0;
        font-size: 1rem;
        line-height: 1.5;
    }

    .referral-tree ul {
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
    }

    .referral-tree li {
        padding: 8px 0;
        padding-left: 20px;
        position: relative;
        margin-bottom: 5px;
    }

    .referral-tree li:before {
        content: "→";
        position: absolute;
        left: 0;
        color: #1e7e34;
        font-weight: bold;
    }

    .referral-tree ul ul {
        margin-left: 20px;
        margin-top: 8px;
        padding-top: 8px;
        border-left: 2px solid #f0fdf4;
        padding-left: 15px;
    }
</style>
@endsection