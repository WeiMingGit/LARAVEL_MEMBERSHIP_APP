@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>✎ Edit Member</h1>
                <p class="text-muted mb-0">Update member information</p>
            </div>
            <div>
                <a href="{{ route('members.show', $member) }}" class="btn btn-outline-primary">
                    ← Back to Details
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container">
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>⚠ Please fix the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <form action="{{ route('members.update', $member->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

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
                                   value="{{ old('first_name', $member->first_name) }}" required>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Last Name *</label>
                            <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" 
                                   value="{{ old('last_name', $member->last_name) }}" required>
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
                                   value="{{ old('email', $member->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone', $member->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" 
                           value="{{ old('date_of_birth', $member->date_of_birth) }}">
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
                                   value="{{ old('username', $member->username) }}" required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Password (leave blank to keep current)</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Enter new password or leave blank">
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
                        <option value="user" {{ old('role', $member->role) == 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ old('role', $member->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role')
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
                <div class="row">
                    <div class="col-md-6">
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
                    @if($member->profile_image_path)
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Current Profile Image</label>
                            <div class="text-center">
                                <img src="{{ asset('storage/' . $member->profile_image_path) }}" 
                                     alt="Profile" class="img-thumbnail rounded" 
                                     style="max-width: 150px; max-height: 150px;">
                            </div>
                        </div>
                    </div>
                    @endif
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
                    @foreach($member->addresses as $index => $address)
                    <div class="address-item mb-4 p-3 border rounded" style="border-left: 4px solid #1e7e34;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Address Type *</label>
                                    <select name="addresses[{{ $index }}][address_type_id]" class="form-control @error('addresses.' . $index . '.address_type_id') is-invalid @enderror" required>
                                        @foreach($addressTypes as $type)
                                        <option value="{{ $type->id }}" {{ $address->address_type_id == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('addresses.' . $index . '.address_type_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Street Address *</label>
                            <input type="text" name="addresses[{{ $index }}][street_address]" class="form-control @error('addresses.' . $index . '.street_address') is-invalid @enderror" 
                                   value="{{ old('addresses.' . $index . '.street_address', $address->street_address) }}" required>
                            @error('addresses.' . $index . '.street_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">City *</label>
                                    <input type="text" name="addresses[{{ $index }}][city]" class="form-control @error('addresses.' . $index . '.city') is-invalid @enderror" 
                                           value="{{ old('addresses.' . $index . '.city', $address->city) }}" required>
                                    @error('addresses.' . $index . '.city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">State/Province</label>
                                    <input type="text" name="addresses[{{ $index }}][state]" class="form-control @error('addresses.' . $index . '.state') is-invalid @enderror" 
                                           value="{{ old('addresses.' . $index . '.state', $address->state) }}">
                                    @error('addresses.' . $index . '.state')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Postal Code *</label>
                                    <input type="text" name="addresses[{{ $index }}][postal_code]" class="form-control @error('addresses.' . $index . '.postal_code') is-invalid @enderror" 
                                           value="{{ old('addresses.' . $index . '.postal_code', $address->postal_code) }}" required>
                                    @error('addresses.' . $index . '.postal_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-0">
                                    <label class="form-label">Country *</label>
                                    <input type="text" name="addresses[{{ $index }}][country]" class="form-control @error('addresses.' . $index . '.country') is-invalid @enderror" 
                                           value="{{ old('addresses.' . $index . '.country', $address->country) }}" required>
                                    @error('addresses.' . $index . '.country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Proof of Address Section -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
                <h5 class="mb-0" style="color: #1e7e34;">📄 Proof of Address Document</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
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
                    @php
                        $proofDoc = $member->documents->where('name', 'Proof of Address')->first();
                    @endphp
                    @if($proofDoc)
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Current Document</label>
                            <div>
                                <a href="{{ asset('storage/' . $proofDoc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    📥 View Current Document
                                </a>
                                <p class="mt-2 text-muted small">Upload a new file to replace</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        💾 Save Changes
                    </button>
                    <a href="{{ route('members.show', $member) }}" class="btn btn-outline-secondary btn-lg">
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
let addressIndex = {{ count($member->addresses) }};

function addAddress() {
    const html = `
        <div class="address-item mb-4 p-3 border rounded" style="border-left: 4px solid #1e7e34;">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Address Type *</label>
                        <select name="addresses[${addressIndex}][address_type_id]" class="form-control" required>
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