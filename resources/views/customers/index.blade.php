@extends('layouts.app-custom')

@section('content')

<style>
    :root{
        --cs-accent:#84cc16;
        --cs-accent-dark:#65a30d;
        --cs-accent-soft:#f7fee7;
        --cs-text:#111827;
        --cs-muted:#6b7280;
        --cs-line:#e5e7eb;
        --cs-card:#ffffff;
        --cs-shadow:0 12px 30px rgba(15,23,42,.07);
    }

    .customers-page{
        max-width:1450px;
        margin:0 auto;
    }

    .customers-topbar{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:16px;
        flex-wrap:wrap;
        margin-bottom:22px;
    }

    .customers-title{
        font-size:2rem;
        font-weight:900;
        color:var(--cs-text);
        margin-bottom:4px;
    }

    .customers-subtitle{
        color:var(--cs-muted);
        margin-bottom:0;
    }

    .customers-stat{
        display:inline-flex;
        align-items:center;
        gap:10px;
        background:#fff;
        border:1px solid #e5eedc;
        border-radius:999px;
        padding:10px 16px;
        box-shadow:0 8px 18px rgba(0,0,0,.04);
        color:#4b5563;
        font-weight:800;
        font-size:.92rem;
    }

    .customers-main-card{
        border:0;
        border-radius:28px;
        background:var(--cs-card);
        box-shadow:var(--cs-shadow);
        overflow:hidden;
    }

    .customers-main-card .card-body{
        padding:22px;
    }

    .customers-table-wrap{
        overflow-x:auto;
    }

    .customers-table{
        margin-bottom:0;
        min-width:980px;
    }

    .customers-table thead th{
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

    .customers-table tbody td{
        padding:16px 14px;
        vertical-align:middle;
        border-bottom:1px solid #eef2f7;
    }

    .customer-row{
        transition:.18s ease;
    }

    .customer-row:hover{
        background:#fafdf8;
    }

    .customer-name{
        font-weight:900;
        color:#111827;
        line-height:1.2;
    }

    .customer-sub{
        font-size:.83rem;
        color:#6b7280;
        margin-top:4px;
    }

    .info-text{
        color:#374151;
        font-weight:600;
    }

    .license-badge{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:8px 12px;
        border-radius:999px;
        background:#f8fafc;
        border:1px solid #e5e7eb;
        color:#334155;
        font-size:.83rem;
        font-weight:800;
    }

    .action-group{
        display:flex;
        justify-content:center;
        flex-wrap:wrap;
        gap:8px;
    }

    .action-btn{
        min-width:78px;
        border-radius:12px;
        font-weight:800;
        padding:8px 14px;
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
        color:var(--cs-accent-dark);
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

    @media (max-width:767px){
        .customers-title{
            font-size:1.6rem;
        }

        .customers-main-card .card-body{
            padding:16px;
        }

        .action-group{
            justify-content:flex-start;
        }
    }
</style>

<div class="customers-page">

    <div class="customers-topbar">
        <div>
            <h1 class="customers-title">Customers</h1>
            <p class="customers-subtitle">List of registered renters/customers</p>
        </div>

        <div class="customers-stat">
            <i class="bi bi-people"></i>
            {{ $customers->total() ?? $customers->count() }} customer(s)
        </div>
    </div>

    <div class="card customers-main-card">
        <div class="card-body">

            <div class="customers-table-wrap">
                <table class="table customers-table align-middle">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Contact Number</th>
                            <th>Address</th>
                            <th>License Number</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($customers as $customer)
                            <tr class="customer-row">
                                <td>
                                    <div class="customer-name">{{ $customer->full_name }}</div>
                                    <div class="customer-sub">Registered customer</div>
                                </td>

                                <td>
                                    <div class="info-text">{{ $customer->contact_number ?: '-' }}</div>
                                </td>

                                <td>
                                    <div class="info-text">{{ $customer->address ?: '-' }}</div>
                                </td>

                                <td>
                                    <span class="license-badge">
                                        <i class="bi bi-card-text"></i>
                                        {{ $customer->license_number ?: '-' }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <div class="action-group">
                                        <a href="{{ route('customers.show', $customer) }}"
                                           class="btn btn-sm btn-outline-success action-btn">
                                            View
                                        </a>

                                        <a href="{{ route('customers.edit', $customer) }}"
                                           class="btn btn-sm btn-outline-primary action-btn">
                                            Edit
                                        </a>

                                        @if(auth()->user()->role === 'admin')
                                            <form action="{{ route('customers.destroy', $customer) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger action-btn"
                                                        onclick="return confirm('Delete this customer?')">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i class="bi bi-people"></i>
                                        </div>
                                        <div class="empty-state-title">No customers found</div>
                                        <p class="empty-state-text">There are no customer records available yet.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrap">
                {{ $customers->links() }}
            </div>

        </div>
    </div>

</div>

@endsection