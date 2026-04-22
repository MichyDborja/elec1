@extends('layouts.app-custom')

@section('content')

<style>
    :root{
        --tr-accent:#84cc16;
        --tr-accent-dark:#65a30d;
        --tr-accent-soft:#f7fee7;
        --tr-text:#111827;
        --tr-muted:#6b7280;
        --tr-line:#e5e7eb;
        --tr-card:#ffffff;
        --tr-shadow:0 12px 30px rgba(15,23,42,.07);
    }

    .transactions-page{
        max-width:1450px;
        margin:0 auto;
    }

    .transactions-topbar{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:16px;
        flex-wrap:wrap;
        margin-bottom:22px;
    }

    .transactions-title{
        font-size:2rem;
        font-weight:900;
        color:var(--tr-text);
        margin-bottom:4px;
    }

    .transactions-subtitle{
        color:var(--tr-muted);
        margin-bottom:0;
    }

    .transactions-top-right{
        display:flex;
        align-items:center;
        gap:10px;
        flex-wrap:wrap;
    }

    .top-chip{
        display:inline-flex;
        align-items:center;
        gap:8px;
        border-radius:999px;
        background:#fff;
        border:1px solid #e5eedc;
        padding:9px 15px;
        color:#4b5563;
        font-size:.9rem;
        font-weight:800;
        box-shadow:0 8px 18px rgba(0,0,0,.04);
    }

    .transactions-main-card{
        border:0;
        border-radius:28px;
        background:var(--tr-card);
        box-shadow:var(--tr-shadow);
        overflow:hidden;
    }

    .transactions-main-card .card-body{
        padding:22px;
    }

    .table-wrap{
        overflow-x:auto;
    }

    .transactions-table{
        margin-bottom:0;
        min-width:1150px;
    }

    .transactions-table thead th{
        background:#f8fafc;
        color:#374151;
        font-size:.82rem;
        font-weight:900;
        text-transform:uppercase;
        letter-spacing:.03em;
        border-bottom:1px solid #e5e7eb;
        padding:16px 14px;
        white-space:nowrap;
    }

    .transactions-table tbody td{
        padding:18px 14px;
        vertical-align:middle;
        border-bottom:1px solid #eef2f7;
    }

    .rental-row{
        transition:.18s ease;
    }

    .rental-row.clickable-row{
        cursor:pointer;
    }

    .rental-row:hover{
        background:#fafdf8;
    }

    .transaction-id{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        min-width:64px;
        padding:8px 12px;
        border-radius:999px;
        background:#f8fafc;
        border:1px solid #e5e7eb;
        color:#111827;
        font-weight:900;
        font-size:.84rem;
    }

    .main-text{
        font-weight:900;
        color:#111827;
        line-height:1.2;
    }

    .sub-text{
        font-size:.82rem;
        color:#6b7280;
        margin-top:4px;
        line-height:1.35;
    }

    .amount-text{
        color:#2563eb;
        font-weight:900;
        white-space:nowrap;
        font-size:.96rem;
    }

    .balance-unpaid{
        color:#dc2626;
        font-weight:900;
        white-space:nowrap;
    }

    .balance-paid{
        color:#16a34a;
        font-weight:900;
        white-space:nowrap;
    }

    .status-badge{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        min-width:96px;
        padding:8px 12px;
        border-radius:999px;
        font-size:.76rem;
        font-weight:900;
        letter-spacing:.02em;
    }

    .status-active{
        background:#dcfce7;
        color:#166534;
    }

    .status-reserved{
        background:#dbeafe;
        color:#1d4ed8;
    }

    .status-returned{
        background:#e5e7eb;
        color:#374151;
    }

    .status-cancelled{
        background:#111827;
        color:#ffffff;
    }

    .status-overdue{
        background:#fee2e2;
        color:#b91c1c;
    }

    .default-status{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        min-width:96px;
        padding:8px 12px;
        border-radius:999px;
        background:#f3f4f6;
        color:#374151;
        font-size:.76rem;
        font-weight:800;
    }

    .processed-chip{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:8px 12px;
        border-radius:999px;
        background:#f9fafb;
        border:1px solid #e5e7eb;
        color:#374151;
        font-size:.84rem;
        font-weight:800;
    }

    .view-hint{
        font-size:.78rem;
        color:var(--tr-accent-dark);
        font-weight:800;
        margin-top:6px;
    }

    .empty-state{
        padding:56px 20px;
        text-align:center;
        color:#6b7280;
    }

    .empty-state-icon{
        width:74px;
        height:74px;
        border-radius:50%;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        background:#f7fee7;
        color:var(--tr-accent-dark);
        font-size:1.8rem;
        margin-bottom:14px;
    }

    .empty-state-title{
        font-size:1.05rem;
        font-weight:900;
        color:#111827;
        margin-bottom:6px;
    }

    .empty-state-text{
        margin-bottom:0;
        color:#6b7280;
    }

    .pagination-wrap{
        margin-top:18px;
    }

    @media (max-width:768px){
        .transactions-title{
            font-size:1.6rem;
        }

        .transactions-main-card .card-body{
            padding:16px;
        }
    }
</style>

<div class="transactions-page">

    <div class="transactions-topbar">
        <div>
            <h1 class="transactions-title">Transactions</h1>
            <p class="transactions-subtitle">View and manage all rental transaction records</p>
        </div>

        <div class="transactions-top-right">
            <span class="top-chip">
                <i class="bi bi-receipt"></i>
                {{ $rentals->total() ?? $rentals->count() }} transaction(s)
            </span>
        </div>
    </div>

    <div class="card transactions-main-card">
        <div class="card-body">

            <div class="table-wrap">
                <table class="table transactions-table align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Rental Period</th>
                            <th>Total</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Processed By</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rentals as $rental)
                            <tr class="rental-row clickable-row" data-href="{{ route('rentals.show', $rental) }}">
                                <td>
                                    <span class="transaction-id">#{{ $rental->id }}</span>
                                </td>

                                <td>
                                    <div class="main-text">
                                        {{ $rental->customer->full_name ?? 'No customer' }}
                                    </div>
                                    <div class="sub-text">
                                        {{ $rental->customer->contact_number ?? 'No contact number' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="main-text">
                                        {{ $rental->vehicle->vehicle_name ?? 'No vehicle' }}
                                    </div>
                                    <div class="sub-text">
                                        Plate: {{ $rental->vehicle->plate_number ?? 'N/A' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="main-text">
                                        {{ \Carbon\Carbon::parse($rental->start_date)->format('M d') }}
                                        -
                                        {{ \Carbon\Carbon::parse($rental->end_date)->format('M d, Y') }}
                                    </div>
                                    <div class="sub-text">
                                        {{ $rental->rental_days }} day(s)
                                    </div>
                                </td>

                                <td>
                                    <span class="amount-text">
                                        ₱{{ number_format($rental->total_amount, 2) }}
                                    </span>
                                </td>

                                <td>
                                    @if($rental->remaining_balance > 0)
                                        <span class="balance-unpaid">
                                            ₱{{ number_format($rental->remaining_balance, 2) }}
                                        </span>
                                    @else
                                        <span class="balance-paid">Paid</span>
                                    @endif
                                </td>

                                <td>
                                    @switch($rental->status)
                                        @case('active')
                                            <span class="status-badge status-active">Active</span>
                                            @break

                                        @case('reserved')
                                            <span class="status-badge status-reserved">Reserved</span>
                                            @break

                                        @case('returned')
                                            <span class="status-badge status-returned">Returned</span>
                                            @break

                                        @case('cancelled')
                                            <span class="status-badge status-cancelled">Cancelled</span>
                                            @break

                                        @case('overdue')
                                            <span class="status-badge status-overdue">Overdue</span>
                                            @break

                                        @default
                                            <span class="default-status">{{ ucfirst($rental->status) }}</span>
                                    @endswitch
                                </td>

                                <td>
                                    <span class="processed-chip">
                                        <i class="bi bi-person"></i>
                                        {{ $rental->user->name ?? 'System' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i class="bi bi-receipt"></i>
                                        </div>
                                        <div class="empty-state-title">No transactions found</div>
                                        <p class="empty-state-text">There are no rental transaction records available yet.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrap">
                {{ $rentals->links() }}
            </div>

        </div>
    </div>

</div>

<script>
    document.querySelectorAll('.clickable-row').forEach(function(row) {
        row.addEventListener('click', function(e) {
            const href = this.dataset.href;
            if (href) {
                window.location.href = href;
            }
        });
    });
</script>

@endsection