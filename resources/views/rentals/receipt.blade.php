@extends('layouts.app-custom')

@section('content')
<style>
    .receipt-page {
        background: #f5f5f5;
        padding: 30px 0;
    }

    .receipt {
        max-width: 750px;
        margin: auto;
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 30px;
    }

    .header {
        text-align: center;
        margin-bottom: 25px;
    }

    .section {
        margin-bottom: 20px;
    }

    .info p {
        margin: 5px 0;
    }

    .receipt table {
        width: 100%;
        border-collapse: collapse;
    }

    .receipt table td {
        padding: 8px;
        border-bottom: 1px solid #eee;
    }

    .total {
        font-weight: bold;
    }

    .signatures {
        margin-top: 40px;
        display: flex;
        justify-content: space-between;
        gap: 20px;
    }

    .signatures div {
        width: 45%;
        text-align: center;
    }

    .print-btn {
        margin-top: 20px;
        padding: 10px 20px;
        border: none;
        background: #0d6efd;
        color: white;
        border-radius: 5px;
        cursor: pointer;
    }

    .print-btn:hover {
        background: #0b5ed7;
    }

    @media print {
        .topbar,
        .sidebar,
        .sidebar-overlay,
        .print-btn {
            display: none !important;
        }

        .receipt-page {
            background: white;
            padding: 0;
        }

        .receipt {
            border: none;
            box-shadow: none;
            max-width: 100%;
        }
    }
</style>

<div class="receipt-page">
    <div class="receipt">

        <div class="header">
            <h2>Vehicle Rental Receipt</h2>
            <p>Vehicle Rental Management System</p>
        </div>

        <div class="section info">
            <p><strong>Transaction ID:</strong> {{ $rental->id }}</p>
            <p><strong>Date & Time:</strong> {{ optional($rental->created_at)->format('M d, Y h:i A') }}</p>
        </div>

        <div class="section info">
            <p><strong>Customer:</strong> {{ optional($rental->customer)->full_name }}</p>
            <p><strong>Contact:</strong> {{ optional($rental->customer)->contact_number }}</p>

            <p><strong>Vehicle:</strong> {{ optional($rental->vehicle)->vehicle_name }}</p>
            <p><strong>Plate Number:</strong> {{ optional($rental->vehicle)->plate_number }}</p>

            <p><strong>Rental Dates:</strong> {{ $rental->start_date }} to {{ $rental->end_date }}</p>
            <p><strong>Rental Days:</strong> {{ $rental->rental_days }}</p>

            <p>
                <strong>Driver Option:</strong>
                {{ $rental->driver_option === 'with_driver' ? 'With Driver' : 'Without Driver' }}
            </p>
        </div>

        <div class="section">
            <table>
                <tr>
                    <td>Price per Day</td>
                    <td>₱{{ number_format($rental->price_per_day ?? 0, 2) }}</td>
                </tr>

                <tr>
                    <td>Driver Fee / Day</td>
                    <td>₱{{ number_format($rental->driver_fee ?? 0, 2) }}</td>
                </tr>

                <tr>
                    <td>Mode of Payment</td>
                    <td>{{ $rental->mode_of_payment ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <td>Downpayment</td>
                    <td>₱{{ number_format($rental->downpayment ?? 0, 2) }}</td>
                </tr>

                <tr>
                    <td>Remaining Balance</td>
                    <td>₱{{ number_format($rental->remaining_balance ?? 0, 2) }}</td>
                </tr>

                <tr class="total">
                    <td>Total Amount</td>
                    <td>₱{{ number_format($rental->total_amount ?? 0, 2) }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <p><strong>Processed By:</strong> {{ optional($rental->user)->name ?? 'N/A' }}</p>
        </div>

        <div class="signatures">
            <div>
                ___________________________
                <br>
                Customer Signature
            </div>

            <div>
                ___________________________
                <br>
                Employee Signature
            </div>
        </div>

        <div style="text-align:center">
            <button class="print-btn" onclick="window.print()">Print Receipt</button>
        </div>

    </div>
</div>
@endsection