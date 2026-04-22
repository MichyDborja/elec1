@extends('layouts.app-custom')

@section('content')

<style>
    :root{
        --emp-accent:#84cc16;
        --emp-accent-dark:#65a30d;
        --emp-accent-soft:#f7fee7;
        --emp-text:#111827;
        --emp-muted:#6b7280;
        --emp-line:#e5e7eb;
        --emp-card:#ffffff;
        --emp-shadow:0 12px 30px rgba(15,23,42,.07);
    }

    .employees-page{
        max-width:1450px;
        margin:0 auto;
    }

    .employees-topbar{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:16px;
        flex-wrap:wrap;
        margin-bottom:22px;
    }

    .employees-title{
        font-size:2rem;
        font-weight:900;
        color:var(--emp-text);
        margin-bottom:4px;
    }

    .employees-subtitle{
        color:var(--emp-muted);
        margin-bottom:0;
    }

    .employees-top-right{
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

    .add-employee-btn{
        border-radius:16px;
        padding:11px 18px;
        font-weight:900;
        box-shadow:0 10px 20px rgba(132,204,22,.18);
    }

    .employees-main-card{
        border:0;
        border-radius:28px;
        background:var(--emp-card);
        box-shadow:var(--emp-shadow);
        overflow:hidden;
    }

    .employees-main-card .card-body{
        padding:22px;
    }

    .table-wrap{
        overflow-x:auto;
    }

    .employees-table{
        margin-bottom:0;
        min-width:950px;
    }

    .employees-table thead th{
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

    .employees-table tbody td{
        padding:18px 14px;
        vertical-align:middle;
        border-bottom:1px solid #eef2f7;
    }

    .employee-row{
        transition:.18s ease;
    }

    .employee-row:hover{
        background:#fafdf8;
    }

    .employee-main{
        display:flex;
        align-items:center;
        gap:12px;
    }

    .employee-avatar{
        width:46px;
        height:46px;
        border-radius:14px;
        background:linear-gradient(135deg,#f3fde7,#ffffff);
        border:1px solid #dbe8cf;
        color:var(--emp-accent-dark);
        display:inline-flex;
        align-items:center;
        justify-content:center;
        font-size:1.1rem;
        flex-shrink:0;
        box-shadow:0 6px 16px rgba(0,0,0,.04);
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

    .role-badge{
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

    .role-admin{
        background:#dbeafe;
        color:#1d4ed8;
    }

    .role-employee{
        background:#f3f4f6;
        color:#374151;
    }

    .created-chip{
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

    .employee-actions{
        display:flex;
        justify-content:center;
        gap:8px;
        flex-wrap:wrap;
    }

    .action-btn{
        min-width:78px;
        border-radius:12px;
        font-weight:800;
        padding:7px 13px;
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
        color:var(--emp-accent-dark);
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
        .employees-title{
            font-size:1.6rem;
        }

        .employees-main-card .card-body{
            padding:16px;
        }
    }
</style>

<div class="employees-page">

    <div class="employees-topbar">
        <div>
            <h1 class="employees-title">Employees</h1>
            <p class="employees-subtitle">Manage employee accounts and roles</p>
        </div>

        <div class="employees-top-right">
            <span class="top-chip">
                <i class="bi bi-people-fill"></i>
                {{ $employees->total() ?? $employees->count() }} employee(s)
            </span>

            <a href="{{ route('employees.create') }}" class="btn btn-primary add-employee-btn">
                + Add Employee
            </a>
        </div>
    </div>

    <div class="card employees-main-card">
        <div class="card-body">

            <div class="table-wrap">
                <table class="table employees-table align-middle">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($employees as $employee)
                            <tr class="employee-row">
                                <td>
                                    <div class="employee-main">
                                        <span class="employee-avatar">
                                            <i class="bi bi-person-badge-fill"></i>
                                        </span>

                                        <div>
                                            <div class="main-text">{{ $employee->name }}</div>
                                            <div class="sub-text">Employee account</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="main-text">{{ $employee->email }}</div>
                                </td>

                                <td>
                                    @if($employee->role === 'admin')
                                        <span class="role-badge role-admin">Admin</span>
                                    @else
                                        <span class="role-badge role-employee">Employee</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="created-chip">
                                        <i class="bi bi-calendar3"></i>
                                        {{ $employee->created_at->format('M d, Y') }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <div class="employee-actions">
                                        <a href="{{ route('employees.edit', $employee->id) }}"
                                           class="btn btn-sm btn-outline-primary action-btn">
                                            Edit
                                        </a>

                                        <form action="{{ route('employees.destroy', $employee->id) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger action-btn"
                                                    onclick="return confirm('Delete this employee?')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i class="bi bi-person-badge"></i>
                                        </div>
                                        <div class="empty-state-title">No employees found</div>
                                        <p class="empty-state-text">There are no employee accounts available yet.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrap">
                {{ $employees->links() }}
            </div>

        </div>
    </div>

</div>

@endsection