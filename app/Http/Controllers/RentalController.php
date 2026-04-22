<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityHelper;
use App\Models\Customer;
use App\Models\Rental;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with(['customer', 'vehicle', 'user'])->latest()->paginate(10);
        return view('rentals.index', compact('rentals'));
    }

    public function create()
    {
        $customers = Customer::orderBy('full_name')->get();
        $vehicles = Vehicle::orderBy('vehicle_name')->get();

        return view('rentals.create', compact('customers', 'vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',

            'customer_full_name' => 'required|string|max:255',
            'customer_contact_number' => 'required|string|max:255',
            'customer_address' => 'nullable|string|max:255',
            'customer_license_number' => 'nullable|string|max:255',
            'customer_notes' => 'nullable|string',

            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'delivery_method' => 'nullable|string|max:255',
            'driver_option' => 'required|in:with_driver,without_driver',
            'driver_fee' => 'nullable|numeric|min:0',
            'downpayment' => 'nullable|numeric|min:0',
            'status' => 'required|in:reserved,active,returned,cancelled,overdue',
            'remarks' => 'nullable|string',
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);

        $conflict = Rental::where('vehicle_id', $validated['vehicle_id'])
            ->whereIn('status', ['reserved', 'active', 'overdue'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_date', [$validated['start_date'], $validated['end_date']])
                    ->orWhereBetween('end_date', [$validated['start_date'], $validated['end_date']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_date', '<=', $validated['start_date'])
                          ->where('end_date', '>=', $validated['end_date']);
                    });
            })
            ->exists();

        if ($conflict) {
            return back()->withInput()->withErrors([
                'vehicle_id' => 'Vehicle is not available on selected dates.',
            ]);
        }

        $days = Carbon::parse($validated['start_date'])->diffInDays(Carbon::parse($validated['end_date'])) + 1;
        $pricePerDay = $vehicle->rental_price_per_day;
        $driverFee = $validated['driver_option'] === 'with_driver' ? ($validated['driver_fee'] ?? 0) : 0;
        $downpayment = $validated['downpayment'] ?? 0;

        $totalAmount = ($pricePerDay * $days) + ($driverFee * $days);
        $remainingBalance = $totalAmount - $downpayment;

        // Create customer first
        $customer = Customer::create([
            'full_name' => $validated['customer_full_name'],
            'contact_number' => $validated['customer_contact_number'],
            'address' => $validated['customer_address'] ?? null,
            'license_number' => $validated['customer_license_number'] ?? null,
            'notes' => $validated['customer_notes'] ?? null,
        ]);

        $rental = Rental::create([
            'customer_id' => $customer->id,
            'vehicle_id' => $validated['vehicle_id'],
            'user_id' => Auth::id(),
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'rental_days' => $days,
            'price_per_day' => $pricePerDay,
            'delivery_method' => $validated['delivery_method'] ?? null,
            'driver_option' => $validated['driver_option'],
            'driver_fee' => $driverFee,
            'downpayment' => $downpayment,
            'total_amount' => $totalAmount,
            'remaining_balance' => $remainingBalance,
            'status' => $validated['status'],
            'remarks' => $validated['remarks'] ?? null,
        ]);

        $vehicle->update([
            'status' => in_array($rental->status, ['reserved', 'active', 'overdue']) ? 'rented' : $vehicle->status,
        ]);

        ActivityHelper::log(
            'create',
            'rental',
            'Created rental #' . $rental->id .
            ' for customer ' . $customer->full_name .
            ' using vehicle ' . $vehicle->vehicle_name .
            ' (' . $vehicle->plate_number . ')'
        );

        return redirect()->route('rentals.index')->with('success', 'Rental created successfully.');
    }

    public function show(Rental $rental)
    {
        $rental->load(['customer', 'vehicle', 'user']);
        return view('rentals.show', compact('rental'));
    }

    public function edit(Rental $rental)
    {
        $customers = Customer::orderBy('full_name')->get();
        $vehicles = Vehicle::orderBy('vehicle_name')->get();

        return view('rentals.edit', compact('rental', 'customers', 'vehicles'));
    }

   public function update(Request $request, Rental $rental)
{
    $validated = $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'vehicle_id' => 'required|exists:vehicles,id',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'delivery_method' => 'nullable|string|max:255',
        'driver_option' => 'required|in:with_driver,without_driver',
        'driver_fee' => 'nullable|numeric|min:0',
        'downpayment' => 'nullable|numeric|min:0',
        'remarks' => 'nullable|string',
        'status' => 'required|string|in:active,reserved,returned,cancelled,overdue',

        'payment_method' => 'nullable|in:cash,gcash',
        'gcash_reference_number' => 'nullable|string|max:255',
        'payment_verified_by' => 'nullable|string|max:255',
        'payment_verified_at' => 'nullable|date',
    ]);

    if (
        ($validated['status'] ?? null) === 'returned' &&
        ($validated['payment_method'] ?? null) === 'gcash' &&
        empty($validated['gcash_reference_number'])
    ) {
        return back()
            ->withErrors(['gcash_reference_number' => 'GCash reference number is required for GCash payments.'])
            ->withInput();
    }

    $startDate = \Carbon\Carbon::parse($validated['start_date']);
    $endDate = \Carbon\Carbon::parse($validated['end_date']);
    $rentalDays = $startDate->diffInDays($endDate) + 1;

    $pricePerDay = $rental->price_per_day;
    $driverFee = (float) ($validated['driver_fee'] ?? 0);
    $driverOption = $validated['driver_option'];

    $totalAmount = $pricePerDay * $rentalDays;

    if ($driverOption === 'with_driver') {
        $totalAmount += $driverFee * $rentalDays;
    }

    $downpayment = (float) ($validated['downpayment'] ?? 0);
    $remainingBalance = max($totalAmount - $downpayment, 0);

    $rental->update([
        'customer_id' => $validated['customer_id'],
        'vehicle_id' => $validated['vehicle_id'],
        'start_date' => $validated['start_date'],
        'end_date' => $validated['end_date'],
        'rental_days' => $rentalDays,
        'delivery_method' => $validated['delivery_method'] ?? null,
        'driver_option' => $driverOption,
        'driver_fee' => $driverFee,
        'downpayment' => $downpayment,
        'total_amount' => $totalAmount,
        'remaining_balance' => $remainingBalance,
        'status' => $validated['status'],
        'remarks' => $validated['remarks'] ?? null,
        'payment_method' => $validated['payment_method'] ?? null,
        'gcash_reference_number' => $validated['gcash_reference_number'] ?? null,
        'payment_verified_by' => $validated['payment_verified_by'] ?? null,
        'payment_verified_at' => $validated['payment_verified_at'] ?? null,
    ]);

    if ($validated['status'] === 'returned') {
        $rental->vehicle->update([
            'status' => 'available',
        ]);
    }

    return redirect()
        ->route('rentals.show', $rental)
        ->with('success', 'Rental updated successfully.');
}

    public function destroy(Rental $rental)
    {
        $vehicle = $rental->vehicle;

        ActivityHelper::log(
            'delete',
            'rental',
            'Deleted rental #' . $rental->id
        );

        $rental->delete();

        // if no more active/reserved rentals, set vehicle available
        if ($vehicle) {
            $stillActive = Rental::where('vehicle_id', $vehicle->id)
                ->whereIn('status', ['reserved', 'active', 'overdue'])
                ->exists();

            if (!$stillActive) {
                $vehicle->update(['status' => 'available']);
            }
        }

        return redirect()->route('rentals.index')->with('success', 'Rental deleted successfully.');
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $conflict = Rental::where('vehicle_id', $request->vehicle_id)
            ->whereIn('status', ['reserved', 'active', 'overdue'])
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                    ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('start_date', '<=', $request->start_date)
                          ->where('end_date', '>=', $request->end_date);
                    });
            })
            ->exists();

        return back()->with('availability_result', $conflict ? 'Not Available' : 'Available');
    }
}