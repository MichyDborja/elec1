@extends('layouts.app-custom')

@section('content')

<style>
    :root{
        --ev-accent:#84cc16;
        --ev-accent-dark:#65a30d;
        --ev-accent-soft:#f7fee7;
        --ev-text:#111827;
        --ev-muted:#6b7280;
        --ev-line:#e5e7eb;
        --ev-card:#ffffff;
        --ev-shadow:0 14px 34px rgba(15,23,42,.07);
    }

    .edit-vehicle-page{
        max-width:1300px;
        margin:0 auto;
    }

    .edit-vehicle-topbar{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:16px;
        flex-wrap:wrap;
        margin-bottom:22px;
    }

    .edit-vehicle-title{
        font-size:2rem;
        font-weight:900;
        color:var(--ev-text);
        margin-bottom:4px;
    }

    .edit-vehicle-subtitle{
        color:var(--ev-muted);
        margin-bottom:0;
    }

    .back-btn{
        border-radius:16px;
        padding:10px 18px;
        font-weight:800;
        box-shadow:0 6px 16px rgba(0,0,0,.04);
    }

    .form-main-card{
        border:0;
        border-radius:30px;
        background:var(--ev-card);
        box-shadow:var(--ev-shadow);
        overflow:hidden;
    }

    .form-main-card .card-body{
        padding:26px;
    }

    .form-section{
        border:1px solid #edf1ea;
        border-radius:24px;
        padding:20px;
        background:linear-gradient(180deg,#ffffff 0%,#fbfdf9 100%);
        margin-bottom:18px;
    }

    .form-section-title{
        font-size:1.05rem;
        font-weight:900;
        color:#111827;
        margin-bottom:16px;
        display:flex;
        align-items:center;
        gap:10px;
    }

    .form-section-title::before{
        content:"";
        width:10px;
        height:10px;
        border-radius:999px;
        background:linear-gradient(135deg,var(--ev-accent),#bef264);
        box-shadow:0 0 0 6px rgba(132,204,22,.10);
    }

    .form-label{
        font-weight:800 !important;
        color:#374151;
        margin-bottom:8px;
    }

    .form-control,
    .form-select{
        min-height:54px;
        border-radius:16px;
        border:1px solid #d8e3ce;
        box-shadow:none;
    }

    textarea.form-control{
        min-height:110px;
        resize:vertical;
    }

    .form-control:focus,
    .form-select:focus{
        border-color:var(--ev-accent);
        box-shadow:0 0 0 4px rgba(132,204,22,.10);
    }

    .choice-grid{
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:12px;
    }

    .choice-grid.choice-grid-2{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }

    .choice-input{
        display:none;
    }

    .choice-label{
        min-height:58px;
        border-radius:16px;
        border:1px solid #d8e3ce;
        background:#fff;
        display:flex;
        align-items:center;
        justify-content:center;
        gap:10px;
        text-align:center;
        font-weight:800;
        color:#374151;
        cursor:pointer;
        transition:.2s ease;
        padding:10px 14px;
    }

    .choice-label:hover{
        border-color:var(--ev-accent);
        background:#fbfff6;
    }

    .choice-input:checked + .choice-label{
        border-color:var(--ev-accent);
        background:linear-gradient(135deg,#f3fde7,#ffffff);
        color:#111827;
        box-shadow:0 0 0 4px rgba(132,204,22,.10);
    }

    .multi-grid{
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:12px;
    }

    .multi-option{
        position:relative;
    }

    .multi-option input{
        display:none;
    }

    .multi-option label{
        min-height:66px;
        border-radius:18px;
        border:1px solid #d9e3d0;
        background:#fff;
        display:flex;
        align-items:center;
        gap:10px;
        padding:12px 14px;
        font-weight:800;
        color:#374151;
        cursor:pointer;
        transition:.2s ease;
        line-height:1.25;
    }

    .multi-option label i{
        width:34px;
        height:34px;
        border-radius:12px;
        background:#f3fde7;
        color:var(--ev-accent-dark);
        display:inline-flex;
        align-items:center;
        justify-content:center;
        flex-shrink:0;
        font-size:1rem;
    }

    .multi-option label:hover{
        border-color:var(--ev-accent);
        background:#fbfff6;
        transform:translateY(-1px);
    }

    .multi-option input:checked + label{
        border-color:var(--ev-accent);
        background:linear-gradient(135deg,#f3fde7,#ffffff);
        color:#111827;
        box-shadow:0 0 0 4px rgba(132,204,22,.10);
    }

    .upload-box{
        border:2px dashed #d9e3d0;
        border-radius:22px;
        background:#fbfdf9;
        padding:20px;
    }

    .upload-note{
        font-size:.9rem;
        color:#6b7280;
        margin-top:8px;
    }

    .current-images-grid{
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:14px;
    }

    .current-image-card{
        border:1px solid #e5ebdf;
        border-radius:18px;
        overflow:hidden;
        background:#fff;
        box-shadow:0 8px 18px rgba(0,0,0,.04);
    }

    .current-image-card img{
        width:100%;
        height:170px;
        object-fit:cover;
        display:block;
    }

    .current-image-label{
        padding:10px 12px;
        font-size:.82rem;
        font-weight:700;
        color:#4b5563;
        text-align:center;
        background:#fbfdf9;
    }

    .actions-row{
        display:flex;
        gap:12px;
        flex-wrap:wrap;
        margin-top:8px;
    }

    .save-btn{
        min-width:170px;
        min-height:54px;
        border-radius:16px;
        border:0;
        background:linear-gradient(135deg,var(--ev-accent),#a3e635);
        color:#111827;
        font-weight:900;
        box-shadow:0 14px 24px rgba(132,204,22,.18);
    }

    .save-btn:hover{
        background:linear-gradient(135deg,#7fb61a,#95d429);
        color:#111827;
    }

    .cancel-btn{
        min-width:140px;
        min-height:54px;
        border-radius:16px;
        font-weight:800;
    }

    @media (max-width: 991px){
        .multi-grid{
            grid-template-columns:repeat(2,minmax(0,1fr));
        }

        .choice-grid{
            grid-template-columns:repeat(2,minmax(0,1fr));
        }

        .current-images-grid{
            grid-template-columns:repeat(2,minmax(0,1fr));
        }
    }

    @media (max-width: 767px){
        .edit-vehicle-title{
            font-size:1.65rem;
        }

        .form-main-card .card-body{
            padding:18px;
        }

        .multi-grid,
        .choice-grid,
        .choice-grid.choice-grid-2{
            grid-template-columns:1fr;
        }

        .current-images-grid{
            grid-template-columns:1fr;
        }

        .actions-row{
            flex-direction:column;
        }

        .save-btn,
        .cancel-btn{
            width:100%;
        }
    }
</style>

@php
    $selectedFeatures = old(
        'features',
        $vehicle->features->pluck('feature_name')->toArray()
    );

    $selectedRules = old(
        'rules',
        $vehicle->rules->pluck('rule_text')->toArray()
    );
@endphp

<div class="edit-vehicle-page">

    <div class="edit-vehicle-topbar">
        <div>
            <h1 class="edit-vehicle-title">Edit Vehicle</h1>
            <p class="edit-vehicle-subtitle">Update vehicle information and rental details</p>
        </div>

        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary back-btn">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card form-main-card">
        <div class="card-body">

            <form action="{{ route('vehicles.update', $vehicle) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-section">
                    <div class="form-section-title">Basic Information</div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Vehicle Name</label>
                            <input
                                type="text"
                                name="vehicle_name"
                                value="{{ old('vehicle_name', $vehicle->vehicle_name) }}"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Brand</label>
                            <input
                                type="text"
                                name="brand"
                                value="{{ old('brand', $vehicle->brand) }}"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Model</label>
                            <input
                                type="text"
                                name="model"
                                value="{{ old('model', $vehicle->model) }}"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Plate Number</label>
                            <input
                                type="text"
                                name="plate_number"
                                value="{{ old('plate_number', $vehicle->plate_number) }}"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Car Type</label>
                            <select name="car_type_id" class="form-select">
                                <option value="">Select Car Type</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}"
                                        @selected(old('car_type_id', $vehicle->car_type_id) == $type->id)>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Color</label>
                            <input
                                type="text"
                                name="color"
                                value="{{ old('color', $vehicle->color) }}"
                                class="form-control"
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Seats</label>
                            <input
                                type="number"
                                name="seats"
                                min="1"
                                value="{{ old('seats', $vehicle->seats) }}"
                                class="form-control"
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Rental Price per Day</label>
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="rental_price_per_day"
                                value="{{ old('rental_price_per_day', $vehicle->rental_price_per_day) }}"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="available" @selected(old('status', $vehicle->status) === 'available')>Available</option>
                                <option value="rented" @selected(old('status', $vehicle->status) === 'rented')>Rented</option>
                                <option value="maintenance" @selected(old('status', $vehicle->status) === 'maintenance')>Maintenance</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Minimum Rental Days</label>
                            <input
                                type="number"
                                name="min_rental_days"
                                min="1"
                                value="{{ old('min_rental_days', $vehicle->min_rental_days) }}"
                                class="form-control"
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Maximum Rental Days</label>
                            <input
                                type="number"
                                name="max_rental_days"
                                min="1"
                                value="{{ old('max_rental_days', $vehicle->max_rental_days) }}"
                                class="form-control"
                            >
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Transmission</div>

                    <div class="choice-grid choice-grid-2">
                        <div>
                            <input
                                type="radio"
                                class="choice-input"
                                name="transmission"
                                id="trans_at"
                                value="A/T"
                                {{ old('transmission', $vehicle->transmission) === 'A/T' ? 'checked' : '' }}
                            >
                            <label for="trans_at" class="choice-label">
                                <i class="bi bi-gear-wide-connected"></i>
                                <span>A/T</span>
                            </label>
                        </div>

                        <div>
                            <input
                                type="radio"
                                class="choice-input"
                                name="transmission"
                                id="trans_mt"
                                value="M/T"
                                {{ old('transmission', $vehicle->transmission) === 'M/T' ? 'checked' : '' }}
                            >
                            <label for="trans_mt" class="choice-label">
                                <i class="bi bi-gear"></i>
                                <span>M/T</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Fuel Type</div>

                    <div class="choice-grid">
                        <div>
                            <input
                                type="radio"
                                class="choice-input"
                                name="fuel_type"
                                id="fuel_gas"
                                value="Gas"
                                {{ old('fuel_type', $vehicle->fuel_type) === 'Gas' ? 'checked' : '' }}
                            >
                            <label for="fuel_gas" class="choice-label">
                                <i class="bi bi-fuel-pump"></i>
                                <span>Gas</span>
                            </label>
                        </div>

                        <div>
                            <input
                                type="radio"
                                class="choice-input"
                                name="fuel_type"
                                id="fuel_diesel"
                                value="Diesel"
                                {{ old('fuel_type', $vehicle->fuel_type) === 'Diesel' ? 'checked' : '' }}
                            >
                            <label for="fuel_diesel" class="choice-label">
                                <i class="bi bi-truck-front"></i>
                                <span>Diesel</span>
                            </label>
                        </div>

                        <div>
                            <input
                                type="radio"
                                class="choice-input"
                                name="fuel_type"
                                id="fuel_electric"
                                value="Electric"
                                {{ old('fuel_type', $vehicle->fuel_type) === 'Electric' ? 'checked' : '' }}
                            >
                            <label for="fuel_electric" class="choice-label">
                                <i class="bi bi-lightning-charge"></i>
                                <span>Electric</span>
                            </label>
                        </div>

                        <div>
                            <input
                                type="radio"
                                class="choice-input"
                                name="fuel_type"
                                id="fuel_hybrid"
                                value="Hybrid"
                                {{ old('fuel_type', $vehicle->fuel_type) === 'Hybrid' ? 'checked' : '' }}
                            >
                            <label for="fuel_hybrid" class="choice-label">
                                <i class="bi bi-battery-charging"></i>
                                <span>Hybrid</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Current Images</div>

                    @if($vehicle->images->count())
                        <div class="current-images-grid">
                            @foreach($vehicle->images as $img)
                                <div class="current-image-card">
                                    <img
                                        src="{{ asset('storage/' . $img->image_path) }}"
                                        alt="Vehicle Image"
                                    >
                                    <div class="current-image-label">Uploaded Image</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-muted">No images uploaded.</div>
                    @endif
                </div>

                <div class="form-section">
                    <div class="form-section-title">Upload More Images</div>

                    <div class="upload-box">
                        <label class="form-label">Select Additional Images</label>
                        <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
                        <div class="upload-note">
                            You can upload multiple additional images here.
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Description</div>

                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label">Vehicle Description</label>
                            <textarea
                                name="description"
                                rows="4"
                                class="form-control"
                                placeholder="Short description of the vehicle"
                            >{{ old('description', $vehicle->description) }}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea
                                name="notes"
                                rows="4"
                                class="form-control"
                                placeholder="Additional notes"
                            >{{ old('notes', $vehicle->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Car Features</div>

                    <div class="multi-grid">
                        @php
                            $features = [
                                ['AUX input', 'bi-headphones'],
                                ['All-wheel drive', 'bi-car-front'],
                                ['Android auto', 'bi-android2'],
                                ['Apple Carplay', 'bi-apple'],
                                ['Autosweep', 'bi-credit-card-2-front'],
                                ['Backup camera', 'bi-camera-video'],
                                ['Bike rack', 'bi-bicycle'],
                                ['Blind spot warning', 'bi-exclamation-triangle'],
                                ['Bluetooth', 'bi-bluetooth'],
                                ['Child seat', 'bi-person-hearts'],
                                ['Convertible', 'bi-sun'],
                                ['Easytrip', 'bi-credit-card'],
                                ['GPS', 'bi-geo-alt'],
                                ['Keyless entry', 'bi-key'],
                                ['Pet-friendly', 'bi-heart'],
                                ['Sunroof', 'bi-brightness-high'],
                                ['USB Charger', 'bi-usb-plug'],
                                ['USB input', 'bi-usb-symbol'],
                                ['Wheelchair accessible', 'bi-universal-access']
                            ];
                        @endphp

                        @foreach($features as [$featureName, $icon])
                            @php $featureId = 'feature_' . \Illuminate\Support\Str::slug($featureName); @endphp
                            <div class="multi-option">
                                <input
                                    type="checkbox"
                                    id="{{ $featureId }}"
                                    name="features[]"
                                    value="{{ $featureName }}"
                                    {{ in_array($featureName, $selectedFeatures) ? 'checked' : '' }}
                                >
                                <label for="{{ $featureId }}">
                                    <i class="bi {{ $icon }}"></i>
                                    <span>{{ $featureName }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Car Policies</div>

                    <div class="multi-grid">
                        @php
                            $policies = [
                                ['Clean As You Go (CLAYGO)', 'bi-stars'],
                                ['No Littering', 'bi-trash3'],
                                ['No eating or drinking inside', 'bi-cup-straw'],
                                ['No inter-island travel', 'bi-sign-turn-right'],
                                ['No off-roading or driving through flooded areas', 'bi-water'],
                                ['No pets allowed', 'bi-ban'],
                                ['No vaping/smoking', 'bi-slash-circle']
                            ];
                        @endphp

                        @foreach($policies as [$policyName, $icon])
                            @php $policyId = 'policy_' . \Illuminate\Support\Str::slug($policyName); @endphp
                            <div class="multi-option">
                                <input
                                    type="checkbox"
                                    id="{{ $policyId }}"
                                    name="rules[]"
                                    value="{{ $policyName }}"
                                    {{ in_array($policyName, $selectedRules) ? 'checked' : '' }}
                                >
                                <label for="{{ $policyId }}">
                                    <i class="bi {{ $icon }}"></i>
                                    <span>{{ $policyName }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="actions-row">
                    <button type="submit" class="btn save-btn">
                        Update Vehicle
                    </button>

                    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary cancel-btn">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection