@extends('layouts.app-custom')

@section('content')
<div class="container py-4">

    <h2 class="mb-4 fw-bold">Reports</h2>

    <!-- 🤖 AI SUMMARY -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header fw-bold">
            🤖 AI Insights
        </div>
        <div class="card-body">

            @php
                $dailyIncome = $daily->sum('total_amount');
                $weeklyIncome = $weekly->sum('total_amount');
                $monthlyIncome = $monthly->sum('total_amount');

                // Simple AI logic
                $trend = 'Stable';

                if($weeklyIncome > $dailyIncome * 5){
                    $trend = 'Increasing 📈';
                } elseif($weeklyIncome < $dailyIncome * 3){
                    $trend = 'Decreasing 📉';
                }

                $recommendation = 'All operations are normal';

                if($monthlyIncome < 10000){
                    $recommendation = '⚠️ Revenue is low. Consider promotions or discounts.';
                } elseif($monthlyIncome > 50000){
                    $recommendation = '🔥 Strong performance. Maintain current strategy.';
                }
            @endphp

            <p><strong>Trend:</strong> {{ $trend }}</p>
            <p><strong>Weekly Income:</strong> ₱{{ number_format($weeklyIncome,2) }}</p>
            <p><strong>Monthly Income:</strong> ₱{{ number_format($monthlyIncome,2) }}</p>

            <hr>

            <p><strong>🤖 Recommendation:</strong></p>
            <p>{{ $recommendation }}</p>

        </div>
    </div>

    <!-- DAILY -->
    <div class="card mb-4">
        <div class="card-header fw-bold">Daily Report</div>
        <div class="card-body">
            <p>Total Transactions: {{ $daily->count() }}</p>
            <p>Total Income: ₱{{ number_format($dailyIncome, 2) }}</p>
        </div>
    </div>

    <!-- WEEKLY -->
    <div class="card mb-4">
        <div class="card-header fw-bold">Weekly Report</div>
        <div class="card-body">
            <p>Total Transactions: {{ $weekly->count() }}</p>
            <p>Total Income: ₱{{ number_format($weeklyIncome, 2) }}</p>
        </div>
    </div>

    <!-- MONTHLY -->
    <div class="card mb-4">
        <div class="card-header fw-bold">Monthly Report</div>
        <div class="card-body">
            <p>Total Transactions: {{ $monthly->count() }}</p>
            <p>Total Income: ₱{{ number_format($monthlyIncome, 2) }}</p>
        </div>
    </div>

    <!-- 🤖 AI PREDICTION -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header fw-bold">
            🤖 AI Forecast
        </div>
        <div class="card-body">

            @php
                // simple forecast logic
                $forecast = $monthlyIncome * 1.1;
            @endphp

            <p>Estimated Next Month Income:</p>
            <h4 class="fw-bold text-success">
                ₱{{ number_format($forecast, 2) }}
            </h4>

            <small class="text-muted">
                Based on current growth trend
            </small>

        </div>
    </div>

    <!-- PRINT BUTTON -->
    <button onclick="window.print()" class="btn btn-primary">
        Print Report
    </button>

</div>
@endsection