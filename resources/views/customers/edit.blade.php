@extends('layouts.app-custom')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold mb-1">Edit Customer</h1>
        <p class="text-muted mb-0">Update customer information</p>
    </div>

    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
        Back
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">

        <form action="{{ route('customers.update', $customer) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="full_name"
                           value="{{ old('full_name', $customer->full_name) }}"
                           class="form-control form-control-lg" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Contact Number</label>
                    <input type="text" name="contact_number"
                           value="{{ old('contact_number', $customer->contact_number) }}"
                           class="form-control form-control-lg" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Address</label>
                    <input type="text" name="address"
                           value="{{ old('address', $customer->address) }}"
                           class="form-control form-control-lg">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">License Number</label>
                    <input type="text" name="license_number"
                           value="{{ old('license_number', $customer->license_number) }}"
                           class="form-control form-control-lg">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Notes</label>
                    <textarea name="notes" rows="3" class="form-control">{{ old('notes', $customer->notes) }}</textarea>
                </div>

                <div class="col-12 d-flex gap-3 mt-2">
                    <button type="submit" class="btn btn-primary px-4">
                        Update Customer
                    </button>

                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </div>
        </form>

    </div>
</div>

@endsection