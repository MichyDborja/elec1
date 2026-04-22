@extends('layouts.app-custom')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Create Employee</h1>
            <p class="text-muted mb-0">Add a new employee account</p>
        </div>

        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
            ← Back
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    {{-- Validation errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('employees.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Name</label>
                            <input 
                                type="text" 
                                name="name" 
                                class="form-control form-control-lg"
                                placeholder="Enter employee name"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control form-control-lg"
                                placeholder="example@email.com"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input 
                                type="password" 
                                name="password" 
                                class="form-control form-control-lg"
                                placeholder="Enter password"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Role</label>
                            <select name="role" class="form-select form-select-lg">
                                <option value="employee">Employee</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <div class="d-flex gap-3">

                            <button type="submit" class="btn btn-primary px-4">
                                Save
                            </button>

                            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection