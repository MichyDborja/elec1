@extends('layouts.app-custom')

@section('content')

<style>
    :root{
        --cd-accent:#84cc16;
        --cd-accent-dark:#65a30d;
        --cd-accent-soft:#f7fee7;
        --cd-text:#111827;
        --cd-muted:#6b7280;
        --cd-line:#e5e7eb;
        --cd-card:#ffffff;
        --cd-shadow:0 12px 30px rgba(15,23,42,.07);
    }

    .customer-details-page{
        max-width:1200px;
        margin:0 auto;
    }

    .customer-details-topbar{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:16px;
        flex-wrap:wrap;
        margin-bottom:22px;
    }

    .customer-details-title{
        font-size:2rem;
        font-weight:900;
        color:var(--cd-text);
        margin-bottom:4px;
    }

    .customer-details-subtitle{
        color:var(--cd-muted);
        margin-bottom:0;
    }

    .customer-back-btn{
        border-radius:16px;
        padding:10px 18px;
        font-weight:800;
        box-shadow:0 6px 16px rgba(0,0,0,.04);
    }

    .customer-profile-card,
    .customer-notes-card{
        border:0;
        border-radius:28px;
        background:var(--cd-card);
        box-shadow:var(--cd-shadow);
        overflow:hidden;
    }

    .customer-profile-card .card-body,
    .customer-notes-card .card-body{
        padding:24px;
    }

    .customer-hero{
        display:flex;
        align-items:center;
        gap:18px;
        padding-bottom:20px;
        border-bottom:1px solid #eef2f7;
        margin-bottom:22px;
        flex-wrap:wrap;
    }

    .customer-avatar{
        width:78px;
        height:78px;
        border-radius:50%;
        background:linear-gradient(135deg,#ecfccb,#d9f99d);
        color:#3f6212;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:1.9rem;
        font-weight:900;
        box-shadow:0 10px 24px rgba(132,204,22,.18);
        flex-shrink:0;
    }

    .customer-hero-name{
        font-size:1.5rem;
        font-weight:900;
        color:var(--cd-text);
        margin-bottom:4px;
        line-height:1.2;
    }

    .customer-hero-sub{
        color:var(--cd-muted);
        font-size:.95rem;
        margin-bottom:0;
    }

    .details-grid{
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:16px;
    }

    .detail-box{
        border:1px solid #e7eedf;
        background:#fafdf8;
        border-radius:20px;
        padding:18px;
        min-height:110px;
    }

    .detail-label{
        color:var(--cd-muted);
        font-size:.78rem;
        font-weight:800;
        text-transform:uppercase;
        letter-spacing:.04em;
        margin-bottom:8px;
    }

    .detail-value{
        color:var(--cd-text);
        font-size:1rem;
        font-weight:800;
        line-height:1.45;
        word-break:break-word;
    }

    .detail-value.large{
        font-size:1.15rem;
    }

    .notes-title{
        font-size:1rem;
        font-weight:900;
        color:var(--cd-text);
        margin-bottom:12px;
    }

    .notes-box{
        border:1px solid #e7eedf;
        background:#fafdf8;
        border-radius:20px;
        padding:18px;
        color:#374151;
        line-height:1.7;
        min-height:120px;
        white-space:pre-line;
    }

    .customer-details-stack{
        display:grid;
        gap:18px;
    }

    @media (max-width:767px){
        .customer-details-title{
            font-size:1.65rem;
        }

        .details-grid{
            grid-template-columns:1fr;
        }

        .customer-profile-card .card-body,
        .customer-notes-card .card-body{
            padding:18px;
        }

        .customer-hero-name{
            font-size:1.25rem;
        }

        .customer-avatar{
            width:64px;
            height:64px;
            font-size:1.55rem;
        }
    }
</style>

<div class="customer-details-page">

    <div class="customer-details-topbar">
        <div>
            <h1 class="customer-details-title">Customer Details</h1>
            <p class="customer-details-subtitle">View complete information of the customer</p>
        </div>

        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary customer-back-btn">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="customer-details-stack">

        <div class="card customer-profile-card">
            <div class="card-body">

                <div class="customer-hero">
                    <div class="customer-avatar">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($customer->full_name, 0, 1)) }}
                    </div>

                    <div>
                        <div class="customer-hero-name">{{ $customer->full_name }}</div>
                        <p class="customer-hero-sub">Registered renter/customer profile</p>
                    </div>
                </div>

                <div class="details-grid">
                    <div class="detail-box">
                        <div class="detail-label">Full Name</div>
                        <div class="detail-value large">{{ $customer->full_name ?: '-' }}</div>
                    </div>

                    <div class="detail-box">
                        <div class="detail-label">Contact Number</div>
                        <div class="detail-value">{{ $customer->contact_number ?: '-' }}</div>
                    </div>

                    <div class="detail-box">
                        <div class="detail-label">Address</div>
                        <div class="detail-value">{{ $customer->address ?: '-' }}</div>
                    </div>

                    <div class="detail-box">
                        <div class="detail-label">License Number</div>
                        <div class="detail-value">{{ $customer->license_number ?: '-' }}</div>
                    </div>
                </div>

            </div>
        </div>

        <div class="card customer-notes-card">
            <div class="card-body">
                <div class="notes-title">Notes</div>
                <div class="notes-box">
                    {{ $customer->notes ?: 'No notes available.' }}
                </div>
            </div>
        </div>

    </div>

</div>

@endsection