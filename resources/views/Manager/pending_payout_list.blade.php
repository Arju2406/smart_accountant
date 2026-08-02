@extends('layouts.admin_master')

@section('title', 'Pending Payouts')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.toast-container-custom { position:fixed; top:20px; left:20px; z-index:9999; min-width:300px; }
.toast-custom { border-radius:10px; box-shadow:0 4px 20px rgba(0,0,0,.12); animation:slideInLeft .4s ease; }
@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }

.type-badge { font-size:11px; font-weight:600; padding:3px 9px; border-radius:10px; white-space:nowrap; }
.type-driver  { background:#dbeafe; color:#1d4ed8; }
.type-hr      { background:#f3e8ff; color:#7e22ce; }
.type-manager { background:#dcfce7; color:#166534; }

.breakdown-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f1f5f9;
    font-size: 13px;
}
.breakdown-row:last-child { border-bottom: none; }
.breakdown-row.total-row {
    border-top: 2px solid #e2e8f0;
    border-bottom: none;
    font-size: 16px;
    font-weight: 800;
    padding-top: 12px;
    margin-top: 4px;
}
.bank-strip {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    border-radius: 12px;
    padding: 16px 18px;
    color: #fff;
    position: relative;
    overflow: hidden;
    margin-bottom: 4px;
}
.bank-strip::before {
    content:''; position:absolute; top:-30px; right:-30px;
    width:120px; height:120px; border-radius:50%;
    background:rgba(255,255,255,.07);
}
.bank-label { font-size:10px; text-transform:uppercase; letter-spacing:.5px; opacity:.7; margin-bottom:2px; }
.bank-value { font-size:13px; font-weight:700; }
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
            <h1 class="fs-3 mb-1">Pending Payouts</h1>
            <p class="mb-0 text-muted">
                Review bank details and mark salary as paid
            </p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                        <i class="ti ti-clock fs-5 text-warning"></i>
                    </div>
                    <div>
                        <div class="text-muted"
                             style="font-size:11px;text-transform:uppercase;letter-spacing:.4px;">
                            Pending Count
                        </div>
                        <div class="fs-4 fw-bold text-warning">{{ $payouts->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                        <i class="ti ti-currency-rupee fs-5 text-danger"></i>
                    </div>
                    <div>
                        <div class="text-muted"
                             style="font-size:11px;text-transform:uppercase;letter-spacing:.4px;">
                            Total Pending Amount
                        </div>
                        <div class="fs-5 fw-bold text-danger">
                            ₹{{ number_format($totalPending, 2) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="pendingTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Role</th>
                            <th>Pay Period</th>
                            <th>Basic</th>
                            <th>Deduction</th>
                            <th>Net Salary</th>
                            <th>Bank</th>
                            <th>Slip</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payouts as $idx => $p)
                        <tr>
                            <td class="text-muted" style="font-size:13px;">{{ $idx + 1 }}</td>

                            {{-- Employee --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($p->profile_image)
                                        <img src="{{ asset('public/uploads/users/'.$p->profile_image) }}"
                                             class="rounded-circle" width="36" height="36"
                                             style="object-fit:cover;flex-shrink:0;">
                                    @else
                                        <div class="rounded-circle d-flex align-items-center
                                             justify-content-center text-white fw-bold"
                                             style="width:36px;height:36px;font-size:13px;
                                             flex-shrink:0;
                                             background:{{ $p->user_type === 'DRIVER' ? '#3b82f6' : ($p->user_type === 'HR' ? '#9333ea' : '#16a34a') }};">
                                            {{ strtoupper(substr($p->driver_name ?? 'U', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px;">
                                            {{ $p->driver_name }}
                                        </div>
                                        <div class="text-muted" style="font-size:11px;">
                                            {{ $p->mobile }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Role --}}
                            <td>
                                <span class="type-badge
                                    {{ $p->user_type === 'DRIVER' ? 'type-driver' : ($p->user_type === 'HR' ? 'type-hr' : 'type-manager') }}">
                                    {{ ucfirst(strtolower($p->user_type)) }}
                                </span>
                            </td>

                            {{-- Pay Period --}}
                            <td style="font-size:13px;white-space:nowrap;">
                                {{ \Carbon\Carbon::create($p->year, $p->month)->format('F Y') }}
                            </td>

                            {{-- Basic --}}
                            <td style="font-size:13px;">
                                ₹{{ number_format($p->basic_salary, 2) }}
                            </td>

                            {{-- Deduction --}}
                            <td>
                                @if($p->total_deduction > 0)
                                    <span style="color:#dc2626;font-size:13px;font-weight:600;">
                                        -₹{{ number_format($p->total_deduction, 2) }}
                                    </span>
                                    <div style="font-size:10px;color:#94a3b8;">
                                        L:{{ $p->leave_days }}d + A:{{ $p->absent_days }}d
                                    </div>
                                @else
                                    <span class="text-muted" style="font-size:12px;">—</span>
                                @endif
                            </td>

                            {{-- Net Salary --}}
                            <td>
                                <span style="font-size:15px;font-weight:800;color:#16a34a;">
                                    ₹{{ number_format($p->net_salary, 2) }}
                                </span>
                            </td>

                            {{-- Bank --}}
                            <td>
                                @if($p->bank_name && $p->account_number)
                                    <div style="font-size:12px;font-weight:600;color:#0f172a;">
                                        {{ $p->bank_name }}
                                    </div>
                                    <div style="font-size:11px;color:#64748b;letter-spacing:.5px;">
                                        ****{{ substr($p->account_number, -4) }}
                                    </div>
                                @else
                                    <span style="background:#fff7ed;color:#c2410c;font-size:11px;
                                                 padding:2px 8px;border-radius:8px;font-weight:600;">
                                        Not Added
                                    </span>
                                @endif
                            </td>

                            {{-- Slip --}}
                            <td>
                                @if($p->doc_path)
                                    <a href="{{ route('manager.slip_download', basename($p->doc_path)) }}"
                                       class="btn btn-sm btn-outline-secondary"
                                       style="font-size:11px;padding:2px 8px;">
                                        <i class="ti ti-download me-1"></i>Slip
                                    </a>
                                @else
                                    <span class="text-muted" style="font-size:12px;">—</span>
                                @endif
                            </td>

                            {{-- Action --}}
                            <td>
                                <button class="btn btn-sm btn-warning"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailModal{{ $p->id }}">
                                    <i class="ti ti-eye me-1"></i>Review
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

{{-- ═══════════════════════════════════════════════════════ --}}
{{--  PER-PAYOUT MODALS                                      --}}
{{-- ═══════════════════════════════════════════════════════ --}}
@foreach($payouts as $p)

{{-- ── DETAIL MODAL ────────────────────────────────────────── --}}
<div class="modal fade" id="detailModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content"
             style="border-radius:14px;border:none;box-shadow:0 8px 40px rgba(0,0,0,.15);">

            {{-- Header --}}
            <div class="modal-header"
                 style="background:#f8f9fa;border-bottom:1px solid #e9ecef;padding:16px 22px;">
                <div class="d-flex align-items-center gap-3">
                    @if($p->profile_image)
                        <img src="{{ asset('public/uploads/users/'.$p->profile_image) }}"
                             class="rounded-circle" width="42" height="42"
                             style="object-fit:cover;flex-shrink:0;border:2px solid #e2e8f0;">
                    @else
                        <div class="rounded-circle d-flex align-items-center
                             justify-content-center text-white fw-bold"
                             style="width:42px;height:42px;font-size:16px;flex-shrink:0;
                             background:{{ $p->user_type === 'DRIVER' ? '#3b82f6' : ($p->user_type === 'HR' ? '#9333ea' : '#16a34a') }};">
                            {{ strtoupper(substr($p->driver_name ?? 'U', 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <div class="fw-bold" style="font-size:15px;color:#0f172a;">
                            {{ $p->driver_name }}
                        </div>
                        <div style="font-size:12px;color:#64748b;">
                            {{ ucfirst(strtolower($p->user_type)) }} —
                            {{ \Carbon\Carbon::create($p->year, $p->month)->format('F Y') }}
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            {{-- Body --}}
            <div class="modal-body" style="padding:22px 24px;">
                <div class="row g-4">

                    {{-- LEFT: Salary Breakdown --}}
                    <div class="col-md-6">
                        <div style="font-size:11px;font-weight:700;color:#64748b;
                                    text-transform:uppercase;letter-spacing:.6px;
                                    margin-bottom:12px;padding-bottom:8px;
                                    border-bottom:1px solid #f1f5f9;">
                            <i class="ti ti-calculator me-1 text-primary"></i>
                            Salary Breakdown
                        </div>

                        <div class="breakdown-row">
                            <span style="color:#64748b;">Basic Salary</span>
                            <span class="fw-bold">
                                ₹{{ number_format($p->basic_salary, 2) }}
                            </span>
                        </div>
                        <div class="breakdown-row">
                            <span style="color:#64748b;">Per Day</span>
                            <span class="fw-semibold">
                                ₹{{ number_format($p->per_day_salary, 2) }}
                            </span>
                        </div>
                        <div class="breakdown-row">
                            <span style="color:#64748b;">Days in Month</span>
                            <span class="fw-semibold">
                                {{ \Carbon\Carbon::create($p->year, $p->month)->daysInMonth }}
                            </span>
                        </div>

                        <div class="breakdown-row"
                             style="margin-top:6px;padding-top:10px;
                                    border-top:1px dashed #e2e8f0;border-bottom:none;">
                            <span style="font-size:11px;font-weight:700;color:#64748b;
                                         text-transform:uppercase;letter-spacing:.4px;">
                                Deductions
                            </span>
                        </div>

                        <div class="breakdown-row">
                            <span style="color:#64748b;">
                                Leave ({{ $p->leave_days }} day(s))
                            </span>
                            <span style="color:#d97706;font-weight:600;">
                                -₹{{ number_format($p->leave_deduction, 2) }}
                            </span>
                        </div>
                        <div class="breakdown-row">
                            <span style="color:#64748b;">
                                Absent ({{ $p->absent_days }} day(s))
                            </span>
                            <span style="color:#dc2626;font-weight:600;">
                                -₹{{ number_format($p->absent_deduction, 2) }}
                            </span>
                        </div>

                        <div class="breakdown-row"
                             style="background:#fff5f5;padding:8px 10px;
                                    border-radius:8px;border:none;
                                    margin-left:-4px;margin-right:-4px;">
                            <span style="color:#dc2626;font-weight:700;">
                                Total Deduction
                            </span>
                            <span style="color:#dc2626;font-weight:800;">
                                -₹{{ number_format($p->total_deduction, 2) }}
                            </span>
                        </div>

                        <div class="breakdown-row total-row">
                            <span>Net Salary</span>
                            <span style="color:#16a34a;">
                                ₹{{ number_format($p->net_salary, 2) }}
                            </span>
                        </div>

                        @if($p->note)
                        <div style="margin-top:10px;background:#f8fafc;border-radius:8px;
                                    padding:8px 12px;font-size:12px;color:#64748b;
                                    border-left:3px solid #3b82f6;">
                            <i class="ti ti-note me-1"></i>{{ $p->note }}
                        </div>
                        @endif

                        @if($p->doc_path)
                        <a href="{{ route('manager.slip_download', basename($p->doc_path)) }}"
                           class="btn btn-outline-primary btn-sm w-100 mt-3">
                            <i class="ti ti-file-download me-1"></i>Download Salary Slip
                        </a>
                        @endif
                    </div>

                    {{-- RIGHT: Bank Details --}}
                    <div class="col-md-6">
                        <div style="font-size:11px;font-weight:700;color:#64748b;
                                    text-transform:uppercase;letter-spacing:.6px;
                                    margin-bottom:12px;padding-bottom:8px;
                                    border-bottom:1px solid #f1f5f9;">
                            <i class="ti ti-building-bank me-1 text-primary"></i>
                            Bank Details
                        </div>

                        @if($p->bank_name && $p->account_number)

                        <div class="bank-strip">
                            <div style="display:flex;justify-content:space-between;
                                        align-items:flex-start;position:relative;
                                        z-index:1;margin-bottom:10px;">
                                <div>
                                    <div class="bank-label">Bank Name</div>
                                    <div class="bank-value" style="font-size:15px;">
                                        {{ $p->bank_name }}
                                    </div>
                                </div>
                                <i class="ti ti-credit-card"
                                   style="font-size:26px;opacity:.5;"></i>
                            </div>
                            <div style="font-size:16px;font-weight:700;letter-spacing:2px;
                                        margin-bottom:12px;position:relative;z-index:1;">
                                ****  ****  {{ substr($p->account_number, -4) }}
                            </div>
                            <div style="position:relative;z-index:1;">
                                <div class="bank-label">Account Holder</div>
                                <div class="bank-value">{{ $p->driver_name }}</div>
                            </div>
                        </div>

                        <div style="background:#f8fafc;border:1px solid #e2e8f0;
                                    border-radius:0 0 10px 10px;padding:12px 14px;
                                    font-size:12px;margin-top:-4px;">
                            <div class="d-flex justify-content-between py-1"
                                 style="border-bottom:1px solid #f1f5f9;">
                                <span style="color:#64748b;">Account Number</span>
                                <span class="fw-bold" style="letter-spacing:.5px;">
                                    {{ $p->account_number }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between py-1"
                                 style="border-bottom:1px solid #f1f5f9;">
                                <span style="color:#64748b;">Branch</span>
                                <span class="fw-bold">{{ $p->branch_name ?? '—' }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span style="color:#64748b;">Address</span>
                                <span class="fw-bold"
                                      style="text-align:right;max-width:160px;">
                                    {{ $p->address ?? '—' }}
                                </span>
                            </div>
                        </div>

                        <div style="background:#f0fdf4;border:1px solid #bbf7d0;
                                    border-radius:10px;padding:14px 16px;margin-top:14px;">
                            <div style="font-size:11px;color:#166534;font-weight:700;
                                        margin-bottom:8px;text-transform:uppercase;
                                        letter-spacing:.4px;">
                                Transfer Summary
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span style="font-size:13px;color:#64748b;">
                                    Amount to Transfer
                                </span>
                                <span style="font-size:20px;font-weight:800;color:#16a34a;">
                                    ₹{{ number_format($p->net_salary, 2) }}
                                </span>
                            </div>
                        </div>

                        @else
                        <div style="background:#fff7ed;border:1px solid #fed7aa;
                                    border-radius:10px;padding:16px;text-align:center;
                                    color:#92400e;font-size:13px;">
                            <i class="ti ti-alert-triangle fs-3 d-block mb-2"></i>
                            Bank details not added by this driver.
                            <div style="font-size:11px;margin-top:4px;color:#b45309;">
                                Ask the driver to update bank details in the app.
                            </div>
                        </div>
                        @endif

                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="modal-footer"
                 style="border-top:1px solid #e9ecef;padding:14px 22px;gap:10px;">
                <button type="button" class="btn btn-outline-secondary btn-sm"
                    data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success px-4"
                    data-bs-dismiss="modal"
                    data-bs-toggle="modal"
                    data-bs-target="#markPaidModal{{ $p->id }}">
                    <i class="ti ti-circle-check me-1"></i>
                    Mark as Paid — ₹{{ number_format($p->net_salary, 2) }}
                </button>
            </div>

        </div>
    </div>
</div>

{{-- ── MARK PAID CONFIRM MODAL ─────────────────────────────── --}}
<div class="modal fade" id="markPaidModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content"
             style="border-radius:12px;border:none;
                    box-shadow:0 8px 32px rgba(0,0,0,.15);overflow:hidden;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close ms-auto"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center px-4 pt-2 pb-3">
                <div style="width:58px;height:58px;border-radius:50%;background:#dcfce7;
                     display:flex;align-items:center;justify-content:center;
                     margin:0 auto 12px;">
                    <i class="ti ti-circle-check"
                       style="font-size:28px;color:#16a34a;"></i>
                </div>
                <h5 class="fw-bold mb-1" style="font-size:15px;">Confirm Payment</h5>
                <p class="text-muted mb-0" style="font-size:13px;">
                    Mark salary as paid for
                </p>
                <p class="fw-bold mb-1" style="font-size:14px;">
                    {{ $p->driver_name }}
                </p>
                <p style="font-size:11px;color:#64748b;margin-bottom:8px;">
                    {{ \Carbon\Carbon::create($p->year, $p->month)->format('F Y') }}
                </p>

                @if($p->bank_name && $p->account_number)
                <div style="background:#f8fafc;border:1px solid #e2e8f0;
                            border-radius:8px;padding:8px 12px;font-size:12px;
                            text-align:left;margin-bottom:10px;">
                    <div class="d-flex justify-content-between">
                        <span style="color:#64748b;">Bank</span>
                        <span class="fw-semibold">{{ $p->bank_name }}</span>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span style="color:#64748b;">Account</span>
                        <span class="fw-semibold" style="letter-spacing:.5px;">
                            {{ $p->account_number }}
                        </span>
                    </div>
                </div>
                @endif

                <div style="font-size:24px;font-weight:800;color:#16a34a;">
                    ₹{{ number_format($p->net_salary, 2) }}
                </div>
                <p style="font-size:11px;color:#94a3b8;margin-top:4px;">
                    This action cannot be undone.
                </p>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2 pt-0 pb-4">
                <button type="button"
                    class="btn btn-outline-secondary btn-sm px-4"
                    data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('manager.payout_paid', $p->id) }}"
                      method="POST" class="d-inline">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="btn btn-success btn-sm px-4"
                        style="font-size:13px;">
                        <i class="ti ti-circle-check me-1"></i>Yes, Paid
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endforeach

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {

    var table = $('#pendingTable').DataTable({
        processing: false,
        serverSide: false,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        language: {
            search: '',
            searchPlaceholder: 'Search employee, mobile, role, bank, month...'
        },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        columnDefs: [
            { targets: 0, orderable: false, searchable: false },
            { targets: 1, orderable: false },
            { targets: 8, orderable: false, searchable: false },
            { targets: 9, orderable: false, searchable: false }
        ],
        order: [[3, 'desc'], [1, 'asc']],
        drawCallback: function () {
            var api = this.api();
            var start = api.page.info().start;

            api.rows({ search: 'applied', page: 'current' }).nodes().each(function (row, i) {
                $('td:eq(0)', row).html(start + i + 1);
            });
        }
    });

    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

});
</script>
@endpush