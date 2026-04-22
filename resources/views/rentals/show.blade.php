@extends('layouts.app-custom')

@section('content')

<style>
    .detail-label{
        font-size:.8rem;
        color:#6b7280;
        margin-bottom:4px;
    }

    .detail-value{
        font-weight:600;
        font-size:1rem;
        color:#111827;
    }

    .summary-card{
        background:#f8fafc;
        border-radius:16px;
        padding:16px;
        border:1px solid #e5e7eb;
    }

    .vehicle-preview{
        width:100%;
        height:220px;
        object-fit:cover;
        border-radius:18px;
    }

    .section-card{
        border:0;
        border-radius:24px;
        box-shadow:0 8px 24px rgba(0,0,0,0.06);
        background:#fff;
    }

    .warning-box{
        background:#fef2f2;
        border:1px solid #fecaca;
        color:#991b1b;
        border-radius:16px;
        padding:14px 16px;
    }

    .status-pill{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding:8px 12px;
        border-radius:999px;
        font-size:.78rem;
        font-weight:800;
        min-width:90px;
    }

    .status-active{ background:#dcfce7; color:#166534; }
    .status-reserved{ background:#dbeafe; color:#1d4ed8; }
    .status-returned{ background:#e5e7eb; color:#374151; }
    .status-cancelled{ background:#111827; color:#fff; }
    .status-overdue{ background:#fee2e2; color:#b91c1c; }

    .quick-btn{
        border-radius:14px;
        min-height:46px;
        font-weight:700;
    }

    .payment-method-grid{
        display:grid;
        grid-template-columns:repeat(2, minmax(0,1fr));
        gap:12px;
    }

    .payment-method-input{
        display:none;
    }

    .payment-method-label{
        min-height:52px;
        border:1px solid #d1d5db;
        border-radius:16px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-weight:800;
        cursor:pointer;
        transition:.2s ease;
        background:#fff;
    }

    .payment-method-label:hover{
        border-color:#84cc16;
        background:#f7fee7;
    }

    .payment-method-input:checked + .payment-method-label{
        border-color:#84cc16;
        background:linear-gradient(135deg, #f7fee7, #ffffff);
        box-shadow:0 0 0 4px rgba(132,204,22,0.10);
        color:#111827;
    }

    .payment-note{
        font-size:.82rem;
        color:#6b7280;
    }

    .return-modal .modal-content{
        border:0;
        border-radius:24px;
        overflow:hidden;
        box-shadow:0 20px 48px rgba(15,23,42,0.16);
    }

    .return-modal .modal-header{
        border-bottom:1px solid #e5e7eb;
        background:linear-gradient(180deg, #ffffff, #f9fafb);
        padding:18px 22px;
    }

    .return-modal .modal-body{
        padding:22px;
        background:#ffffff;
    }

    .return-modal .modal-footer{
        border-top:1px solid #e5e7eb;
        padding:16px 22px;
        background:#fff;
    }

    .return-summary-box{
        background:#f8fafc;
        border:1px solid #e5e7eb;
        border-radius:16px;
        padding:14px 16px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h1 class="fw-bold mb-1">Transaction Details</h1>
        <p class="text-muted mb-0">View complete rental transaction information</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary quick-btn">
            Back
        </a>

        <a href="{{ route('rentals.edit',$rental) }}" class="btn btn-outline-primary quick-btn">
            Edit
        </a>

        <a href="{{ route('rentals.receipt',$rental) }}" class="btn btn-primary quick-btn">
            Print Receipt
        </a>
    </div>
</div>

@if($rental->status === 'overdue')
    <div class="warning-box mb-4">
        <strong>Overdue Rental:</strong> This rental has passed its end date and still has not been returned.
    </div>
@endif

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card section-card mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Vehicle Preview</h5>

                @php
                    $cover = $rental->vehicle->images->first() ?? null;
                @endphp

                @if($cover)
                    <img
                        src="{{ asset('storage/' . $cover->image_path) }}"
                        alt="Vehicle Image"
                        class="vehicle-preview"
                    >
                @elseif(!empty($rental->vehicle->image))
                    <img
                        src="{{ asset('storage/' . $rental->vehicle->image) }}"
                        alt="Vehicle Image"
                        class="vehicle-preview"
                    >
                @else
                    <div class="vehicle-preview d-flex align-items-center justify-content-center bg-light text-muted">
                        No vehicle image available
                    </div>
                @endif
            </div>
        </div>

        <div class="card section-card mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Customer & Vehicle</h5>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="detail-label">Customer</div>
                        <div class="detail-value">{{ $rental->customer->full_name }}</div>
                        <div class="text-muted small">{{ $rental->customer->contact_number ?? 'No contact number' }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Vehicle</div>
                        <div class="detail-value">{{ $rental->vehicle->vehicle_name }}</div>
                        <div class="text-muted small">Plate: {{ $rental->vehicle->plate_number }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Address</div>
                        <div class="detail-value">{{ $rental->customer->address ?? '-' }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">License Number</div>
                        <div class="detail-value">{{ $rental->customer->license_number ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card section-card mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Rental Information</h5>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="detail-label">Start Date</div>
                        <div class="detail-value">{{ \Carbon\Carbon::parse($rental->start_date)->format('M d, Y') }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="detail-label">End Date</div>
                        <div class="detail-value">{{ \Carbon\Carbon::parse($rental->end_date)->format('M d, Y') }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="detail-label">Rental Days</div>
                        <div class="detail-value">{{ $rental->rental_days }} day(s)</div>
                    </div>

                    <div class="col-md-4">
                        <div class="detail-label">Driver Option</div>
                        <div class="detail-value">
                            {{ $rental->driver_option === 'with_driver' ? 'With Driver' : 'Without Driver' }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="detail-label">Delivery Method</div>
                        <div class="detail-value">{{ $rental->delivery_method ?? 'Customer Pickup' }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="detail-label">Processed By</div>
                        <div class="detail-value">{{ $rental->user->name ?? 'System' }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="detail-label">Payment Method</div>
                        <div class="detail-value">{{ ucfirst($rental->payment_method ?? '-') }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="detail-label">GCash Reference #</div>
                        <div class="detail-value">{{ $rental->gcash_reference_number ?? '-' }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="detail-label">Verified By</div>
                        <div class="detail-value">{{ $rental->payment_verified_by ?? '-' }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Payment Timestamp</div>
                        <div class="detail-value">
                            {{ $rental->payment_verified_at ? \Carbon\Carbon::parse($rental->payment_verified_at)->format('M d, Y h:i A') : '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card section-card">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Remarks</h5>
                <p class="mb-0">{{ $rental->remarks ?: 'No remarks available.' }}</p>
            </div>
        </div>

    </div>

    <div class="col-lg-4">

        <div class="card section-card mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Payment Summary</h5>

                <div class="summary-card mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Price per Day</span>
                        <span>₱{{ number_format($rental->price_per_day,2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Rental Days</span>
                        <span>{{ $rental->rental_days }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Driver Fee</span>
                        <span>₱{{ number_format($rental->driver_fee,2) }}</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between fw-bold mb-2">
                        <span>Total Amount</span>
                        <span>₱{{ number_format($rental->total_amount,2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Downpayment</span>
                        <span>₱{{ number_format($rental->downpayment,2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between fw-bold">
                        <span>Remaining Balance</span>

                        @if($rental->remaining_balance > 0)
                            <span class="text-danger">₱{{ number_format($rental->remaining_balance,2) }}</span>
                        @else
                            <span class="text-success">Paid</span>
                        @endif
                    </div>
                </div>

                <div class="detail-label mb-2">Status</div>
                <div>
                    @if($rental->status === 'active')
                        <span class="status-pill status-active">Active</span>
                    @elseif($rental->status === 'reserved')
                        <span class="status-pill status-reserved">Reserved</span>
                    @elseif($rental->status === 'returned')
                        <span class="status-pill status-returned">Returned</span>
                    @elseif($rental->status === 'cancelled')
                        <span class="status-pill status-cancelled">Cancelled</span>
                    @elseif($rental->status === 'overdue')
                        <span class="status-pill status-overdue">Overdue</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="card section-card">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Quick Actions</h5>

                <div class="d-grid gap-2">
                    <a href="{{ route('rentals.edit',$rental) }}" class="btn btn-outline-primary quick-btn">
                        Edit Rental
                    </a>

                    <a href="{{ route('rentals.receipt',$rental) }}" class="btn btn-outline-secondary quick-btn">
                        Print Receipt
                    </a>

                    @if($rental->status !== 'returned')
                        <button type="button"
                                class="btn btn-success quick-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#returnRentalModal">
                            Mark as Returned
                        </button>
                    @endif
                </div>
            </div>
        </div>

    </div>

</div>

@if($rental->status !== 'returned')
<div class="modal fade return-modal" id="returnRentalModal" tabindex="-1" aria-labelledby="returnRentalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold mb-1" id="returnRentalModalLabel">Return Rental Payment</h5>
                    <div class="text-muted small">Complete payment first before marking this transaction as returned.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="returnRentalForm" action="{{ route('rentals.update', $rental) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="return-summary-box mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Amount</span>
                            <strong>₱{{ number_format($rental->total_amount, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Already Paid</span>
                            <strong>₱{{ number_format($rental->downpayment, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Remaining Balance</span>
                            <strong class="{{ $rental->remaining_balance > 0 ? 'text-danger' : 'text-success' }}">
                                ₱{{ number_format($rental->remaining_balance, 2) }}
                            </strong>
                        </div>
                    </div>

                    <input type="hidden" name="customer_id" value="{{ $rental->customer_id }}">
                    <input type="hidden" name="vehicle_id" value="{{ $rental->vehicle_id }}">
                    <input type="hidden" name="start_date" value="{{ $rental->start_date }}">
                    <input type="hidden" name="end_date" value="{{ $rental->end_date }}">
                    <input type="hidden" name="delivery_method" value="{{ $rental->delivery_method }}">
                    <input type="hidden" name="driver_option" value="{{ $rental->driver_option }}">
                    <input type="hidden" name="driver_fee" value="{{ $rental->driver_fee }}">
                    <input type="hidden" name="remarks" value="{{ $rental->remarks }}">
                    <input type="hidden" name="status" value="returned">

                    <input type="hidden" id="existingDownpayment" value="{{ $rental->downpayment }}">
                    <input type="hidden" id="remainingBalanceValue" value="{{ $rental->remaining_balance }}">

                    <input type="hidden" name="payment_method" id="payment_method_input" value="cash">
                    <input type="hidden" name="payment_verified_by" id="payment_verified_by_input" value="{{ auth()->user()->name ?? 'System' }}">
                    <input type="hidden" name="payment_verified_at" id="payment_verified_at_input" value="{{ now()->format('Y-m-d H:i:s') }}">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment Amount</label>
                        <input type="number"
                               step="0.01"
                               min="0"
                               inputmode="decimal"
                               class="form-control form-control-lg"
                               id="return_payment_amount"
                               placeholder="Enter payment amount">
                        <div class="payment-note mt-2">
                            Enter the amount received for the remaining balance.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Payment Method</label>
                        <div class="payment-method-grid">
                            <div>
                                <input type="radio" class="payment-method-input" name="payment_method_choice" id="pm_cash" value="cash" checked>
                                <label for="pm_cash" class="payment-method-label">Cash</label>
                            </div>
                            <div>
                                <input type="radio" class="payment-method-input" name="payment_method_choice" id="pm_gcash" value="gcash">
                                <label for="pm_gcash" class="payment-method-label">GCash</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 d-none" id="gcash_reference_group">
                        <label class="form-label fw-semibold">GCash Reference Number</label>
                        <input type="text"
                               class="form-control form-control-lg"
                               id="gcash_reference_number"
                               name="gcash_reference_number"
                               placeholder="Enter GCash reference number">
                        <div class="payment-note mt-2">
                            Required for GCash payments so the transaction can be verified.
                        </div>
                    </div>

                    <div class="summary-card">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Current Remaining</span>
                            <strong>₱{{ number_format($rental->remaining_balance, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Verified By</span>
                            <strong>{{ auth()->user()->name ?? 'System' }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Payment Timestamp</span>
                            <strong id="payment_timestamp_preview">{{ now()->format('M d, Y h:i A') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>New Total Paid</span>
                            <strong id="new_total_paid_display">₱{{ number_format($rental->downpayment, 2) }}</strong>
                        </div>
                    </div>

                    <input type="hidden" name="downpayment" id="final_downpayment_input" value="{{ $rental->downpayment }}">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary quick-btn" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-success quick-btn">
                        Confirm Return
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<script>
    const returnRentalForm = document.getElementById('returnRentalForm');
    const returnPaymentAmount = document.getElementById('return_payment_amount');
    const existingDownpayment = document.getElementById('existingDownpayment');
    const remainingBalanceValue = document.getElementById('remainingBalanceValue');
    const finalDownpaymentInput = document.getElementById('final_downpayment_input');
    const newTotalPaidDisplay = document.getElementById('new_total_paid_display');
    const paymentMethodChoices = document.querySelectorAll('input[name="payment_method_choice"]');
    const paymentMethodInput = document.getElementById('payment_method_input');
    const gcashReferenceGroup = document.getElementById('gcash_reference_group');
    const gcashReferenceNumber = document.getElementById('gcash_reference_number');
    const paymentVerifiedAtInput = document.getElementById('payment_verified_at_input');
    const paymentTimestampPreview = document.getElementById('payment_timestamp_preview');

    function formatPeso(value) {
        return '₱' + Number(value).toLocaleString(undefined, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function formatDatePreview(dateObj) {
        return dateObj.toLocaleString('en-US', {
            month: 'short',
            day: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        });
    }

    function formatSqlDatetime(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        const hh = String(dateObj.getHours()).padStart(2, '0');
        const mm = String(dateObj.getMinutes()).padStart(2, '0');
        const ss = String(dateObj.getSeconds()).padStart(2, '0');
        return `${y}-${m}-${d} ${hh}:${mm}:${ss}`;
    }

    function toggleGcashReferenceField() {
        const selectedMethod = paymentMethodInput.value;

        if (selectedMethod === 'gcash') {
            gcashReferenceGroup.classList.remove('d-none');
            gcashReferenceNumber.setAttribute('required', 'required');
        } else {
            gcashReferenceGroup.classList.add('d-none');
            gcashReferenceNumber.removeAttribute('required');
            gcashReferenceNumber.value = '';
        }
    }

    if (paymentMethodChoices.length) {
        paymentMethodChoices.forEach(choice => {
            choice.addEventListener('change', function () {
                paymentMethodInput.value = this.value;
                toggleGcashReferenceField();
            });
        });
    }

    toggleGcashReferenceField();

    if (returnPaymentAmount) {
        returnPaymentAmount.addEventListener('input', function () {
            let payment = parseFloat(this.value || 0);
            let existing = parseFloat(existingDownpayment.value || 0);

            if (payment < 0 || isNaN(payment)) payment = 0;

            const newTotal = existing + payment;
            finalDownpaymentInput.value = newTotal.toFixed(2);
            newTotalPaidDisplay.textContent = formatPeso(newTotal);
        });

        returnPaymentAmount.addEventListener('keydown', function (e) {
            const allowedKeys = [
                'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
                'ArrowLeft', 'ArrowRight', 'Home', 'End', '.'
            ];

            if (
                allowedKeys.includes(e.key) ||
                (e.ctrlKey || e.metaKey)
            ) {
                return;
            }

            if (!/^\d$/.test(e.key)) {
                e.preventDefault();
            }
        });
    }

    if (returnRentalForm) {
        returnRentalForm.addEventListener('submit', function (e) {
            const payment = parseFloat(returnPaymentAmount.value || 0);
            const remaining = parseFloat(remainingBalanceValue.value || 0);
            const existing = parseFloat(existingDownpayment.value || 0);

            if (isNaN(payment) || payment <= 0) {
                e.preventDefault();
                alert('Please enter a valid payment amount.');
                return;
            }

            if (payment !== remaining) {
                e.preventDefault();
                alert('Payment amount must exactly match the remaining balance before marking as returned.');
                return;
            }

            if (paymentMethodInput.value === 'gcash') {
                if (!gcashReferenceNumber.value.trim()) {
                    e.preventDefault();
                    alert('Please enter the GCash reference number.');
                    return;
                }
            }

            const now = new Date();
            paymentVerifiedAtInput.value = formatSqlDatetime(now);
            if (paymentTimestampPreview) {
                paymentTimestampPreview.textContent = formatDatePreview(now);
            }

            const finalTotal = existing + payment;
            finalDownpaymentInput.value = finalTotal.toFixed(2);

            if (!paymentMethodInput.value) {
                e.preventDefault();
                alert('Please select a payment method.');
                return;
            }
        });
    }
</script>

@endsection