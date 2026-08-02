@extends('layouts.admin_master')
@section('title', 'Payment History')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<style>
.toast-container-custom {
    position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;
}
.toast-custom {
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,.12);
    font-size: 13px;
    animation: slideInRight .35s ease;
}
@keyframes slideInRight {
    from { transform: translateX(120%); opacity: 0; }
    to   { transform: translateX(0);   opacity: 1; }
}
.filter-card {
    background: #f8fafc; border: 1px solid #e2e8f0;
    border-radius: 12px; padding: 18px 22px; margin-bottom: 24px;
}
.stat-pill {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 12px; padding: 6px 14px; border-radius: 20px;
    font-weight: 600; white-space: nowrap;
}
.stat-pill.total  { background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; }
.stat-pill.amount { background:#f0fdf4; color:#166534; border:1px solid #86efac; }
.badge-paid { background:#dcfce7; color:#166534; font-size:11px; padding:3px 10px; border-radius:12px; white-space:nowrap; font-weight:600; }
.dt-buttons { display:flex; gap:6px; flex-wrap:wrap; }
.dt-buttons .btn { font-size:12px !important; padding:5px 12px !important; border-radius:8px !important; }
</style>
@endpush

@section('content')
<div class="container-fluid">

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

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="fs-3 mb-1">Payment History</h1>
            <p class="mb-0 text-muted">All completed salary payments across companies</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <span class="stat-pill total">
                <i class="ti ti-list"></i>{{ $payouts->count() }} Records
            </span>
            <span class="stat-pill amount">
                <i class="ti ti-currency-rupee"></i>
                Total Paid: {{ number_format($payouts->sum('net_salary'), 2) }}
            </span>
        </div>
    </div>

    {{-- Filter --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.payment.history') }}" id="filterForm">
            <div class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:13px">Company</label>
                    <select name="company_id" class="form-select form-select-sm">
                        <option value="">— All Companies —</option>
                        @foreach($companies as $c)
                            <option value="{{ $c->id }}"
                                {{ request('company_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">Month</label>
                    <select name="month" class="form-select form-select-sm">
                        <option value="">— All Months —</option>
                        @foreach(range(1,12) as $m)
                            <option value="{{ $m }}"
                                {{ request('month') == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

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
                    <div id="date-error" style="display:none;font-size:11px;color:#dc2626;margin-top:3px;">
                        To date cannot be before From date.
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-fill">
                            <i class="ti ti-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('admin.payment.history') }}"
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
                <table class="table table-hover align-middle" id="historyTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Company</th>
                            <th>Driver</th>
                            <th>Month / Year</th>
                            <th>Basic Salary</th>
                            <th>Net Salary</th>
                            <th>Paid On</th>
                            <th>Slip</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payouts as $p)
                        <tr>
                            <td class="fw-semibold text-muted" style="font-size:13px">
                                {{ $loop->iteration }}
                            </td>

                            {{-- Company --}}
                            <td style="font-size:13px;font-weight:600;color:#0f172a;">
                                {{ $p->company_name ?? '—' }}
                            </td>

                            {{-- Driver --}}
                            <td>
                                <div class="fw-semibold" style="font-size:13px">
                                    {{ $p->driver_name ?? '—' }}
                                </div>
                                <div class="text-muted" style="font-size:11px">
                                    {{ $p->driver_mobile ?? '' }}
                                </div>
                            </td>

                            {{-- Month / Year --}}
                            <td style="font-size:13px;white-space:nowrap;">
                                {{ \Carbon\Carbon::create()->month($p->month)->format('F') }}
                                {{ $p->year }}
                            </td>

                            {{-- Basic --}}
                            <td style="font-size:13px;">
                                {{ number_format($p->basic_salary, 2) }}
                            </td>

                            {{-- Net --}}
                            <td style="font-size:14px;font-weight:700;color:#10b981;">
                                {{ number_format($p->net_salary, 2) }}
                            </td>

                            {{-- Paid On --}}
                            <td style="font-size:12px;white-space:nowrap;">
                                @if($p->paid_at)
                                    {{ \Carbon\Carbon::parse($p->paid_at)->format('d M Y') }}<br>
                                    <span class="text-muted">
                                        {{ \Carbon\Carbon::parse($p->paid_at)->format('h:i A') }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

    

                            {{-- Slip --}}
                            <td>
                                @if($p->doc_path)
                                    <a href="{{ asset($p->doc_path) }}" target="_blank"
                                       class="btn btn-sm btn-outline-info" title="View Slip">
                                        <i class="ti ti-file-text"></i>
                                    </a>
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

    var table = $('#historyTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        language: {
            search: '',
            searchPlaceholder: 'Search driver, company...',
            lengthMenu: 'Show _MENU_ entries',
        },
        dom: '<"row mb-3"<"col-sm-12 col-md-3"l><"col-sm-12 col-md-5"B><"col-sm-12 col-md-4"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
                className: 'btn btn-sm btn-success',
                exportOptions: { columns: [0,1,2,3,4,5,6,7,8] },
                title: 'Payment History'
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="ti ti-file-type-pdf me-1"></i>PDF',
                className: 'btn btn-sm btn-danger',
                exportOptions: { columns: [0,1,2,3,4,5,6,7,8] },
                title: 'Payment History',
                orientation: 'landscape',
                pageSize: 'A4'
            },
            {
                extend: 'print',
                text: '<i class="ti ti-printer me-1"></i>Print',
                className: 'btn btn-sm btn-secondary',
                exportOptions: { columns: [0,1,2,3,4,5,6,7,8] },
                title: 'Payment History'
            }
        ],
        columnDefs: [
            { orderable: false, targets: [0, 7] }
        ],
        order: [[7, 'desc']],
        rowCallback: function (row, data, index) {
            var pageInfo = table.page.info();
            $('td:eq(0)', row).html(pageInfo.start + index + 1);
        }
    });

    // Auto-dismiss toasts
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

    // Date validation
    $('#filterForm').on('submit', function (e) {
        var from = $('#from_date').val(), to = $('#to_date').val();
        if (from && to && to < from) {
            e.preventDefault();
            $('#date-error').show();
            $('#to_date').css('border-color', '#dc2626').focus();
            return false;
        }
        $('#date-error').hide();
        $('#to_date').css('border-color', '');
    });

    $('#from_date').on('change', function () {
        var val = $(this).val(), toVal = $('#to_date').val();
        $('#to_date').attr('min', val);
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
        var from = $('#from_date').val(), to = $(this).val();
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