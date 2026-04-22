@extends('layouts.app-custom')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold mb-1">Activity Logs</h1>
        <p class="text-muted mb-0">System activity history</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
<div class="card-body p-4">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-light">
<tr>
<th>Date</th>
<th>User</th>
<th>Action</th>
<th>Module</th>
<th>Details</th>
</tr>
</thead>

<tbody>

@forelse($logs as $log)

<tr style="cursor:pointer"
data-bs-toggle="modal"
data-bs-target="#logModal{{ $log->id }}">

<td>{{ $log->created_at->format('M d, Y h:i A') }}</td>

<td>
<span class="fw-semibold">
{{ $log->user->name ?? 'System' }}
</span>
</td>

<td>
<span class="badge bg-primary">
{{ ucfirst($log->action) }}
</span>
</td>

<td>
<span class="badge bg-secondary">
{{ ucfirst($log->module) }}
</span>
</td>

<td class="text-muted">
Click to view
</td>

</tr>

{{-- MODAL --}}
<div class="modal fade" id="logModal{{ $log->id }}" tabindex="-1">

<div class="modal-dialog modal-lg">

<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Activity Details</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<div class="row g-3">

<div class="col-md-6">
<strong>Date</strong><br>
{{ $log->created_at->format('M d, Y h:i A') }}
</div>

<div class="col-md-6">
<strong>User</strong><br>
{{ $log->user->name ?? 'System' }}
</div>

<div class="col-md-6">
<strong>Action</strong><br>
{{ ucfirst($log->action) }}
</div>

<div class="col-md-6">
<strong>Module</strong><br>
{{ ucfirst($log->module) }}
</div>

<div class="col-12">
<strong>Description</strong>
<div class="p-3 bg-light rounded mt-2">
{{ $log->description }}
</div>
</div>

</div>

</div>

<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">
Close
</button>
</div>

</div>
</div>
</div>

@empty

<tr>
<td colspan="5" class="text-center py-4 text-muted">
No activity logs found
</td>
</tr>

@endforelse

</tbody>
</table>

</div>


</div>
</div>

@endsection