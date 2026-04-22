<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $daily = Rental::whereDate('created_at', $today)->get();

        $weekly = Rental::whereBetween('created_at', [
            $today->copy()->startOfWeek(),
            $today->copy()->endOfWeek()
        ])->get();

        $monthly = Rental::whereMonth('created_at', $today->month)
            ->whereYear('created_at', $today->year)
            ->get();

        return view('reports.index', compact('daily', 'weekly', 'monthly'));
    }
}