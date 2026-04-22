@extends('layouts.app-custom')

@section('content')

<style>
    :root{
        --av-accent:#84cc16;
        --av-accent-dark:#65a30d;
        --av-accent-soft:#f7fee7;
        --av-text:#111827;
        --av-muted:#6b7280;
        --av-line:#e5e7eb;
        --av-card:#ffffff;
        --av-shadow:0 14px 34px rgba(15,23,42,.07);
    }

    .add-vehicle-page{
        max-width:1300px;
        margin:0 auto;
    }

    .add-vehicle-topbar{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:16px;
        flex-wrap:wrap;
        margin-bottom:22px;
    }

    .add-vehicle-title{
        font-size:2rem;
        font-weight:900;
        color:var(--av-text);
        margin-bottom:4px;
    }

    .add-vehicle-subtitle{
        color:var(--av-muted);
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
        background:var(--av-card);
        box-shadow:var(--av-shadow);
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
        background:linear-gradient(135deg,var(--av-accent),#bef264);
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
        border-color:var(--av-accent);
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

    .choice-grid.choice-grid-3{
        grid-template-columns:repeat(3,minmax(0,1fr));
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
        border-color:var(--av-accent);
        background:#fbfff6;
    }

    .choice-input:checked + .choice-label{
        border-color:var(--av-accent);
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
        color:var(--av-accent-dark);
        display:inline-flex;
        align-items:center;
        justify-content:center;
        flex-shrink:0;
        font-size:1rem;
    }

    .multi-option label:hover{
        border-color:var(--av-accent);
        background:#fbfff6;
        transform:translateY(-1px);
    }

    .multi-option input:checked + label{
        border-color:var(--av-accent);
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

    .drop-zone{
        border:2px dashed #cfe0c3;
        border-radius:22px;
        background:linear-gradient(180deg,#fbfff8 0%,#f8fcf5 100%);
        padding:28px 20px;
        text-align:center;
        transition:.2s ease;
        cursor:pointer;
    }

    .drop-zone:hover{
        border-color:var(--av-accent);
        background:#fbfff6;
    }

    .drop-zone.dragover{
        border-color:var(--av-accent);
        background:#f3fde7;
        box-shadow:0 0 0 4px rgba(132,204,22,.10);
    }

    .drop-zone-icon{
        width:64px;
        height:64px;
        border-radius:18px;
        margin:0 auto 12px;
        display:flex;
        align-items:center;
        justify-content:center;
        background:#eef8e2;
        color:var(--av-accent-dark);
        font-size:1.7rem;
    }

    .drop-zone-title{
        font-size:1rem;
        font-weight:900;
        color:#111827;
        margin-bottom:6px;
    }

    .drop-zone-text{
        color:#6b7280;
        font-size:.92rem;
        margin-bottom:14px;
    }

    .upload-note{
        font-size:.9rem;
        color:#6b7280;
        margin-top:10px;
    }

    .hidden-file-input{
        display:none;
    }

    .selected-files-count{
        margin-top:12px;
        font-size:.92rem;
        font-weight:800;
        color:#3f6212;
    }

    .image-preview-grid{
        margin-top:16px;
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:14px;
    }

    .image-preview-card{
        border:1px solid #e5eee0;
        border-radius:18px;
        overflow:hidden;
        background:#fff;
        box-shadow:0 8px 20px rgba(0,0,0,.04);
    }

    .image-preview-thumb{
        width:100%;
        height:170px;
        object-fit:cover;
        display:block;
        background:#f3f4f6;
    }

    .image-preview-footer{
        padding:10px 12px;
        background:#fafdf8;
    }

    .image-preview-name{
        font-size:.8rem;
        color:#374151;
        font-weight:800;
        line-height:1.3;
        word-break:break-word;
        margin-bottom:8px;
    }

    .remove-image-btn{
        width:100%;
        border-radius:12px;
        font-weight:800;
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
        background:linear-gradient(135deg,var(--av-accent),#a3e635);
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

        .image-preview-grid{
            grid-template-columns:repeat(2,minmax(0,1fr));
        }
    }

    @media (max-width: 767px){
        .add-vehicle-title{
            font-size:1.65rem;
        }

        .form-main-card .card-body{
            padding:18px;
        }

        .multi-grid,
        .choice-grid,
        .choice-grid.choice-grid-2,
        .choice-grid.choice-grid-3{
            grid-template-columns:1fr;
        }

        .image-preview-grid{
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

<div class="add-vehicle-page">

    <div class="add-vehicle-topbar">
        <div>
            <h1 class="add-vehicle-title">Add Vehicle</h1>
            <p class="add-vehicle-subtitle">Register a new vehicle for rental</p>
        </div>

        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary back-btn">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card form-main-card">
        <div class="card-body">

            <form action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data" id="vehicleForm">
                @csrf

                <div class="form-section">
                    <div class="form-section-title">Basic Information</div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Vehicle Name</label>
                            <input type="text" name="vehicle_name" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Brand</label>
                            <input type="text" name="brand" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Model</label>
                            <input type="text" name="model" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Plate Number</label>
                            <input type="text" name="plate_number" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Car Type</label>
                            <select name="car_type_id" id="car_type_id" class="form-select">
                                <option value="">Select Car Type</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 d-none" id="new_type_wrapper">
                            <label class="form-label">New Car Type</label>
                            <input
                                type="text"
                                name="new_car_type"
                                id="new_car_type"
                                class="form-control"
                                placeholder="Enter new car type"
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Seats</label>
                            <input type="number" name="seats" min="1" class="form-control" placeholder="e.g. 5">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Color</label>
                            <input type="text" name="color" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Rental Price per Day</label>
                            <input type="number" step="0.01" min="0" name="rental_price_per_day" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Minimum Rental Days</label>
                            <input type="number" name="min_rental_days" min="1" value="1" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Maximum Rental Days</label>
                            <input type="number" name="max_rental_days" min="1" value="5" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="available">Available</option>
                                <option value="rented">Rented</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Transmission</div>

                    <div class="choice-grid choice-grid-2">
                        <div>
                            <input type="radio" class="choice-input" name="transmission" id="trans_at" value="A/T">
                            <label for="trans_at" class="choice-label">
                                <i class="bi bi-gear-wide-connected"></i>
                                <span>A/T</span>
                            </label>
                        </div>

                        <div>
                            <input type="radio" class="choice-input" name="transmission" id="trans_mt" value="M/T">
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
                            <input type="radio" class="choice-input" name="fuel_type" id="fuel_gas" value="Gas">
                            <label for="fuel_gas" class="choice-label">
                                <i class="bi bi-fuel-pump"></i>
                                <span>Gas</span>
                            </label>
                        </div>

                        <div>
                            <input type="radio" class="choice-input" name="fuel_type" id="fuel_diesel" value="Diesel">
                            <label for="fuel_diesel" class="choice-label">
                                <i class="bi bi-truck-front"></i>
                                <span>Diesel</span>
                            </label>
                        </div>

                        <div>
                            <input type="radio" class="choice-input" name="fuel_type" id="fuel_electric" value="Electric">
                            <label for="fuel_electric" class="choice-label">
                                <i class="bi bi-lightning-charge"></i>
                                <span>Electric</span>
                            </label>
                        </div>

                        <div>
                            <input type="radio" class="choice-input" name="fuel_type" id="fuel_hybrid" value="Hybrid">
                            <label for="fuel_hybrid" class="choice-label">
                                <i class="bi bi-battery-charging"></i>
                                <span>Hybrid</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Vehicle Images</div>

                    <div class="upload-box">
                        <input
                            type="file"
                            id="imagesInput"
                            name="images[]"
                            class="hidden-file-input"
                            accept="image/*"
                            multiple
                        >

                        <div class="drop-zone" id="dropZone">
                            <div class="drop-zone-icon">
                                <i class="bi bi-cloud-arrow-up"></i>
                            </div>
                            <div class="drop-zone-title">Drag and drop vehicle images here</div>
                            <div class="drop-zone-text">
                                or click this area to browse and add images one by one or in bulk
                            </div>
                            <button type="button" class="btn btn-outline-secondary rounded-4 px-4 fw-bold" id="browseImagesBtn">
                                Choose Images
                            </button>
                        </div>

                        <div class="selected-files-count" id="selectedFilesCount">
                            No images selected yet.
                        </div>

                        <div class="upload-note">
                            You can keep adding more images. Previously selected images will stay until you remove them or submit the form.
                        </div>

                        <div class="image-preview-grid" id="imagePreviewGrid"></div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Description</div>

                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label">Vehicle Description</label>
                            <textarea name="description" rows="4" class="form-control" placeholder="Short description of the vehicle"></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" rows="4" class="form-control" placeholder="Additional notes"></textarea>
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
                                <input type="checkbox" id="{{ $featureId }}" name="features[]" value="{{ $featureName }}">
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
                                <input type="checkbox" id="{{ $policyId }}" name="rules[]" value="{{ $policyName }}">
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
                        Save Vehicle
                    </button>

                    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary cancel-btn">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
    const carTypeSelect = document.getElementById('car_type_id');
    const newTypeWrapper = document.getElementById('new_type_wrapper');
    const newTypeInput = document.getElementById('new_car_type');

    if (carTypeSelect) {
        carTypeSelect.addEventListener('change', function () {
            if (this.value === 'new') {
                newTypeWrapper.classList.remove('d-none');
                newTypeInput.setAttribute('required', 'required');
            } else {
                newTypeWrapper.classList.add('d-none');
                newTypeInput.removeAttribute('required');
                newTypeInput.value = '';
            }
        });
    }

    const imagesInput = document.getElementById('imagesInput');
    const browseImagesBtn = document.getElementById('browseImagesBtn');
    const dropZone = document.getElementById('dropZone');
    const imagePreviewGrid = document.getElementById('imagePreviewGrid');
    const selectedFilesCount = document.getElementById('selectedFilesCount');

    let selectedFiles = [];

    function syncInputFiles() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        imagesInput.files = dataTransfer.files;
    }

    function renderImagePreviews() {
        imagePreviewGrid.innerHTML = '';

        if (selectedFiles.length === 0) {
            selectedFilesCount.textContent = 'No images selected yet.';
            return;
        }

        selectedFilesCount.textContent = `${selectedFiles.length} image(s) selected`;

        selectedFiles.forEach((file, index) => {
            const reader = new FileReader();

            reader.onload = function(e) {
                const card = document.createElement('div');
                card.className = 'image-preview-card';

                card.innerHTML = `
                    <img src="${e.target.result}" alt="Preview" class="image-preview-thumb">
                    <div class="image-preview-footer">
                        <div class="image-preview-name">${file.name}</div>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-image-btn" data-index="${index}">
                            Remove
                        </button>
                    </div>
                `;

                imagePreviewGrid.appendChild(card);

                const removeBtn = card.querySelector('.remove-image-btn');
                removeBtn.addEventListener('click', function() {
                    const removeIndex = parseInt(this.dataset.index, 10);
                    selectedFiles.splice(removeIndex, 1);
                    syncInputFiles();
                    renderImagePreviews();
                });
            };

            reader.readAsDataURL(file);
        });
    }

    function addFiles(newFiles) {
        const incomingFiles = Array.from(newFiles);

        incomingFiles.forEach(file => {
            if (!file.type.startsWith('image/')) return;

            const alreadyExists = selectedFiles.some(
                existing =>
                    existing.name === file.name &&
                    existing.size === file.size &&
                    existing.lastModified === file.lastModified
            );

            if (!alreadyExists) {
                selectedFiles.push(file);
            }
        });

        syncInputFiles();
        renderImagePreviews();
    }

    if (browseImagesBtn) {
        browseImagesBtn.addEventListener('click', function() {
            imagesInput.click();
        });
    }

    if (dropZone) {
        dropZone.addEventListener('click', function(e) {
            if (e.target.id !== 'browseImagesBtn') {
                imagesInput.click();
            }
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.add('dragover');
            });
        });

        ['dragleave', 'dragend'].forEach(eventName => {
            dropZone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.remove('dragover');
            });
        });

        dropZone.addEventListener('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.remove('dragover');

            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                addFiles(e.dataTransfer.files);
            }
        });
    }

    if (imagesInput) {
        imagesInput.addEventListener('change', function(e) {
            if (e.target.files && e.target.files.length > 0) {
                addFiles(e.target.files);
                imagesInput.value = '';
            }
        });
    }

    renderImagePreviews();
</script>

@endsection