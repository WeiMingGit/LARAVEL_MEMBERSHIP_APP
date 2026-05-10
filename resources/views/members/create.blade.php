@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>➕ Create New Member</h1>
                <p class="text-muted mb-0">Register a new member in the system</p>
            </div>
            <div>
                @if($fromSignup)
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">
                        ← Back to Login
                    </a>
                @else
                    <a href="{{ route('members.index') }}" class="btn btn-outline-primary">
                        ← Back to Members
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="container">
    <form method="POST" action="{{ route('members.store') }}" enctype="multipart/form-data">
        @csrf
        @if($fromSignup)
            <input type="hidden" name="from" value="signup">
        @endif

        <!-- Personal Information Section -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
                <h5 class="mb-0" style="color: #1e7e34;">👤 Personal Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">First Name *</label>
                            <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" 
                                   value="{{ old('first_name') }}" required>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Last Name *</label>
                            <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" 
                                   value="{{ old('last_name') }}" required>
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" 
                           value="{{ old('date_of_birth') }}">
                    @error('date_of_birth')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Authentication Credentials Section -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
                <h5 class="mb-0" style="color: #1e7e34;">🔐 Authentication Credentials</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Username *</label>
                            <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                                   value="{{ old('username') }}" placeholder="Choose a unique username" required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Password *</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Enter a secure password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role *</label>
                    <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                        <option value="">-- Select Role --</option>
                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Referral Section -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
                <h5 class="mb-0" style="color: #1e7e34;">🔗 Referral Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Referral Code (Optional)</label>
                    <input type="text" name="referral_code" class="form-control @error('referral_code') is-invalid @enderror" 
                           value="{{ old('referral_code') }}" placeholder="Enter the referrer's code if applicable">
                    <small class="form-text text-muted">Leave empty if this is not referred by anyone</small>
                    @error('referral_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Profile Image Section -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
                <h5 class="mb-0" style="color: #1e7e34;">🖼️ Profile Image</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Upload Profile Image</label>
                    <input type="file" name="profile_image" class="form-control @error('profile_image') is-invalid @enderror" 
                           accept="image/*">
                    <small class="form-text text-muted">Allowed formats: JPEG, PNG, JPG, GIF (max 2MB)</small>
                    @error('profile_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Addresses Section -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0" style="color: #1e7e34;">📍 Addresses *</h5>
                    <button type="button" class="btn btn-sm btn-primary" onclick="addAddress()">+ Add Address</button>
                </div>
            </div>
            <div class="card-body">
                <div id="addresses">
                    <div class="address-item mb-4 p-3 border rounded" style="border-left: 4px solid #1e7e34;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Address Type *</label>
                                    <select name="addresses[0][address_type_id]" class="form-control @error('addresses.0.address_type_id') is-invalid @enderror" required>
                                        <option value="">-- Select Address Type --</option>
                                        @foreach($addressTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('addresses.0.address_type_id') == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('addresses.0.address_type_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Street Address *</label>
                            <input type="text" name="addresses[0][street_address]" class="form-control @error('addresses.0.street_address') is-invalid @enderror" 
                                   value="{{ old('addresses.0.street_address') }}" required>
                            @error('addresses.0.street_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">City *</label>
                                    <input type="text" name="addresses[0][city]" class="form-control @error('addresses.0.city') is-invalid @enderror" 
                                           value="{{ old('addresses.0.city') }}" required>
                                    @error('addresses.0.city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">State/Province</label>
                                    <input type="text" name="addresses[0][state]" class="form-control @error('addresses.0.state') is-invalid @enderror" 
                                           value="{{ old('addresses.0.state') }}">
                                    @error('addresses.0.state')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Postal Code *</label>
                                    <input type="text" name="addresses[0][postal_code]" class="form-control @error('addresses.0.postal_code') is-invalid @enderror" 
                                           value="{{ old('addresses.0.postal_code') }}" required>
                                    @error('addresses.0.postal_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-0">
                                    <label class="form-label">Country *</label>
                                    <input type="text" name="addresses[0][country]" class="form-control @error('addresses.0.country') is-invalid @enderror" 
                                           value="{{ old('addresses.0.country') }}" required>
                                    @error('addresses.0.country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Proof of Address Section -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
                <h5 class="mb-0" style="color: #1e7e34;">📄 Proof of Address Document</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Upload Document</label>
                    <input type="file" name="proof_of_address" class="form-control @error('proof_of_address') is-invalid @enderror" 
                           accept=".pdf,.jpg,.png">
                    <small class="form-text text-muted">Allowed formats: PDF, JPG, PNG (max 5MB)</small>
                    @error('proof_of_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        ➕ Create Member
                    </button>
                    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-lg">
                        ✕ Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .address-item {
        background-color: #fafafa;
    }

    .address-item:hover {
        background-color: #f5f5f5;
    }

    .form-label {
        font-weight: 600;
    }

    .invalid-feedback {
        display: block;
    }
</style>

<script>
let addressIndex = 1;

function addAddress() {
    const html = `
        <div class="address-item mb-4 p-3 border rounded" style="border-left: 4px solid #1e7e34;">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Address Type *</label>
                        <select name="addresses[${addressIndex}][address_type_id]" class="form-control" required>
                            <option value="">-- Select Address Type --</option>
                            @foreach($addressTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Street Address *</label>
                <input type="text" name="addresses[${addressIndex}][street_address]" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">City *</label>
                        <input type="text" name="addresses[${addressIndex}][city]" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">State/Province</label>
                        <input type="text" name="addresses[${addressIndex}][state]" class="form-control">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Postal Code *</label>
                        <input type="text" name="addresses[${addressIndex}][postal_code]" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-0">
                        <label class="form-label">Country *</label>
                        <input type="text" name="addresses[${addressIndex}][country]" class="form-control" required>
                    </div>
                </div>
            </div>
        </div>
    `;
    document.getElementById('addresses').insertAdjacentHTML('beforeend', html);
    addressIndex++;
}
</script>
@endsection