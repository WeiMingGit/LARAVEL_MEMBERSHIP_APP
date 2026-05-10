@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>✎ Edit Promotion</h1>
                <p class="text-muted mb-0">Update promotion information</p>
            </div>
            <div>
                <a href="{{ route('promotions.show', $promotion) }}" class="btn btn-outline-primary">
                    ← Back to Details
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <form method="POST" action="{{ route('promotions.update', $promotion) }}">
        @csrf
        @method('PUT')

        <!-- Promotion Information Section -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
                <h5 class="mb-0" style="color: #1e7e34;">🎯 Promotion Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Promotion Name *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $promotion->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                              rows="4">{{ old('description', $promotion->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Date Range Section -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
                <h5 class="mb-0" style="color: #1e7e34;">📅 Promotion Period</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Start Date *</label>
                            <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                                   value="{{ old('start_date', $promotion->start_date->format('Y-m-d')) }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">End Date *</label>
                            <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" 
                                   value="{{ old('end_date', $promotion->end_date->format('Y-m-d')) }}" required>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Section -->
        <div class="card mb-4">
            <div class="card-header" style="background-color: #f0fdf4; border-bottom: 2px solid #1e7e34;">
                <h5 class="mb-0" style="color: #1e7e34;">✓ Status</h5>
            </div>
            <div class="card-body">
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive"
                           {{ old('is_active', $promotion->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isActive">
                        This promotion is active
                    </label>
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
                    <a href="{{ route('promotions.show', $promotion) }}" class="btn btn-outline-secondary btn-lg">
                        ✕ Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .form-label {
        font-weight: 600;
    }

    .invalid-feedback {
        display: block;
    }
</style>
@endsection
