@extends('layouts.app-custom')

@section('content')
<h1 class="text-2xl font-bold mb-4">Add Customer</h1>

<form action="{{ route('customers.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label>Full Name</label>
            <input type="text" name="full_name" class="w-full border rounded p-2" required>
        </div>

        <div>
            <label>Contact Number</label>
            <input type="text" name="contact_number" class="w-full border rounded p-2" required>
        </div>

        <div>
            <label>Address</label>
            <input type="text" name="address" class="w-full border rounded p-2">
        </div>

        <div>
            <label>License Number</label>
            <input type="text" name="license_number" class="w-full border rounded p-2">
        </div>
    </div>

    <div>
        <label>Notes</label>
        <textarea name="notes" class="w-full border rounded p-2"></textarea>
    </div>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
        Save Customer
    </button>
</form>
@endsection