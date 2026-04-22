<?php
$style = <<<CSS
<style>
    :root{
        --db-accent:#84cc16;
        --db-accent-dark:#65a30d;
        --db-accent-soft:#f7fee7;
        --db-text:#111827;
        --db-muted:#6b7280;
        --db-line:#e5e7eb;
        --db-card:#ffffff;
        --db-shadow:0 12px 30px rgba(15,23,42,.07);
    }

    .dashboard-page{
        max-width:1450px;
        margin:0 auto;
    }

    .dashboard-topbar{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:16px;
        flex-wrap:wrap;
        margin-bottom:22px;
    }

    .dashboard-title{
        font-size:2rem;
        font-weight:900;
        color:var(--db-text);
        margin-bottom:4px;
    }

    .dashboard-subtitle{
        color:var(--db-muted);
        margin-bottom:0;
    }

    .dashboard-chip{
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

    .stat-card{
        border:0;
        border-radius:28px;
        background:var(--db-card);
        box-shadow:var(--db-shadow);
        overflow:hidden;
        height:100%;
        transition:.2s ease;
    }

    .stat-card:hover{
        transform:translateY(-4px);
        box-shadow:0 18px 34px rgba(15,23,42,.10);
    }

    .stat-card .card-body{
        padding:22px;
    }

    .stat-top{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:14px;
        margin-bottom:16px;
    }

    .stat-label{
        color:var(--db-muted);
        font-size:.9rem;
        font-weight:700;
        margin-bottom:6px;
    }

    .stat-value{
        font-size:2rem;
        font-weight:900;
        line-height:1;
        margin-bottom:0;
    }

    .stat-icon{
        width:52px;
        height:52px;
        border-radius:18px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        font-size:1.35rem;
        flex-shrink:0;
        box-shadow:0 10px 22px rgba(0,0,0,.06);
    }

    .stat-blue .stat-value{ color:#2563eb; }
    .stat-blue .stat-icon{
        background:linear-gradient(135deg,#dbeafe,#eff6ff);
        color:#2563eb;
    }

    .stat-green .stat-value{ color:#16a34a; }
    .stat-green .stat-icon{
        background:linear-gradient(135deg,#dcfce7,#f0fdf4);
        color:#16a34a;
    }

    .stat-red .stat-value{ color:#dc2626; }
    .stat-red .stat-icon{
        background:linear-gradient(135deg,#fee2e2,#fef2f2);
        color:#dc2626;
    }

    .stat-cyan .stat-value{ color:#0891b2; }
    .stat-cyan .stat-icon{
        background:linear-gradient(135deg,#cffafe,#ecfeff);
        color:#0891b2;
    }

    .stat-amber .stat-value{ color:#d97706; }
    .stat-amber .stat-icon{
        background:linear-gradient(135deg,#fef3c7,#fff7ed);
        color:#d97706;
    }

    .stat-footer{
        margin-top:14px;
        padding-top:12px;
        border-top:1px solid #eef2f7;
        font-size:.82rem;
        font-weight:700;
        color:#6b7280;
    }

    .dashboard-main-card{
        border:0;
        border-radius:28px;
        background:#fff;
        box-shadow:var(--db-shadow);
        overflow:hidden;
    }

    .dashboard-main-card .card-header{
        background:#fff;
        border:0;
        padding:24px 24px 0;
    }

    .dashboard-main-card .card-body{
        padding:22px 24px 24px;
    }

    .section-title{
        font-size:1.15rem;
        font-weight:900;
        color:#111827;
        margin-bottom:4px;
    }

    .section-subtitle{
        color:#6b7280;
        font-size:.9rem;
        margin-bottom:0;
    }

    .recent-table{
        margin-bottom:0;
        min-width:860px;
    }

    .recent-table thead th{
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

    .recent-table tbody td{
        padding:18px 14px;
        vertical-align:middle;
        border-bottom:1px solid #eef2f7;
    }

    .recent-row:hover{
        background:#fafdf8;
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

    .person-wrap{
        display:flex;
        align-items:center;
        gap:12px;
    }

    .person-avatar{
        width:42px;
        height:42px;
        border-radius:14px;
        background:linear-gradient(135deg,#f3fde7,#ffffff);
        border:1px solid #dbe8cf;
        color:var(--db-accent-dark);
        display:inline-flex;
        align-items:center;
        justify-content:center;
        font-size:1rem;
        flex-shrink:0;
        box-shadow:0 6px 16px rgba(0,0,0,.04);
    }

    .date-chip{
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
        white-space:nowrap;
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
        color:var(--db-accent-dark);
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

    @media (max-width:768px){
        .dashboard-title{
            font-size:1.6rem;
        }

        .stat-card .card-body,
        .dashboard-main-card .card-body{
            padding:18px;
        }

        .dashboard-main-card .card-header{
            padding:20px 18px 0;
        }

        .stat-value{
            font-size:1.7rem;
        }
    }
</style>
CSS;

ob_start();
?>

<div class="dashboard-page">

    <div class="dashboard-topbar">
        <div>
            <h1 class="dashboard-title">Dashboard</h1>
            <p class="dashboard-subtitle">Overview of vehicle rentals, customers, and transactions</p>
        </div>

        <div>
            <span class="dashboard-chip">
                <i class="bi bi-speedometer2"></i>
                System Overview
            </span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-4 col-xxl">
            <div class="card stat-card stat-blue">
                <div class="card-body">
                    <div class="stat-top">
                        <div>
                            <div class="stat-label">Total Vehicles</div>
                            <h2 class="stat-value">{{ $totalVehicles }}</h2>
                        </div>
                        <span class="stat-icon">
                            <i class="bi bi-car-front-fill"></i>
                        </span>
                    </div>
                    <div class="stat-footer">All registered vehicles in the system</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4 col-xxl">
            <div class="card stat-card stat-green">
                <div class="card-body">
                    <div class="stat-top">
                        <div>
                            <div class="stat-label">Available Vehicles</div>
                            <h2 class="stat-value">{{ $availableVehicles }}</h2>
                        </div>
                        <span class="stat-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </span>
                    </div>
                    <div class="stat-footer">Ready for rental booking</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4 col-xxl">
            <div class="card stat-card stat-red">
                <div class="card-body">
                    <div class="stat-top">
                        <div>
                            <div class="stat-label">Rented Vehicles</div>
                            <h2 class="stat-value">{{ $rentedVehicles }}</h2>
                        </div>
                        <span class="stat-icon">
                            <i class="bi bi-x-circle-fill"></i>
                        </span>
                    </div>
                    <div class="stat-footer">Currently not available for booking</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4 col-xxl">
            <div class="card stat-card stat-cyan">
                <div class="card-body">
                    <div class="stat-top">
                        <div>
                            <div class="stat-label">Total Customers</div>
                            <h2 class="stat-value">{{ $totalCustomers }}</h2>
                        </div>
                        <span class="stat-icon">
                            <i class="bi bi-people-fill"></i>
                        </span>
                    </div>
                    <div class="stat-footer">Registered renters in the system</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4 col-xxl">
            <div class="card stat-card stat-amber">
                <div class="card-body">
                    <div class="stat-top">
                        <div>
                            <div class="stat-label">Active Rentals</div>
                            <h2 class="stat-value">{{ $activeRentals }}</h2>
                        </div>
                        <span class="stat-icon">
                            <i class="bi bi-receipt-cutoff"></i>
                        </span>
                    </div>
                    <div class="stat-footer">Ongoing rental transactions</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card dashboard-main-card">
        <div class="card-header">
            <h5 class="section-title">Recent Rentals</h5>
            <p class="section-subtitle">Latest rental transactions processed in the system</p>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table recent-table align-middle">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Processed By</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentRentals as $rental)
                            <tr class="recent-row">
                                <td>
                                    <div class="person-wrap">
                                        <span class="person-avatar">
                                            <i class="bi bi-person-fill"></i>
                                        </span>
                                        <div>
                                            <div class="main-text">{{ $rental->customer->full_name }}</div>
                                            <div class="sub-text">Customer</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="main-text">{{ $rental->vehicle->vehicle_name }}</div>
                                    <div class="sub-text">Vehicle record</div>
                                </td>

                                <td>
                                    <div class="main-text">{{ $rental->user->name }}</div>
                                    <div class="sub-text">Processed by user</div>
                                </td>

                                <td>
                                    <span class="date-chip">
                                        <i class="bi bi-calendar3"></i>
                                        {{ $rental->created_at->format('M d, Y h:i A') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i class="bi bi-receipt"></i>
                                        </div>
                                        <div class="empty-state-title">No recent rentals found</div>
                                        <p class="empty-state-text">There are no rental transactions recorded yet.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php
$content = ob_get_clean();
?>

@extends('layouts.app-custom')

@section('content')
    {!! $style !!}
    {!! $content !!}
@endsection