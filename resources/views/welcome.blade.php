@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-home me-2"></i>Welcome to Membership System
                    </h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h5 class="text-success">Hello, {{ $member->first_name }} {{ $member->last_name }}!</h5>
                        <p class="text-muted">Welcome back to your membership dashboard</p>
                    </div>

                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-3 justify-content-center">
                        <div class="col">
                            <div class="card border-success h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-users fa-3x text-success mb-3"></i>
                                    <h6 class="card-title">Member Management</h6>
                                    <p class="card-text">Manage member profiles, referrals, and information</p>
                                    <a href="{{ route('members.index') }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-arrow-right me-1"></i>View Members
                                    </a>
                                </div>
                            </div>
                        </div>
                        @if($member && $member->role === 'admin')
                        <div class="col">
                            <div class="card border-success h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-gift fa-3x text-success mb-3"></i>
                                    <h6 class="card-title">Promotions & Rewards</h6>
                                    <p class="card-text">Create and manage promotions and reward achievements</p>
                                    <a href="{{ route('promotions.index') }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-arrow-right me-1"></i>View Promotions
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                        <div class="col">
                            <div class="card border-success h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-trophy fa-3x text-success mb-3"></i>
                                    <h6 class="card-title">Rewards</h6>
                                    <p class="card-text">Track and manage member reward achievements</p>
                                    <a href="{{ route('rewards.index') }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-arrow-right me-1"></i>View Rewards
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card border-success h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-user fa-3x text-success mb-3"></i>
                                    <h6 class="card-title">My Profile</h6>
                                    <p class="card-text">View and update your personal information</p>
                                    <a href="{{ route('members.show', $member->id) }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-arrow-right me-1"></i>View Profile
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($member && $member->role === 'admin')
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-shield-alt me-2"></i>
                                <strong>Admin Access:</strong> You have administrative privileges to manage all aspects of the system.
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
    </body>
</html>
