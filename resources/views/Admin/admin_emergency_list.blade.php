@extends('layouts.admin_master')

@section('title', 'All Emergency Incidents')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<style>
.badge-open        { background:#fee2e2; color:#991b1b; font-size:11px; padding:3px 10px; border-radius:12px; white-space:nowrap; font-weight:600; }
.badge-in-progress { background:#fef9c3; color:#854d0e; font-size:11px; padding:3px 10px; border-radius:12px; white-space:nowrap; font-weight:600; }
.badge-closed      { background:#dcfce7; color:#166534; font-size:11px; padding:3px 10px; border-radius:12px; white-space:nowrap; font-weight:600; }

.filter-card { background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:18px 22px; margin-bottom:24px; }

.stat-pill { display:inline-flex; align-items:center; gap:6px; font-size:12px; padding:6px 14px; border-radius:20px; font-weight:600; white-space:nowrap; }
.stat-pill.total    { background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; }
.stat-pill.open     { background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; }
.stat-pill.progress { background:#fef9c3; color:#854d0e; border:1px solid #fde68a; }
.stat-pill.closed   { background:#dcfce7; color:#166534; border:1px solid #86efac; }

.dt-buttons { display:flex; gap:6px; flex-wrap:wrap; }
.dt-buttons .btn { font-size:12px !important; padding:5px 12px !important; border-radius:8px !important; }

.detail-info-row { display:flex; align-items:flex-start; gap:12px; padding:10px 0; border-bottom:1px solid #f1f5f9; }
.detail-info-row:last-child { border-bottom:none; }
.detail-icon  { width:32px; height:32px; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:15px; }
.detail-label { font-size:11px; color:#94a3b8; font-weight:600; text-transform:uppercase; letter-spacing:.4px; }
.detail-value { font-size:13px; color:#0f172a; font-weight:500; margin-top:1px; }
</style>
@endpush

@section('content')

{{-- Toast --}}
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
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="fs-3 mb-1">Emergency Incidents</h1>
            <p class="mb-0 text-muted">All incident reports across all companies</p>
        </div>
        @php
            $total      = $emergencies->count();
            $open       = $emergencies->where('status','OPEN')->count();
            $inProgress = $emergencies->where('status','IN_PROGRESS')->count();
            $closed     = $emergencies->where('status','CLOSED')->count();
        @endphp
        <div class="d-flex gap-2 flex-wrap">
            <span class="stat-pill total"><i class="ti ti-list"></i>{{ $total }} Total</span>
            <span a class="stat-pill open"><i class="ti ti-alert-triangle"></i>{{ $open }} Open</span>
            <span class="stat-pill total"><i class="ti ti-loader"></i>{{ $inProgress }} In Progress</span>
            <span class="stat-pill closed"><i class="ti ti-circle-check"></i>{{ $closed }} Closed</span>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.emergency_list') }}" id="filterForm">
            <div class="row g-3 align-items-end">

                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">From Date</label>
                    <input type="date" name="from_date" id="from_date"
                        class="form-control form-control-sm" value="{{ request('from_date') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">To Date</label>
                    <input type="date" name="to_date" id="to_date"
                        class="form-control form-control-sm"
                        value="{{ request('to_date') }}" min="{{ request('from_date') }}">
                    <div id="date-error" style="display:none;font-size:11px;color:#dc2626;margin-top:3px;">
                        To date cannot be before From date.
                    </div>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">Company</label>
                    <select name="company_id" class="form-select form-select-sm">
                        <option value="">— All Companies —</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}"
                                {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">— All Statuses —</option>
                        <option value="OPEN"        {{ request('status') === 'OPEN'        ? 'selected' : '' }}>Open</option>
                        <option value="IN_PROGRESS" {{ request('status') === 'IN_PROGRESS' ? 'selected' : '' }}>In Progress</option>
                        <option value="CLOSED"      {{ request('status') === 'CLOSED'      ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">Incident Type</label>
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
                        <a href="{{ route('admin.emergency_list') }}"
                           class="btn btn-outline-secondary btn-sm flex-fill">
                            <i class="ti ti-x me-1"></i>Clear
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="adminEmergencyTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Company</th>
                            <th>Driver</th>
                            <th>Incident Type</th>
                            <th>Location</th>
                            <th>Reported On</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($emergencies as $e)
                        <tr>
                            <td class="fw-semibold text-muted" style="font-size:13px">{{ $loop->iteration }}</td>

                            <td style="font-size:13px;font-weight:600;color:#0f172a;">
                                {{ $e->company_name ?? '—' }}
                            </td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($e->profile_image)
                                        <img src="{{ asset('public/uploads/users/'.$e->profile_image) }}"
                                             class="rounded-circle" width="34" height="34"
                                             style="object-fit:cover;">
                                    @else
                                        <div class="rounded-circle bg-danger d-flex align-items-center
                                             justify-content-center text-white fw-bold"
                                             style="width:34px;height:34px;font-size:13px;flex-shrink:0;">
                                            {{ strtoupper(substr($e->driver_name ?? 'D', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px">{{ $e->driver_name ?? '—' }}</div>
                                        <div class="text-muted" style="font-size:11px">{{ $e->driver_mobile ?? '' }}</div>
                                    </div>
                                </div>
                            </td>

                            <td style="font-size:13px">{{ $e->incident_type_name ?? '—' }}</td>

                            <td style="font-size:12px;max-width:150px;">
                                @if($e->latitude && $e->longitude)
                                    <a href="https://www.google.com/maps?q={{ $e->latitude }},{{ $e->longitude }}"
                                       target="_blank" style="color:#3b82f6;text-decoration:none;">
                                        <i class="ti ti-map-pin me-1"></i>{{ Str::limit($e->location ?? '', 22) }}
                                    </a>
                                @else
                                    <span class="text-muted">
                                        <i class="ti ti-map-pin me-1"></i>{{ Str::limit($e->location ?? '—', 22) }}
                                    </span>
                                @endif
                            </td>

                            <td style="font-size:12px;white-space:nowrap">
                                {{ \Carbon\Carbon::parse($e->created_at)->format('d M Y') }}<br>
                                <span class="text-muted">{{ \Carbon\Carbon::parse($e->created_at)->format('h:i A') }}</span>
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
                                <a href="{{ route('admin.emergency_detail', $e->id) }}"
                                class="btn btn-sm btn-primary">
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

{{-- DETAIL MODAL --}}
<div class="modal fade" id="emergencyDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:16px;border:none;">

            <div class="modal-header" style="background:#fff5f5;border-bottom:1px solid #fee2e2;border-radius:16px 16px 0 0;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;border-radius:10px;background:#fee2e2;display:flex;align-items:center;justify-content:center;">
                        <i class="ti ti-alert-triangle" style="font-size:20px;color:#dc2626;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0 fw-bold">
                            Incident Report <span id="modal-id" style="color:#dc2626;"></span>
                        </h5>
                        <div id="modal-reported-sub" style="font-size:12px;color:#64748b;"></div>
                    </div>
                </div>
                <span id="modal-status-badge" class="ms-auto me-3"></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <div class="row g-4">

                    {{-- Driver + Company --}}
                    <div class="col-md-5">
                        <div class="p-3" style="background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;">
                            <div class="d-flex align-items-center gap-3 mb-3 pb-3" style="border-bottom:1px solid #e2e8f0;">
                                <div id="modal-avatar-wrap"></div>
                                <div>
                                    <div id="modal-driver-name" style="font-size:15px;font-weight:700;color:#0f172a;"></div>
                                    <div style="font-size:12px;color:#64748b;">Driver</div>
                                </div>
                            </div>
                            <div class="detail-info-row">
                                <div class="detail-icon" style="background:#eff6ff;">
                                    <i class="ti ti-building" style="color:#3b82f6;"></i>
                                </div>
                                <div>
                                    <div class="detail-label">Company</div>
                                    <div class="detail-value" id="modal-company"></div>
                                </div>
                            </div>
                            <div class="detail-info-row">
                                <div class="detail-icon" style="background:#f0fdf4;">
                                    <i class="ti ti-device-mobile" style="color:#16a34a;"></i>
                                </div>
                                <div>
                                    <div class="detail-label">Mobile</div>
                                    <div class="detail-value" id="modal-mobile"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Incident Info --}}
                    <div class="col-md-7">
                        <div class="p-3" style="background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;">
                            <div class="detail-info-row">
                                <div class="detail-icon" style="background:#fff7ed;">
                                    <i class="ti ti-alert-circle" style="color:#ea580c;"></i>
                                </div>
                                <div>
                                    <div class="detail-label">Incident Type</div>
                                    <div class="detail-value" id="modal-type"></div>
                                </div>
                            </div>
                            <div class="detail-info-row">
                                <div class="detail-icon" style="background:#f0f9ff;">
                                    <i class="ti ti-clock" style="color:#0284c7;"></i>
                                </div>
                                <div>
                                    <div class="detail-label">Incident Time</div>
                                    <div class="detail-value" id="modal-time"></div>
                                </div>
                            </div>
                            <div class="detail-info-row">
                                <div class="detail-icon" style="background:#faf5ff;">
                                    <i class="ti ti-map-pin" style="color:#9333ea;"></i>
                                </div>
                                <div>
                                    <div class="detail-label">Location</div>
                                    <div class="detail-value" id="modal-location"></div>
                                    <div id="modal-maps-link" class="mt-1"></div>
                                </div>
                            </div>
                            <div class="detail-info-row">
                                <div class="detail-icon" style="background:#eff6ff;">
                                    <i class="ti ti-calendar" style="color:#3b82f6;"></i>
                                </div>
                                <div>
                                    <div class="detail-label">Reported On</div>
                                    <div class="detail-value" id="modal-reported"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Embedded Map --}}
                <div id="modal-map-wrap" class="mt-4" style="display:none;">
                    <div style="border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
                        <iframe id="modal-map-iframe" src=""
                            style="width:100%;height:260px;border:0;display:block;"
                            allowfullscreen loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>

            <div class="modal-footer" style="border-top:1px solid #f1f5f9;">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="ti ti-x me-1"></i>Close
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
{{-- DataTables core --}}
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
{{-- Buttons --}}
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
{{-- Excel --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
{{-- PDF --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
{{-- Print --}}
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
$(document).ready(function () {

    // ── DataTables init ──────────────────────────────────────────────────────
    var table = $('#adminEmergencyTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        language: {
            search: '',
            searchPlaceholder: 'Search company, driver, location...',
            lengthMenu: 'Show _MENU_ entries',
        },
        dom: '<"row mb-3"<"col-sm-12 col-md-3"l><"col-sm-12 col-md-5"B><"col-sm-12 col-md-4"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
                className: 'btn btn-sm btn-success',
                exportOptions: { columns: [0,1,2,3,4,5,6] },
                title: 'Emergency Incidents'
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="ti ti-file-type-pdf me-1"></i>PDF',
                className: 'btn btn-sm btn-danger',
                exportOptions: { columns: [0,1,2,3,4,5,6] },
                title: 'Emergency Incidents',
                orientation: 'landscape',
                pageSize: 'A4'
            },
            {
                extend: 'print',
                text: '<i class="ti ti-printer me-1"></i>Print',
                className: 'btn btn-sm btn-secondary',
                exportOptions: { columns: [0,1,2,3,4,5,6] },
                title: 'Emergency Incidents'
            }
        ],
        columnDefs: [
            { orderable: false, targets: [0, 2, 7] }
        ],
        drawCallback: function () {
            var info  = this.api().page.info();
            var start = info.start;
            this.api().column(0, { page: 'current' }).nodes().each(function (cell, i) {
                cell.innerHTML = start + i + 1;
            });
        }
    });

    // Ensure search redraws when cleared
    const dtSearch = $('#adminEmergencyTable_filter input');
    dtSearch.off().on('input', function () {
        table.search(this.value).draw();
    });

    // ── Auto-dismiss toasts ──────────────────────────────────────────────────
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

    // ── Populate Modal ───────────────────────────────────────────────────────
    $(document).on('click', '.view-detail-btn', function () {
        const btn = $(this);

        $('#modal-id').text('#' + btn.data('id'));
        $('#modal-reported-sub').text(btn.data('type') + ' — ' + btn.data('reported'));

        $('#modal-company').text(btn.data('company'));
        $('#modal-driver-name').text(btn.data('driver'));
        $('#modal-mobile').text(btn.data('mobile'));
        $('#modal-type').text(btn.data('type'));
        $('#modal-time').text(btn.data('time'));
        $('#modal-location').text(btn.data('location'));
        $('#modal-reported').text(btn.data('reported'));

        // Status badge
        let badge = '';
        if (btn.data('status') === 'OPEN') {
            badge = '<span class="badge-open">Open</span>';
        } else if (btn.data('status') === 'IN_PROGRESS') {
            badge = '<span class="badge-in-progress">In Progress</span>';
        } else {
            badge = '<span class="badge-closed">Closed</span>';
        }
        $('#modal-status-badge').html(badge);

        // Avatar
        const avatar = btn.data('avatar');
        const initial = (btn.data('driver') || 'D').charAt(0).toUpperCase();
        $('#modal-avatar-wrap').html(
            avatar
            ? `<img src="${avatar}" class="rounded-circle" width="46" height="46" style="object-fit:cover;">`
            : `<div class="rounded-circle bg-danger d-flex align-items-center justify-content-center text-white fw-bold"
                 style="width:46px;height:46px;font-size:16px;">${initial}</div>`
        );

        // Map
        const lat = btn.data('lat');
        const lng = btn.data('lng');
        if (lat && lng) {
            const mapsUrl = `https://www.google.com/maps?q=${lat},${lng}`;
            $('#modal-maps-link').html(
                `<a href="${mapsUrl}" target="_blank" class="text-primary" style="font-size:12px">
                    <i class="ti ti-external-link me-1"></i>Open in Google Maps
                </a>`
            );
            $('#modal-map-iframe').attr(
                'src',
                `https://maps.google.com/maps?q=${lat},${lng}&z=16&output=embed`
            );
            $('#modal-map-wrap').show();
        } else {
            $('#modal-map-wrap').hide();
            $('#modal-map-iframe').attr('src', '');
            $('#modal-maps-link').html('');
        }
    });

    // Stop map when modal closes
    $('#emergencyDetailModal').on('hidden.bs.modal', function () {
        $('#modal-map-iframe').attr('src', '');
    });

    // ── Date validation ──────────────────────────────────────────────────────
    $('#filterForm').on('submit', function (e) {
        var from = $('#from_date').val(), to = $('#to_date').val();
        if (from && to && to < from) {
            e.preventDefault();
            $('#date-error').show();
            $('#to_date').css('border-color','#dc2626').focus();
            return false;
        }
        $('#date-error').hide();
        $('#to_date').css('border-color','');
    });

    $('#from_date').on('change', function () {
        var val = $(this).val(), toVal = $('#to_date').val();
        $('#to_date').attr('min', val);
        if (toVal && toVal < val) {
            $('#to_date').val('');
            $('#date-error').show();
            $('#to_date').css('border-color','#dc2626');
        } else {
            $('#date-error').hide();
            $('#to_date').css('border-color','');
        }
    });

    $('#to_date').on('change', function () {
        var from = $('#from_date').val(), to = $(this).val();
        if (from && to < from) {
            $('#date-error').show();
            $(this).css('border-color','#dc2626');
        } else {
            $('#date-error').hide();
            $(this).css('border-color','');
        }
    });

});
</script>
@endpush