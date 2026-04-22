<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Vehicle;
use App\Models\CarType;
use App\Models\VehicleFeature;
use App\Models\VehicleRule;
use App\Models\VehicleImage;


class VehicleController extends Controller
{
public function index(Request $request)
{
    $vehicles = Vehicle::with(['images', 'carType'])
        ->latest()
        ->paginate(10);

    $types = CarType::orderBy('name')->get();

    return view('vehicles.index', compact('vehicles', 'types'));
}

    public function create()
    {
        $types = CarType::orderBy('name')->get();
        return view('vehicles.create', compact('types'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'car_type_id' => is_numeric($request->car_type_id) ? $request->car_type_id : null
        ]);

        $validated = $request->validate([
            'vehicle_name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'plate_number' => 'required|string|max:255|unique:vehicles,plate_number',
            'car_type_id' => 'nullable|integer|exists:car_types,id',
            'new_car_type' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'rental_price_per_day' => 'required|numeric|min:0',
            'status' => 'required|in:available,rented,maintenance',
            'seats' => 'nullable|integer|min:1',
            'transmission' => 'nullable|string|max:255',
            'fuel_type' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'min_rental_days' => 'nullable|integer|min:1',
            'max_rental_days' => 'nullable|integer|min:1',
            'features' => 'nullable|array',
            'rules' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $carTypeId = $validated['car_type_id'] ?? null;

        if ($request->filled('new_car_type')) {
            $carType = CarType::create([
                'name' => $request->new_car_type
            ]);

            $carTypeId = $carType->id;
        }

        $vehicle = Vehicle::create([
            'vehicle_name' => $validated['vehicle_name'],
            'brand' => $validated['brand'],
            'model' => $validated['model'],
            'plate_number' => $validated['plate_number'],
            'car_type_id' => $carTypeId,
            'color' => $validated['color'] ?? null,
            'rental_price_per_day' => $validated['rental_price_per_day'],
            'status' => $validated['status'],
            'seats' => $validated['seats'] ?? null,
            'transmission' => $validated['transmission'] ?? null,
            'fuel_type' => $validated['fuel_type'] ?? null,
            'description' => $validated['description'] ?? null,
            'min_rental_days' => $validated['min_rental_days'] ?? 1,
            'max_rental_days' => $validated['max_rental_days'] ?? 5,
        ]);

        if ($request->filled('features')) {
            foreach ($request->features as $feature) {
                VehicleFeature::create([
                    'vehicle_id' => $vehicle->id,
                    'feature_name' => $feature,
                ]);
            }
        }

        if ($request->filled('rules')) {
            foreach ($request->rules as $rule) {
                VehicleRule::create([
                    'vehicle_id' => $vehicle->id,
                    'rule_text' => $rule,
                ]);
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('vehicles', 'public');

                VehicleImage::create([
                    'vehicle_id' => $vehicle->id,
                    'image_path' => $path,
                ]);
            }
        }

        ActivityHelper::log(
            'create',
            'vehicle',
            'Added vehicle ' . $vehicle->vehicle_name
        );

        return redirect()->route('vehicles.index')->with('success', 'Vehicle added successfully.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['carType', 'features', 'rules', 'images']);
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        $types = CarType::orderBy('name')->get();
        $vehicle->load(['features', 'rules', 'images']);

        return view('vehicles.edit', compact('vehicle', 'types'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $request->merge([
            'car_type_id' => is_numeric($request->car_type_id) ? $request->car_type_id : null
        ]);

        $validated = $request->validate([
            'vehicle_name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'plate_number' => 'required|string|max:255|unique:vehicles,plate_number,' . $vehicle->id,
            'car_type_id' => 'nullable|integer|exists:car_types,id',
            'new_car_type' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'rental_price_per_day' => 'required|numeric|min:0',
            'status' => 'required|in:available,rented,maintenance',
            'seats' => 'nullable|integer|min:1',
            'transmission' => 'nullable|string|max:255',
            'fuel_type' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'min_rental_days' => 'nullable|integer|min:1',
            'max_rental_days' => 'nullable|integer|min:1',
            'features' => 'nullable|array',
            'rules' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $carTypeId = $validated['car_type_id'] ?? null;

        if ($request->filled('new_car_type')) {
            $carType = CarType::create([
                'name' => $request->new_car_type
            ]);

            $carTypeId = $carType->id;
        }

        $vehicle->update([
            'vehicle_name' => $validated['vehicle_name'],
            'brand' => $validated['brand'],
            'model' => $validated['model'],
            'plate_number' => $validated['plate_number'],
            'car_type_id' => $carTypeId,
            'color' => $validated['color'] ?? null,
            'rental_price_per_day' => $validated['rental_price_per_day'],
            'status' => $validated['status'],
            'seats' => $validated['seats'] ?? null,
            'transmission' => $validated['transmission'] ?? null,
            'fuel_type' => $validated['fuel_type'] ?? null,
            'description' => $validated['description'] ?? null,
            'min_rental_days' => $validated['min_rental_days'] ?? 1,
            'max_rental_days' => $validated['max_rental_days'] ?? 5,
        ]);

        $vehicle->features()->delete();
        $vehicle->rules()->delete();

        if ($request->filled('features')) {
            foreach ($request->features as $feature) {
                VehicleFeature::create([
                    'vehicle_id' => $vehicle->id,
                    'feature_name' => $feature,
                ]);
            }
        }

        if ($request->filled('rules')) {
            foreach ($request->rules as $rule) {
                VehicleRule::create([
                    'vehicle_id' => $vehicle->id,
                    'rule_text' => $rule,
                ]);
            }
        }

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle)
    {
        foreach ($vehicle->images as $img) {
            if (Storage::disk('public')->exists($img->image_path)) {
                Storage::disk('public')->delete($img->image_path);
            }
        }

        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted.');
    }
}