@extends('layouts.app-custom')

@section('content')
<h1 class="text-2xl font-bold mb-4">Create Employee</h1>

<form action="{{ route('employees.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf

    <div>
        <label>Name</label>
        <input type="text" name="name" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label>Password</label>
        <input type="password" name="password" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label>Role</label>
        <select name="role" class="w-full border p-2 rounded">
            <option value="employee">Employee</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <button class="bg-blue-600 text-black px-4 py-2 rounded">
        Create Employee
    </button>
</form>
@endsection