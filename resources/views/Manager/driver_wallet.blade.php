@extends('layouts.admin_master')

@section('title', 'Driver Wallet — ' . $driver->name)

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.wallet-stat-card {
    border-radius: 14px;
    padding: 20px 22px;
    display: flex;
    align-items: center;
    gap: 16px;
    border: 1px solid transparent;
}
.wallet-stat-card .stat-icon {
    width: 52px; height: 52px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; flex-shrink: 0;
}
.wallet-stat-card .stat-label { font-size: 0.78rem; color: #6c757d; font-weight: 500; text-transform: uppercase; letter-spacing: .5px; }
.wallet-stat-card .stat-value { font-size: 1.45rem; font-weight: 700; line-height: 1.2; margin-top: 2px; }

.card-earned  { background: #f0fdf4; border-color: #bbf7d0; }
.card-earned  .stat-icon { background: #dcfce7; color: #16a34a; }
.card-earned  .stat-value { color: #16a34a; }

.card-paid    { background: #eff6ff; border-color: #bfdbfe; }
.card-paid    .stat-icon { background: #dbeafe; color: #2563eb; }
.card-paid    .stat-value { color: #2563eb; }

.card-pending { background: #fffbeb; border-color: #fde68a; }
.card-pending .stat-icon { background: #fef3c7; color: #d97706; }
.card-pending .stat-value { color: #d97706; }

.card-salary  { background: #faf5ff; border-color: #e9d5ff; }
.card-salary  .stat-icon { background: #f3e8ff; color: #7c3aed; }
.card-salary  .stat-value { color: #7c3aed; }

.driver-meta-pill {
    display: inline-flex; align-items: center; gap: 6px;
    background: #f1f5f9; border-radius: 20px;
    padding: 4px 12px; font-size: 0.82rem; color: #475569;
}

.section-title {
    font-size: 0.85rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .6px; color: #64748b; margin-bottom: 14px;
    padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;
}

.req-badge-pending  { background:#fef3c7; color:#92400e; border:1px solid #fde68a; }
.req-badge-approved { background:#dcfce7; color:#166534; border:1px solid #bbf7d0; }
.req-badge-rejected { background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }

.slip-link { font-size: 0.78rem; }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- ── Page Header ── --}}
    <div class="page-header">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ (!empty($driver->profile_image))
                         ? asset('public/uploads/users/' . $driver->profile_image)
                         : asset('public/images/avatar/avatar.png') }}"
                 onerror="this.onerror=null;this.src='{{ asset('public/images/avatar/avatar.png') }}';"
                 style="width:48px;height:48px;border-radius:50%;object-fit:cover;flex-shrink:0;border:2px solid #e2e8f0;">
            <div>
                <div class="page-header-title">{{ $driver->name }}'s Wallet</div>
                <div class="d-flex flex-wrap gap-2 mt-1">
                    <span class="driver-meta-pill"><i class="ti ti-mail"></i> {{ $driver->email }}</span>
                    <span class="driver-meta-pill"><i class="ti ti-phone"></i> {{ $driver->mobile ?? '—' }}</span>
                    @if($driver->status === 'ACTIVE')
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Inactive</span>
                    @endif
                </div>
            </div>
        </div>
        <a href="{{ route('manager.approved_driver_list') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-arrow-left me-1"></i> Back to Drivers
        </a>
    </div>

    {{-- ── Summary Cards ── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="wallet-stat-card card-salary">
                <div class="stat-icon"><i class="ti ti-wallet"></i></div>
                <div>
                    <div class="stat-label">Monthly Salary</div>
                    <div class="stat-value">{{ $currencySymbol }}{{ number_format($currentSalary, 2) }}</div>
                    @if($salaryEffectiveFrom)
                        <div style="font-size:0.72rem;color:#7c3aed;margin-top:2px;">
                            Since {{ \Carbon\Carbon::parse($salaryEffectiveFrom)->format('M Y') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="wallet-stat-card card-earned">
                <div class="stat-icon"><i class="ti ti-coins"></i></div>
                <div>
                    <div class="stat-label">Total Earned</div>
                    <div class="stat-value">{{ $currencySymbol }}{{ number_format($totalEarned, 2) }}</div>
                    <div style="font-size:0.72rem;color:#16a34a;margin-top:2px;">
                        {{ $payouts->count() }} payout(s)
                    </div>
                </div>
            </div>
        </div>

    

       

        <div class="col-6 col-md-3">
            <div class="wallet-stat-card card-earned">
                <div class="stat-icon"><i class="ti ti-chart-arrows-vertical"></i></div>
                <div>
                    <div class="stat-label">Commission Earned</div>
                    <div class="stat-value">{{ $currencySymbol }}{{ number_format($totalCommission, 2) }}</div>
                    
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="wallet-stat-card card-paid">
                <div class="stat-icon"><i class="ti ti-gift"></i></div>
                <div>
                    <div class="stat-label">Bonus Earned</div>
                    <div class="stat-value">{{ $currencySymbol }}{{ number_format($totalBonus, 2) }}</div>
                   
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- ── Left Column: Payouts Table ── --}}
        <div class="col-lg-8">
            <div class="mgr-card">
                <div class="mgr-card-header">
                    <i class="ti ti-file-invoice me-2"></i> Salary Payouts
                </div>
                <div class="mgr-card-body">
                    @if($payouts->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="ti ti-inbox" style="font-size:2.5rem;opacity:.4;"></i>
                            <p class="mt-2 mb-0">No payouts processed yet.</p>
                        </div>
                    @else
                    <div class="table-responsive">
                        <table id="payoutsTable" class="table table-hover align-middle w-100" style="font-size:0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Period</th>
                                    <th>Basic</th>
                                    <th>Commission</th>
                                    <th>Bonus</th>
                                    <th>Net Salary</th>
                                    <th>Status</th>
                                    <th>Paid On</th>
                                    <th>Slip</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payouts as $index => $payout)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="fw-semibold">
                                            {{ \Carbon\Carbon::createFromDate($payout->year, $payout->month, 1)->format('M Y') }}
                                        </span>
                                    </td>
                                    <td>{{ $currencySymbol }}{{ number_format($payout->basic_salary, 2) }}</td>
                                    <td>{{ $currencySymbol }}{{ number_format((float)($payout->commission ?? 0), 2) }}</td>
                                    <td>
                                        {{ $currencySymbol }}{{ number_format((float)($payout->bonus ?? 0), 2) }}
                                        @if(!empty($payout->bonus_type))
                                            <div style="font-size:0.72rem;color:#64748b;">
                                                {{ $payout->bonus_type }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="fw-bold">{{ $currencySymbol }}{{ number_format($payout->net_salary, 2) }}</td>
                                    <td>
                                        @if($payout->status === 'PAID')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">Paid</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $payout->paid_at ? \Carbon\Carbon::parse($payout->paid_at)->format('d M Y') : '—' }}
                                    </td>
                                    <td>
                                        @if(!empty($payout->doc_path))
                                            <a href="{{ asset('public/' . $payout->doc_path) }}"
                                               target="_blank"
                                               class="btn btn-xs btn-outline-primary slip-link"
                                               title="View Slip">
                                                <i class="ti ti-file-text"></i> View
                                            </a>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── Right Column ── --}}
        <div class="col-lg-4">

            {{-- Salary Requests --}}
            <div class="mgr-card mb-4">
                <div class="mgr-card-header">
                    <i class="ti ti-send me-2"></i> Salary Requests
                </div>
                <div class="mgr-card-body p-0">
                    @if($salaryRequests->isEmpty())
                        <div class="text-center py-4 text-muted" style="font-size:0.85rem;">
                            <i class="ti ti-inbox-off" style="font-size:2rem;opacity:.4;"></i>
                            <p class="mt-1 mb-0">No salary requests.</p>
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($salaryRequests as $req)
                            <li class="list-group-item px-3 py-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-semibold" style="font-size:0.88rem;">
                                            @php
                                                $monthName = $req->month
                                                    ? \Carbon\Carbon::createFromDate($req->year ?? date('Y'), $req->month, 1)->format('M Y')
                                                    : ($req->year ?? '—');
                                            @endphp
                                            {{ $monthName }}
                                        </div>
                                        @if(!empty($req->reason))
                                            <div style="font-size:0.77rem;color:#64748b;margin-top:2px;">
                                                <i class="ti ti-message-circle me-1"></i>{{ $req->reason }}
                                            </div>
                                        @endif
                                        <div style="font-size:0.72rem;color:#94a3b8;margin-top:3px;">
                                            <i class="ti ti-calendar me-1"></i>
                                            {{ \Carbon\Carbon::parse($req->created_at)->format('d M Y, h:i A') }}
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column align-items-end gap-1">
                                        <span class="badge req-badge-{{ strtolower($req->status) }}">
                                            {{ ucfirst(strtolower($req->status)) }}
                                        </span>
                                        @if($req->status === 'PENDING')
                                            <form action="{{ route('manager.salary_request.approve', $req->id) }}"
                                                  method="POST" class="d-inline sal-approve-form">
                                                @csrf @method('PATCH')
                                                <button type="button"
                                                        class="btn btn-success sal-approve-btn"
                                                        style="font-size:0.72rem;padding:2px 10px;line-height:1.6;"
                                                        data-id="{{ $req->id }}"
                                                        data-period="{{ $monthName }}">
                                                    <i class="ti ti-check me-1"></i>Mark Paid
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            {{-- Salary History (configured salaries) --}}
            <div class="mgr-card">
                <div class="mgr-card-header">
                    <i class="ti ti-history me-2"></i> Salary History
                </div>
                <div class="mgr-card-body p-0">
                    @if($salaryHistory->isEmpty())
                        <div class="text-center py-4 text-muted" style="font-size:0.85rem;">
                            <i class="ti ti-inbox-off" style="font-size:2rem;opacity:.4;"></i>
                            <p class="mt-1 mb-0">No salary records found.</p>
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($salaryHistory as $sal)
                            <li class="list-group-item px-3 py-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold" style="font-size:0.88rem;">
                                        {{ $currencySymbol }}{{ number_format($sal->monthly_salary, 2) }}
                                        <span style="font-size:0.75rem;color:#64748b;font-weight:400;">/ month</span>
                                    </div>
                                    <div style="font-size:0.75rem;color:#94a3b8;margin-top:2px;">
                                        Effective {{ \Carbon\Carbon::parse($sal->effective_from)->format('M Y') }}
                                    </div>
                                </div>
                                @if($sal->status === 'ACTIVE')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.72rem;">Active</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" style="font-size:0.72rem;">Inactive</span>
                                @endif
                            </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

        </div>{{-- end right col --}}

    </div>{{-- end row --}}
</div>

{{-- ── Approve Salary Request Modal ── --}}
<div class="modal fade" id="salApproveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold">Confirm Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3" style="font-size:3rem;">
                    <i class="ti ti-circle-check text-success"></i>
                </div>
                <p class="mb-1 fs-6">
                    Mark salary request for <strong id="salPeriodLabel"></strong> as <strong class="text-success">Paid / Approved</strong>?
                </p>
                <small class="text-muted">This will update the request status to <strong>APPROVED</strong>.</small>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success px-4" id="salApproveConfirmBtn">
                    <i class="ti ti-check me-1"></i> Yes, Mark Paid
                </button>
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
    @if($payouts->isNotEmpty())
    $('#payoutsTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, -1], [10, 25, 'All']],
        ordering:  true,
        searching: false,
        paging:    true,
        info:      true,
        order: [[1, 'desc']],
        language: {
            lengthMenu: 'Show _MENU_ entries',
            info:       'Showing _START_–_END_ of _TOTAL_',
            paginate:   { previous: 'Prev', next: 'Next' }
        },
        columnDefs: [
            { orderable: false, targets: [0, 8] }
        ]
    });
    @endif
});

// ── Salary Request: Mark Paid ──
let targetApproveForm = null;

$(document).on('click', '.sal-approve-btn', function () {
    const period = $(this).data('period');
    targetApproveForm = $(this).closest('.sal-approve-form');
    $('#salPeriodLabel').text(period);
    $('#salApproveModal').modal('show');
});

$('#salApproveConfirmBtn').on('click', function () {
    if (targetApproveForm) {
        targetApproveForm.submit();
        targetApproveForm = null;
    }
    $('#salApproveModal').modal('hide');
});
</script>
@endpush