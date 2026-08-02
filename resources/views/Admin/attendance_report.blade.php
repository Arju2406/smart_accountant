@extends('layouts.admin_master')

@section('title', 'Attendance Report')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>

@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }
.filter-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:18px 20px; margin-bottom:20px; }
.stat-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:14px 16px; }
.stat-label { font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.4px; margin-bottom:4px; }
.stat-value { font-size:22px; font-weight:800; }
</style>
@endpush

@section('content')

<div class="toast-container-custom">
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show toast-custom d-flex align-items-center">
        <i class="ti ti-alert-circle fs-5 me-2"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
</div>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 fw-bold mb-1">Attendance Report</h1>
            <p class="mb-0 text-muted" style="font-size:13px;">
                Default shows today's attendance across all companies
            </p>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.attendance') }}" id="filterForm">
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

                {{-- Driver --}}
                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:13px;">
                        <i class="ti ti-steering-wheel me-1 text-success"></i>Driver
                    </label>
                    <select name="driver_id" id="driverSelect"
                        class="form-select form-select-sm">
                        <option value="">
                            {{ $companyId ? 'All Drivers' : '— Select company first —' }}
                        </option>
                        @foreach($drivers as $d)
                        <option value="{{ $d->id }}"
                            {{ $driverId == $d->id ? 'selected' : '' }}>
                            {{ $d->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- From Date --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">From Date</label>
                    <input type="date" name="from_date" id="fromDate"
                        class="form-control form-control-sm"
                        value="{{ $fromDate }}">
                </div>

                {{-- To Date --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">To Date</label>
                    <input type="date" name="to_date" id="toDate"
                        class="form-control form-control-sm"
                        value="{{ $toDate }}">
                </div>

                {{-- Buttons --}}
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="ti ti-search me-1"></i>Search
                    </button>
                    <a href="{{ route('admin.attendance') }}"
                       class="btn btn-outline-secondary btn-sm px-3">
                        <i class="ti ti-x"></i>
                    </a>
                </div>

            </div>

            {{-- Active Filters --}}
            @if($companyId || $driverId || $fromDate !== now()->toDateString() || $toDate !== now()->toDateString())
            <div class="mt-3 d-flex flex-wrap gap-2">
                @if($companyId)
                    @php $selectedCompany = $companies->find($companyId); @endphp
                    @if($selectedCompany)
                    <span style="background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:600;padding:3px 10px;border-radius:10px;">
                        <i class="ti ti-building me-1"></i>{{ $selectedCompany->name }}
                    </span>
                    @endif
                @endif
                @if($fromDate)
                <span style="background:#f0fdf4;color:#166534;font-size:11px;font-weight:600;padding:3px 10px;border-radius:10px;">
                    <i class="ti ti-calendar me-1"></i>
                    {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}
                    → {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}
                </span>
                @endif
            </div>
            @endif

        </form>
    </div>

    {{-- Stats --}}
    @php
        $totalRecords   = $attendance->count();
        $totalClockedIn = $attendance->filter(fn($a) => $a->sessions->isNotEmpty())->count();
        $totalCompleted = $attendance->filter(fn($a) => $a->sessions->isNotEmpty() && $a->sessions->last()->clock_out_time)->count();
        $totalWorking   = $attendance->filter(fn($a) => $a->sessions->isNotEmpty() && is_null($a->sessions->last()->clock_out_time))->count();
        $totalSessions  = $attendance->sum('session_count');
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Total Records</div>
                <div class="stat-value text-primary">{{ $totalRecords }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Clocked In</div>
                <div class="stat-value text-success">{{ $totalClockedIn }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Completed Shifts</div>
                <div class="stat-value text-warning">{{ $totalCompleted }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Still Working</div>
                <div class="stat-value text-info">{{ $totalWorking }}</div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0" style="border-radius:14px;overflow:hidden;">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="attendanceTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Driver</th>
                            <th>Date</th>
                            <th>First Clock In</th>
                            <th>Last Clock Out</th>
                            <th>Sessions</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendance as $idx => $a)
                        @php
                            $firstSession = $a->sessions->first();
                            $lastSession  = $a->sessions->last();
                            $currentlyIn  = $lastSession && is_null($lastSession->clock_out_time);
                        @endphp
                        <tr>
                            <td style="font-size:13px;">{{ $idx + 1 }}</td>

                            {{-- Driver --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($a->profile_image)
                                        <img src="{{ asset('public/uploads/users/'.$a->profile_image) }}"
                                             class="rounded-circle" width="32" height="32"
                                             style="object-fit:cover;flex-shrink:0;">
                                    @else
                                        <div style="width:32px;height:32px;border-radius:50%;
                                             background:#3b82f6;color:#fff;font-size:12px;
                                             font-weight:700;display:flex;align-items:center;
                                             justify-content:center;flex-shrink:0;">
                                            {{ strtoupper(substr($a->driver_name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px;">
                                            {{ $a->driver_name }}
                                        </div>
                                        <div class="text-muted" style="font-size:11px;">
                                            {{ $a->mobile ?? '—' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Date --}}
                            <td style="font-size:13px;white-space:nowrap;">
                                <span class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($a->date)->format('d M Y') }}
                                </span>
                                <div class="text-muted" style="font-size:11px;">
                                    {{ \Carbon\Carbon::parse($a->date)->format('l') }}
                                </div>
                            </td>

                            {{-- First Clock In --}}
                            <td>
                                @if($firstSession)
                                    <span style="background:#dcfce7;color:#166534;font-size:11px;
                                                 font-weight:600;padding:2px 8px;border-radius:8px;">
                                        {{ \Carbon\Carbon::parse($firstSession->clock_in_time)->format('h:i A') }}
                                    </span>
                                    @if($firstSession->clock_in_location)
                                        <div class="text-muted" style="font-size:11px;margin-top:2px;">
                                            <i class="ti ti-map-pin" style="font-size:10px;"></i>
                                            {{ Str::limit($firstSession->clock_in_location, 40) }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted" style="font-size:12px;">—</span>
                                @endif
                            </td>

                            {{-- Last Clock Out --}}
                            <td>
                                @if($lastSession && $lastSession->clock_out_time)
                                    <span style="background:#fee2e2;color:#991b1b;font-size:11px;
                                                 font-weight:600;padding:2px 8px;border-radius:8px;">
                                        {{ \Carbon\Carbon::parse($lastSession->clock_out_time)->format('h:i A') }}
                                    </span>
                                    @if($lastSession->clock_out_location)
                                        <div class="text-muted" style="font-size:11px;margin-top:2px;">
                                            <i class="ti ti-map-pin" style="font-size:10px;"></i>
                                            {{ Str::limit($lastSession->clock_out_location, 40) }}
                                        </div>
                                    @endif
                                @else
                                    <span style="background:#fef9c3;color:#854d0e;font-size:11px;
                                                 font-weight:600;padding:2px 8px;border-radius:8px;">
                                        Still Active
                                    </span>
                                @endif
                            </td>

                            {{-- Sessions --}}
                            <td>
                                <span style="background:#ede9fe;color:#4f46e5;font-size:11px;
                                             font-weight:600;padding:3px 9px;border-radius:12px;
                                             display:inline-block;">
                                    <i class="ti ti-repeat me-1" style="font-size:10px;"></i>
                                    {{ $a->session_count }} {{ Str::plural('session', $a->session_count) }}
                                </span>
                            </td>

                            {{-- Duration --}}
                            <td style="font-size:13px;">
                                @if($firstSession && $lastSession && $lastSession->clock_out_time)
                                    @php
                                        $diff = \Carbon\Carbon::parse($firstSession->clock_in_time)
                                            ->diff(\Carbon\Carbon::parse($lastSession->clock_out_time));
                                    @endphp
                                    <span class="fw-semibold">
                                        {{ $diff->h }}h {{ $diff->i }}m
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($currentlyIn)
                                    <span style="background:#dcfce7;color:#166534;font-size:11px;
                                                 font-weight:600;padding:3px 9px;border-radius:12px;">
                                        In
                                    </span>
                                @else
                                    <span style="background:#fee2e2;color:#991b1b;font-size:11px;
                                                 font-weight:600;padding:3px 9px;border-radius:12px;">
                                        Out
                                    </span>
                                @endif
                            </td>

                            {{-- View --}}
                            <td>
                                <a href="{{ route('admin.attendance_detail', $a->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   style="font-size:12px">
                                    <i class="ti ti-eye me-1"></i>View
                                </a>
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

    // ── Initialize DataTable ──────────────────────────
    var table = $('#attendanceTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            search: '',
            searchPlaceholder: 'Search...',
            paginate: {
                previous: '<i class="ti ti-chevron-left"></i>',
                next:     '<i class="ti ti-chevron-right"></i>'
            }
        },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        columnDefs: [
            { orderable: false, targets: [0, 3, 4, 5, 6, 7, 8] }
        ],
        order: [[2, 'desc']],
        drawCallback: function() {
            // ── Recount serial numbers on every draw ──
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

    // ── Company change → load drivers via AJAX ────────
    $('#companySelect').on('change', function() {
        var companyId = $(this).val();
        var driverSel = $('#driverSelect');

        if (!companyId) {
            driverSel.html('<option value="">— Select company first —</option>')
                     .prop('disabled', false);
            return;
        }

        driverSel.html('<option value="">Loading...</option>').prop('disabled', true);

        $.get('{{ route("admin.attendance.drivers") }}', { company_id: companyId })
            .done(function(drivers) {
                var html = '<option value="">All Drivers</option>';
                if (drivers.length === 0) {
                    html = '<option value="">No drivers found</option>';
                } else {
                    drivers.forEach(function(d) {
                        html += '<option value="' + d.id + '">' + d.name + '</option>';
                    });
                }
                driverSel.html(html).prop('disabled', false);
            })
            .fail(function() {
                driverSel.html('<option value="">Failed to load</option>')
                         .prop('disabled', false);
            });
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