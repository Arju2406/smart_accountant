@extends('layouts.admin_master')
@section('title', 'Pending Payments')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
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
.stat-pill.pending { background:#fef9c3; color:#854d0e; border:1px solid #fde68a; }
.stat-pill.amount  { background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; }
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
            <h1 class="fs-3 mb-1">Pending Payments</h1>
            <p class="mb-0 text-muted">Review and mark driver salaries as paid</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <span class="stat-pill pending">
                <i class="ti ti-clock"></i>{{ $payouts->count() }} Pending
            </span>
            <span class="stat-pill amount">
                <i class="ti ti-currency-rupee"></i>
                Total: ₹{{ number_format($payouts->sum('net_salary'), 2) }}
            </span>
        </div>
    </div>

    {{-- Filter --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.pending.payments') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="font-size:13px">Company</label>
                    <select name="company_id" class="form-select form-select-sm">
                        <option value="">— All Companies —</option>
                        @foreach($companies as $c)
                            <option value="{{ $c->id }}" {{ request('company_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:13px">Month</label>
                    <select name="month" class="form-select form-select-sm">
                        <option value="">— All Months —</option>
                        @foreach(range(1,12) as $m)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px">Year</label>
                    <select name="year" class="form-select form-select-sm">
                        <option value="">— All Years —</option>
                        @foreach(range(now()->year, now()->year - 3) as $y)
                            <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-fill">
                            <i class="ti ti-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('admin.pending.payments') }}" class="btn btn-outline-secondary btn-sm flex-fill">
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
                <table class="table table-hover align-middle" id="pendingTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Company</th>
                            <th>Driver</th>
                            <th>Month / Year</th>
                            <th>Basic Salary</th>
                            <th>Net Salary</th>
                            <th>Slip</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payouts as $p)
                        @php
                            $mLabel = \Carbon\Carbon::create()->month($p->month)->format('F') . ' ' . $p->year;
                        @endphp
                        <tr>
                            <td class="fw-semibold text-muted" style="font-size:13px">{{ $loop->iteration }}</td>

                            <td style="font-size:13px;font-weight:600;color:#0f172a;">
                                {{ $p->company_name ?? '—' }}
                            </td>

                            <td>
                                <div class="fw-semibold" style="font-size:13px">{{ $p->driver_name ?? '—' }}</div>
                                <div class="text-muted" style="font-size:11px">{{ $p->driver_mobile ?? '' }}</div>
                            </td>

                            <td style="font-size:13px;white-space:nowrap;">{{ $mLabel }}</td>

                            <td style="font-size:13px;">₹{{ number_format($p->basic_salary, 2) }}</td>

                            <td style="font-size:14px;font-weight:700;color:#10b981;">
                                ₹{{ number_format($p->net_salary, 2) }}
                            </td>

                            <td>
                                @if($p->doc_path)
                                    <a href="{{ asset('public/' . $p->doc_path) }}" target="_blank"
                                       class="btn btn-sm btn-outline-info" title="View Slip">
                                        <i class="ti ti-file-text"></i>
                                    </a>
                                @else
                                    <span class="text-muted" style="font-size:12px;">—</span>
                                @endif
                            </td>

                            <td>
                                <button type="button"
                                    class="btn btn-sm btn-success mark-paid-btn"
                                    data-id="{{ $p->id }}"
                                    data-driver="{{ $p->driver_name ?? 'Driver' }}"
                                    data-company="{{ $p->company_name ?? '—' }}"
                                    data-month="{{ $mLabel }}"
                                    data-basic="{{ number_format($p->basic_salary, 2) }}"
                                    data-amount="{{ number_format($p->net_salary, 2) }}">
                                    <i class="ti ti-check me-1"></i>Mark Paid
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- ── Mark as Paid Modal ── --}}
<div class="modal fade" id="markPaidModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:460px;">
        <div class="modal-content" style="border-radius:14px;border:none;overflow:hidden;">

            <div class="modal-header" style="background:#f0fdf4;border-bottom:1px solid #86efac;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:36px;height:36px;border-radius:8px;background:#dcfce7;display:flex;align-items:center;justify-content:center;">
                        <i class="ti ti-currency-rupee" style="color:#16a34a;font-size:18px;"></i>
                    </div>
                    <h5 class="modal-title mb-0 fw-bold">Confirm Payment</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="markPaidForm" action="{{ route('admin.payment.mark.paid') }}" method="POST">
                @csrf
                <input type="hidden" name="payout_id" id="modalPayoutId">

                <div class="modal-body py-4 px-4">
                    <p class="text-muted mb-3" style="font-size:13px;">
                        Are you sure you want to mark the following salary as <strong class="text-success">PAID</strong>?
                    </p>

                    <div style="background:#f8fafc;border-radius:10px;padding:16px;border:1px solid #e2e8f0;">
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span style="font-size:12px;color:#64748b;">Driver</span>
                            <span style="font-size:13px;font-weight:600;" id="modalDriverName">—</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span style="font-size:12px;color:#64748b;">Company</span>
                            <span style="font-size:13px;font-weight:600;" id="modalCompanyName">—</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span style="font-size:12px;color:#64748b;">Period</span>
                            <span style="font-size:13px;font-weight:600;" id="modalPeriod">—</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span style="font-size:12px;color:#64748b;">Basic Salary</span>
                            <span style="font-size:13px;font-weight:600;" id="modalBasic">—</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2">
                            <span style="font-size:12px;color:#64748b;">Net Salary</span>
                            <span style="font-size:16px;font-weight:700;color:#10b981;" id="modalAmount">₹0.00</span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer" style="border-top:1px solid #f1f5f9;">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-sm btn-success px-4" id="confirmPaidBtn">
                        <i class="ti ti-check me-1"></i>Confirm Payment
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {

    // ── DataTable ──────────────────────────────────────────
    $('#pendingTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        language: {
            search: '',
            searchPlaceholder: 'Search driver, company...',
            lengthMenu: 'Show _MENU_ entries',
        },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        columnDefs: [
            { orderable: false, targets: [0, 6, 7] }
        ],
        order: [[3, 'desc']],
        drawCallback: function () {
            var api  = this.api();
            var info = api.page.info();
            api.column(0, { search: 'applied', page: 'current' }).nodes().each(function (cell, i) {
                cell.innerHTML = info.start + i + 1;
            });
        }
    });

    // ── Auto-dismiss toasts ────────────────────────────────
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

    // ── Mark Paid button click ─────────────────────────────
    $(document).on('click', '.mark-paid-btn', function () {
        var $btn = $(this);

        $('#modalPayoutId').val($btn.data('id'));
        $('#modalDriverName').text($btn.data('driver'));
        $('#modalCompanyName').text($btn.data('company'));
        $('#modalPeriod').text($btn.data('month'));
        $('#modalBasic').text('₹' + $btn.data('basic'));
        $('#modalAmount').text('₹' + $btn.data('amount'));

        // ✅ Reset confirm button state every time modal opens
        $('#confirmPaidBtn')
            .prop('disabled', false)
            .html('<i class="ti ti-check me-1"></i>Confirm Payment');

        // ✅ Safe Bootstrap modal — checks window.bootstrap first (BS5),
        //    falls back to jQuery .modal() for BS4
        var modalEl = document.getElementById('markPaidModal');

        if (typeof window.bootstrap !== 'undefined' && window.bootstrap.Modal) {
            var bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
            bsModal.show();
        } else {
            $(modalEl).modal('show');
        }
    });

    // ── Prevent double-submit ──────────────────────────────
    $('#markPaidForm').on('submit', function () {
        $('#confirmPaidBtn')
            .prop('disabled', true)
            .html('<span class="spinner-border spinner-border-sm me-1"></span>Processing...');
    });

});
</script>
@endpush