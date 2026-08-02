@extends('layouts.admin_master')

@section('title', 'Attendance History')

@php
    $total         = $history->count();
    $totalHours    = $history->sum(fn($r) => is_numeric($r->total_hours) ? $r->total_hours : 0);
    $present       = $history->filter(fn($r) => $r->sessions->isNotEmpty())->count();
    $completed     = $history->filter(fn($r) => $r->sessions->isNotEmpty() && $r->sessions->last()->clock_out_time)->count();
    $totalSessions = $history->sum('session_count');
@endphp

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">

<style>
.driver-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    object-fit: cover;
}

.filter-card {
    background:#f8fafc;
    border:1px solid #e2e8f0;
    border-radius:12px;
    padding:20px 24px;
    margin-bottom:24px;
}

.toast-container-custom {
    position:fixed;
    top:20px;
    right:20px;
    z-index:9999;
    min-width:280px;
}

.toast-custom {
    animation: slideIn .4s ease;
    box-shadow:0 4px 20px rgba(0,0,0,.12);
    border-radius:10px;
}

@keyframes slideIn {
    from { transform:translateX(120%); opacity:0; }
    to   { transform:translateX(0); opacity:1; }
}

table.dataTable thead th {
    font-size: 13px;
    font-weight: 600;
}

table.dataTable tbody td {
    font-size: 13px;
    vertical-align: middle;
}

.dt-buttons .btn {
    font-size: 12px !important;
    padding: 5px 12px !important;
    border-radius: 6px !important;
}

div.dt-buttons {
    display: inline-flex;
    gap: 6px;
}

.location-text {
    font-size: 11px;
    color: #64748b;
    max-width: 260px;
    white-space: normal;
    line-height: 1.35;
}

.time-text {
    font-size: 13px;
    font-weight: 600;
}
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

    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="fs-3 mb-1">Attendance History</h1>
            <p class="mb-0 text-muted">Full attendance log for all drivers</p>
        </div>

        <a href="{{ route('manager.attendance_today') }}" class="btn btn-outline-primary btn-sm">
            <i class="ti ti-calendar-today me-1"></i>Today's View
        </a>
    </div>

    <div class="filter-card">
        <form method="GET" action="{{ route('manager.attendance_history') }}" id="filterForm">
            <div class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:13px">From Date</label>
                    <input type="date"
                           name="from_date"
                           class="form-control form-control-sm"
                           value="{{ request('from_date') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:13px">To Date</label>
                    <input type="date"
                           name="to_date"
                           class="form-control form-control-sm"
                           value="{{ request('to_date') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:13px">Driver</label>
                    <select name="driver_id" class="form-select form-select-sm">
                        <option value="">— All Drivers —</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}" {{ request('driver_id') == $driver->id ? 'selected' : '' }}>
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-fill">
                            <i class="ti ti-search me-1"></i>Filter
                        </button>

                        <a href="{{ route('manager.attendance_history') }}" class="btn btn-outline-secondary btn-sm flex-fill">
                            <i class="ti ti-x me-1"></i>Clear
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-sm-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                        <i class="ti ti-list-numbers fs-4 text-primary"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Records</div>
                        <div class="fs-3 fw-bold">{{ $total }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3">
                        <i class="ti ti-map-pin fs-4 text-success"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Clock-ins</div>
                        <div class="fs-3 fw-bold text-success">{{ $present }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                        <i class="ti ti-logout fs-4 text-danger"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Completed Shifts</div>
                        <div class="fs-3 fw-bold text-danger">{{ $completed }}</div>
                    </div>
                </div>
            </div>
        </div>

         <div class="col-sm-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background:#ede9fe;">
                        <i class="ti ti-repeat fs-4" style="color:#4f46e5;"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Sessions</div>
                        <div class="fs-3 fw-bold" style="color:#4f46e5;">{{ $totalSessions }}</div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-3 mb-4">
       
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0 pt-3 px-3">

            <table id="historyTable" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th width="40">#</th>
                        <th>Driver</th>
                        <th>Date</th>
                        <th>First Clock In</th>
                        <th>Last Clock Out</th>
                        <th>Sessions</th>
                        <th>Hours</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($history as $rec)
                        @php
                            $firstSession = $rec->sessions->first();
                            $lastSession  = $rec->sessions->last();

                            $clockInLocation = $firstSession->clock_in_location ?? '';
                            $clockOutLocation = $lastSession->clock_out_location ?? '';
                        @endphp

                        <tr>
                            <td></td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ !empty($rec->profile_image)
                                                ? asset('public/uploads/users/'.$rec->profile_image)
                                                : asset('public/images/avatar/avatar.png') }}"
                                         onerror="this.onerror=null;this.src='{{ asset('public/images/avatar/avatar.png') }}';"
                                         class="driver-avatar"
                                         alt="">

                                    <div>
                                        <div class="fw-semibold driver-name" style="font-size:13px">
                                            {{ $rec->name ?? '—' }}
                                        </div>
                                        <div class="text-muted driver-mobile" style="font-size:11px">
                                            {{ $rec->mobile ?? '' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td style="white-space:nowrap">
                                <span class="fw-semibold" style="font-size:13px">
                                    {{ \Carbon\Carbon::parse($rec->date)->format('d M Y') }}
                                </span>
                                <div class="text-muted" style="font-size:11px">
                                    {{ \Carbon\Carbon::parse($rec->date)->format('l') }}
                                </div>
                            </td>

                            <td>
                                @if($firstSession)
                                    <div class="time-text text-success">
                                        {{ \Carbon\Carbon::parse($firstSession->clock_in_time)->format('h:i A') }}
                                    </div>

                                    @if(!empty($clockInLocation))
                                        <div class="location-text">
                                            <i class="ti ti-map-pin" style="font-size:10px"></i>
                                            {{ $clockInLocation }}
                                        </div>
                                    @else
                                        <div class="text-muted" style="font-size:11px">Location not available</div>
                                    @endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <td>
                                @if($lastSession && $lastSession->clock_out_time)
                                    <div class="time-text text-danger">
                                        {{ \Carbon\Carbon::parse($lastSession->clock_out_time)->format('h:i A') }}
                                    </div>

                                    @if(!empty($clockOutLocation))
                                        <div class="location-text">
                                            <i class="ti ti-map-pin" style="font-size:10px"></i>
                                            {{ $clockOutLocation }}
                                        </div>
                                    @else
                                        <div class="text-muted" style="font-size:11px">Location not available</div>
                                    @endif
                                @else
                                    <span class="text-muted" style="font-size:12px">Still active</span>
                                @endif
                            </td>

                            <td>
                                <span style="background:#ede9fe;color:#4f46e5;font-size:11px;padding:3px 9px;border-radius:12px;font-weight:600;display:inline-block;">
                                    <i class="ti ti-repeat me-1" style="font-size:10px"></i>
                                    {{ $rec->session_count }} {{ Str::plural('session', $rec->session_count) }}
                                </span>
                            </td>

                            <td>
                                @if($rec->total_hours)
                                    <span class="fw-semibold" style="font-size:13px">
                                        {{ $rec->total_hours }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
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
                    @empty
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
$(document).ready(function () {

    $('#historyTable').DataTable({
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        ordering: false,
        searching: true,

        columnDefs: [
            {
                targets: 0,
                orderable: false,
                searchable: false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                searchable: false,
                targets: [3, 4, 7]
            },
            {
                targets: 1,
                render: function (data, type, row) {
                    if (type === 'export' || type === 'sort' || type === 'filter') {
                        let html = $('<div>').html(data);
                        let name = html.find('.driver-name').text().trim();
                        let mobile = html.find('.driver-mobile').text().trim();

                        return mobile ? name + ' - ' + mobile : name;
                    }

                    return data;
                }
            }
        ],

        dom:
            "<'row mb-3'<'col-sm-6 d-flex align-items-center gap-2'lB><'col-sm-6'f>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>",

        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="ti ti-file-spreadsheet me-1"></i> Excel',
                className: 'btn btn-success btn-sm',
                title: 'Attendance History',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6],
                    orthogonal: 'export',
                    format: {
                        body: function (data) {
                            return $('<div>').html(data).text().replace(/\s+/g, ' ').trim();
                        }
                    }
                }
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="ti ti-file-text me-1"></i> PDF',
                className: 'btn btn-danger btn-sm',
                title: 'Attendance History',
                orientation: 'landscape',
                pageSize: 'A4',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6],
                    orthogonal: 'export',
                    format: {
                        body: function (data) {
                            return $('<div>').html(data).text().replace(/\s+/g, ' ').trim();
                        }
                    }
                },
                customize: function (doc) {
                    doc.defaultStyle.fontSize = 8;
                    doc.styles.tableHeader.fontSize = 9;
                    doc.styles.tableHeader.fillColor = '#3b82f6';
                    doc.styles.tableHeader.color = '#ffffff';

                    doc.content[0].text = 'Attendance History Report';
                    doc.content[0].style = 'title';

                    doc.styles.title = {
                        fontSize: 14,
                        bold: true,
                        alignment: 'center',
                        margin: [0, 0, 0, 10]
                    };

                    if (doc.content[1] && doc.content[1].table) {
                        doc.content[1].table.widths = [
                            '5%',
                            '18%',
                            '12%',
                            '22%',
                            '22%',
                            '11%',
                            '10%'
                        ];
                    }

                    doc.pageMargins = [20, 30, 20, 30];
                }
            },
            {
                extend: 'print',
                text: '<i class="ti ti-printer me-1"></i> Print',
                className: 'btn btn-secondary btn-sm',
                title: 'Attendance History',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6],
                    orthogonal: 'export',
                    format: {
                        body: function (data) {
                            return $('<div>').html(data).text().replace(/\s+/g, ' ').trim();
                        }
                    }
                }
            }
        ],

        language: {
            search: '',
            searchPlaceholder: 'Search records...',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ records',
            emptyTable: 'No attendance records found',
            zeroRecords: 'No matching records found',
            paginate: {
                previous: 'Prev',
                next: 'Next'
            }
        }
    });

    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 3000);

});
</script>
@endpush