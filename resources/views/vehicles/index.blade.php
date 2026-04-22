@extends('layouts.app-custom')

@section('content')

<style>
    :root{
        --vr-accent:#84cc16;
        --vr-accent-dark:#65a30d;
        --vr-accent-soft:#f7fee7;
        --vr-text:#111827;
        --vr-muted:#6b7280;
        --vr-line:#e5e7eb;
        --vr-card:#ffffff;
        --vr-shadow:0 12px 30px rgba(15,23,42,.07);
    }

    .vehicles-page{
        max-width: 1450px;
        margin: 0 auto;
    }

    .vehicles-topbar{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:16px;
        flex-wrap:wrap;
        margin-bottom:20px;
    }

    .vehicles-title{
        font-size:2rem;
        font-weight:900;
        color:var(--vr-text);
        margin-bottom:4px;
    }

    .vehicles-subtitle{
        color:var(--vr-muted);
        margin-bottom:0;
    }

    .vehicles-toolbar{
        background:linear-gradient(135deg,#f7fff0,#ffffff);
        border:1px solid #e6efdc;
        border-radius:28px;
        padding:18px 20px;
        box-shadow:var(--vr-shadow);
        margin-bottom:24px;
    }

    .type-scroll{
        display:flex;
        align-items:center;
        gap:14px;
        flex-wrap:wrap;
    }

    .type-chip{
        min-width:96px;
        text-decoration:none;
        color:#4b5563;
        border:1px solid #dfe7d6;
        background:#fff;
        border-radius:20px;
        padding:12px 14px;
        display:flex;
        flex-direction:column;
        align-items:center;
        justify-content:center;
        gap:6px;
        transition:.2s ease;
        box-shadow:0 6px 16px rgba(0,0,0,.04);
    }

    .type-chip:hover{
        transform:translateY(-2px);
        border-color:var(--vr-accent);
        color:var(--vr-text);
        box-shadow:0 12px 20px rgba(132,204,22,.12);
    }

    .type-chip.active{
        border-color:var(--vr-accent);
        background:linear-gradient(180deg,#ffffff,#f4fde9);
        color:var(--vr-accent-dark);
        font-weight:800;
    }

    .type-chip i{
        font-size:1.55rem;
        line-height:1;
    }

    .type-chip span{
        font-size:.83rem;
        text-align:center;
        line-height:1.2;
        font-weight:700;
    }

    .filter-launch-btn{
        border-radius:18px;
        padding:12px 18px;
        font-weight:800;
        border:1px solid #d8e3ce;
        background:#fff;
        color:#111827;
        display:inline-flex;
        align-items:center;
        gap:10px;
        box-shadow:0 6px 16px rgba(0,0,0,.04);
    }

    .filter-launch-btn:hover{
        border-color:var(--vr-accent);
        background:#fbfff6;
    }

    .count-chip{
        display:inline-flex;
        align-items:center;
        gap:8px;
        border-radius:999px;
        background:#fff;
        border:1px solid #e5eedc;
        padding:8px 14px;
        color:#4b5563;
        font-size:.9rem;
        font-weight:700;
    }

    .admin-table-card,
    .empty-card,
    .vehicle-grid-card{
        border:0;
        border-radius:28px;
        background:#fff;
        box-shadow:var(--vr-shadow);
        overflow:hidden;
    }

    .admin-table-card .card-body,
    .empty-card .card-body{
        padding:22px;
    }

    .vehicles-table thead th{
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

    .vehicles-table tbody td{
        padding:16px 14px;
        vertical-align:middle;
        border-bottom:1px solid #eef2f7;
    }

    .admin-clickable-row{
        cursor:pointer;
        transition:.18s ease;
    }

    .admin-clickable-row:hover{
        background:#fafdf8;
    }

    .table-thumb{
        width:78px;
        height:58px;
        object-fit:cover;
        border-radius:12px;
        box-shadow:0 6px 14px rgba(0,0,0,.08);
    }

    .mini-main{
        font-weight:800;
        color:#111827;
        line-height:1.25;
    }

    .mini-sub{
        color:#6b7280;
        font-size:.82rem;
        line-height:1.35;
        margin-top:4px;
    }

    .click-view-hint{
        color:var(--vr-accent-dark);
        font-size:.76rem;
        font-weight:800;
        margin-top:6px;
    }

    .price-text{
        font-weight:900;
        color:#2563eb;
        white-space:nowrap;
    }

    .status-badge{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding:8px 12px;
        border-radius:999px;
        font-size:.78rem;
        font-weight:900;
        min-width:90px;
    }

    .status-available{
        background:#dcfce7;
        color:#166534;
    }

    .status-rented{
        background:#fee2e2;
        color:#b91c1c;
    }

    .status-maintenance{
        background:#fef3c7;
        color:#92400e;
    }

    .vehicle-card-link{
        text-decoration:none;
        color:inherit;
    }

    .vehicle-grid-card{
        transition:.22s ease;
        height:100%;
    }

    .vehicle-grid-card:hover{
        transform:translateY(-5px);
        box-shadow:0 16px 34px rgba(15,23,42,.12);
    }

    .vehicle-image{
        height:210px;
        object-fit:cover;
        width:100%;
    }

    .vehicle-image-wrap{
        position:relative;
        overflow:hidden;
    }

    .vehicle-card-body{
        padding:20px;
    }

    .vehicle-name{
        font-size:1.2rem;
        font-weight:900;
        color:#111827;
        margin-bottom:4px;
        line-height:1.2;
    }

    .vehicle-brand{
        color:#6b7280;
        font-size:.92rem;
        margin-bottom:10px;
    }

    .vehicle-info-row{
        color:#4b5563;
        font-size:.88rem;
        margin-bottom:6px;
    }

    .vehicle-meta-grid{
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:10px;
        margin:14px 0 16px;
    }

    .vehicle-meta-box{
        border:1px solid #e7eedf;
        background:#fafdf8;
        border-radius:14px;
        padding:10px 12px;
    }

    .vehicle-meta-label{
        color:#6b7280;
        font-size:.75rem;
        margin-bottom:4px;
    }

    .vehicle-meta-value{
        color:#111827;
        font-size:.88rem;
        font-weight:800;
        line-height:1.2;
    }

    .vehicle-price{
        font-size:1.2rem;
        font-weight:900;
        color:var(--vr-accent-dark);
    }

    .vehicle-price small{
        color:#6b7280;
        font-size:.85rem;
        font-weight:700;
    }

    .employee-actions{
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:10px;
        margin-top:16px;
    }

    .view-details-btn{
        border-radius:14px;
        padding:10px 14px;
        font-weight:800;
    }

    .filter-panel.offcanvas{
        width:min(420px, 100%);
        background:#f8faf7;
    }

    .filter-panel .offcanvas-header{
        padding:20px 20px 12px;
        border-bottom:1px solid #e5eedc;
        background:#fff;
    }

    .filter-panel .offcanvas-title{
        font-size:1.2rem;
        font-weight:900;
        color:#111827;
    }

    .filter-panel .offcanvas-body{
        padding:18px 18px 22px;
    }

    .filter-card{
        background:#fff;
        border:1px solid #e6ecdf;
        border-radius:22px;
        padding:16px;
        box-shadow:0 8px 18px rgba(15,23,42,.04);
        margin-bottom:14px;
    }

    .filter-section-title{
        font-size:.92rem;
        font-weight:900;
        color:#111827;
        margin-bottom:12px;
    }

    .filter-select,
    .filter-input{
        border-radius:14px;
        min-height:48px;
        border:1px solid #d8e2cf;
        box-shadow:none;
    }

    .filter-select:focus,
    .filter-input:focus{
        border-color:var(--vr-accent);
        box-shadow:0 0 0 4px rgba(132,204,22,.12);
    }

    .option-grid{
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:10px;
    }

    .option-grid.option-grid-3{
        grid-template-columns:repeat(3,minmax(0,1fr));
    }

    .option-grid.option-grid-4{
        grid-template-columns:repeat(4,minmax(0,1fr));
    }

    .type-option{
        position:relative;
    }

    .type-option input,
    .toggle-option input,
    .checkbox-option input{
        position:absolute;
        opacity:0;
        pointer-events:none;
    }

    .type-option label{
        width:100%;
        min-height:86px;
        border:1px solid #d9e3d0;
        border-radius:16px;
        background:#fff;
        display:flex;
        flex-direction:column;
        align-items:center;
        justify-content:center;
        gap:6px;
        font-size:.77rem;
        font-weight:800;
        color:#4b5563;
        text-align:center;
        padding:10px;
        transition:.2s ease;
        cursor:pointer;
    }

    .type-option label i{
        font-size:1.35rem;
    }

    .type-option input:checked + label{
        border-color:var(--vr-accent);
        background:linear-gradient(180deg,#ffffff,#f4fde9);
        color:var(--vr-accent-dark);
        box-shadow:0 0 0 4px rgba(132,204,22,.10);
    }

    .toggle-option label{
        width:100%;
        min-height:44px;
        border:1px solid #d7e1ce;
        border-radius:12px;
        background:#fff;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:.8rem;
        font-weight:800;
        color:#4b5563;
        cursor:pointer;
        transition:.2s ease;
        padding:0 10px;
        text-align:center;
    }

    .toggle-option input:checked + label{
        border-color:var(--vr-accent);
        background:#ecfccb;
        color:#3f6212;
        box-shadow:0 0 0 4px rgba(132,204,22,.10);
    }

    .checkbox-list{
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:10px 14px;
    }

    .checkbox-option label{
        display:flex;
        align-items:flex-start;
        gap:10px;
        font-size:.84rem;
        line-height:1.35;
        color:#374151;
        cursor:pointer;
    }

    .fake-box{
        width:18px;
        height:18px;
        border-radius:6px;
        border:1.5px solid #cbd5c1;
        background:#fff;
        flex-shrink:0;
        margin-top:1px;
        position:relative;
        transition:.2s ease;
    }

    .checkbox-option input:checked + label .fake-box{
        background:var(--vr-accent);
        border-color:var(--vr-accent);
    }

    .checkbox-option input:checked + label .fake-box::after{
        content:"";
        position:absolute;
        left:5px;
        top:2px;
        width:5px;
        height:9px;
        border:2px solid #fff;
        border-top:0;
        border-left:0;
        transform:rotate(45deg);
    }

    .budget-row{
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:10px;
    }

    .filter-footer{
        position:sticky;
        bottom:0;
        background:#f8faf7;
        padding-top:10px;
    }

    .filter-footer-inner{
        display:flex;
        gap:10px;
        background:#f8faf7;
    }

    .filter-reset-btn,
    .filter-apply-btn{
        flex:1;
        min-height:50px;
        border-radius:16px;
        font-weight:900;
    }

    .filter-apply-btn{
        background:linear-gradient(135deg,var(--vr-accent),#a3e635);
        border:0;
        color:#111827;
        box-shadow:0 14px 22px rgba(132,204,22,.18);
    }

    .filter-apply-btn:hover{
        background:linear-gradient(135deg,#7fb61a,#95d429);
        color:#111827;
    }

    .active-filters-bar{
        display:flex;
        gap:8px;
        flex-wrap:wrap;
        margin-bottom:16px;
    }

    .active-filter-pill{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:8px 12px;
        border-radius:999px;
        background:#fff;
        border:1px solid #e5eedc;
        color:#4b5563;
        font-size:.82rem;
        font-weight:800;
        box-shadow:0 6px 14px rgba(0,0,0,.04);
    }

    @media (max-width: 991px){
        .vehicles-topbar{
            align-items:stretch;
        }

        .type-scroll{
            gap:10px;
        }

        .type-chip{
            min-width:84px;
            padding:10px 12px;
        }
    }

    @media (max-width: 767px){
        .option-grid.option-grid-4{
            grid-template-columns:repeat(2,minmax(0,1fr));
        }

        .checkbox-list{
            grid-template-columns:1fr;
        }

        .vehicle-meta-grid{
            grid-template-columns:1fr;
        }
    }
</style>

@php
    $selectedPolicies = (array) request()->input('policies', []);
    $selectedFeatures = (array) request()->input('features', []);
@endphp

<div class="vehicles-page">

    <div class="vehicles-topbar">
        <div>
            <h1 class="vehicles-title">Vehicles</h1>
            <p class="vehicles-subtitle">Manage vehicle records and rental availability</p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="count-chip">
                <i class="bi bi-car-front"></i>
                {{ $vehicles->total() ?? $vehicles->count() }} vehicle(s)
            </span>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('vehicles.create') }}" class="btn btn-primary rounded-4 px-4 fw-bold">
                    + Add Vehicle
                </a>
            @endif
        </div>
    </div>

    <div class="vehicles-toolbar">
        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
            <div class="type-scroll">
                <a href="{{ route('vehicles.index', request()->except(['page', 'type'])) }}"
                   class="type-chip {{ request()->filled('type') ? '' : 'active' }}">
                    <i class="bi bi-grid"></i>
                    <span>Any</span>
                </a>

                @foreach($types as $type)
                    @if(strtolower(trim($type->name)) !== 'any')
                        <a href="{{ route('vehicles.index', array_merge(request()->except('page'), ['type' => $type->id])) }}"
                           class="type-chip {{ (string) request()->type === (string) $type->id ? 'active' : '' }}">
                            <i class="bi bi-car-front"></i>
                            <span>{{ $type->name }}</span>
                        </a>
                    @endif
                @endforeach
            </div>

            <button class="filter-launch-btn"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#vehicleFiltersPanel"
                    aria-controls="vehicleFiltersPanel">
                <i class="bi bi-sliders2"></i>
                <span>Filters</span>
            </button>
        </div>
    </div>

    <div class="active-filters-bar">
        @if(request()->type)
            <span class="active-filter-pill">Type: {{ optional($types->firstWhere('id', request()->type))->name }}</span>
        @endif
        @if(request()->make)
            <span class="active-filter-pill">Make: {{ request()->make }}</span>
        @endif
        @if(request()->transmission)
            <span class="active-filter-pill">Transmission: {{ request()->transmission }}</span>
        @endif
        @if(request()->fuel_type)
            <span class="active-filter-pill">Fuel: {{ request()->fuel_type }}</span>
        @endif
        @if(request()->delivery_method)
            <span class="active-filter-pill">Delivery: {{ request()->delivery_method }}</span>
        @endif
        @if(request()->min_budget || request()->max_budget)
            <span class="active-filter-pill">
                Budget:
                {{ request()->min_budget ? '₱' . number_format((float) request()->min_budget, 0) : 'Any' }}
                -
                {{ request()->max_budget ? '₱' . number_format((float) request()->max_budget, 0) : 'Any' }}
            </span>
        @endif
    </div>

    @if(auth()->user()->role === 'admin')
        <div class="card admin-table-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table vehicles-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Vehicle</th>
                                <th>Type / Specs</th>
                                <th>Plate Number</th>
                                <th>Price / Day</th>
                                <th>Rental Guide</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($vehicles as $vehicle)
                                <tr class="admin-clickable-row"
                                    data-href="{{ route('vehicles.show', $vehicle) }}">
                                    <td style="width:90px;">
                                        @php
                                            $cover = $vehicle->images->first()->image_path ?? $vehicle->image ?? null;
                                        @endphp

                                        @if($cover)
                                            <img
                                                src="{{ asset('storage/' . $cover) }}"
                                                alt="Vehicle Image"
                                                class="table-thumb"
                                            >
                                        @else
                                            <div class="mini-sub">No image</div>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="mini-main">{{ $vehicle->vehicle_name }}</div>
                                        <div class="mini-sub">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
                                        <div class="mini-sub">{{ $vehicle->color ?? '-' }}</div>
                                        <div class="click-view-hint">Click row to view details</div>
                                    </td>

                                    <td>
                                        <div class="mini-main">{{ $vehicle->carType->name ?? '-' }}</div>
                                        <div class="mini-sub">{{ $vehicle->seats ? $vehicle->seats . '-Seater' : '-' }}</div>
                                        <div class="mini-sub">{{ $vehicle->transmission ?? '-' }}</div>
                                        <div class="mini-sub">{{ $vehicle->fuel_type ?? '-' }}</div>
                                    </td>

                                    <td class="mini-main">{{ $vehicle->plate_number }}</td>

                                    <td>
                                        <span class="price-text">
                                            ₱{{ number_format($vehicle->rental_price_per_day, 2) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="mini-sub">
                                            <div>Min: {{ $vehicle->min_rental_days ?? 1 }} day(s)</div>
                                            <div>Max: {{ $vehicle->max_rental_days ?? 5 }} day(s)</div>
                                        </div>
                                    </td>

                                    <td>
                                        @if($vehicle->status === 'available')
                                            <span class="status-badge status-available">Available</span>
                                        @elseif($vehicle->status === 'rented')
                                            <span class="status-badge status-rented">Rented</span>
                                        @else
                                            <span class="status-badge status-maintenance">Maintenance</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">
                                        No vehicles found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $vehicles->links() }}
                </div>
            </div>
        </div>
    @else
        <div class="row g-4">
            @forelse($vehicles as $vehicle)
                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('vehicles.show', $vehicle) }}" class="vehicle-card-link">
                        <div class="card vehicle-grid-card">
                            <div class="vehicle-image-wrap">
                                @php
                                    $cover = $vehicle->images->first()->image_path ?? $vehicle->image ?? null;
                                @endphp

                                @if($cover)
                                    <img
                                        src="{{ asset('storage/' . $cover) }}"
                                        alt="Vehicle Image"
                                        class="vehicle-image"
                                    >
                                @else
                                    <div class="vehicle-image d-flex align-items-center justify-content-center bg-light text-muted">
                                        No image
                                    </div>
                                @endif
                            </div>

                            <div class="vehicle-card-body">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <div class="vehicle-name">{{ $vehicle->vehicle_name }}</div>
                                        <div class="vehicle-brand">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
                                    </div>

                                    @if($vehicle->status === 'available')
                                        <span class="status-badge status-available">Available</span>
                                    @elseif($vehicle->status === 'rented')
                                        <span class="status-badge status-rented">Rented</span>
                                    @else
                                        <span class="status-badge status-maintenance">Maintenance</span>
                                    @endif
                                </div>

                                <div class="vehicle-meta-grid">
                                    <div class="vehicle-meta-box">
                                        <div class="vehicle-meta-label">Type</div>
                                        <div class="vehicle-meta-value">{{ $vehicle->carType->name ?? '-' }}</div>
                                    </div>

                                    <div class="vehicle-meta-box">
                                        <div class="vehicle-meta-label">Capacity</div>
                                        <div class="vehicle-meta-value">{{ $vehicle->seats ? $vehicle->seats . '-Seater' : '-' }}</div>
                                    </div>

                                    <div class="vehicle-meta-box">
                                        <div class="vehicle-meta-label">Transmission</div>
                                        <div class="vehicle-meta-value">{{ $vehicle->transmission ?? '-' }}</div>
                                    </div>

                                    <div class="vehicle-meta-box">
                                        <div class="vehicle-meta-label">Fuel</div>
                                        <div class="vehicle-meta-value">{{ $vehicle->fuel_type ?? '-' }}</div>
                                    </div>
                                </div>

                                <div class="vehicle-info-row">
                                    <strong>Plate:</strong> {{ $vehicle->plate_number }}
                                </div>

                                <div class="vehicle-info-row">
                                    <strong>Rental Guide:</strong>
                                    {{ $vehicle->min_rental_days ?? 1 }} to {{ $vehicle->max_rental_days ?? 5 }} day(s)
                                </div>

                                <div class="employee-actions">
                                    <div class="vehicle-price">
                                        ₱{{ number_format($vehicle->rental_price_per_day, 2) }}
                                        <small>/ day</small>
                                    </div>

                                    <span class="btn btn-outline-success view-details-btn">
                                        View Details
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="card empty-card">
                        <div class="card-body text-center text-muted py-5">
                            No vehicles found.
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $vehicles->links() }}
        </div>
    @endif
</div>

<form method="GET" action="{{ route('vehicles.index') }}">
    <div class="offcanvas offcanvas-end filter-panel" tabindex="-1" id="vehicleFiltersPanel" aria-labelledby="vehicleFiltersPanelLabel">
        <div class="offcanvas-header">
            <div>
                <h5 class="offcanvas-title mb-1" id="vehicleFiltersPanelLabel">Filters</h5>
                <div class="text-muted small">Refine vehicle search using your preferred options.</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body">

            <div class="filter-card">
                <div class="filter-section-title">Car Make</div>
                <input
                    type="text"
                    name="make"
                    value="{{ request('make') }}"
                    class="form-control filter-input"
                    placeholder="Enter car make"
                >
            </div>

            <div class="filter-card">
                <div class="filter-section-title">Car Type</div>
                <div class="option-grid">
                    <div class="type-option">
                        <input
                            type="radio"
                            id="type_option_any"
                            name="type"
                            value=""
                            {{ request()->filled('type') ? '' : 'checked' }}
                        >
                        <label for="type_option_any">
                            <i class="bi bi-grid"></i>
                            <span>Any</span>
                        </label>
                    </div>

                    @foreach($types as $type)
                        @if(strtolower(trim($type->name)) !== 'any')
                            <div class="type-option">
                                <input
                                    type="radio"
                                    id="type_option_{{ $type->id }}"
                                    name="type"
                                    value="{{ $type->id }}"
                                    {{ (string) request('type') === (string) $type->id ? 'checked' : '' }}
                                >
                                <label for="type_option_{{ $type->id }}">
                                    <i class="bi bi-car-front"></i>
                                    <span>{{ $type->name }}</span>
                                </label>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="filter-card">
                <div class="filter-section-title">Transmission</div>
                <div class="option-grid option-grid-3">
                    @foreach(['Any', 'A/T', 'M/T'] as $transmission)
                        @php
                            $transVal = $transmission === 'Any' ? '' : $transmission;
                        @endphp
                        <div class="toggle-option">
                            <input
                                type="radio"
                                id="trans_{{ \Illuminate\Support\Str::slug($transmission) }}"
                                name="transmission"
                                value="{{ $transVal }}"
                                {{ request('transmission', '') === $transVal ? 'checked' : '' }}
                            >
                            <label for="trans_{{ \Illuminate\Support\Str::slug($transmission) }}">{{ $transmission }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="filter-card">
                <div class="filter-section-title">Fuel Type</div>
                <div class="option-grid option-grid-4">
                    @foreach(['Gas', 'Diesel', 'Electric', 'Hybrid'] as $fuel)
                        <div class="toggle-option">
                            <input
                                type="radio"
                                id="fuel_{{ \Illuminate\Support\Str::slug($fuel) }}"
                                name="fuel_type"
                                value="{{ $fuel }}"
                                {{ request('fuel_type') === $fuel ? 'checked' : '' }}
                            >
                            <label for="fuel_{{ \Illuminate\Support\Str::slug($fuel) }}">{{ $fuel }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="filter-card">
                <div class="filter-section-title">Seats</div>
                <div class="option-grid option-grid-4">
                    @foreach([2,4,5,7,8,10,12,14] as $seat)
                        <div class="toggle-option">
                            <input
                                type="radio"
                                id="seat_{{ $seat }}"
                                name="seats"
                                value="{{ $seat }}"
                                {{ request('seats') == $seat ? 'checked' : '' }}
                            >
                            <label for="seat_{{ $seat }}">{{ $seat }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="filter-card">
                <div class="filter-section-title">Budget</div>
                <div class="budget-row">
                    <input
                        type="number"
                        name="min_budget"
                        value="{{ request('min_budget') }}"
                        class="form-control filter-input"
                        placeholder="Min budget"
                    >
                    <input
                        type="number"
                        name="max_budget"
                        value="{{ request('max_budget') }}"
                        class="form-control filter-input"
                        placeholder="Max budget"
                    >
                </div>
            </div>

            <div class="filter-card">
                <div class="filter-section-title">Delivery Method</div>
                <select name="delivery_method" class="form-select filter-select">
                    <option value="">Select preferred delivery method</option>
                    <option value="Customer Pickup" {{ request('delivery_method') === 'Customer Pickup' ? 'selected' : '' }}>Customer Pickup</option>
                    <option value="Vehicle Delivery" {{ request('delivery_method') === 'Vehicle Delivery' ? 'selected' : '' }}>Vehicle Delivery</option>
                    <option value="Guest Pickup & Guest Return" {{ request('delivery_method') === 'Guest Pickup & Guest Return' ? 'selected' : '' }}>Guest Pickup & Guest Return</option>
                </select>
            </div>

            <div class="filter-card">
                <div class="filter-section-title">Advance Notice</div>
                <div class="option-grid option-grid-4">
                    @foreach(['Any','30 mins','1 hour','3 hours','Other'] as $notice)
                        @php
                            $noticeVal = $notice === 'Any' ? '' : $notice;
                        @endphp
                        <div class="toggle-option">
                            <input
                                type="radio"
                                id="notice_{{ \Illuminate\Support\Str::slug($notice) }}"
                                name="advance_notice"
                                value="{{ $noticeVal }}"
                                {{ request('advance_notice', '') === $noticeVal ? 'checked' : '' }}
                            >
                            <label for="notice_{{ \Illuminate\Support\Str::slug($notice) }}">{{ $notice }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="filter-card">
                <div class="filter-section-title">Car Policies</div>
                <div class="checkbox-list">
                    @foreach([
                        'Clean As You Go (CLAYGO)',
                        'No Littering',
                        'No eating or drinking inside',
                        'No inter-island travel',
                        'No off-roading or driving through flooded areas',
                        'No pets allowed',
                        'No vaping/smoking'
                    ] as $policy)
                        @php
                            $policyId = 'policy_' . \Illuminate\Support\Str::slug($policy);
                        @endphp
                        <div class="checkbox-option">
                            <input
                                type="checkbox"
                                id="{{ $policyId }}"
                                name="policies[]"
                                value="{{ $policy }}"
                                {{ in_array($policy, $selectedPolicies) ? 'checked' : '' }}
                            >
                            <label for="{{ $policyId }}">
                                <span class="fake-box"></span>
                                <span>{{ $policy }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="filter-card">
                <div class="filter-section-title">Car Features</div>
                <div class="checkbox-list">
                    @foreach([
                        'AUX input',
                        'All-wheel drive',
                        'Android auto',
                        'Apple Carplay',
                        'Autosweep',
                        'Backup camera',
                        'Bike rack',
                        'Blind spot warning',
                        'Bluetooth',
                        'Child seat',
                        'Convertible',
                        'Easytrip',
                        'GPS',
                        'Keyless entry',
                        'Pet-friendly',
                        'Sunroof',
                        'USB Charger',
                        'USB input',
                        'Wheelchair accessible'
                    ] as $feature)
                        @php
                            $featureId = 'feature_' . \Illuminate\Support\Str::slug($feature);
                        @endphp
                        <div class="checkbox-option">
                            <input
                                type="checkbox"
                                id="{{ $featureId }}"
                                name="features[]"
                                value="{{ $feature }}"
                                {{ in_array($feature, $selectedFeatures) ? 'checked' : '' }}
                            >
                            <label for="{{ $featureId }}">
                                <span class="fake-box"></span>
                                <span>{{ $feature }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="filter-footer">
                <div class="filter-footer-inner">
                    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary filter-reset-btn">
                        Reset All
                    </a>
                    <button type="submit" class="btn filter-apply-btn">
                        Apply Filters
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    document.querySelectorAll('.admin-clickable-row').forEach(function(row) {
        row.addEventListener('click', function() {
            const href = this.dataset.href;
            if (href) {
                window.location.href = href;
            }
        });
    });
</script>

@endsection