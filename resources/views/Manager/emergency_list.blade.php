@extends('layouts.admin_master')

@section('title', 'Emergency Incidents')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>

@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }
.badge-open        { background:#fee2e2; color:#991b1b; font-size:11px; padding:3px 10px; border-radius:12px; white-space:nowrap; font-weight:600; }
.badge-in-progress { background:#fef9c3; color:#854d0e; font-size:11px; padding:3px 10px; border-radius:12px; white-space:nowrap; font-weight:600; }
.badge-closed      { background:#dcfce7; color:#166534; font-size:11px; padding:3px 10px; border-radius:12px; white-space:nowrap; font-weight:600; }
.filter-card { background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:18px 22px; margin-bottom:24px; }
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
            <h1 class="fs-3 mb-1">Emergency Incidents</h1>
            <p class="mb-0 text-muted">All incident reports submitted by drivers</p>
        </div>
        @php
            $open       = $emergencies->where('status', 'OPEN')->count();
            $inProgress = $emergencies->where('status', 'IN_PROGRESS')->count();
            $closed     = $emergencies->where('status', 'CLOSED')->count();
        @endphp
        <div class="d-flex gap-2 flex-wrap">
            <span class="badge-open px-3 py-2" style="font-size:12px;">
                <i class="ti ti-alert-triangle me-1"></i>{{ $open }} Open
            </span>
            <span class="badge-in-progress px-3 py-2" style="font-size:12px;">
                <i class="ti ti-loader me-1"></i>{{ $inProgress }} In Progress
            </span>
            <span class="badge-closed px-3 py-2" style="font-size:12px;">
                <i class="ti ti-circle-check me-1"></i>{{ $closed }} Closed
            </span>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('manager.emergency_list') }}" id="filterForm">
            <div class="row g-3 align-items-end">

                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">From Date</label>
                    <input type="date" name="from_date" id="from_date"
                        class="form-control form-control-sm"
                        value="{{ request('from_date') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">To Date</label>
                    <input type="date" name="to_date" id="to_date"
                        class="form-control form-control-sm"
                        value="{{ request('to_date') }}"
                        min="{{ request('from_date') }}">
                    <div id="date-error"
                         style="display:none;font-size:11px;color:#dc2626;margin-top:3px;">
                        To date cannot be before From date.
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:13px">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">— All Statuses —</option>
                        <option value="OPEN"
                            {{ request('status') === 'OPEN' ? 'selected' : '' }}>Open</option>
                        <option value="IN_PROGRESS"
                            {{ request('status') === 'IN_PROGRESS' ? 'selected' : '' }}>
                            In Progress
                        </option>
                        <option value="CLOSED"
                            {{ request('status') === 'CLOSED' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:13px">
                        Incident Type
                    </label>
                    <select name="type_id" class="form-select form-select-sm">
                        <option value="">— All Types —</option>
                        @foreach($incidentTypes as $type)
                            <option value="{{ $type->id }}"
                                {{ request('type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-fill">
                            <i class="ti ti-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('manager.emergency_list') }}"
                           class="btn btn-outline-secondary btn-sm flex-fill">
                            <i class="ti ti-x me-1"></i>Clear
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>

    <!-- {{-- Active filter pills --}}
    @if(request('status') || request('type_id') || request('from_date') || request('to_date'))
    <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
        <span style="font-size:12px;color:#6b7280;">Filtering by:</span>
        @if(request('status'))
        <span style="background:#eff6ff;color:#1d4ed8;font-size:11px;padding:3px 10px;border-radius:20px;border:1px solid #bfdbfe;">
            Status: {{ ucfirst(strtolower(str_replace('_', ' ', request('status')))) }}
        </span>
        @endif
        @if(request('type_id'))
        <span style="background:#f5f3ff;color:#6d28d9;font-size:11px;padding:3px 10px;border-radius:20px;border:1px solid #ddd6fe;">
            Type: {{ $incidentTypes->firstWhere('id', request('type_id'))?->name ?? '—' }}
        </span>
        @endif
        @if(request('from_date'))
        <span style="background:#f0fdf4;color:#166534;font-size:11px;padding:3px 10px;border-radius:20px;border:1px solid #bbf7d0;">
            From: {{ \Carbon\Carbon::parse(request('from_date'))->format('d M Y') }}
        </span>
        @endif
        @if(request('to_date'))
        <span style="background:#f0fdf4;color:#166534;font-size:11px;padding:3px 10px;border-radius:20px;border:1px solid #bbf7d0;">
            To: {{ \Carbon\Carbon::parse(request('to_date'))->format('d M Y') }}
        </span>
        @endif
        <span style="font-size:12px;color:#6b7280;">
            — {{ $emergencies->count() }} result{{ $emergencies->count() !== 1 ? 's' : '' }}
        </span>
    </div>
    @endif -->

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="emergencyTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Driver</th>
                            <th>Incident Type</th>
                            <th>Location</th>
                            <th>Reported On</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($emergencies as $idx => $e)
                        <tr>
                         <td class="fw-semibold text-muted" style="font-size:13px">
                            {{ $loop->iteration }}
                        </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($e->profile_image)
                                        <img src="{{ asset('public/uploads/users/'.$e->profile_image) }}"
                                             class="rounded-circle" width="34" height="34"
                                             style="object-fit:cover;">
                                    @else
                                        <div class="rounded-circle bg-danger d-flex
                                             align-items-center justify-content-center
                                             text-white fw-bold"
                                             style="width:34px;height:34px;font-size:13px;flex-shrink:0;">
                                            {{ strtoupper(substr($e->driver_name ?? 'D', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px">
                                            {{ $e->driver_name ?? '—' }}
                                        </div>
                                        <div class="text-muted" style="font-size:11px">
                                            {{ $e->driver_mobile ?? '' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:13px">
                                {{ $e->incident_type_name ?? '—' }}
                            </td>
                            <td style="font-size:12px;max-width:160px;">
                                @if($e->latitude && $e->longitude)
                                    <a href="https://www.google.com/maps?q={{ $e->latitude }},{{ $e->longitude }}"
                                       target="_blank"
                                       style="color:#3b82f6;text-decoration:none;font-size:12px;">
                                        <i class="ti ti-map-pin me-1"></i>
                                        {{ Str::limit($e->location, 25) }}
                                    </a>
                                @else
                                    <span class="text-muted">
                                        <i class="ti ti-map-pin me-1"></i>
                                        {{ Str::limit($e->location ?? '—', 25) }}
                                    </span>
                                @endif
                            </td>
                            <td style="font-size:12px;white-space:nowrap">
                                {{ \Carbon\Carbon::parse($e->created_at)->format('d M Y') }}<br>
                                <span class="text-muted">
                                    {{ \Carbon\Carbon::parse($e->created_at)->format('h:i A') }}
                                </span>
                            </td>
                            <td>
                                @if($e->status === 'OPEN')
                                    <span class="badge-open">Open</span>
                                @elseif($e->status === 'IN_PROGRESS')
                                    <span class="badge-in-progress">In Progress</span>
                                @else
                                    <span class="badge-closed">Closed</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('manager.emergency_detail', $e->id) }}"
                                   class="btn btn-sm btn-warning">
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

    var table = $('#emergencyTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        language: { search: '', searchPlaceholder: 'Search driver, location...' },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        columnDefs: [{ orderable: false, targets: [0, 1, 6] }],
        order: [[5, 'asc'], [4, 'desc']],
        rowCallback: function (row, data, index) {
            // index = 0-based position in current filtered/sorted result set
            var pageInfo = table.page.info();
            var serialNo = pageInfo.start + index + 1;
            $('td:eq(0)', row).html(serialNo);
        }
    });

    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

    // Date validation
    $('#filterForm').on('submit', function (e) {
        const from = $('#from_date').val();
        const to   = $('#to_date').val();
        if (from && to && to < from) {
            e.preventDefault();
            $('#date-error').show();
            $('#to_date').css('border-color', '#dc2626');
            $('#to_date').focus();
            return false;
        }
        $('#date-error').hide();
        $('#to_date').css('border-color', '');
    });

    $('#from_date').on('change', function () {
        const val = $(this).val();
        $('#to_date').attr('min', val);
        const toVal = $('#to_date').val();
        if (toVal && toVal < val) {
            $('#to_date').val('');
            $('#date-error').show();
            $('#to_date').css('border-color', '#dc2626');
        } else {
            $('#date-error').hide();
            $('#to_date').css('border-color', '');
        }
    });

    $('#to_date').on('change', function () {
        const from = $('#from_date').val();
        const to   = $(this).val();
        if (from && to < from) {
            $('#date-error').show();
            $(this).css('border-color', '#dc2626');
        } else {
            $('#date-error').hide();
            $(this).css('border-color', '');
        }
    });

});
</script>
@endpush