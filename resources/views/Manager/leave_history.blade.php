@extends('layouts.admin_master')

@section('title', 'Leave History')

@php
    $total    = $history->count();
    $approved = $history->where('status', 'APPROVED')->count();
    $rejected = $history->where('status', 'REJECTED')->count();
    $totalDays= $history->where('status', 'APPROVED')->sum('no_of_days');
@endphp

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<style>
.driver-avatar { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; }
.avatar-placeholder {
    width: 34px; height: 34px; border-radius: 50%;
    background: #fef3c7; display: flex; align-items: center;
    justify-content: center; font-weight: 700; font-size: 13px; color: #d97706;
    flex-shrink: 0;
}
.badge-approved { background:#dcfce7; color:#166534; font-size:11px; padding:3px 9px; border-radius:12px; white-space:nowrap; }
.badge-rejected { background:#fee2e2; color:#991b1b; font-size:11px; padding:3px 9px; border-radius:12px; white-space:nowrap; }
.badge-single   { background:#dbeafe; color:#1e40af; font-size:11px; padding:3px 8px; border-radius:10px; }
.badge-multiple { background:#ede9fe; color:#5b21b6; font-size:11px; padding:3px 8px; border-radius:10px; }
.badge-half     { background:#fce7f3; color:#9d174d; font-size:11px; padding:3px 8px; border-radius:10px; }
.filter-card { background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px 24px; margin-bottom:24px; }
.stat-mini { background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:14px 18px; }
.stat-mini .num { font-size:22px; font-weight:700; line-height:1; }
.stat-mini .lbl { font-size:11px; color:#6b7280; margin-top:4px; }
.toast-container-custom { position:fixed; top:20px; right:20px; z-index:9999; min-width:280px; }
.toast-custom { animation: slideIn .4s ease; box-shadow:0 4px 20px rgba(0,0,0,.12); border-radius:10px; }
@keyframes slideIn { from{transform:translateX(120%);opacity:0} to{transform:translateX(0);opacity:1} }
table.dataTable thead th { font-size: 13px; font-weight: 600; }
table.dataTable tbody td { font-size: 13px; vertical-align: middle; }
div.dt-buttons { display: inline-flex; gap: 6px; }
.dt-buttons .btn { font-size: 12px !important; padding: 5px 12px !important; border-radius: 6px !important; }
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
            <h1 class="fs-3 mb-1">Leave History</h1>
            <p class="mb-0 text-muted">All approved and rejected leave records</p>
        </div>
        <a href="{{ route('manager.leave_pending') }}" class="btn btn-outline-warning btn-sm">
            <i class="ti ti-clock me-1"></i>Pending Requests
        </a>
    </div>

    {{-- Filters --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('manager.leave_history') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">From Date</label>
                    <input type="date" name="from_date" class="form-control form-control-sm"
                        value="{{ request('from_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">To Date</label>
                    <input type="date" name="to_date" class="form-control form-control-sm"
                        value="{{ request('to_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">Driver</label>
                    <select name="driver_id" class="form-select form-select-sm">
                        <option value="">All Drivers</option>
                        @foreach($drivers as $d)
                            <option value="{{ $d->id }}" {{ request('driver_id') == $d->id ? 'selected' : '' }}>
                                {{ $d->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">Leave Type</label>
                    <select name="leave_type" class="form-select form-select-sm">
                        <option value="">All Types</option>
                        @foreach($leaveTypes as $lt)
                            <option value="{{ $lt->id }}" {{ request('leave_type') == $lt->id ? 'selected' : '' }}>
                                {{ $lt->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="APPROVED" {{ request('status') === 'APPROVED' ? 'selected' : '' }}>Approved</option>
                        <option value="REJECTED" {{ request('status') === 'REJECTED' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-fill">
                            <i class="ti ti-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('manager.leave_history') }}" class="btn btn-outline-secondary btn-sm flex-fill">
                            <i class="ti ti-x me-1"></i>Clear
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-sm-3">
            <div class="stat-mini">
                <div class="num text-primary">{{ $total }}</div>
                <div class="lbl">Total Records</div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="stat-mini">
                <div class="num text-success">{{ $approved }}</div>
                <div class="lbl">Approved</div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="stat-mini">
                <div class="num text-danger">{{ $rejected }}</div>
                <div class="lbl">Rejected</div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="stat-mini">
                <div class="num text-warning">{{ $totalDays }}</div>
                <div class="lbl">Days Approved</div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body p-0 pt-3 px-3">
            <table id="historyTable" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Driver</th>
                        <th>Leave Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Category</th>
                        <th>Reason</th>
                        <th>Applied On</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $idx => $rec)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($rec->profile_image)
                                    <img src="{{ asset('public/uploads/users/' . $rec->profile_image) }}" class="driver-avatar" alt="">
                                @else
                                    <div class="avatar-placeholder">
                                        {{ strtoupper(substr($rec->driver_name ?? 'D', 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold" style="font-size:13px">{{ $rec->driver_name ?? '—' }}</div>
                                    <div class="text-muted" style="font-size:11px">{{ $rec->driver_mobile ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:13px">{{ $rec->leave_type_name ?? 'Others' }}</td>
                        <td style="font-size:13px;white-space:nowrap">
                            {{ \Carbon\Carbon::parse($rec->from_date)->format('d M Y') }}
                        </td>
                        <td style="font-size:13px;white-space:nowrap">
                            {{ \Carbon\Carbon::parse($rec->to_date)->format('d M Y') }}
                        </td>
                        <td>
                            <span class="fw-semibold" style="font-size:13px">{{ $rec->no_of_days }}</span>
                        </td>
                        <td>
                            @php
                                $typeLabel = match((int)$rec->type) {
                                    1 => ['Single Day', 'badge-single'],
                                    2 => ['Multiple Days', 'badge-multiple'],
                                    3 => ['Half Day', 'badge-half'],
                                    default => ['—', 'badge-single'],
                                };
                            @endphp
                            <span class="{{ $typeLabel[1] }}">{{ $typeLabel[0] }}</span>
                            @if($rec->type == 3 && $rec->half_type)
                                <div class="text-muted" style="font-size:10px">
                                    {{ ucfirst(strtolower(str_replace('_', ' ', $rec->half_type))) }}
                                </div>
                            @endif
                        </td>
                        <td style="font-size:12px;max-width:160px">
                            <span title="{{ $rec->reason }}">{{ Str::limit($rec->reason, 35) }}</span>
                        </td>
                        <td style="font-size:12px;white-space:nowrap">
                            {{ \Carbon\Carbon::parse($rec->created_at)->format('d M Y') }}<br>
                            <span class="text-muted">{{ \Carbon\Carbon::parse($rec->created_at)->format('h:i A') }}</span>
                        </td>
                        <td>
                            @if($rec->status === 'APPROVED')
                                <span class="badge-approved">Approved</span>
                            @else
                                <span class="badge-rejected">Rejected</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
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

    var exportFormat = {
        body: function (data, row, column) {
            return $('<div>').html(data).text().trim();
        }
    };

    $('#historyTable').DataTable({
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        ordering: true,
        columnDefs: [
            { orderable: false, targets: [0, 1, 6, 7] }
        ],
        dom: "<'row mb-3'<'col-sm-6 d-flex align-items-center gap-2'lB><'col-sm-6'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>",
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
                className: 'btn btn-success btn-sm',
                title: 'Leave History Report',
                exportOptions: { columns: [0,1,2,3,4,5,6,7,8,9], format: exportFormat }
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="ti ti-file-text me-1"></i>PDF',
                className: 'btn btn-danger btn-sm',
                title: 'Leave History Report',
                orientation: 'landscape',
                pageSize: 'A4',
                exportOptions: { columns: [0,1,2,3,4,5,6,7,8,9], format: exportFormat },
                customize: function (doc) {
                    doc.defaultStyle.fontSize = 8;
                    doc.styles.tableHeader.fillColor = '#3b82f6';
                    doc.styles.tableHeader.color = '#ffffff';
                    doc.styles.tableHeader.fontSize = 9;
                    doc.content[0].text = 'Leave History Report';
                    doc.styles.title = { fontSize: 14, bold: true, alignment: 'center', margin: [0,0,0,10] };
                }
            },
            {
                extend: 'print',
                text: '<i class="ti ti-printer me-1"></i>Print',
                className: 'btn btn-secondary btn-sm',
                title: 'Leave History Report',
                exportOptions: { columns: [0,1,2,3,4,5,6,7,8,9], format: exportFormat }
            }
        ],
        language: {
            search: '',
            searchPlaceholder: 'Search records...',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ records',
            emptyTable: 'No leave records found',
            zeroRecords: 'No matching records',
            paginate: { previous: 'Prev', next: 'Next' }
        }
    });

    setTimeout(function () {
        document.querySelectorAll('.toast-container-custom .alert').forEach(function(el) {
            el.style.transition = 'opacity .5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);

});
</script>
@endpush