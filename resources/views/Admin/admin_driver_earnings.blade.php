@extends('layouts.admin_master')

@section('title', 'Driver Earnings Report')

@push('styles')
<style>
/* ── Stat Cards ── */
.earn-stat {
    border-radius: 14px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 12px;
    border: 1px solid transparent;
    width: 100%;
}
.earn-stat .es-icon {
    width: 44px; height: 44px; border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.25rem; flex-shrink: 0;
}
.earn-stat .es-label {
    font-size: 0.7rem; color: #6c757d; font-weight: 700;
    text-transform: uppercase; letter-spacing: .6px;
}
.earn-stat .es-value {
    font-size: 1.2rem; font-weight: 700; line-height: 1.2; margin-top: 2px;
}
.earn-stat .es-sub {
    font-size: 0.7rem; margin-top: 2px;
}

.es-purple  { background:#f5f3ff; border-color:#ddd6fe; }
.es-purple  .es-icon  { background:#ede9fe; color:#7c3aed; }
.es-purple  .es-value { color:#7c3aed; }
.es-purple  .es-sub   { color:#7c3aed; }

.es-green   { background:#f0fdf4; border-color:#bbf7d0; }
.es-green   .es-icon  { background:#dcfce7; color:#15803d; }
.es-green   .es-value { color:#15803d; }
.es-green   .es-sub   { color:#15803d; }

.es-blue    { background:#eff6ff; border-color:#bfdbfe; }
.es-blue    .es-icon  { background:#dbeafe; color:#2563eb; }
.es-blue    .es-value { color:#2563eb; }
.es-blue    .es-sub   { color:#2563eb; }

.es-orange  { background:#fff7ed; border-color:#fed7aa; }
.es-orange  .es-icon  { background:#ffedd5; color:#c2410c; }
.es-orange  .es-value { color:#c2410c; }

.es-pink    { background:#fdf4ff; border-color:#f5d0fe; }
.es-pink    .es-icon  { background:#fae8ff; color:#a21caf; }
.es-pink    .es-value { color:#a21caf; }

.es-slate   { background:#f8fafc; border-color:#e2e8f0; }
.es-slate   .es-icon  { background:#f1f5f9; color:#475569; }
.es-slate   .es-value { color:#334155; }

/* ── Driver card (company view) ── */
.driver-earn-card {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 16px;
    padding: 18px 20px;
    transition: box-shadow .2s, border-color .2s;
    height: 100%;
}
.driver-earn-card:hover {
    border-color: #c7d7f0;
    box-shadow: 0 4px 18px rgba(37,99,235,.07);
}
.driver-earn-card .dec-avatar {
    width: 44px; height: 44px; border-radius: 50%;
    object-fit: cover; border: 2px solid #e2e8f0; flex-shrink: 0;
}
.driver-earn-card .dec-name   { font-size: .9rem; font-weight: 700; color: #1e293b; }
.driver-earn-card .dec-email  { font-size: .75rem; color: #64748b; }
.driver-earn-card .dec-divider {
    border: none; border-top: 1px dashed #e2e8f0; margin: 12px 0;
}
.driver-earn-card .dec-metric-label { font-size: .68rem; color: #94a3b8; text-transform: uppercase; letter-spacing: .5px; font-weight: 600; }
.driver-earn-card .dec-metric-val   { font-size: .92rem; font-weight: 700; margin-top: 1px; }

/* ── List cards ── */
.earn-list-card {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 14px;
    overflow: hidden;
}
.earn-list-card .elc-header {
    padding: 13px 18px;
    font-size: .8rem;
    font-weight: 700;
    color: #334155;
    background: #f8fafc;
    border-bottom: 1px solid #e8edf3;
    display: flex; align-items: center; gap: 8px;
    text-transform: uppercase; letter-spacing: .5px;
}
.earn-list-card .elc-item {
    padding: 13px 18px;
    border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
}
.earn-list-card .elc-item:last-child { border-bottom: none; }
.earn-list-card .elc-empty {
    padding: 28px 18px;
    text-align: center;
    color: #94a3b8;
    font-size: .83rem;
}

/* ── Payout card ── */
.payout-card {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 14px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 14px;
    transition: border-color .15s;
}
.payout-card:hover { border-color: #bfdbfe; }
.payout-card .pc-period { font-size: .82rem; font-weight: 700; color: #1e293b; }
.payout-card .pc-label  { font-size: .7rem; color: #94a3b8; text-transform: uppercase; letter-spacing: .4px; }
.payout-card .pc-val    { font-size: .85rem; font-weight: 700; }
.payout-card .pc-icon   {
    width: 40px; height: 40px; border-radius: 10px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
}

/* ── Expense card ── */
.expense-card {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 14px;
    padding: 14px 16px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    transition: border-color .15s;
}
.expense-card:hover         { border-color: #fed7aa; }
.expense-card.comm:hover    { border-color: #f5d0fe; }
.expense-card .ec-icon {
    width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 1rem;
}
.expense-card .ec-date  { font-size: .72rem; color: #94a3b8; margin-top: 2px; }
.expense-card .ec-amt   { font-size: .95rem; font-weight: 700; }
.expense-card .ec-rmk   { font-size: .75rem; color: #64748b; margin-top: 3px; }

/* ── Badges ── */
.badge-paid     { background:#dcfce7; color:#166534; border:1px solid #bbf7d0; padding:3px 10px; border-radius:20px; font-size:.72rem; font-weight:600; }
.badge-pending  { background:#fef3c7; color:#92400e; border:1px solid #fde68a; padding:3px 10px; border-radius:20px; font-size:.72rem; font-weight:600; }
.badge-active   { background:#dcfce7; color:#166534; border:1px solid #bbf7d0; padding:3px 10px; border-radius:20px; font-size:.72rem; font-weight:600; }
.badge-inactive { background:#f1f5f9; color:#475569; border:1px solid #e2e8f0; padding:3px 10px; border-radius:20px; font-size:.72rem; font-weight:600; }
.badge-dstatus  { padding:2px 8px; border-radius:20px; font-size:.7rem; font-weight:600; }

/* ── View badge ── */
.view-mode-badge {
    display:inline-flex; align-items:center; gap:5px;
    padding:3px 12px; border-radius:20px; font-size:.75rem; font-weight:600; margin-left:10px;
}
.vm-company { background:#dbeafe; color:#1d4ed8; border:1px solid #93c5fd; }
.vm-driver  { background:#dcfce7; color:#15803d; border:1px solid #86efac; }

/* ── Panels ── */
#companyPanel, #driverPanel { display:none; }

/* ── Scrollable lists ── */
.earn-scroll { max-height: 460px; overflow-y: auto; }
.earn-scroll::-webkit-scrollbar { width: 4px; }
.earn-scroll::-webkit-scrollbar-track { background: transparent; }
.earn-scroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 4px; }

/* ── Driver grid pagination ── */
.driver-page-item { display: none; }
.driver-page-item.active-page { display: block; }

.earn-pagination {
    display: flex; align-items: center; gap: 6px;
    justify-content: center; padding: 14px 0 4px;
    flex-wrap: wrap;
}
.earn-pagination .ep-btn {
    min-width: 34px; height: 34px; border-radius: 8px;
    border: 1px solid #e2e8f0; background: #fff;
    font-size: .8rem; font-weight: 600; color: #334155;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; padding: 0 10px; transition: all .15s;
}
.earn-pagination .ep-btn:hover  { border-color: #93c5fd; color: #2563eb; background: #eff6ff; }
.earn-pagination .ep-btn.active { background: #2563eb; border-color: #2563eb; color: #fff; }
.earn-pagination .ep-btn:disabled { opacity: .4; cursor: default; pointer-events: none; }
.earn-pagination .ep-info {
    font-size: .78rem; color: #94a3b8; padding: 0 6px;
}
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
    <div class="page-header">
        <div>
            <div class="page-header-title">
                Driver Earnings Report
                <span id="viewModeBadge" class="view-mode-badge vm-company" style="display:none;">
                    <i class="ti ti-building"></i> Company View
                </span>
            </div>
            <p class="page-header-sub">Salary, petrol expenses, commissions and payouts per driver or company</p>
        </div>
    </div>

    {{-- Filter --}}
    <div class="mgr-card mb-4">
        <div class="mgr-card-body py-3">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="font-size:12px;">
                        Company <span class="text-danger">*</span>
                    </label>
                    <select id="companySelect" class="form-select form-select-sm">
                        <option value="">— Select Company —</option>
                        @foreach($companies as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="font-size:12px;">
                        Driver
                        <span class="text-muted fw-normal">(optional — leave blank for all)</span>
                    </label>
                    <select id="driverSelect" class="form-select form-select-sm" disabled>
                        <option value="">— All Drivers —</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button id="loadBtn" class="btn btn-primary btn-sm w-100" disabled>
                        <i class="ti ti-search me-1"></i> Load Earnings
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Spinner --}}
    <div id="loadingSpinner" class="text-center py-5" style="display:none;">
        <div class="spinner-border text-primary" role="status"></div>
        <p class="mt-2 text-muted">Loading earnings data...</p>
    </div>

    {{-- ═══════════════════════════════
         COMPANY PANEL
    ═══════════════════════════════ --}}
    <div id="companyPanel">

        {{-- Company Summary — 2 per row --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4">
                <div class="earn-stat es-slate">
                    <div class="es-icon"><i class="ti ti-users"></i></div>
                    <div>
                        <div class="es-label">Total Drivers</div>
                        <div class="es-value" id="cmpDriverCount">0</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="earn-stat es-purple">
                    <div class="es-icon"><i class="ti ti-coins"></i></div>
                    <div>
                        <div class="es-label">Total Drivers salary</div>
                        <div class="es-value" id="cmpTotalEarned">₹0.00</div>
                    </div>
                </div>
            </div>
            <!-- <div class="col-6 col-md-4">
                <div class="earn-stat es-green">
                    <div class="es-icon"><i class="ti ti-circle-check"></i></div>
                    <div>
                        <div class="es-label">Total Paid</div>
                        <div class="es-value" id="cmpTotalPaid">₹0.00</div>
                    </div>
                </div>
            </div> -->
            <div class="col-6 col-md-4">
                <div class="earn-stat es-orange">
                    <div class="es-icon"><i class="ti ti-gas-station"></i></div>
                    <div>
                        <div class="es-label">Petrol Expenses</div>
                        <div class="es-value" id="cmpTotalPetrol">₹0.00</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="earn-stat es-pink">
                    <div class="es-icon"><i class="ti ti-chart-arrows-vertical"></i></div>
                    <div>
                        <div class="es-label">Commission</div>
                        <div class="es-value" id="cmpTotalCommission">₹0.00</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="earn-stat es-blue">
                    <div class="es-icon"><i class="ti ti-gift"></i></div>
                    <div>
                        <div class="es-label">Total Bonus</div>
                        <div class="es-value" id="cmpTotalBonus">₹0.00</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Driver Cards with pagination --}}
        <div class="mgr-card">
            <div class="mgr-card-header d-flex align-items-center justify-content-between">
                <span><i class="ti ti-users me-2"></i> All Drivers Earnings</span>
                <span id="cmpPageInfo" class="earn-pagination ep-info" style="padding:0;"></span>
            </div>
            <div class="mgr-card-body">
                <div id="companyDriversGrid" class="row g-3">
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="ti ti-inbox" style="font-size:2.5rem;opacity:.35;display:block;margin-bottom:8px;"></i>
                        Select a company to view driver earnings.
                    </div>
                </div>
                <div id="cmpPagination" class="earn-pagination" style="display:none;"></div>
            </div>
        </div>

    </div>{{-- #companyPanel --}}


    {{-- ═══════════════════════════════
         SINGLE DRIVER PANEL
    ═══════════════════════════════ --}}
    <div id="driverPanel">

        {{-- Driver Info Bar --}}
        <div class="mgr-card mb-4">
            <div class="mgr-card-body py-3">
                <div class="d-flex align-items-center gap-3">
                    <img id="infoAvatar" src="" alt=""
                         style="width:54px;height:54px;border-radius:50%;object-fit:cover;border:2px solid #e2e8f0;">
                    <div>
                        <div class="fw-bold fs-6" id="infoName"></div>
                        <div class="d-flex flex-wrap gap-3 mt-1">
                            <span style="font-size:.8rem;color:#64748b;">
                                <i class="ti ti-mail me-1"></i><span id="infoEmail"></span>
                            </span>
                            <span style="font-size:.8rem;color:#64748b;">
                                <i class="ti ti-phone me-1"></i><span id="infoMobile"></span>
                            </span>
                            <span id="infoStatusBadge"></span>
                        </div>
                    </div>
                    <div class="ms-auto text-end">
                        <div style="font-size:.72rem;color:#94a3b8;">Company</div>
                        <div class="fw-semibold" id="infoCompany" style="font-size:.88rem;"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Driver Summary — 2 per row (4 cards = 2 rows) --}}
        <div class="row g-3 mb-4">
            <div class="col-6">
                <div class="earn-stat es-green">
                    <div class="es-icon"><i class="ti ti-cash"></i></div>
                    <div>
                        <div class="es-label">Monthly Salary</div>
                        <div class="es-value" id="cardSalary">₹0</div>
                        <div class="es-sub" id="cardSalaryEff"></div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="earn-stat es-purple">
                    <div class="es-icon"><i class="ti ti-coins"></i></div>
                    <div>
                        <div class="es-label">Total Earned</div>
                        <div class="es-value" id="cardEarned">₹0.00</div>
                        <div class="es-sub" id="cardPayoutCount">0 payout(s)</div>
                    </div>
                </div>
            </div>
            <!-- <div class="col-6">
                <div class="earn-stat es-blue">
                    <div class="es-icon"><i class="ti ti-circle-check"></i></div>
                    <div>
                        <div class="es-label">Total Paid</div>
                        <div class="es-value" id="cardPaid">₹0.00</div>
                        <div class="es-sub" id="cardPaidCount">0 payment(s)</div>
                    </div>
                </div>
            </div> -->
            <div class="col-6">
                <div class="earn-stat es-orange">
                    <div class="es-icon"><i class="ti ti-gas-station"></i></div>
                    <div>
                        <div class="es-label">Petrol Expenses</div>
                        <div class="es-value" id="cardPetrol">₹0.00</div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="earn-stat es-pink">
                    <div class="es-icon"><i class="ti ti-chart-arrows-vertical"></i></div>
                    <div>
                        <div class="es-label">Commission</div>
                        <div class="es-value" id="cardCommission">₹0.00</div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="earn-stat es-blue" style="background:#f0fdf4;border-color:#bbf7d0;">
                    <div class="es-icon" style="background:#dcfce7;color:#15803d;"><i class="ti ti-gift"></i></div>
                    <div>
                        <div class="es-label">Bonus</div>
                        <div class="es-value" style="color:#15803d;" id="cardBonus">₹0.00</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">

            {{-- LEFT: Payouts + Petrol + Commissions --}}
            <div class="col-lg-8">

                {{-- Payouts --}}
                <div class="earn-list-card mb-4">
                    <div class="elc-header">
                        <i class="ti ti-file-invoice"></i> Salary Payouts
                    </div>
                    <div class="earn-scroll" id="payoutsCardList">
                        <div class="elc-empty">
                            <i class="ti ti-inbox-off" style="font-size:2rem;opacity:.4;display:block;margin-bottom:6px;"></i>
                            Select a driver to view payouts.
                        </div>
                    </div>
                </div>

                {{-- Petrol --}}
                <div class="earn-list-card mb-4">
                    <div class="elc-header">
                        <i class="ti ti-gas-station"></i> Petrol Expenses
                    </div>
                    <div class="earn-scroll" id="petrolCardList">
                        <div class="elc-empty">No data loaded.</div>
                    </div>
                </div>

                {{-- Commissions --}}
                <div class="earn-list-card">
                    <div class="elc-header">
                        <i class="ti ti-chart-arrows-vertical"></i> Commissions
                    </div>
                    <div class="earn-scroll" id="commissionCardList">
                        <div class="elc-empty">No data loaded.</div>
                    </div>
                </div>

            </div>

            {{-- RIGHT: Salary History only --}}
            <div class="col-lg-4">
                <div class="earn-list-card">
                    <div class="elc-header">
                        <i class="ti ti-history"></i> Salary History
                    </div>
                    <div class="earn-scroll" id="salaryHistoryBody">
                        <div class="elc-empty">No data loaded.</div>
                    </div>
                </div>
            </div>

        </div>

    </div>{{-- #driverPanel --}}

</div>
@endsection

@push('scripts')
<script>
let currencySymbol  = '₹';
const DRIVERS_PER_PAGE = 10;
let allDrivers      = [];
let currentPage     = 1;

// ── Helpers ─────────────────────────────────────────────────────────
function money(n) {
    return currencySymbol + parseFloat(n || 0).toLocaleString('en-IN', {
        minimumFractionDigits: 2, maximumFractionDigits: 2
    });
}
function monthLabel(m, y) {
    const names = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    return (names[parseInt(m) - 1] ?? m) + ' ' + y;
}
function getParam(k) { return new URLSearchParams(window.location.search).get(k); }
function pushParams(cid, did) {
    const p = new URLSearchParams(window.location.search);
    cid ? p.set('company_id', cid) : p.delete('company_id');
    did ? p.set('driver_id',  did) : p.delete('driver_id');
    history.replaceState(null, '', window.location.pathname + '?' + p.toString());
}
function hidePanels() {
    $('#companyPanel,#driverPanel').hide();
    $('#viewModeBadge').hide();
}
function emptyHtml(msg) {
    return `<div class="elc-empty">
        <i class="ti ti-inbox-off" style="font-size:2rem;opacity:.4;display:block;margin-bottom:6px;"></i>${msg}
    </div>`;
}

// ── Drivers dropdown ─────────────────────────────────────────────────
function loadDrivers(companyId, preselectId, cb) {
    const $s = $('#driverSelect');
    $s.html('<option value="">Loading...</option>').prop('disabled', true);
    $('#loadBtn').prop('disabled', true);
    $.ajax({
        url: '{{ route("admin.earnings.drivers") }}',
        data: { company_id: companyId },
        success(drivers) {
            let opts = '<option value="">— All Drivers —</option>';
            drivers.forEach(d => {
                const sel = (preselectId && d.id == preselectId) ? 'selected' : '';
                opts += `<option value="${d.id}" ${sel}>${d.name}</option>`;
            });
            $s.html(opts).prop('disabled', false);
            $('#loadBtn').prop('disabled', false);
            if (typeof cb === 'function') cb();
        },
        error() { $s.html('<option value="">Error loading drivers</option>'); }
    });
}

// ── Load company earnings ─────────────────────────────────────────────
function loadCompanyEarnings(companyId) {
    hidePanels();
    $('#loadingSpinner').show();
    $.ajax({
        url: '{{ route("admin.earnings.company") }}',
        data: { company_id: companyId },
        success(data) {
            $('#loadingSpinner').hide();
            currencySymbol = data.currencySymbol || '₹';
            renderCompanyPanel(data);
        },
        error(xhr) {
            $('#loadingSpinner').hide();
            alert('Failed to load company earnings. Status: ' + xhr.status);
        }
    });
}

// ── Load driver earnings ──────────────────────────────────────────────
function loadDriverEarnings(driverId) {
    hidePanels();
    $('#loadingSpinner').show();
    $.ajax({
        url: '{{ route("admin.earnings.detail") }}',
        data: { driver_id: driverId, company_id: $('#companySelect').val() },
        success(data) {
            $('#loadingSpinner').hide();
            currencySymbol = data.currencySymbol || '₹';
            renderDriverPanel(data);
        },
        error(xhr) {
            $('#loadingSpinner').hide();
            alert('Failed to load driver earnings. Status: ' + xhr.status);
        }
    });
}

// ── Events ────────────────────────────────────────────────────────────
$('#companySelect').on('change', function () {
    const cid = $(this).val();
    hidePanels();
    if (!cid) {
        $('#driverSelect').html('<option value="">— All Drivers —</option>').prop('disabled', true);
        $('#loadBtn').prop('disabled', true);
        pushParams('', '');
        return;
    }
    pushParams(cid, '');
    loadDrivers(cid, null);
});

$('#driverSelect').on('change', function () {
    pushParams($('#companySelect').val(), $(this).val() || '');
    if (!$(this).val()) hidePanels();
});

$('#loadBtn').on('click', function () {
    const cid = $('#companySelect').val();
    const did = $('#driverSelect').val();
    if (!cid) return;
    pushParams(cid, did || '');
    did ? loadDriverEarnings(did) : loadCompanyEarnings(cid);
});

$(document).ready(function () {
    setTimeout(() => $('.toast-container-custom .alert').fadeOut('slow'), 4000);
    const sc = getParam('company_id'), sd = getParam('driver_id');
    if (!sc) return;
    $('#companySelect').val(sc);
    loadDrivers(sc, sd, function () {
        if (sd && $('#driverSelect').val() == sd) loadDriverEarnings(sd);
        else loadCompanyEarnings(sc);
    });
});

// ══════════════════════════════════════════════════════════════════════
//  Driver grid pagination
// ══════════════════════════════════════════════════════════════════════
function renderDriverPage(page) {
    currentPage = page;
    const total      = allDrivers.length;
    const totalPages = Math.ceil(total / DRIVERS_PER_PAGE);
    const start      = (page - 1) * DRIVERS_PER_PAGE;
    const end        = Math.min(start + DRIVERS_PER_PAGE, total);
    const pageDrivers = allDrivers.slice(start, end);

    const fallback   = '{{ asset("public/images/avatar/avatar.png") }}';
    const avatarBase = '{{ asset("public/uploads/users") }}/';
    const $grid = $('#companyDriversGrid').empty();

    pageDrivers.forEach(function (d) {
        const avatar = d.profile_image ? (avatarBase + d.profile_image) : fallback;
        const statusBadge = d.status === 'ACTIVE'
            ? '<span class="badge-dstatus" style="background:#dcfce7;color:#166534;border:1px solid #bbf7d0;">Active</span>'
            : '<span class="badge-dstatus" style="background:#fee2e2;color:#991b1b;border:1px solid #fecaca;">Inactive</span>';

        $grid.append(`
        <div class="col-12 col-md-6">
            <div class="driver-earn-card">
                <div class="d-flex align-items-center gap-3 mb-1">
                    <img src="${avatar}" class="dec-avatar"
                         onerror="this.onerror=null;this.src='${fallback}'" alt="">
                    <div class="flex-grow-1" style="min-width:0;">
                        <div class="dec-name text-truncate">${d.name}</div>
                        <div class="dec-email text-truncate">${d.email ?? ''}</div>
                    </div>
                    ${statusBadge}
                </div>
                <hr class="dec-divider">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="dec-metric-label">Monthly Salary</div>
                        <div class="dec-metric-val" style="color:#15803d;">${money(d.currentSalary)}</div>
                    </div>
                    <div class="col-6">
                        <div class="dec-metric-label">Total Earned</div>
                        <div class="dec-metric-val" style="color:#7c3aed;">${money(d.totalEarned)}</div>
                    </div>
                   
                    <div class="col-6">
                        <div class="dec-metric-label">Petrol Exp.</div>
                        <div class="dec-metric-val" style="color:#c2410c;">${money(d.totalPetrol)}</div>
                    </div>
                    <div class="col-6">
                        <div class="dec-metric-label">Commission</div>
                        <div class="dec-metric-val" style="color:#a21caf;">${money(d.totalCommission)}</div>
                    </div>
                    <div class="col-6">
                        <div class="dec-metric-label">Bonus</div>
                        <div class="dec-metric-val" style="color:#15803d;">${money(d.totalBonus)}</div>
                    </div>
                </div>
                <div class="mt-2 pt-2" style="border-top:1px dashed #e2e8f0;">
                    <div style="font-size:.7rem;color:#94a3b8;">
                        <i class="ti ti-file-invoice me-1"></i>${d.payoutCount} payout(s)
                    </div>
                </div>
            </div>
        </div>`);
    });

    // Page info
    $('#cmpPageInfo').text(`Showing ${start + 1}–${end} of ${total} drivers`);

    // Pagination buttons
    const $pag = $('#cmpPagination').empty();
    if (totalPages <= 1) { $pag.hide(); return; }
    $pag.show();

    // Prev
    const $prev = $(`<button class="ep-btn"><i class="ti ti-chevron-left"></i></button>`);
    if (page === 1) $prev.prop('disabled', true);
    $prev.on('click', () => renderDriverPage(page - 1));
    $pag.append($prev);

    // Page numbers (show max 5 around current)
    let pStart = Math.max(1, page - 2);
    let pEnd   = Math.min(totalPages, pStart + 4);
    if (pEnd - pStart < 4) pStart = Math.max(1, pEnd - 4);

    if (pStart > 1) {
        $pag.append(`<button class="ep-btn" onclick="renderDriverPage(1)">1</button>`);
        if (pStart > 2) $pag.append(`<span class="ep-info">…</span>`);
    }
    for (let i = pStart; i <= pEnd; i++) {
        const $btn = $(`<button class="ep-btn${i === page ? ' active' : ''}">${i}</button>`);
        const pg = i;
        $btn.on('click', () => renderDriverPage(pg));
        $pag.append($btn);
    }
    if (pEnd < totalPages) {
        if (pEnd < totalPages - 1) $pag.append(`<span class="ep-info">…</span>`);
        $pag.append(`<button class="ep-btn" onclick="renderDriverPage(${totalPages})">${totalPages}</button>`);
    }

    // Next
    const $next = $(`<button class="ep-btn"><i class="ti ti-chevron-right"></i></button>`);
    if (page === totalPages) $next.prop('disabled', true);
    $next.on('click', () => renderDriverPage(page + 1));
    $pag.append($next);
}

// ══════════════════════════════════════════════════════════════════════
//  RENDER — Company Panel
// ══════════════════════════════════════════════════════════════════════
function renderCompanyPanel(data) {
    const s = data.summary;
    $('#viewModeBadge').removeClass('vm-driver').addClass('vm-company')
        .html('<i class="ti ti-building me-1"></i> Company View').show();

    $('#cmpDriverCount').text(s.driverCount);
    $('#cmpTotalEarned').text(money(s.totalSalary));
    $('#cmpTotalPaid').text(money(s.totalPaid));
    $('#cmpTotalPetrol').text(money(s.totalPetrol));
    $('#cmpTotalCommission').text(money(s.totalCommission));
    $('#cmpTotalBonus').text(money(s.totalBonus));

    allDrivers  = data.drivers || [];
    currentPage = 1;

    if (allDrivers.length === 0) {
        $('#companyDriversGrid').html(`<div class="col-12 text-center py-5 text-muted">
            <i class="ti ti-inbox" style="font-size:2.5rem;opacity:.35;display:block;margin-bottom:8px;"></i>
            No drivers found for this company.</div>`);
        $('#cmpPagination').hide();
        $('#cmpPageInfo').text('');
    } else {
        renderDriverPage(1);
    }

    $('#companyPanel').show();
}

// ══════════════════════════════════════════════════════════════════════
//  RENDER — Single Driver Panel
// ══════════════════════════════════════════════════════════════════════
function renderDriverPanel(data) {
    const d          = data.driver;
    const fallback   = '{{ asset("public/images/avatar/avatar.png") }}';
    const avatarBase = '{{ asset("public/uploads/users") }}/';
    const avatarSrc  = d.profile_image ? (avatarBase + d.profile_image) : fallback;

    $('#viewModeBadge').removeClass('vm-company').addClass('vm-driver')
        .html('<i class="ti ti-user me-1"></i> Driver View').show();

    $('#infoAvatar').off('error').on('error', function () {
        $(this).off('error').attr('src', fallback);
    }).attr('src', avatarSrc);

    $('#infoName').text(d.name);
    $('#infoEmail').text(d.email ?? '—');
    $('#infoMobile').text(d.mobile ?? '—');
    $('#infoCompany').text(d.company_name ?? '—');
    $('#infoStatusBadge').html(d.status === 'ACTIVE'
        ? '<span class="badge-active">Active</span>'
        : '<span class="badge-inactive">Inactive</span>');

    // Summary cards
    $('#cardSalary').text(money(data.currentSalary));
    $('#cardSalaryEff').text(data.salaryEffectiveFrom ? 'Since ' + data.salaryEffectiveFrom : '');
    $('#cardEarned').text(money(data.totalEarned));
    $('#cardPayoutCount').text(data.payoutCount + ' payout(s)');
    $('#cardPaid').text(money(data.totalPaid));
    $('#cardPaidCount').text(data.paidCount + ' payment(s)');
    $('#cardPetrol').text(money(data.totalPetrol));
    $('#cardCommission').text(money(data.totalCommission));
    $('#cardBonus').text(money(data.totalBonus));

    // ── Payouts as cards ──────────────────────────────────────────
    const $pl = $('#payoutsCardList').empty();
    if (!data.payouts || data.payouts.length === 0) {
        $pl.html(emptyHtml('No payouts processed yet.'));
    } else {
        data.payouts.forEach(function (p) {
            const period = monthLabel(p.month, p.year);
            const isPaid = p.status === 'PAID';
            const badge  = isPaid
                ? '<span class="badge-paid">Paid</span>'
                : '<span class="badge-pending">Pending</span>';
            const slipBtn = p.doc_path
                ? `<a href="/fleet-management-system/public/${p.doc_path}" target="_blank"
   style="font-size:.72rem;color:#2563eb;text-decoration:none;white-space:nowrap;">
    <i class="ti ti-file-text me-1"></i>Slip
</a>` : '';
            $pl.append(`
            <div class="payout-card mx-3 my-2">
                <div class="pc-icon" style="background:${isPaid ? '#dcfce7' : '#fef3c7'};">
                    <i class="ti ti-file-invoice" style="color:${isPaid ? '#15803d' : '#b45309'};"></i>
                </div>
                <div class="flex-grow-1" style="min-width:0;">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="pc-period">${period}</span>
                        ${badge}
                    </div>
                    <div class="d-flex gap-3 mt-1 flex-wrap">
                        <div>
                            <div class="pc-label">Basic</div>
                            <div class="pc-val" style="color:#64748b;">${money(p.basic_salary)}</div>
                        </div>
                        <div>
                            <div class="pc-label">Net</div>
                            <div class="pc-val" style="color:#1e293b;">${money(p.net_salary)}</div>
                        </div>
                        ${p.paid_at ? `<div>
                            <div class="pc-label">Paid On</div>
                            <div class="pc-val" style="color:#64748b;font-weight:500;font-size:.78rem;">${p.paid_at}</div>
                        </div>` : ''}
                    </div>
                </div>
                ${slipBtn ? `<div style="flex-shrink:0;">${slipBtn}</div>` : ''}
            </div>`);
        });
    }

    // ── Petrol as cards ───────────────────────────────────────────
    const $pet = $('#petrolCardList').empty();
    if (!data.petrolExpenses || data.petrolExpenses.length === 0) {
        $pet.html(emptyHtml('No petrol expenses found.'));
    } else {
        data.petrolExpenses.forEach(function (p) {
            $pet.append(`
            <div class="expense-card mx-3 my-2">
                <div class="ec-icon" style="background:#ffedd5;">
                    <i class="ti ti-gas-station" style="color:#c2410c;"></i>
                </div>
                <div class="flex-grow-1" style="min-width:0;">
                    <div class="ec-amt" style="color:#c2410c;">${money(p.amount)}</div>
                    <div class="ec-date">
                        <i class="ti ti-calendar me-1"></i>${p.from_date_fmt}
                        ${p.to_date_fmt !== '—' ? ' → ' + p.to_date_fmt : ''}
                    </div>
                    ${p.remarks ? `<div class="ec-rmk"><i class="ti ti-notes me-1"></i>${p.remarks}</div>` : ''}
                </div>
            </div>`);
        });
    }

    // ── Commission as cards ───────────────────────────────────────
    const $com = $('#commissionCardList').empty();
    if (!data.commissions || data.commissions.length === 0) {
        $com.html(emptyHtml('No commissions found.'));
    } else {
        data.commissions.forEach(function (c) {
            $com.append(`
            <div class="expense-card comm mx-3 my-2">
                <div class="ec-icon" style="background:#fae8ff;">
                    <i class="ti ti-chart-arrows-vertical" style="color:#a21caf;"></i>
                </div>
                <div class="flex-grow-1" style="min-width:0;">
                    <div class="ec-amt" style="color:#a21caf;">${money(c.amount)}</div>
                    <div class="ec-date">
                        <i class="ti ti-calendar me-1"></i>${c.commission_date_fmt}
                    </div>
                    ${c.remarks ? `<div class="ec-rmk"><i class="ti ti-notes me-1"></i>${c.remarks}</div>` : ''}
                </div>
            </div>`);
        });
    }

    // ── Salary History ────────────────────────────────────────────
    const $sh = $('#salaryHistoryBody').empty();
    if (!data.salaryHistory || data.salaryHistory.length === 0) {
        $sh.html(emptyHtml('No salary records.'));
    } else {
        data.salaryHistory.forEach(function (s) {
            const badge = s.status === 'ACTIVE'
                ? '<span class="badge-active">Active</span>'
                : '<span class="badge-inactive">Inactive</span>';
            $sh.append(`
            <div class="elc-item">
                <div>
                    <div style="font-size:.88rem;font-weight:700;color:#1e293b;">
                        ${money(s.monthly_salary)}
                        <span style="font-size:.72rem;color:#94a3b8;font-weight:400;">/ month</span>
                    </div>
                    <div style="font-size:.72rem;color:#94a3b8;margin-top:2px;">
                        Since ${s.effective_from_formatted ?? s.effective_from}
                    </div>
                </div>
                ${badge}
            </div>`);
        });
    }

    $('#driverPanel').show();
}
</script>
@endpush