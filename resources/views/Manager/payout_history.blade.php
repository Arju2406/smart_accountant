@extends('layouts.admin_master')

@section('title', 'Payout History')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<style>
.toast-container-custom { position:fixed; top:20px; left:20px; z-index:9999; min-width:300px; }
.toast-custom { border-radius:10px; box-shadow:0 4px 20px rgba(0,0,0,.12); animation:slideInLeft .4s ease; }
@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }
.type-badge { font-size:11px; font-weight:600; padding:3px 9px; border-radius:10px; white-space:nowrap; }
.type-driver  { background:#dbeafe; color:#1d4ed8; }
.type-hr      { background:#f3e8ff; color:#7e22ce; }
.type-manager { background:#dcfce7; color:#166534; }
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
</div>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">Payout History</h1>
            <p class="mb-0 text-muted">All salary payout records</p>
        </div>
        <a href="{{ route('manager.payout_list') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-arrow-left me-1"></i>Back to Payouts
        </a>
    </div>

    {{-- Filters --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('manager.payout_history') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:13px;">Month</label>
                    <select name="month" class="form-select form-select-sm">
                        <option value="">All Months</option>
                        @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create(null, $m)->format('F') }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">Year</label>
                    <select name="year" class="form-select form-select-sm">
                        <option value="">All Years</option>
                        @foreach(range(now()->year - 1, now()->year + 1) as $y)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:13px;">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="PENDING" {{ request('status') === 'PENDING' ? 'selected' : '' }}>Pending</option>
                        <option value="PAID"    {{ request('status') === 'PAID'    ? 'selected' : '' }}>Paid</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-fill">
                            <i class="ti ti-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('manager.payout_history') }}"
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
        <div class="card-body p-0 pt-3 px-3">
            <table class="table table-hover align-middle w-100" id="historyTable">
                <thead class="table-light">
                    <tr>
                        <td></td>
                        <th>Employee</th>
                        <th>Role</th>
                        <th>Month</th>
                        <th>Basic</th>
                        <th>Leave Cut</th>
                        <th>Net Salary</th>
                        <th>Status</th>
                        <th>Paid On</th>
                        <th>Slip</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $idx => $h)
                    <tr>
                        <td class="text-muted" style="font-size:13px;">{{ $h->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($h->profile_image)
                                    <img src="{{ asset('storage/'.$h->profile_image) }}"
                                         class="rounded-circle" width="32" height="32"
                                         style="object-fit:cover;flex-shrink:0;">
                                @else
                                    <div class="rounded-circle d-flex align-items-center
                                         justify-content-center text-white fw-bold"
                                         style="width:32px;height:32px;font-size:12px;flex-shrink:0;
                                         background:{{ $h->user_type === 'DRIVER' ? '#3b82f6' : ($h->user_type === 'HR' ? '#9333ea' : '#16a34a') }};">
                                        {{ strtoupper(substr($h->name ?? 'U', 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold" style="font-size:13px;">{{ $h->name }}</div>
                                    <div class="text-muted" style="font-size:11px;">{{ $h->mobile }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="type-badge
                                {{ $h->user_type === 'DRIVER' ? 'type-driver' : ($h->user_type === 'HR' ? 'type-hr' : 'type-manager') }}">
                                {{ ucfirst(strtolower($h->user_type)) }}
                            </span>
                        </td>
                        <td style="font-size:13px;white-space:nowrap;">
                            {{ \Carbon\Carbon::create($h->year, $h->month)->format('F Y') }}
                        </td>
                        <td style="font-size:13px;">₹{{ number_format($h->basic_salary, 2) }}</td>
                        <td>
                            @if($h->leave_deduction > 0)
                                <span style="color:#dc2626;font-size:13px;font-weight:600;">
                                    -₹{{ number_format($h->leave_deduction, 2) }}
                                </span>
                                <div class="text-muted" style="font-size:10px;">
                                    {{ $h->leave_days }} day(s)
                                </div>
                            @else
                                <span class="text-muted" style="font-size:12px;">—</span>
                            @endif
                        </td>
                        <td>
                            <span style="font-size:14px;font-weight:700;color:#16a34a;">
                                ₹{{ number_format($h->net_salary, 2) }}
                            </span>
                        </td>
                        <td>
                            @if($h->status === 'PAID')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Paid</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span>
                            @endif
                        </td>
                        <td style="font-size:12px;">
                            @if($h->paid_at)
                                {{ \Carbon\Carbon::parse($h->paid_at)->format('d M Y') }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                        @if($h->doc_path)
                            <a href="{{ asset('public/'.$h->doc_path) }}" target="_blank"
                            class="btn btn-sm btn-outline-primary" style="font-size:11px;">
                                <i class="ti ti-download"></i>
                            </a>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="ti ti-cash-off fs-1 d-block mb-2"></i>
                            No payout records found.
                        </td>
                    </tr>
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
<script>
$(document).ready(function () {

    var exportFormat = {
        body: function(data, row, column) {
            return $('<div>').html(data).text().trim();
        }
    };

    $('#historyTable').DataTable({
    pageLength: 25,
    language: { search: '', searchPlaceholder: 'Search employee...' },
    dom: '<"row mb-3"<"col-sm-6 d-flex align-items-center gap-2"lB><"col-sm-6"f>>rt<"row mt-2"<"col-sm-5"i><"col-sm-7"p>>',
    columnDefs: [{ orderable: false, targets: [0, 1] }],
    order: [],

    // ✅ SERIAL NUMBER FIX
    drawCallback: function(settings) {
        var api = this.api();
        var start = api.page.info().start;

        api.column(0).nodes().each(function(cell, i) {
            cell.innerHTML = start + i + 1;
        });
    },

    buttons: [
        {
            extend: 'excelHtml5',
            text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
            className: 'btn btn-success btn-sm',
            title: 'Payout History',
            exportOptions: { columns: [0,1,2,3,4,5,6,7,8], format: exportFormat }
        },
        {
            extend: 'pdfHtml5',
            text: '<i class="ti ti-file-text me-1"></i>PDF',
            className: 'btn btn-danger btn-sm',
            title: 'Payout History Report',
            orientation: 'landscape',
            pageSize: 'A4',
            exportOptions: { columns: [0,1,2,3,4,5,6,7,8], format: exportFormat },
            customize: function(doc) {
                doc.defaultStyle.fontSize = 9;
                doc.styles.tableHeader.fillColor = '#3b82f6';
                doc.styles.tableHeader.color = '#ffffff';
                doc.content[0].text = 'Payout History Report';
                doc.styles.title = { fontSize:14, bold:true, alignment:'center', margin:[0,0,0,10] };
            }
        }
    ]
});

    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

});
</script>
@endpush