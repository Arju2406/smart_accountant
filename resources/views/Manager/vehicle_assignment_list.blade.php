@extends('layouts.admin_master')

@section('title', 'Vehicle Assignment Requests')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>

@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }
.badge-pending  { background:#fef9c3; color:#854d0e; font-size:11px; padding:3px 10px; border-radius:12px; font-weight:600; white-space:nowrap; }
.badge-approved { background:#dcfce7; color:#166534; font-size:11px; padding:3px 10px; border-radius:12px; font-weight:600; white-space:nowrap; }
.badge-rejected { background:#fee2e2; color:#991b1b; font-size:11px; padding:3px 10px; border-radius:12px; font-weight:600; white-space:nowrap; }
</style>
@endpush

@section('content')

<div class="toast-container-custom">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show toast-custom d-flex align-items-center">
        <i class="ti ti-circle-check fs-5 me-2"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show toast-custom d-flex align-items-center">
        <i class="ti ti-alert-circle fs-5 me-2"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
</div>

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">Vehicle Assignment Requests</h1>
            <p class="mb-0 text-muted">
                Review driver license submissions and assign company vehicles
            </p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-sm-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-2">
                        <i class="ti ti-list fs-5 text-primary"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px;">Total Requests</div>
                        <div class="fs-4 fw-bold">{{ $stats['total'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-2">
                        <i class="ti ti-clock fs-5 text-warning"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px;">Pending</div>
                        <div class="fs-4 fw-bold text-warning">{{ $stats['pending'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-2">
                        <i class="ti ti-circle-check fs-5 text-success"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px;">Approved</div>
                        <div class="fs-4 fw-bold text-success">{{ $stats['approved'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-2">
                        <i class="ti ti-circle-x fs-5 text-danger"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px;">Rejected</div>
                        <div class="fs-4 fw-bold text-danger">{{ $stats['rejected'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="requestTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Driver</th>
                            <th>Driving License</th>
                            <th>Requested On</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $idx => $r)
                        <tr>
                            <td class="text-muted" style="font-size:13px;">{{ $r->id }}</td>

                            {{-- Driver --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($r->profile_image)
                                        <img src="{{ asset('public/uploads/users/'.$r->profile_image) }}"
                                             class="rounded-circle" width="36" height="36"
                                             style="object-fit:cover;flex-shrink:0;">
                                    @else
                                        <div class="rounded-circle bg-primary d-flex
                                             align-items-center justify-content-center
                                             text-white fw-bold"
                                             style="width:36px;height:36px;font-size:13px;flex-shrink:0;">
                                            {{ strtoupper(substr($r->driver_name ?? 'D', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px;">
                                            {{ $r->driver_name }}
                                        </div>
                                        <div class="text-muted" style="font-size:11px;">
                                            {{ $r->mobile }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Driving License --}}
                            <td>
                                <a href="{{ asset('public/'.$r->driving_license) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-secondary"
                                   style="font-size:11px;">
                                    <i class="ti ti-eye me-1"></i>View License
                                </a>
                            </td>

                            {{-- Requested On --}}
                            <td style="font-size:12px;white-space:nowrap;">
                                {{ \Carbon\Carbon::parse($r->created_at)->format('d M Y') }}<br>
                                <span class="text-muted">
                                    {{ \Carbon\Carbon::parse($r->created_at)->format('h:i A') }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($r->status === 'PENDING')
                                    <span class="badge-pending">Pending</span>
                                @elseif($r->status === 'APPROVED')
                                    <span class="badge-approved">Approved</span>
                                @else
                                    <span class="badge-rejected">Rejected</span>
                                    @if($r->reject_reason)
                                    <div class="text-muted" style="font-size:10px;margin-top:2px;">
                                        {{ Str::limit($r->reject_reason, 30) }}
                                    </div>
                                    @endif
                                @endif
                            </td>

                            {{-- Action --}}
                            <td>
                                @if($r->status === 'PENDING')
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-success" title="Approve & Assign"
                                        data-bs-toggle="modal"
                                        data-bs-target="#approveModal{{ $r->id }}">
                                        <i class="ti ti-check me-1"></i>Approve
                                    </button>
                                    <button class="btn btn-sm btn-danger" title="Reject"
                                        data-bs-toggle="modal"
                                        data-bs-target="#rejectModal{{ $r->id }}">
                                        <i class="ti ti-x me-1"></i>Reject
                                    </button>
                                </div>
                                @else
                                    <span class="text-muted" style="font-size:12px;">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- ═══════════════════════════════════════════════════════ --}}
{{--  PER-REQUEST MODALS                                     --}}
{{-- ═══════════════════════════════════════════════════════ --}}
@foreach($requests as $r)
@if($r->status === 'PENDING')

{{-- APPROVE MODAL --}}
<div class="modal fade" id="approveModal{{ $r->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">

            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:38px;height:38px;border-radius:10px;background:#dcfce7;
                         display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="ti ti-truck" style="color:#16a34a;font-size:18px;"></i>
                    </div>
                    <div>
                        <div class="fw-bold" style="font-size:14px;">Approve & Assign Vehicle</div>
                        <div style="font-size:11px;color:#6b7280;">
                            Driver: {{ $r->driver_name }}
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('manager.vehicle_assign_approve', $r->id) }}" method="POST">
                @csrf

                <div class="modal-body" style="padding:20px 24px;">

                    {{-- License preview --}}
                    <div class="d-flex align-items-center gap-2 mb-3 p-3"
                         style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;">
                        <i class="ti ti-license text-success fs-5"></i>
                        <div style="flex:1;">
                            <div style="font-size:12px;font-weight:600;color:#166534;">
                                Driving License Submitted
                            </div>
                        </div>
                        <a href="{{ asset('public/'.$r->driving_license) }}"
                           target="_blank"
                           class="btn btn-sm btn-outline-success"
                           style="font-size:11px;">
                            <i class="ti ti-eye me-1"></i>View
                        </a>
                    </div>

                    <div>
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Select Vehicle to Assign <span class="text-danger">*</span>
                        </label>
                        @if($availableVehicles->count() > 0)
                        <select name="vehicle_id" class="form-select form-select-sm" required>
                            <option value="">— Choose a vehicle —</option>
                            @foreach($availableVehicles as $v)
                            <option value="{{ $v->id }}">
                                {{ $v->vehicle_number }} — {{ $v->brand }}
                                ({{ $v->vehicle_type_name }})
                            </option>
                            @endforeach
                        </select>
                        <div class="text-muted mt-1" style="font-size:11px;">
                            Only unassigned vehicles are listed
                        </div>
                        @else
                        <div class="p-3" style="background:#fff7ed;border:1px solid #fed7aa;
                             border-radius:8px;font-size:13px;color:#92400e;">
                            <i class="ti ti-alert-triangle me-1"></i>
                            No unassigned vehicles available. Please add or free up a vehicle first.
                        </div>
                        @endif
                    </div>

                </div>

                <div class="modal-footer" style="border-top:1px solid #e9ecef;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Cancel</button>
                    @if($availableVehicles->count() > 0)
                    <button type="submit" class="btn btn-success btn-sm px-4">
                        <i class="ti ti-circle-check me-1"></i>Approve & Assign
                    </button>
                    @endif
                </div>
            </form>

        </div>
    </div>
</div>

{{-- REJECT MODAL --}}
<div class="modal fade" id="rejectModal{{ $r->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">

            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <div>
                    <div class="fw-bold" style="font-size:14px;">Reject Request</div>
                    <div style="font-size:11px;color:#6b7280;">
                        Driver: {{ $r->driver_name }}
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('manager.vehicle_assign_reject', $r->id) }}" method="POST">
                @csrf

                <div class="modal-body" style="padding:20px 24px;">
                    <label class="form-label fw-semibold" style="font-size:13px;">
                        Reason for Rejection
                    </label>
                    <textarea name="reject_reason" class="form-control form-control-sm"
                            rows="3" style="font-size:13px;resize:none;"
                            placeholder="e.g. License is expired, unclear document..." Required></textarea>
                </div>

                <div class="modal-footer" style="border-top:1px solid #e9ecef;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm px-4">
                        <i class="ti ti-x me-1"></i>Reject Request
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endif
@endforeach

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {

    var table = $('#requestTable').DataTable({
    pageLength: 25,
    language: { search: '', searchPlaceholder: 'Search driver...' },
    dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
    columnDefs: [{ orderable: false, targets: [0, 2, 5] }],
    order: [[4, 'asc'], [3, 'desc']],

    drawCallback: function(settings) {
        var api = this.api();
        var start = api.page.info().start;

        api.column(0, { page: 'current' }).nodes().each(function(cell, i) {
            cell.innerHTML = start + i + 1;
        });
    }
});

    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

});
</script>
@endpush