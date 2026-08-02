@extends('layouts.admin_master')

@section('title', 'Pending Leave Requests')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>

@keyframes slideInLeft {
    from { transform: translateX(-120%); opacity: 0; }
    to   { transform: translateX(0);     opacity: 1; }
}
</style>
@endpush

@section('content')

{{-- TOAST --}}
<div class="toast-container-custom">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show toast-custom d-flex align-items-center" role="alert">
        <i class="ti ti-circle-check fs-5 me-2"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show toast-custom d-flex align-items-center" role="alert">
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
            <h1 class="fs-3 mb-1">Pending Leave Requests</h1>
            <p class="mb-0 text-muted">Review and act on driver leave requests</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-6 px-3 py-2">
                <i class="ti ti-clock me-1"></i>{{ $leaves->count() }} Pending
            </span>
            <a href="{{ route('manager.leave_history') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ti ti-history me-1"></i>Leave History
            </a>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="leaveTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Driver</th>
                            <th>Leave Type</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Days</th>
                            <th>Applied On</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaves as $index => $leave)
                        @php
                            $typeText = match((int)$leave->type) {
                                1 => 'Single Day',
                                2 => 'Multiple Days',
                                3 => 'Half Day' . ($leave->half_type ? ' (' . ucfirst(strtolower(str_replace('_', ' ', $leave->half_type))) . ')' : ''),
                                default => '—',
                            };
                        @endphp
                        <tr>
                            <td></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($leave->profile_image)
                                        <img src="{{ asset('public/uploads/users/' . $leave->profile_image) }}"
                                             class="rounded-circle" width="36" height="36"
                                             style="object-fit:cover;">
                                    @else
                                        <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center text-white fw-bold"
                                             style="width:36px;height:36px;font-size:14px;">
                                            {{ strtoupper(substr($leave->driver_name ?? 'D', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px">{{ $leave->driver_name ?? '—' }}</div>
                                        <div class="text-muted" style="font-size:11px">{{ $leave->driver_mobile ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:13px">{{ $leave->leave_type_name ?? 'Others' }}</td>
                            <td style="font-size:13px;white-space:nowrap">
                                {{ \Carbon\Carbon::parse($leave->from_date)->format('d M Y') }}
                            </td>
                            <td style="font-size:13px;white-space:nowrap">
                                {{ \Carbon\Carbon::parse($leave->to_date)->format('d M Y') }}
                            </td>
                            <td>
                                <span class="fw-semibold" style="font-size:13px">{{ $leave->no_of_days }}</span>
                                <span class="text-muted" style="font-size:11px">
                                    day{{ $leave->no_of_days > 1 ? 's' : '' }}
                                </span>
                            </td>
                            <td style="font-size:12px;white-space:nowrap">
                                {{ \Carbon\Carbon::parse($leave->created_at)->format('d M Y') }}<br>
                                <span class="text-muted">
                                    {{ \Carbon\Carbon::parse($leave->created_at)->format('h:i A') }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                    Pending
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-outline-info" title="View"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewLeaveModal{{ $leave->id }}">
                                        <i class="ti ti-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" title="Approve"
                                        data-bs-toggle="modal"
                                        data-bs-target="#approveLeaveModal{{ $leave->id }}">
                                        <i class="ti ti-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" title="Reject"
                                        data-bs-toggle="modal"
                                        data-bs-target="#rejectLeaveModal{{ $leave->id }}">
                                        <i class="ti ti-x"></i>
                                    </button>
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

{{-- ===== MODALS LOOP ===== --}}
@foreach($leaves as $leave)
@php
    $typeText = match((int)$leave->type) {
        1 => 'Single Day',
        2 => 'Multiple Days',
        3 => 'Half Day' . ($leave->half_type ? ' (' . ucfirst(strtolower(str_replace('_', ' ', $leave->half_type))) . ')' : ''),
        default => '—',
    };
@endphp

{{-- ── VIEW MODAL ─────────────────────────────────────── --}}
<div class="modal fade" id="viewLeaveModal{{ $leave->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
        <div class="modal-content" style="border-radius:12px;overflow:hidden;border:none;box-shadow:0 8px 32px rgba(0,0,0,0.15);">

            {{-- Header --}}
            <div style="background:#f8f9fa;padding:20px 24px;border-bottom:1px solid #e9ecef;display:flex;align-items:center;gap:14px;">
                @if($leave->profile_image)
                    <img src="{{ asset('public/uploads/users/' . $leave->profile_image) }}"
                         style="width:52px;height:52px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                @else
                    <div style="width:52px;height:52px;border-radius:50%;background:#fef9c3;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:20px;color:#ca8a04;flex-shrink:0;">
                        {{ strtoupper(substr($leave->driver_name ?? 'D', 0, 1)) }}
                    </div>
                @endif
                <div style="flex:1;min-width:0;">
                    <div style="font-size:16px;font-weight:600;color:#111827;">{{ $leave->driver_name ?? '—' }}</div>
                    <div style="font-size:13px;color:#6b7280;margin-top:2px;">{{ $leave->driver_mobile ?? '' }}</div>
                </div>
                <span style="background:#fef9c3;color:#854d0e;border:1px solid #fde047;font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;flex-shrink:0;">
                    Pending
                </span>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    style="flex-shrink:0;margin-left:4px;"></button>
            </div>

            {{-- Info Rows --}}
            <div style="padding:8px 24px 16px;">

                {{-- Leave Type --}}
                <div style="display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px solid #f3f4f6;">
                    <div style="width:36px;height:36px;border-radius:8px;background:#eff6ff;border:1px solid #dbeafe;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:2px;">Leave Type</div>
                        <div style="font-size:14px;color:#111827;font-weight:500;">{{ $leave->leave_type_name ?? 'Others' }}</div>
                    </div>
                </div>

                {{-- Duration --}}
                <div style="display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px solid #f3f4f6;">
                    <div style="width:36px;height:36px;border-radius:8px;background:#f0fdf4;border:1px solid #bbf7d0;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <div style="display:flex;gap:28px;">
                        <div>
                            <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:2px;">From</div>
                            <div style="font-size:14px;color:#111827;font-weight:500;">{{ \Carbon\Carbon::parse($leave->from_date)->format('d M Y') }}</div>
                        </div>
                        <div>
                            <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:2px;">To</div>
                            <div style="font-size:14px;color:#111827;font-weight:500;">{{ \Carbon\Carbon::parse($leave->to_date)->format('d M Y') }}</div>
                        </div>
                        <div>
                            <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:2px;">Days</div>
                            <div style="font-size:14px;color:#111827;font-weight:500;">{{ $leave->no_of_days }}</div>
                        </div>
                    </div>
                </div>

                {{-- Category --}}
                <div style="display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px solid #f3f4f6;">
                    <div style="width:36px;height:36px;border-radius:8px;background:#faf5ff;border:1px solid #e9d5ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9333ea" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:2px;">Category</div>
                        <div style="font-size:14px;color:#111827;font-weight:500;">{{ $typeText }}</div>
                    </div>
                </div>

                {{-- Applied On --}}
                <div style="display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px solid #f3f4f6;">
                    <div style="width:36px;height:36px;border-radius:8px;background:#fff7ed;border:1px solid #fed7aa;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:2px;">Applied On</div>
                        <div style="font-size:14px;color:#111827;font-weight:500;">
                            {{ \Carbon\Carbon::parse($leave->created_at)->format('d M Y, h:i A') }}
                        </div>
                    </div>
                </div>

                {{-- Reason --}}
                <div style="display:flex;align-items:flex-start;gap:14px;padding:14px 0;">
                    <div style="width:36px;height:36px;border-radius:8px;background:#f0f9ff;border:1px solid #bae6fd;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                    </div>
                    <div style="flex:1;">
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:6px;">Reason</div>
                        <div style="background:#f0f9ff;border-left:3px solid #3b82f6;border-radius:0 6px 6px 0;padding:10px 14px;font-size:13px;color:#374151;line-height:1.6;">
                            {{ $leave->reason ?? '—' }}
                        </div>
                    </div>
                </div>

            </div>

            {{-- Footer --}}
            <div style="padding:12px 24px;border-top:1px solid #e9ecef;display:flex;justify-content:flex-end;gap:8px;background:#fafafa;">
                <button type="button" class="btn btn-secondary btn-sm"
                    data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success btn-sm"
                    data-bs-dismiss="modal"
                    data-bs-toggle="modal"
                    data-bs-target="#approveLeaveModal{{ $leave->id }}">
                    <i class="ti ti-check me-1"></i>Approve
                </button>
                <button type="button" class="btn btn-danger btn-sm"
                    data-bs-dismiss="modal"
                    data-bs-toggle="modal"
                    data-bs-target="#rejectLeaveModal{{ $leave->id }}">
                    <i class="ti ti-x me-1"></i>Reject
                </button>
            </div>

        </div>
    </div>
</div>

{{-- ── APPROVE MODAL ──────────────────────────────────── --}}
<div class="modal fade" id="approveLeaveModal{{ $leave->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,0.15);overflow:hidden;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center px-4 pt-2 pb-3">
                <div style="width:58px;height:58px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="ti ti-check" style="font-size:28px;color:#16a34a;"></i>
                </div>
                <h5 class="fw-bold mb-2">Approve Leave?</h5>
                <p class="text-muted mb-0" style="font-size:13px;line-height:1.6;">
                    You are about to approve the leave request for<br>
                    <strong class="text-dark">{{ $leave->driver_name }}</strong>
                </p>
                <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:10px 14px;margin-top:12px;font-size:12px;color:#166534;text-align:left;">
                    <strong>{{ $leave->leave_type_name ?? 'Others' }}</strong> &nbsp;·&nbsp;
                    {{ \Carbon\Carbon::parse($leave->from_date)->format('d M') }} –
                    {{ \Carbon\Carbon::parse($leave->to_date)->format('d M Y') }}
                    &nbsp;·&nbsp;
                    {{ $leave->no_of_days }} day{{ $leave->no_of_days > 1 ? 's' : '' }}
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2 pt-0 pb-4">
                <button type="button" class="btn btn-outline-secondary btn-sm px-4"
                    data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('manager.leave_action', $leave->id) }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="action" value="APPROVED">
                    <button type="submit" class="btn btn-success btn-sm px-4">
                        <i class="ti ti-check me-1"></i>Yes, Approve
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ── REJECT MODAL ───────────────────────────────────── --}}
<div class="modal fade" id="rejectLeaveModal{{ $leave->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,0.15);overflow:hidden;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center px-4 pt-2 pb-3">
                <div style="width:58px;height:58px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="ti ti-x" style="font-size:28px;color:#dc2626;"></i>
                </div>
                <h5 class="fw-bold mb-2">Reject Leave?</h5>
                <p class="text-muted mb-0" style="font-size:13px;line-height:1.6;">
                    You are about to reject the leave request for<br>
                    <strong class="text-dark">{{ $leave->driver_name }}</strong>
                </p>
                <div style="background:#fff1f2;border:1px solid #fecdd3;border-radius:8px;padding:10px 14px;margin-top:12px;font-size:12px;color:#be123c;text-align:left;">
                    <strong>{{ $leave->leave_type_name ?? 'Others' }}</strong> &nbsp;·&nbsp;
                    {{ \Carbon\Carbon::parse($leave->from_date)->format('d M') }} –
                    {{ \Carbon\Carbon::parse($leave->to_date)->format('d M Y') }}
                    &nbsp;·&nbsp;
                    {{ $leave->no_of_days }} day{{ $leave->no_of_days > 1 ? 's' : '' }}
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2 pt-0 pb-4">
                <button type="button" class="btn btn-outline-secondary btn-sm px-4"
                    data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('manager.leave_action', $leave->id) }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="action" value="REJECTED">
                    <button type="submit" class="btn btn-danger btn-sm px-4">
                        <i class="ti ti-x me-1"></i>Yes, Reject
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
    let table = $('#leaveTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        language: {
            search: '',
            searchPlaceholder: 'Search driver, type...'
        },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        columnDefs: [
            { orderable: false, targets: [0, 1, 7, 8] }
        ],
        order: [[6, 'desc']]
    });

    // ✅ FIX SERIAL NUMBER
    table.on('order.dt search.dt', function () {
        table.column(0, { search: 'applied', order: 'applied' })
            .nodes()
            .each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
    }).draw();

    // Toast auto hide
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);
});
</script>
@endpush