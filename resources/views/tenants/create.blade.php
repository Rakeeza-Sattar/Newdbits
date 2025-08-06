
@extends('layouts.admin')

@section('title', 'Create Tenant')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Create Tenant</h1>
    <a href="{{ route('tenants.index') }}" class="btn btn-secondary">Back to List</a>
</div>

<div class="row">
    <div class="col-md-8">
        <form action="{{ route('tenants.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="business_name" class="form-label">Business Name</label>
                <input type="text" class="form-control @error('business_name') is-invalid @enderror" 
                       id="business_name" name="business_name" value="{{ old('business_name') }}" required>
                @error('business_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="province" class="form-label">Province</label>
                <input type="text" class="form-control @error('province') is-invalid @enderror" 
                       id="province" name="province" value="{{ old('province') }}" required>
                @error('province')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="ntc_cnic" class="form-label">NTC/CNIC</label>
                <input type="text" class="form-control @error('ntc_cnic') is-invalid @enderror" 
                       id="ntc_cnic" name="ntc_cnic" value="{{ old('ntc_cnic') }}" required>
                @error('ntc_cnic')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control @error('address') is-invalid @enderror" 
                          id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
                @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="business_type" class="form-label">Business Type</label>
                <input type="text" class="form-control @error('business_type') is-invalid @enderror" 
                       id="business_type" name="business_type" value="{{ old('business_type') }}" required>
                @error('business_type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="business_sector" class="form-label">Business Sector</label>
                <input type="text" class="form-control @error('business_sector') is-invalid @enderror" 
                       id="business_sector" name="business_sector" value="{{ old('business_sector') }}" required>
                @error('business_sector')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="business_city" class="form-label">Business City</label>
                <input type="text" class="form-control @error('business_city') is-invalid @enderror" 
                       id="business_city" name="business_city" value="{{ old('business_city') }}" required>
                @error('business_city')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Create Tenant</button>
        </form>
    </div>
</div>
@endsection
