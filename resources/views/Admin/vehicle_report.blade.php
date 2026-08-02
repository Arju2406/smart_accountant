@extends('layouts.admin_master')

@section('title', 'Vehicle Report')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<style>
.filter-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:18px 20px; margin-bottom:20px; }
.stat-card   { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:14px 16px; }
.stat-label  { font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.4px; margin-bottom:4px; }
.stat-value  { font-size:22px; font-weight:800; }
.badge-own      { background:#ede9fe; color:#5b21b6; font-size:11px; font-weight:600; padding:2px 9px; border-radius:8px; display:inline-block; }
.badge-company  { background:#dbeafe; color:#1d4ed8; font-size:11px; font-weight:600; padding:2px 9px; border-radius:8px; display:inline-block; }
.badge-approved { background:#dcfce7; color:#166534; font-size:11px; font-weight:600; padding:2px 9px; border-radius:8px; display:inline-block; }
.badge-pending  { background:#fef9c3; color:#854d0e; font-size:11px; font-weight:600; padding:2px 9px; border-radius:8px; display:inline-block; }
.badge-rejected { background:#fee2e2; color:#991b1b; font-size:11px; font-weight:600; padding:2px 9px; border-radius:8px; display:inline-block; }

/* DataTables export buttons */
.dt-buttons { display:flex; gap:6px; flex-wrap:wrap; }
.dt-button {
    font-size:12px !important;
    font-weight:600 !important;
    padding:5px 14px !important;
    border-radius:8px !important;
    border: none !important;
    cursor: pointer;
    transition: opacity .15s;
}
.dt-button:hover { opacity: .85; }
.buttons-excel { background:#16a34a !important; color:#fff !important; }
.buttons-pdf   { background:#dc2626 !important; color:#fff !important; }
.buttons-print { background:#0ea5e9 !important; color:#fff !important; }
</style>
@endpush

@section('content')

{{-- Toast --}}
<div class="toast-container-custom">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center"
         style="position:fixed;top:18px;right:18px;z-index:9999;min-width:280px;border-radius:10px;">
        <i class="ti ti-circle-check fs-5 me-2"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center"
         style="position:fixed;top:18px;right:18px;z-index:9999;min-width:280px;border-radius:10px;">
        <i class="ti ti-alert-circle fs-5 me-2"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
</div>

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 fw-bold mb-1">Vehicle Report</h1>
            <p class="mb-0 text-muted" style="font-size:13px;">
                All company vehicles and driver-owned vehicles
            </p>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.vehicle.report') }}" id="filterForm">
            <div class="row g-3 align-items-end">

                {{-- Company --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">
                        <i class="ti ti-building me-1 text-primary"></i>Company
                    </label>
                    <select name="company_id" class="form-select form-select-sm">
                        <option value="">All Companies</option>
                        @foreach($companies as $c)
                        <option value="{{ $c->id }}" {{ $companyId == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Vehicle Source --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">
                        <i class="ti ti-car me-1 text-info"></i>Vehicle Type
                    </label>
                    <select name="vehicle_source" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="company" {{ $vehicleSource == 'company' ? 'selected' : '' }}>Company Vehicles</option>
                        <option value="own"     {{ $vehicleSource == 'own'     ? 'selected' : '' }}>Own (Driver) Vehicles</option>
                    </select>
                </div>

                {{-- Status --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">
                        <i class="ti ti-shield-check me-1 text-warning"></i>Status
                    </label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Status</option>
                        <option value="APPROVED" {{ $status == 'APPROVED' ? 'selected' : '' }}>Approved</option>
                        <option value="PENDING"  {{ $status == 'PENDING'  ? 'selected' : '' }}>Pending</option>
                        <option value="REJECTED" {{ $status == 'REJECTED' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                {{-- From Date --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">From Date</label>
                    <input type="date" name="from_date"
                           class="form-control form-control-sm"
                           value="{{ $fromDate }}">
                </div>

                {{-- To Date --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">To Date</label>
                    <input type="date" name="to_date"
                           class="form-control form-control-sm"
                           value="{{ $toDate }}">
                </div>

                {{-- Buttons --}}
                <div class="col-md-1 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="ti ti-search me-1"></i>Search
                    </button>
                    <a href="{{ route('admin.vehicle.report') }}"
                       class="btn btn-outline-secondary btn-sm px-2">
                        <i class="ti ti-x"></i>
                    </a>
                </div>

            </div>

        </form>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Total Vehicles</div>
                <div class="stat-value text-primary">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Company Vehicles</div>
                <div class="stat-value text-info">{{ $stats['company'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Own (Driver) Vehicles</div>
                <div class="stat-value" style="color:#7c3aed;">{{ $stats['own'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Pending Approval</div>
                <div class="stat-value text-warning">{{ $stats['pending'] }}</div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0" style="border-radius:14px;overflow:hidden;">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="vehicleTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Company</th>
                            <th>Driver / Assigned</th>
                            <th>Brand</th>
                            <th>Vehicle No.</th>
                            <th>Type</th>
                            <th>Source</th>
                            <th>Insurance</th>
                            <th>RC Book</th>
                            <th>Overall Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicles as $idx => $v)
                        @php
                            $os  = strtoupper($v->overall_status ?? ($v->source === 'company' ? 'APPROVED' : ''));
                            $ins = $v->source === 'own'
                                    ? strtoupper($v->insurance_status ?? '')
                                    : ($v->insurance_file ? 'AVAILABLE' : '');
                            $rc  = $v->source === 'own'
                                    ? strtoupper($v->vehicle_book_status ?? '')
                                    : ($v->rc_file ? 'AVAILABLE' : '');
                        @endphp
                        <tr>
                            <td style="font-size:13px;">{{ $idx + 1 }}</td>

                            <td style="font-size:13px;">{{ $v->company_name ?? '—' }}</td>

                            <td>
                                <div class="fw-semibold" style="font-size:13px;">{{ $v->driver_name ?? '—' }}</div>
                                @if($v->driver_mobile)
                                <div class="text-muted" style="font-size:11px;">{{ $v->driver_mobile }}</div>
                                @endif
                            </td>

                            <td style="font-size:13px;text-transform:capitalize;">{{ $v->brand ?? '—' }}</td>

                            <td>
                                <span style="font-family:monospace;font-size:13px;font-weight:700;letter-spacing:.5px;">
                                    {{ strtoupper($v->vehicle_number ?? '—') }}
                                </span>
                            </td>

                            <td style="font-size:12px;">{{ $v->vehicle_type_name ?? '—' }}</td>

                            <td>
                                @if($v->source === 'company')
                                    <span class="badge-company">Company</span>
                                @else
                                    <span class="badge-own">Own</span>
                                @endif
                            </td>

                            <td>
                                @if($ins === 'APPROVED' || $ins === 'AVAILABLE')
                                    <span class="badge-approved">{{ ucfirst(strtolower($ins)) }}</span>
                                @elseif($ins === 'PENDING')
                                    <span class="badge-pending">Pending</span>
                                @elseif($ins === 'REJECTED')
                                    <span class="badge-rejected">Rejected</span>
                                @else
                                    <span class="text-muted" style="font-size:12px;">—</span>
                                @endif
                            </td>

                            <td>
                                @if($rc === 'APPROVED' || $rc === 'AVAILABLE')
                                    <span class="badge-approved">{{ ucfirst(strtolower($rc)) }}</span>
                                @elseif($rc === 'PENDING')
                                    <span class="badge-pending">Pending</span>
                                @elseif($rc === 'REJECTED')
                                    <span class="badge-rejected">Rejected</span>
                                @else
                                    <span class="text-muted" style="font-size:12px;">—</span>
                                @endif
                            </td>

                            <td>
                                @if($os === 'APPROVED')
                                    <span class="badge-approved">Approved</span>
                                @elseif($os === 'PENDING')
                                    <span class="badge-pending">Pending</span>
                                @elseif($os === 'REJECTED')
                                    <span class="badge-rejected">Rejected</span>
                                @else
                                    <span class="text-muted" style="font-size:12px;">—</span>
                                @endif
                            </td>

                            <td style="font-size:12px;white-space:nowrap;">
                                {{ \Carbon\Carbon::parse($v->created_at)->format('d M Y') }}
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
{{-- DataTables core --}}
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

{{-- Buttons extension --}}
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>

{{-- Excel: JSZip + HTML5 buttons --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

{{-- PDF: pdfmake --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

{{-- Print --}}
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
$(document).ready(function () {

    $('#vehicleTable').DataTable({
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],

        // B = Buttons, l = length, f = filter, r = processing, t = table, i = info, p = pagination
        dom: '<"row mb-3"<"col-sm-12 col-md-4"l><"col-sm-12 col-md-4 d-flex justify-content-center"B><"col-sm-12 col-md-4"f>>' +
             'rt' +
             '<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',

        buttons: [
    {
        extend: 'excelHtml5',
        text: '<i class="ti ti-file-spreadsheet me-1"></i> Excel',
        className: 'btn btn-success btn-sm',
        title: 'Vehicle Report',
        exportOptions: {
            columns: [0,1,2,3,4,5,6,7,8,9,10],
            format: {
                body: function (data, row, column) {
                    return $('<div>').html(data).text().trim();
                }
            }
        }
    },
    {
        extend: 'pdfHtml5',
        text: '<i class="ti ti-file-text me-1"></i> PDF',
        className: 'btn btn-danger btn-sm',
        title: 'Vehicle Report',
        orientation: 'landscape',
        pageSize: 'A4',
        exportOptions: {
            columns: [0,1,2,3,4,5,6,7,8,9,10],
            format: {
                body: function (data, row, column) {
                    return $('<div>').html(data).text().trim();
                }
            }
        },
        customize: function (doc) {
            doc.defaultStyle.fontSize = 9;
            doc.styles.tableHeader.fontSize = 10;
            doc.styles.tableHeader.fillColor = '#3b82f6';
            doc.styles.tableHeader.color = '#ffffff';

            doc.content[1].table.widths = [
                '4%','10%','14%','8%','10%','8%','8%','10%','10%','10%','8%'
            ];

            doc.content[0].text = 'Vehicle Report';
            doc.content[0].style = 'title';

            doc.styles.title = {
                fontSize: 14,
                bold: true,
                alignment: 'center',
                margin: [0, 0, 0, 10]
            };
        }
    },
    {
        extend: 'print',
        text: '<i class="ti ti-printer me-1"></i> Print',
        className: 'btn btn-secondary btn-sm',
        title: 'Vehicle Report',
        exportOptions: {
            columns: [0,1,2,3,4,5,6,7,8,9,10],
            format: {
                body: function (data, row, column) {
                    return $('<div>').html(data).text().trim();
                }
            }
        }
    }
],

        language: {
            search: '',
            searchPlaceholder: 'Search...',
            paginate: {
                previous: '<i class="ti ti-chevron-left"></i>',
                next:     '<i class="ti ti-chevron-right"></i>'
            }
        },

        order: [[10, 'desc']],

        drawCallback: function () {
            var info  = this.api().page.info();
            var start = info.start;
            this.api().column(0, { page: 'current' }).nodes().each(function (cell, i) {
                cell.innerHTML = start + i + 1;
            });
        }
    });

    // ── Date validation ───────────────────────────────────────────────
    $('[name="from_date"]').on('change', function () {
        var from = $(this).val(), to = $('[name="to_date"]').val();
        if (to && from && from > to) {
            alert('From date cannot be later than To date.');
            $(this).val('');
        }
    });
    $('[name="to_date"]').on('change', function () {
        var from = $('[name="from_date"]').val(), to = $(this).val();
        if (from && to && to < from) {
            alert('To date cannot be earlier than From date.');
            $(this).val('');
        }
    });

    // ── Auto-dismiss toasts ───────────────────────────────────────────
    setTimeout(function () {
        document.querySelectorAll('.toast-container-custom .alert').forEach(function (el) {
            el.style.transition = 'opacity .5s';
            el.style.opacity    = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);

});
</script>
@endpush