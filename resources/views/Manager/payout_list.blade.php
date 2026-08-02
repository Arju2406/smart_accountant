@extends('layouts.admin_master')

@section('title', 'Payout Management')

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
.salary-preview {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 14px 16px;
    font-size: 12px;
}
.preview-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 4px 0;
}
.preview-row.total {
    border-top: 1.5px solid #e2e8f0;
    margin-top: 8px;
    padding-top: 10px;
    font-weight: 700;
    font-size: 15px;
}
.req-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 10px;
}
.req-card:last-child { margin-bottom: 0; }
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
            <h1 class="fs-3 mb-1">Payout Management</h1>
            <p class="mb-0 text-muted">Manage monthly salary payouts for your team</p>
        </div>
        <a href="{{ route('manager.payout_history') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-history me-1"></i>Payout History
        </a>
    </div>

    {{-- Month Selector --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('manager.payout_list') }}"
                  class="d-flex align-items-end gap-3 flex-wrap">
                <div>
                    <label class="form-label fw-semibold mb-1" style="font-size:12px;">Month</label>
                    <select name="month" class="form-select form-select-sm" style="width:140px;">
                        @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create(null, $m)->format('F') }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label fw-semibold mb-1" style="font-size:12px;">Year</label>
                    <select name="year" class="form-select form-select-sm" style="width:100px;">
                        @foreach(range(now()->year - 1, now()->year + 1) as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="ti ti-search me-1"></i>View
                </button>
            </form>
        </div>
    </div>

    {{-- Stats --}}
    @php $monthLabel = \Carbon\Carbon::create($year, $month)->format('F Y'); @endphp
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3">
                        <i class="ti ti-cash fs-5 text-success"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.4px;">
                            Total Paid — {{ $monthLabel }}
                        </div>
                        <div class="fs-5 fw-bold text-success">₹{{ number_format($totalPaid, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                        <i class="ti ti-clock fs-5 text-warning"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.4px;">
                            Pending Payouts
                        </div>
                        <div class="fs-5 fw-bold text-warning">{{ $totalPending }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-secondary bg-opacity-10 p-3">
                        <i class="ti ti-send fs-5 text-secondary"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.4px;">
                            Not Sent Yet
                        </div>
                        <div class="fs-5 fw-bold">{{ $notSent }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- ── Payout Table ───────────────────────────── --}}
        <div class="col-xl-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom py-2">
                    <span class="fw-semibold">
                        <i class="ti ti-cash me-1 text-primary"></i>
                        {{ $monthLabel }} — Employee Payouts
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="payoutTable">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Employee</th>
                                    <th>Role</th>
                                    <th>Basic</th>
                                    <th>Leaves</th>
                                    <th>Absent</th>
                                    <th>Net Salary</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employees as $idx => $emp)
                                <tr>
                                    <td class="text-muted" style="font-size:13px;">{{ $idx + 1 }}</td>

                                    {{-- Employee --}}
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($emp->profile_image)
                                                <img src="{{ asset('storage/'.$emp->profile_image) }}"
                                                     class="rounded-circle" width="34" height="34"
                                                     style="object-fit:cover;flex-shrink:0;">
                                            @else
                                                <div class="rounded-circle d-flex align-items-center
                                                     justify-content-center text-white fw-bold"
                                                     style="width:34px;height:34px;font-size:13px;flex-shrink:0;
                                                     background:{{ $emp->user_type === 'DRIVER' ? '#3b82f6' : ($emp->user_type === 'HR' ? '#9333ea' : '#16a34a') }};">
                                                    {{ strtoupper(substr($emp->name ?? 'U', 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold" style="font-size:13px;">{{ $emp->name }}</div>
                                                <div class="text-muted" style="font-size:11px;">{{ $emp->mobile }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Role --}}
                                    <td>
                                        <span class="type-badge
                                            {{ $emp->user_type === 'DRIVER' ? 'type-driver' : ($emp->user_type === 'HR' ? 'type-hr' : 'type-manager') }}">
                                            {{ ucfirst(strtolower($emp->user_type)) }}
                                        </span>
                                    </td>

                                    {{-- Basic --}}
                                    <td style="font-size:13px;">
                                        ₹{{ number_format($emp->basic_salary ?? $emp->monthly_salary, 2) }}
                                    </td>

                                    {{-- Leaves --}}
                                    <td>
                                        @php $ld = $emp->leave_days ?? $emp->approved_leaves ?? 0; @endphp
                                        @if($ld > 0)
                                            <span style="color:#d97706;font-size:13px;font-weight:600;">
                                                {{ $ld }} day(s)
                                            </span>
                                            <div style="font-size:10px;color:#94a3b8;">
                                                -₹{{ number_format($emp->leave_deduction ?? $emp->preview_leave_ded ?? 0, 2) }}
                                            </div>
                                        @else
                                            <span class="text-muted" style="font-size:12px;">—</span>
                                        @endif
                                    </td>

                                    {{-- Absent --}}
                                    <td>
                                        @php $ad = $emp->absent_days ?? 0; @endphp
                                        @if($ad > 0)
                                            <span style="color:#dc2626;font-size:13px;font-weight:600;">
                                                {{ $ad }} day(s)
                                            </span>
                                            <div style="font-size:10px;color:#94a3b8;">
                                                -₹{{ number_format($emp->absent_deduction ?? $emp->preview_absent_ded ?? 0, 2) }}
                                            </div>
                                        @else
                                            <span class="text-muted" style="font-size:12px;">—</span>
                                        @endif
                                    </td>

                                    {{-- Net Salary --}}
                                    <td>
                                        <span style="font-size:14px;font-weight:700;color:#16a34a;">
                                            ₹{{ number_format($emp->net_salary ?? $emp->preview_net ?? $emp->monthly_salary, 2) }}
                                        </span>
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        @if($emp->payout_id)
                                            @if($emp->payout_status === 'PAID')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                    Paid
                                                </span>
                                                <div class="text-muted" style="font-size:10px;">
                                                    {{ \Carbon\Carbon::parse($emp->paid_at)->format('d M Y') }}
                                                </div>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                                    Pending
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                                Not Sent
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Action --}}
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button class="btn btn-sm btn-outline-info" title="Preview"
                                                data-bs-toggle="modal"
                                                data-bs-target="#previewModal{{ $emp->user_id }}">
                                                <i class="ti ti-eye"></i>
                                            </button>
                                            @if(!$emp->payout_id)
                                            <button class="btn btn-sm btn-outline-primary" title="Send Payout"
                                                data-bs-toggle="modal"
                                                data-bs-target="#sendModal{{ $emp->user_id }}">
                                                <i class="ti ti-send"></i>
                                            </button>
                                            @endif
                                            @if($emp->payout_id && $emp->payout_status === 'PENDING')
                                            <button class="btn btn-sm btn-outline-success" title="Mark as Paid"
                                                data-bs-toggle="modal"
                                                data-bs-target="#paidModal{{ $emp->payout_id }}">
                                                <i class="ti ti-circle-check"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Salary Requests ────────────────────────── --}}
        <div class="col-xl-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-2 d-flex align-items-center justify-content-between">
                    <span class="fw-semibold">
                        <i class="ti ti-hand-finger me-1 text-warning"></i>
                        Salary Requests
                    </span>
                    @if($salaryRequests->count() > 0)
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                        {{ $salaryRequests->count() }} Pending
                    </span>
                    @endif
                </div>
                <div class="card-body p-3">
                    @forelse($salaryRequests as $req)
                    <div class="req-card">
                        @if($req->profile_image)
                            <img src="{{ asset('storage/'.$req->profile_image) }}"
                                 class="rounded-circle" width="36" height="36"
                                 style="object-fit:cover;flex-shrink:0;">
                        @else
                            <div class="rounded-circle bg-warning d-flex align-items-center
                                 justify-content-center text-white fw-bold"
                                 style="width:36px;height:36px;font-size:13px;flex-shrink:0;">
                                {{ strtoupper(substr($req->driver_name ?? 'D', 0, 1)) }}
                            </div>
                        @endif
                        <div style="flex:1;min-width:0;">
                            <div class="fw-semibold text-truncate" style="font-size:13px;">
                                {{ $req->driver_name }}
                            </div>
                            <div class="text-muted" style="font-size:11px;">
                                {{ \Carbon\Carbon::create($req->year, $req->month)->format('F Y') }}
                                @if($req->reason)
                                    &nbsp;·&nbsp; {{ Str::limit($req->reason, 28) }}
                                @endif
                            </div>
                        </div>
                        <div class="d-flex flex-column gap-1" style="flex-shrink:0;">
                            <form action="{{ route('manager.salary_request_action', $req->id) }}"
                                  method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="action" value="APPROVED">
                                <button type="submit" class="btn btn-success btn-sm w-100"
                                    style="font-size:11px;padding:3px 10px;">
                                    <i class="ti ti-check me-1"></i>Approve
                                </button>
                            </form>
                            <form action="{{ route('manager.salary_request_action', $req->id) }}"
                                  method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="action" value="REJECTED">
                                <button type="submit" class="btn btn-danger btn-sm w-100"
                                    style="font-size:11px;padding:3px 10px;">
                                    <i class="ti ti-x me-1"></i>Reject
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4" style="font-size:13px;">
                        <i class="ti ti-circle-check fs-2 d-block mb-2 text-success"></i>
                        No pending salary requests
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ═══════════════════════════════════════════════════════ --}}
{{--  PER-EMPLOYEE MODALS                                    --}}
{{-- ═══════════════════════════════════════════════════════ --}}
@foreach($employees as $emp)

{{-- ── PREVIEW MODAL ──────────────────────────────────────── --}}
<div class="modal fade" id="previewModal{{ $emp->user_id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">

            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <div>
                    <div class="fw-bold" style="font-size:14px;">Salary Breakdown</div>
                    <div style="font-size:12px;color:#6b7280;">
                        {{ $emp->name }} — {{ $monthLabel }}
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" style="padding:18px 22px;">
                <div class="salary-preview">

                    <div class="preview-row">
                        <span style="color:#6b7280;">Basic Salary</span>
                        <span class="fw-semibold">
                            ₹{{ number_format($emp->basic_salary ?? $emp->monthly_salary, 2) }}
                        </span>
                    </div>
                    <div class="preview-row">
                        <span style="color:#6b7280;">Days in Month</span>
                        <span class="fw-semibold">
                            {{ \Carbon\Carbon::create($year, $month)->daysInMonth }} days
                        </span>
                    </div>
                    <div class="preview-row">
                        <span style="color:#6b7280;">Per Day Salary</span>
                        <span class="fw-semibold">
                            ₹{{ number_format($emp->per_day_salary ?? $emp->preview_per_day ?? 0, 2) }}
                        </span>
                    </div>

                    {{-- Leave --}}
                    <div class="preview-row"
                         style="margin-top:8px;padding-top:8px;border-top:1px dashed #e2e8f0;">
                        <span style="color:#6b7280;">Approved Leave Days</span>
                        <span class="fw-semibold">
                            {{ $emp->leave_days ?? $emp->approved_leaves ?? 0 }} day(s)
                        </span>
                    </div>
                    <div class="preview-row">
                        <span style="color:#d97706;">Leave Deduction</span>
                        <span style="color:#d97706;font-weight:600;">
                            -₹{{ number_format($emp->leave_deduction ?? $emp->preview_leave_ded ?? 0, 2) }}
                        </span>
                    </div>

                    {{-- Absent --}}
                    <div class="preview-row" style="margin-top:4px;">
                        <span style="color:#6b7280;">Absent Days</span>
                        <span class="fw-semibold" style="color:#dc2626;">
                            {{ $emp->absent_days ?? 0 }} day(s)
                        </span>
                    </div>
                    <div class="preview-row">
                        <span style="color:#dc2626;">Absent Deduction</span>
                        <span style="color:#dc2626;font-weight:600;">
                            -₹{{ number_format($emp->absent_deduction ?? $emp->preview_absent_ded ?? 0, 2) }}
                        </span>
                    </div>

                    {{-- Total Deduction --}}
                    <div class="preview-row"
                         style="margin-top:6px;padding-top:8px;border-top:1px solid #e2e8f0;">
                        <span style="color:#dc2626;font-weight:600;">Total Deduction</span>
                        <span style="color:#dc2626;font-weight:700;">
                            -₹{{ number_format($emp->total_deduction ?? $emp->preview_deduction ?? 0, 2) }}
                        </span>
                    </div>

                    {{-- Net --}}
                    <div class="preview-row total">
                        <span>Net Salary</span>
                        <span style="color:#16a34a;font-size:16px;">
                            ₹{{ number_format($emp->net_salary ?? $emp->preview_net ?? $emp->monthly_salary, 2) }}
                        </span>
                    </div>

                </div>

                @if($emp->payout_id)
                <div class="mt-3 text-center">
                    @if($emp->payout_status === 'PAID')
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                            <i class="ti ti-circle-check me-1"></i>
                            Paid on {{ \Carbon\Carbon::parse($emp->paid_at)->format('d M Y') }}
                        </span>
                    @else
                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2">
                            <i class="ti ti-clock me-1"></i>Payout Sent — Awaiting Payment
                        </span>
                    @endif
                </div>
                @endif
            </div>

            <div style="padding:12px 22px;border-top:1px solid #e9ecef;background:#fafafa;
                        border-radius:0 0 12px 12px;">
                <button type="button" class="btn btn-secondary btn-sm"
                    data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

{{-- ── SEND PAYOUT MODAL ──────────────────────────────────── --}}
@if(!$emp->payout_id)
<div class="modal fade" id="sendModal{{ $emp->user_id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">

            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <div>
                    <div class="fw-bold" style="font-size:14px;">Send Payout</div>
                    <div style="font-size:12px;color:#6b7280;">
                        {{ $emp->name }} — {{ $monthLabel }}
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('manager.payout_send') }}" method="POST">
                @csrf
                <input type="hidden" name="user_id" value="{{ $emp->user_id }}">
                <input type="hidden" name="month"   value="{{ $month }}">
                <input type="hidden" name="year"    value="{{ $year }}">

                <div class="modal-body" style="padding:18px 22px;">

                    <div class="salary-preview mb-3">

                        <div class="preview-row">
                            <span style="color:#6b7280;">Basic Salary</span>
                            <span class="fw-semibold">
                                ₹{{ number_format($emp->monthly_salary, 2) }}
                            </span>
                        </div>
                        <div class="preview-row">
                            <span style="color:#6b7280;">Per Day Salary</span>
                            <span class="fw-semibold">
                                ₹{{ number_format($emp->preview_per_day ?? 0, 2) }}
                            </span>
                        </div>

                        {{-- Leave --}}
                        <div class="preview-row"
                             style="margin-top:8px;padding-top:8px;border-top:1px dashed #e2e8f0;">
                            <span style="color:#6b7280;">Approved Leaves</span>
                            <span class="fw-semibold">
                                {{ $emp->approved_leaves ?? 0 }} day(s)
                            </span>
                        </div>
                        <div class="preview-row">
                            <span style="color:#d97706;">Leave Deduction</span>
                            <span style="color:#d97706;font-weight:600;">
                                -₹{{ number_format($emp->preview_leave_ded ?? 0, 2) }}
                            </span>
                        </div>

                        {{-- Absent --}}
                        <div class="preview-row" style="margin-top:4px;">
                            <span style="color:#6b7280;">Absent Days</span>
                            <span class="fw-semibold" style="color:#dc2626;">
                                {{ $emp->absent_days ?? 0 }} day(s)
                            </span>
                        </div>
                        <div class="preview-row">
                            <span style="color:#dc2626;">Absent Deduction</span>
                            <span style="color:#dc2626;font-weight:600;">
                                -₹{{ number_format($emp->preview_absent_ded ?? 0, 2) }}
                            </span>
                        </div>

                        {{-- Total Deduction --}}
                        <div class="preview-row"
                             style="margin-top:6px;padding-top:8px;border-top:1px solid #e2e8f0;">
                            <span style="color:#dc2626;font-weight:600;">Total Deduction</span>
                            <span style="color:#dc2626;font-weight:700;">
                                -₹{{ number_format($emp->preview_deduction ?? 0, 2) }}
                            </span>
                        </div>

                        {{-- Net --}}
                        <div class="preview-row total">
                            <span>Net Salary</span>
                            <span style="color:#16a34a;font-size:16px;">
                                ₹{{ number_format($emp->preview_net ?? $emp->monthly_salary, 2) }}
                            </span>
                        </div>

                    </div>

                    <div>
                        <label class="form-label fw-semibold" style="font-size:12px;">
                            Note <span class="text-muted fw-normal">(optional)</span>
                        </label>
                        <textarea name="note" class="form-control form-control-sm"
                            rows="2" style="font-size:13px;resize:none;"
                            placeholder="Any note for this payout..."></textarea>
                    </div>

                </div>

                <div class="modal-footer" style="border-top:1px solid #e9ecef;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="ti ti-send me-1"></i>Confirm & Send
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endif

{{-- ── MARK PAID MODAL ────────────────────────────────────── --}}
@if($emp->payout_id && $emp->payout_status === 'PENDING')
<div class="modal fade" id="paidModal{{ $emp->payout_id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:12px;border:none;
                    box-shadow:0 8px 32px rgba(0,0,0,.15);overflow:hidden;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center px-4 pt-2 pb-3">
                <div style="width:56px;height:56px;border-radius:50%;background:#dcfce7;
                     display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                    <i class="ti ti-circle-check" style="font-size:26px;color:#16a34a;"></i>
                </div>
                <h5 class="fw-bold mb-1" style="font-size:15px;">Mark as Paid?</h5>
                <p class="text-muted mb-1" style="font-size:13px;">
                    Confirm payment for<br>
                    <strong>{{ $emp->name }}</strong>
                </p>
                <p style="font-size:18px;font-weight:700;color:#16a34a;margin-top:6px;">
                    ₹{{ number_format($emp->net_salary, 2) }}
                </p>
                <p class="text-muted mb-0" style="font-size:11px;">{{ $monthLabel }}</p>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2 pt-0 pb-4">
                <button type="button" class="btn btn-outline-secondary btn-sm px-4"
                    data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('manager.payout_paid', $emp->payout_id) }}"
                      method="POST" class="d-inline">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-success btn-sm px-4">
                        <i class="ti ti-circle-check me-1"></i>Yes, Mark Paid
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

@endforeach

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {
    $('#payoutTable').DataTable({
        pageLength: 25,
        language: { search: '', searchPlaceholder: 'Search employee...' },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        columnDefs: [{ orderable: false, targets: [0, 1, 8] }],
        order: [[2, 'asc']]
    });
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);
});
</script>
@endpush