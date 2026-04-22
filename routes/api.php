<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/ai/vehicle-analysis', function (Request $request) {

    $prompt = strtolower($request->prompt ?? '');
    $days = (int) ($request->days ?? 1);
    $budget = (int) ($request->budget ?? 0);

    if (str_contains($prompt, 'van')) {
        $type = "Van";
        $mult = 1.6;
    } elseif (str_contains($prompt, 'suv')) {
        $type = "SUV";
        $mult = 1.4;
    } elseif (str_contains($prompt, 'truck')) {
        $type = "Truck";
        $mult = 1.8;
    } else {
        $type = "Sedan";
        $mult = 1.0;
    }

    $demand = rand(10, 35) / 100;

    $basePrice = 1500;
    $pricePerDay = $basePrice * ($mult + $demand);

    if ($budget > 0 && $pricePerDay > $budget) {
        $pricePerDay *= 0.9;
    }

    $total = $pricePerDay * max($days, 1);

    return response()->json([
        "recommended_vehicle" => $type,
        "price_per_day" => round($pricePerDay),
        "total_estimated_cost" => round($total),
        "ranking_score" => rand(75, 98),
        "demand_note" => $demand > 0.25 ? "High demand 🔥" : "Normal demand 👍"
    ]);
});
?>