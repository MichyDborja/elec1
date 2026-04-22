@extends('layouts.app-custom')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold mb-1">Edit Rental</h1>
        <p class="text-muted mb-0">Update rental transaction details</p>
    </div>

    <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary">
        Back
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
<div class="card-body p-4">

<form action="{{ route('rentals.update', $rental) }}" method="POST">
@csrf
@method('PUT')

<div class="row g-4">

<div class="col-md-6">
<label class="form-label fw-semibold">Customer</label>
<select name="customer_id" class="form-select form-select-lg" required>
@foreach($customers as $customer)
<option value="{{ $customer->id }}" @selected($customer->id == $rental->customer_id)>
{{ $customer->full_name }}
</option>
@endforeach
</select>
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">Vehicle</label>
<select name="vehicle_id" class="form-select form-select-lg" required>
@foreach($vehicles as $vehicle)
<option value="{{ $vehicle->id }}" @selected($vehicle->id == $rental->vehicle_id)>
{{ $vehicle->vehicle_name }} - {{ $vehicle->plate_number }}
</option>
@endforeach
</select>
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">Start Date</label>
<input
type="date"
name="start_date"
id="start_date"
value="{{ $rental->start_date }}"
class="form-control form-control-lg"
required>
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">End Date</label>
<input
type="date"
name="end_date"
id="end_date"
value="{{ $rental->end_date }}"
class="form-control form-control-lg"
required>
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">Delivery Method</label>
<select name="delivery_method" class="form-select form-select-lg">

<option value="Customer Pickup"
@selected($rental->delivery_method == 'Customer Pickup')>
Customer Pickup
</option>

<option value="Vehicle Delivery"
@selected($rental->delivery_method == 'Vehicle Delivery')>
Vehicle Delivery
</option>

</select>
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">Driver Option</label>

<select name="driver_option" id="driver_option" class="form-select form-select-lg" required>

<option value="without_driver"
@selected($rental->driver_option === 'without_driver')>
Without Driver
</option>

<option value="with_driver"
@selected($rental->driver_option === 'with_driver')>
With Driver
</option>

</select>
</div>

<div class="col-md-4">
<label class="form-label fw-semibold">Driver Fee</label>

<input
type="number"
step="0.01"
min="0"
name="driver_fee"
id="driver_fee"
value="{{ $rental->driver_fee }}"
class="form-control form-control-lg">
</div>

<div class="col-md-4">
<label class="form-label fw-semibold">Downpayment</label>

<input
type="number"
step="0.01"
min="0"
name="downpayment"
id="downpayment"
value="{{ $rental->downpayment }}"
class="form-control form-control-lg">
</div>

<div class="col-md-4">
<label class="form-label fw-semibold">Status</label>

<select name="status" class="form-select form-select-lg" required>

<option value="active" @selected($rental->status === 'active')>
Active
</option>

<option value="reserved" @selected($rental->status === 'reserved')>
Reserved
</option>

<option value="returned" @selected($rental->status === 'returned')>
Returned
</option>

<option value="cancelled" @selected($rental->status === 'cancelled')>
Cancelled
</option>

<option value="overdue" @selected($rental->status === 'overdue')>
Overdue
</option>

</select>
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">Estimated Days</label>

<input
type="text"
id="estimated_days"
class="form-control form-control-lg"
readonly>
</div>

<div class="col-md-6">
<label class="form-label fw-semibold">Estimated Total</label>

<input
type="text"
id="estimated_total"
class="form-control form-control-lg"
readonly>
</div>

<div class="col-12">
<label class="form-label fw-semibold">Remarks</label>

<textarea
name="remarks"
rows="3"
class="form-control">{{ $rental->remarks }}</textarea>
</div>

<div class="col-12 d-flex gap-3 mt-2">

<button type="submit" class="btn btn-primary px-4">
Update Rental
</button>

<a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary">
Cancel
</a>

</div>

</div>
</form>

</div>
</div>

<script>

const driverOption = document.getElementById('driver_option')
const driverFee = document.getElementById('driver_fee')

const startDate = document.getElementById('start_date')
const endDate = document.getElementById('end_date')

const estimatedDays = document.getElementById('estimated_days')
const estimatedTotal = document.getElementById('estimated_total')

const pricePerDay = {{ $rental->price_per_day }}

function toggleDriverFee(){

if(driverOption.value === 'without_driver'){
driverFee.value = 0
driverFee.setAttribute('readonly','readonly')
}else{
driverFee.removeAttribute('readonly')
}

computeTotals()

}

function computeTotals(){

let days = 0

if(startDate.value && endDate.value){

const start = new Date(startDate.value)
const end = new Date(endDate.value)

const diff = end - start

if(diff >= 0){

days = Math.floor(diff / (1000*60*60*24)) + 1

}

}

const driver = parseFloat(driverFee.value || 0)

let total = pricePerDay * days

if(driverOption.value === 'with_driver'){
total += driver * days
}

estimatedDays.value = days
estimatedTotal.value = "₱" + total.toLocaleString(undefined,{
minimumFractionDigits:2,
maximumFractionDigits:2
})

}

driverOption.addEventListener('change',toggleDriverFee)
driverFee.addEventListener('input',computeTotals)
startDate.addEventListener('change',computeTotals)
endDate.addEventListener('change',computeTotals)

toggleDriverFee()
computeTotals()

</script>

@endsection