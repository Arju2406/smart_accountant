@extends('layouts.admin_master')

@section('title', 'Drivers')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.toast-container-custom { position:fixed; top:20px; left:20px; z-index:9999; min-width:300px; }
.toast-custom { border-radius:10px; box-shadow:0 4px 20px rgba(0,0,0,.12); animation:slideInLeft .4s ease; }
@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }
.filter-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:18px 20px; margin-bottom:20px; }
.stat-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:16px 18px; }
.stat-label { font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.4px; margin-bottom:6px; }
.stat-value { font-size:26px; font-weight:800; line-height:1; }
.badge-pill { font-size:11px; font-weight:600; padding:2px 9px; border-radius:20px; display:inline-block; }
.badge-active   { background:#dcfce7; color:#166534; }
.badge-inactive { background:#fee2e2; color:#991b1b; }
.badge-pending  { background:#fef9c3; color:#854d0e; }
.badge-approved { background:#dcfce7; color:#166534; }
.badge-rejected { background:#fee2e2; color:#991b1b; }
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
            <h1 class="fs-3 fw-bold mb-1">Drivers</h1>
            <p class="mb-0 text-muted" style="font-size:13px;">All registered drivers</p>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.drivers') }}" id="filterForm">
            <div class="row g-3 align-items-end">

                {{-- Company --}}
                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:13px;">
                        <i class="ti ti-building me-1 text-primary"></i>Company
                    </label>
                    <select name="company_id" id="companySelect"
                        class="form-select form-select-sm">
                        <option value="">All Companies</option>
                        @foreach($companies as $c)
                        <option value="{{ $c->id }}"
                            {{ $companyId == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">
                        <i class="ti ti-toggle-left me-1 text-warning"></i>Status
                    </label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Status</option>
                        <option value="ACTIVE"   {{ $status === 'ACTIVE'   ? 'selected' : '' }}>Active</option>
                        <option value="INACTIVE" {{ $status === 'INACTIVE' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- From Date --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">
                        From Date
                    </label>
                    <input type="date" name="from_date" id="fromDate"
                        class="form-control form-control-sm"
                        value="{{ $fromDate }}">
                </div>

                {{-- To Date --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">
                        To Date
                    </label>
                    <input type="date" name="to_date" id="toDate"
                        class="form-control form-control-sm"
                        value="{{ $toDate }}">
                </div>

                {{-- Buttons --}}
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="ti ti-search me-1"></i>Search
                    </button>
                    <a href="{{ route('admin.drivers') }}"
                       class="btn btn-outline-secondary btn-sm px-3">
                        <i class="ti ti-x me-1"></i>Clear
                    </a>
                </div>

            </div>

            {{-- Active Filter Pills --}}
            @if($companyId || $status || $fromDate || $toDate)
            <div class="mt-3 d-flex flex-wrap gap-2">
                @if($companyId)
                    @php $selCompany = $companies->find($companyId); @endphp
                    @if($selCompany)
                    <span style="background:#eff6ff;color:#1d4ed8;font-size:11px;
                                 font-weight:600;padding:3px 10px;border-radius:10px;">
                        <i class="ti ti-building me-1"></i>{{ $selCompany->name }}
                    </span>
                    @endif
                @endif
                @if($status)
                <span style="background:{{ $status === 'ACTIVE' ? '#dcfce7' : '#fee2e2' }};
                             color:{{ $status === 'ACTIVE' ? '#166534' : '#991b1b' }};
                             font-size:11px;font-weight:600;padding:3px 10px;border-radius:10px;">
                    <i class="ti ti-toggle-left me-1"></i>{{ $status }}
                </span>
                @endif
                @if($fromDate || $toDate)
                <span style="background:#f0fdf4;color:#166534;font-size:11px;
                             font-weight:600;padding:3px 10px;border-radius:10px;">
                    <i class="ti ti-calendar me-1"></i>
                    {{ $fromDate ? \Carbon\Carbon::parse($fromDate)->format('d M Y') : 'Start' }}
                    →
                    {{ $toDate ? \Carbon\Carbon::parse($toDate)->format('d M Y') : 'Today' }}
                </span>
                @endif
            </div>
            @endif

        </form>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">
                    <i class="ti ti-users me-1"></i>Total Drivers
                </div>
                <div class="stat-value text-primary">{{ $totalDrivers }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">
                    <i class="ti ti-user-check me-1"></i>Active
                </div>
                <div class="stat-value text-success">{{ $activeDrivers }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">
                    <i class="ti ti-user-off me-1"></i>Inactive
                </div>
                <div class="stat-value text-danger">{{ $inactiveDrivers }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">
                    <i class="ti ti-clock me-1"></i>Pending Approval
                </div>
                <div class="stat-value text-warning">{{ $pendingDrivers }}</div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0" style="border-radius:14px;overflow:hidden;">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="driversTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Driver</th>
                            <th>Mobile</th>
                            <th>Company</th>
                            <th>Status</th>
                            <th>Approval</th>
                            <th>Joined</th>
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drivers as $idx => $d)
                        @php
                            $company = $companies->find($d->company_id);
                        @endphp
                        <tr>
                            <td style="font-size:13px;">{{ $idx + 1 }}</td>

                            {{-- Driver --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($d->profile_image)
                                        <img src="{{ asset('public/uploads/users/'.$d->profile_image) }}"
                                             class="rounded-circle" width="34" height="34"
                                             style="object-fit:cover;flex-shrink:0;">
                                    @else
                                        <div style="width:34px;height:34px;border-radius:50%;
                                             background:{{ $d->status === 'ACTIVE' ? '#3b82f6' : '#94a3b8' }};
                                             color:#fff;font-size:13px;font-weight:700;
                                             display:flex;align-items:center;justify-content:center;
                                             flex-shrink:0;">
                                            {{ strtoupper(substr($d->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px;">
                                            {{ $d->name }}
                                        </div>
                                        <div class="text-muted" style="font-size:11px;">
                                            {{ $d->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Mobile --}}
                            <td style="font-size:13px;">{{ $d->mobile ?? '—' }}</td>

                            {{-- Company --}}
                            <td>
                                @if($company)
                                <div style="font-size:12px;font-weight:600;color:#0f172a;">
                                    {{ $company->name }}
                                </div>
                                @else
                                <span class="text-muted" style="font-size:12px;">—</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td>
                                <span class="badge-pill {{ $d->status === 'ACTIVE' ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $d->status }}
                                </span>
                            </td>

                            {{-- Approval --}}
                            <td>
                                <span class="badge-pill
                                    {{ $d->admin_approval === 'Approved' ? 'badge-approved' :
                                       ($d->admin_approval === 'Pending'  ? 'badge-pending'  : 'badge-rejected') }}">
                                    {{ $d->admin_approval ?? 'Pending' }}
                                </span>
                            </td>

                            {{-- Joined --}}
                            <td style="font-size:12px;white-space:nowrap;">
                                {{ \Carbon\Carbon::parse($d->created_at)->format('d M Y') }}
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.approved_driver_detail', $d->id) }}"
                                       class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                 </div>
                             </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {

    var table = $('#driversTable').DataTable({
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            search: '',
            searchPlaceholder: 'Search driver...',
            paginate: {
                previous: '<i class="ti ti-chevron-left"></i>',
                next:     '<i class="ti ti-chevron-right"></i>'
            }
        },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        columnDefs: [
            { orderable: false, targets: [0, 1, 4, 5] }
        ],
        drawCallback: function() {
            var info  = this.api().page.info();
            var start = info.start;
            this.api().column(0, { page: 'current' }).nodes().each(function(cell, i) {
                cell.innerHTML = start + i + 1;
            });
        }
    });

    // ── Date validation ───────────────────────────────
    $('#fromDate').on('change', function() {
        var from = $(this).val();
        var to   = $('#toDate').val();
        if (to && from && from > to) {
            alert('From date cannot be later than To date.');
            $(this).val('');
        }
    });

    $('#toDate').on('change', function() {
        var from = $('#fromDate').val();
        var to   = $(this).val();
        if (from && to && to < from) {
            alert('To date cannot be earlier than From date.');
            $(this).val('');
        }
    });

    // ── Auto dismiss toasts ───────────────────────────
    setTimeout(function() {
        document.querySelectorAll('.toast-container-custom .alert').forEach(function(el) {
            el.style.transition = 'opacity .5s';
            el.style.opacity    = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);

});
</script>
@endpush