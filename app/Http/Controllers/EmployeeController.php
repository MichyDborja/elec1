<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityHelper;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Rental;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function dashboard()
    {
        return view('dashboard', [
            'totalVehicles' => Vehicle::count(),
            'availableVehicles' => Vehicle::where('status', 'available')->count(),
            'rentedVehicles' => Vehicle::where('status', 'rented')->count(),
            'totalCustomers' => Customer::count(),
            'activeRentals' => Rental::where('status', 'active')->count(),
            'recentRentals' => Rental::with(['customer', 'vehicle', 'user'])->latest()->take(5)->get(),
        ]);
    }

    public function index()
    {
        $employees = User::latest()->paginate(10);
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8'],
            'role' => ['required', 'in:admin,employee'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        ActivityHelper::log('create', 'employee', 'Created user account: ' . $user->name . ' (' . $user->role . ')');

        return redirect()->route('employees.index')->with('success', 'Employee account created.');
    }

    public function edit($id)
    {
        $employee = User::findOrFail($id);
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        $employee = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $employee->id],
            'role' => ['required', 'in:admin,employee'],
        ]);

        $employee->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ]);

        ActivityHelper::log('update', 'employee', 'Updated user account: ' . $employee->name . ' (' . $employee->role . ')');

        return redirect()->route('employees.index')->with('success', 'Employee updated.');
    }

    public function destroy($id)
    {
        $employee = User::findOrFail($id);

        ActivityHelper::log('delete', 'employee', 'Deleted user account: ' . $employee->name . ' (' . $employee->role . ')');

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted.');
    }

    public function logs()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(20);
        return view('activity_logs.index', compact('logs'));
    }
}