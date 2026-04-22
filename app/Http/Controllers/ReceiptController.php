<?php

namespace App\Http\Controllers;

use App\Models\Rental;

class ReceiptController extends Controller
{
    public function show(Rental $rental)
    {
        $rental->load(['customer', 'vehicle', 'user']);
        return view('rentals.receipt', compact('rental'));
    }
}