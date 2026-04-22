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

    .hidden-file-input{display:none;}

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
    }

    .image-preview-footer{
        padding:10px 12px;
        background:#fafdf8;
    }

    .image-preview-name{
        font-size:.8rem;
        font-weight:800;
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
        font-weight:900;
    }

    .cancel-btn{
        min-width:140px;
        min-height:54px;
        border-radius:16px;
        font-weight:800;
    }
</style>

<div class="add-vehicle-page">

    <div class="add-vehicle-topbar">
        <div>
            <h1 class="add-vehicle-title">Add Vehicle</h1>
            <p class="add-vehicle-subtitle">Register a new vehicle for rental</p>
        </div>

        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary back-btn">Back</a>
    </div>

    <div class="card form-main-card">
        <div class="card-body">

            <form action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data">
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
                                <option value="new">Add New Car Type</option>
                            </select>
                        </div>

                        <div class="col-md-6 d-none" id="new_type_wrapper">
                            <label class="form-label">New Car Type</label>
                            <input type="text" name="new_car_type" id="new_car_type" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Seats</label>
                            <input type="number" name="seats" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Color</label>
                            <input type="text" name="color" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Price/Day</label>
                            <input type="number" step="0.01" name="rental_price_per_day" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Min Days</label>
                            <input type="number" name="min_rental_days" class="form-control" value="1">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Max Days</label>
                            <input type="number" name="max_rental_days" class="form-control" value="5">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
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
                        <input type="radio" name="transmission" value="A/T" id="at" class="choice-input">
                        <label for="at" class="choice-label">A/T</label>

                        <input type="radio" name="transmission" value="M/T" id="mt" class="choice-input">
                        <label for="mt" class="choice-label">M/T</label>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Fuel Type</div>

                    <div class="choice-grid">
                        <input type="radio" name="fuel_type" value="Gas" id="gas" class="choice-input">
                        <label for="gas" class="choice-label">Gas</label>

                        <input type="radio" name="fuel_type" value="Diesel" id="diesel" class="choice-input">
                        <label for="diesel" class="choice-label">Diesel</label>

                        <input type="radio" name="fuel_type" value="Electric" id="electric" class="choice-input">
                        <label for="electric" class="choice-label">Electric</label>

                        <input type="radio" name="fuel_type" value="Hybrid" id="hybrid" class="choice-input">
                        <label for="hybrid" class="choice-label">Hybrid</label>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Images</div>

                    <input type="file" id="imagesInput" name="images[]" multiple class="hidden-file-input">

                    <div class="drop-zone" id="dropZone">
                        <div class="drop-zone-title">Upload Images</div>
                        <button type="button" id="browseImagesBtn" class="btn btn-outline-secondary">Choose</button>
                    </div>

                    <div id="selectedFilesCount"></div>
                    <div id="imagePreviewGrid" class="image-preview-grid"></div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Description</div>

                    <textarea name="description" class="form-control"></textarea>
                </div>

                <div class="actions-row">
                    <button type="submit" class="save-btn">Save Vehicle</button>
                    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary cancel-btn">Cancel</a>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
const carTypeSelect=document.getElementById('car_type_id');
const newTypeWrapper=document.getElementById('new_type_wrapper');
const newTypeInput=document.getElementById('new_car_type');

if(carTypeSelect){
carTypeSelect.addEventListener('change',function(){
if(this.value==='new'){
newTypeWrapper.classList.remove('d-none');
newTypeInput.required=true;
}else{
newTypeWrapper.classList.add('d-none');
newTypeInput.required=false;
newTypeInput.value='';
}
});
}

let selectedFiles=[];
const imagesInput=document.getElementById('imagesInput');
const grid=document.getElementById('imagePreviewGrid');
const count=document.getElementById('selectedFilesCount');
const browse=document.getElementById('browseImagesBtn');

function sync(){
const dt=new DataTransfer();
selectedFiles.forEach(f=>dt.items.add(f));
imagesInput.files=dt.files;
}

function render(){
grid.innerHTML='';
count.textContent=selectedFiles.length?selectedFiles.length+' image(s)':'No images';
selectedFiles.forEach((file,i)=>{
const reader=new FileReader();
reader.onload=e=>{
const div=document.createElement('div');
div.innerHTML=`
<img src="${e.target.result}" style="width:100%;height:170px;object-fit:cover;">
<button type="button" data-i="${i}">Remove</button>
`;
div.querySelector('button').onclick=()=>{
selectedFiles.splice(i,1);
sync();
render();
};
grid.appendChild(div);
};
reader.readAsDataURL(file);
});
}

browse.onclick=()=>imagesInput.click();

imagesInput.onchange=e=>{
selectedFiles.push(...Array.from(e.target.files));
sync();
render();
};

render();
</script>

@endsection