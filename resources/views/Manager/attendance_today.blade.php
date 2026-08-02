@extends('layouts.admin_master')

@section('title', "Today's Attendance")

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.driver-avatar      { width:38px; height:38px; border-radius:50%; object-fit:cover; }
.avatar-placeholder {
    width:38px; height:38px; border-radius:50%;
    background:#fef3c7; display:flex; align-items:center;
    justify-content:center; font-weight:700; font-size:14px; color:#d97706;
}
.badge-in     { background:#dcfce7; color:#166534; font-size:11px; padding:3px 9px; border-radius:12px; white-space:nowrap; font-weight:600; }
.badge-out    { background:#fee2e2; color:#991b1b; font-size:11px; padding:3px 9px; border-radius:12px; white-space:nowrap; font-weight:600; }
.session-pip  { display:inline-block; width:8px; height:8px; border-radius:50%; background:#6366f1; margin-right:3px; }

.toast-container-custom { position:fixed; top:20px; right:20px; z-index:9999; min-width:280px; }
.toast-custom { animation:slideIn .4s ease; box-shadow:0 4px 20px rgba(0,0,0,.12); border-radius:10px; }
@keyframes slideIn { from{transform:translateX(120%);opacity:0} to{transform:translateX(0);opacity:1} }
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
</div>

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="fs-3 mb-1">Today's Attendance</h1>
            <p class="mb-0 text-muted">
                <i class="ti ti-calendar me-1"></i>
                {{ \Carbon\Carbon::parse($today)->format('l, d F Y') }}
            </p>
        </div>
        <button class="btn btn-outline-secondary btn-sm" onclick="location.reload()">
            <i class="ti ti-refresh me-1"></i>Refresh
        </button>
    </div>

    {{-- Stats --}}
    @php
        $total      = $attendance->count();
        $stillIn    = $attendance->filter(fn($r) => $r->currently_in)->count();
        $clockedOut = $total - $stillIn;
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                        <i class="ti ti-users fs-4 text-primary"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Present</div>
                        <div class="fs-3 fw-bold">{{ $total }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3">
                        <i class="ti ti-map-pin fs-4 text-success"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Still Clocked In</div>
                        <div class="fs-3 fw-bold text-success">{{ $stillIn }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                        <i class="ti ti-logout fs-4 text-danger"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Clocked Out</div>
                        <div class="fs-3 fw-bold text-danger">{{ $clockedOut }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white border-bottom py-2 d-flex align-items-center">
            <span class="fw-semibold">
                <i class="ti ti-id-badge me-1 text-warning"></i>Driver Log
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="attendanceTable" class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Driver</th>
                            <th>First Clock In</th>
                            <th>Last Clock Out</th>
                            <th>Total Hours</th>
                            <th>Sessions</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendance as $idx => $rec)
                        @php
                            $lastSession = $rec->sessions->last();
                            $firstSession = $rec->sessions->first();
                        @endphp
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($rec->profile_image)
                                        <img src="{{ asset('public/uploads/users/' . $rec->profile_image) }}"
                                             class="driver-avatar" alt="">
                                    @else
                                        <div class="avatar-placeholder">
                                            {{ strtoupper(substr($rec->name ?? 'D', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold" style="font-size:14px">{{ $rec->name ?? '—' }}</div>
                                        <div class="text-muted" style="font-size:11px">{{ $rec->mobile ?? '' }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- First clock in --}}
                            <td>
                                <div class="fw-semibold text-success" style="font-size:13px">
                                    {{ $firstSession ? \Carbon\Carbon::parse($firstSession->clock_in_time)->format('h:i A') : ($rec->clock_in_time ?? '—') }}
                                </div>
                                @if($firstSession && $firstSession->clock_in_location)
                                <div class="text-muted" style="font-size:11px">
                                    <i class="ti ti-map-pin" style="font-size:10px"></i>
                                    {{ Str::limit($firstSession->clock_in_location, 60) }}
                                </div>
                                @endif
                            </td>

                            {{-- Last clock out --}}
                            <td>
                                @if($lastSession && $lastSession->clock_out_time)
                                    <div class="fw-semibold text-danger" style="font-size:13px">
                                        {{ \Carbon\Carbon::parse($lastSession->clock_out_time)->format('h:i A') }}
                                    </div>
                                    @if($lastSession->clock_out_location)
                                    <div class="text-muted" style="font-size:11px">
                                        <i class="ti ti-map-pin" style="font-size:10px"></i>
                                        {{ Str::limit($lastSession->clock_out_location, 60) }}
                                    </div>
                                    @endif
                                @else
                                    <span class="text-muted" style="font-size:12px">Still active</span>
                                @endif
                            </td>

                            {{-- Total hours from attendance table --}}
                            <td style="font-size:13px">{{ $rec->total_hours ?? '—' }}</td>

                            {{-- Session count --}}
                            <td>
                                <span class="badge bg-indigo bg-opacity-10 text-indigo" 
                                      style="background:#ede9fe!important;color:#4f46e5!important;font-size:11px;padding:3px 9px;border-radius:12px;">
                                    <i class="ti ti-repeat me-1" style="font-size:10px"></i>
                                    {{ $rec->session_count }} {{ Str::plural('session', $rec->session_count) }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($rec->currently_in)
                                    <span class="badge-in">In</span>
                                @else
                                    <span class="badge-out">Out</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('manager.attendance_detail', $rec->id) }}"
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
$(document).ready(function () {
    $('#attendanceTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        columnDefs: [{ orderable: false, targets: [0, 1, 5, 6, 7] }],
        language: {
            search: '',
            searchPlaceholder: 'Search driver...',
            emptyTable: 'No records today',
            zeroRecords: 'No matching records',
        }
    });

    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);
});
</script>
@endpush