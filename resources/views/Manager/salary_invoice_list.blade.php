@extends('layouts.admin_master')

@section('title', 'Payslip Generator')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
    #invoiceTable thead th {
        background: #f8fafc !important;
        border-bottom: 2px solid #e2e8f0 !important;
        white-space: nowrap;
    }

    #invoiceTable tbody td {
        vertical-align: middle;
    }

    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 6px 10px;
        margin-left: 6px;
    }

    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 4px 8px;
    }

    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 12px;
    }

    .dataTables_wrapper .row {
        align-items: center;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- Page Title --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color:#1e293b;">
                <i class="ti ti-file-invoice me-2 text-primary"></i>Payslip Generator
            </h4>
            <p class="text-muted mb-0" style="font-size:13px;">
                Payouts pending invoice generation (doc_path not yet assigned)
            </p>
        </div>
        <div class="badge bg-warning text-dark px-3 py-2" style="font-size:13px;">
            {{ $payouts->count() }} Pending
        </div>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ti ti-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="ti ti-alert-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter bar --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('manager.salary_dispatch_invoice_list') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:12px;">Month</label>
                    <select name="month" class="form-select form-select-sm">
                        <option value="">All Months</option>
                        @foreach(range(1,12) as $m)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create(null, $m)->format('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:12px;">Year</label>
                    <select name="year" class="form-select form-select-sm">
                        <option value="">All Years</option>
                        @foreach(range(date('Y'), date('Y')-3) as $y)
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:12px;">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="PENDING" {{ request('status') === 'PENDING' ? 'selected' : '' }}>Pending</option>
                        <option value="PAID" {{ request('status') === 'PAID' ? 'selected' : '' }}>Paid</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="ti ti-search me-1"></i>Filter
                    </button>
                    <a href="{{ route('manager.salary_dispatch_invoice_list') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="ti ti-refresh me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table id="invoiceTable" class="table table-hover align-middle mb-0" style="font-size:13px; width:100%;">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-uppercase" style="font-size:11px;letter-spacing:.5px;color:#64748b;">#</th>
                            <th class="px-3 py-3 text-uppercase" style="font-size:11px;letter-spacing:.5px;color:#64748b;">Employee</th>
                            <th class="px-3 py-3 text-uppercase" style="font-size:11px;letter-spacing:.5px;color:#64748b;">Period</th>
                            <th class="px-3 py-3 text-uppercase text-end" style="font-size:11px;letter-spacing:.5px;color:#64748b;">Basic Salary</th>
                           
                            <th class="px-3 py-3 text-uppercase text-end" style="font-size:11px;letter-spacing:.5px;color:#64748b;">paid Amount</th>
                            <th class="px-3 py-3 text-uppercase text-center" style="font-size:11px;letter-spacing:.5px;color:#64748b;"> Invoice Status</th>
                            <th class="px-3 py-3 text-uppercase text-center" style="font-size:11px;letter-spacing:.5px;color:#64748b;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payouts as $index => $payout)
                            <tr>
                                <td class="px-4 text-muted serial-number">{{ $index + 1 }}</td>

                                <td class="px-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-circle" style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#1e40af,#3b82f6);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;flex-shrink:0;">
                                            {{ strtoupper(substr($payout->driver_name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold" style="color:#0f172a;">{{ $payout->driver_name ?? '—' }}</div>
                                            <div class="text-muted" style="font-size:11px;">{{ ucfirst(strtolower($payout->user_type ?? '')) }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-3">
                                    <span style="color:#334155;">
                                        {{ \Carbon\Carbon::create($payout->year, $payout->month)->format('F Y') }}
                                    </span>
                                </td>

                                <td class="px-3 text-end fw-semibold" style="color:#0f172a;">
                                    {{ $currencySymbol }} {{ number_format($payout->basic_salary, 2) }}
                                </td>

                                <td class="px-3 text-end fw-bold" style="color:#1e40af;font-size:14px;">
                                    {{ $currencySymbol }} {{ number_format($payout->net_salary, 2) }}
                                </td>

                                <td class="px-3 text-center">
                                    @if($payout->status === 'PAID')
                                        <span class="badge" style="background:#dcfce7;color:#166534;border:1px solid #86efac;font-size:11px;">✔ Paid</span>
                                    @else
                                        <span class="badge" style="background:#fef9c3;color:#854d0e;border:1px solid #fde68a;font-size:11px;">⏳ Pending</span>
                                    @endif
                                </td>

                                <td class="px-3 text-center">
                                    <a href="{{ route('manager.salary_dispatch_invoice_edit', $payout->id) }}"
                                       class="btn btn-sm px-3 fw-semibold"
                                       style="background:#1e40af;color:#fff;border-radius:6px;font-size:12px;">
                                        <i class="ti ti-file-invoice me-1"></i>Generate Invoice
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
    if ($.fn.DataTable.isDataTable('#invoiceTable')) {
        $('#invoiceTable').DataTable().destroy();
    }

    var table = $('#invoiceTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        language: {
            search: '',
            searchPlaceholder: 'Search employee...',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
            infoEmpty: 'Showing 0 to 0 of 0 entries',
            zeroRecords: 'No matching records found',
            emptyTable: 'No pending invoice records found',
            paginate: {
                first: 'First',
                last: 'Last',
                next: 'Next',
                previous: 'Previous'
            }
        },
        dom: '<"row mb-3"<"col-sm-6"l><"col-sm-6"f>>rt<"row mt-2"<"col-sm-5"i><"col-sm-7"p>>',
        columnDefs: [
            { orderable: false, searchable: false, targets: [0, 6] }
        ],
        order: [[2, 'desc']],
        rowCallback: function (row, data, index) {
            var info = table.page.info();
            $('td:eq(0)', row).html(info.start + index + 1);
        }
    });

    setTimeout(function () {
        $('.alert').fadeOut('slow');
    }, 4000);
});
</script>
@endpush