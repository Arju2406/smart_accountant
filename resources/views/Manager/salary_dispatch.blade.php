@extends('layouts.admin_master')

@section('title', 'Send Salary')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }

.type-badge    { font-size:11px; font-weight:600; padding:3px 9px; border-radius:10px; white-space:nowrap; }
.type-driver   { background:#dbeafe; color:#1d4ed8; }
.salary-set    { background:#dcfce7; color:#166534; font-size:13px; font-weight:700; }
.salary-notset { color:#94a3b8; font-size:12px; font-style:italic; }

/* ── Sidebar ── */
.salary-sidebar {
    position: fixed; top: 0; right: -520px;
    width: 500px; height: 100vh;
    background: #fff; box-shadow: -4px 0 32px rgba(0,0,0,.13);
    z-index: 1055; transition: right .32s cubic-bezier(.4,0,.2,1);
    display: flex; flex-direction: column; overflow: hidden;
}
.salary-sidebar.open { right: 0; }
.sidebar-backdrop {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,.35); z-index: 1054;
}
.sidebar-backdrop.open { display: block; }
.sidebar-header { padding:18px 20px; border-bottom:1px solid #e9ecef; background:#f8fafc; flex-shrink:0; }
.sidebar-body   { flex:1; overflow-y:auto; padding:20px; }
.sidebar-footer { padding:14px 20px; border-top:1px solid #e9ecef; background:#f8fafc; flex-shrink:0; }

.info-row { display:flex; justify-content:space-between; padding:5px 0; border-bottom:1px dashed #e9ecef; font-size:12px; }
.info-row:last-child { border-bottom:none; }
.info-row .lbl { color:#94a3b8; }
.info-row .val { font-weight:600; color:#0f172a; }

/* Attendance summary boxes */
.att-summary { display:grid; grid-template-columns:repeat(4,1fr); gap:8px; margin-bottom:12px; }
.att-box { border-radius:10px; padding:10px 8px; text-align:center; }
.att-box .ab-val { font-size:20px; font-weight:700; }
.att-box .ab-lbl { font-size:10px; color:#64748b; margin-top:2px; text-transform:uppercase; letter-spacing:.4px; }
.att-box-days    { background:#eff6ff; }
.att-box-present { background:#f0fdf4; }
.att-box-absent  { background:#fef2f2; }
.att-box-leave   { background:#fffbeb; }

/* Salary breakdown rows */
.bk-row { display:flex; justify-content:space-between; align-items:center; padding:7px 12px; border-radius:8px; font-size:13px; margin-bottom:3px; }
.bk-base      { background:#eff6ff; }
.bk-deduction { background:#fef2f2; }
.bk-total     { background:#fff7ed; font-weight:700; }
.bk-net       { background:#dcfce7; font-weight:700; font-size:14px; border:2px solid #86efac; }

.salary-final-input {
    font-size:22px; font-weight:700; text-align:center; color:#16a34a;
    border:2px solid #86efac; border-radius:10px; background:#f0fdf4;
    padding:10px 16px; width:100%;
}
.salary-final-input:focus { outline:none; border-color:#22c55e; box-shadow:0 0 0 3px rgba(34,197,94,.15); }

.sidebar-spinner {
    position:absolute; inset:0; background:rgba(255,255,255,.85);
    display:none; align-items:center; justify-content:center; z-index:10;
}
.sidebar-spinner.active { display:flex; }

.section-label {
    font-size:10px; font-weight:700; text-transform:uppercase;
    letter-spacing:.5px; color:#94a3b8;
    border-bottom:1px solid #e9ecef; padding-bottom:4px;
    margin-bottom:10px; margin-top:16px;
}
.section-label:first-child { margin-top:0; }

.att-table { width:100%; border-collapse:collapse; font-size:11px; }
.att-table th { background:#f1f5f9; padding:4px 8px; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:.3px; }
.att-table td { padding:4px 8px; border-bottom:1px solid #f1f5f9; }

.av { width:36px; height:36px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:700; color:#fff; flex-shrink:0; }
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

<div id="ajaxToastWrap" style="position:fixed;top:20px;right:20px;z-index:9999;min-width:300px;"></div>

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">Basic Salary</h1>
            <p class="mb-0 text-muted">Dispatch monthly salary slips to drivers</p>
        </div>
    </div>

    {{-- Month/Year Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('manager.salary_dispatch') }}" class="row g-2 align-items-end">
                <div class="col-auto">
                    <label class="form-label fw-semibold" style="font-size:12px;">Month</label>
                    <select name="month" class="form-select form-select-sm" style="min-width:120px;">
                        @php
                            $currentYear  = now()->year;
                            $currentMonth = now()->month;
                        @endphp
                        @foreach(range(1,12) as $m)
                            {{-- Hide future months for the selected year --}}
                            @if($selYear < $currentYear || ($selYear == $currentYear && $m <= $currentMonth))
                                <option value="{{ $m }}" {{ $selMonth == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create(null,$m)->format('F') }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <label class="form-label fw-semibold" style="font-size:12px;">Year</label>
                    <select name="year" class="form-select form-select-sm" style="min-width:100px;" id="yearSelect" onchange="this.form.submit()">
                        @foreach([now()->year - 1, now()->year] as $y)
                            <option value="{{ $y }}" {{ $selYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="ti ti-filter me-1"></i>Filter
                    </button>
                </div>
                <div class="col-auto ms-auto d-flex align-items-center">
                    <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size:12px;padding:6px 12px;">
                        <i class="ti ti-clock me-1"></i>
                        Count up to: <strong>{{ \Carbon\Carbon::parse($countUpTo)->format('d M Y') }}</strong>
                    </span>
                </div>
            </form>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                        <i class="ti ti-users fs-5 text-primary"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.4px;">Pending Dispatch</div>
                        <div class="fs-4 fw-bold">{{ $drivers->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                        <i class="ti ti-calendar fs-5 text-warning"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.4px;">Pay Period</div>
                        <div class="fw-bold" style="font-size:15px;">
                            {{ \Carbon\Carbon::create($selYear, $selMonth)->format('F Y') }}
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
                <table class="table table-hover align-middle" id="dispatchTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Driver</th>
                            <th>Monthly Salary</th>
                            <th>Present</th>
                            <th>Absent</th>
                            <th>Leaves</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drivers as $idx => $d)
                        <tr id="row_{{ $d->id }}">
                            <td class="text-muted" style="font-size:13px;">{{ $idx + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($d->profile_image)
                                        <img src="{{ asset('public/uploads/users/'.$d->profile_image) }}"
                                             class="rounded-circle" width="36" height="36"
                                             style="object-fit:cover;flex-shrink:0;">
                                    @else
                                        <div class="av" style="background:#3b82f6;">
                                            {{ strtoupper(substr($d->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px;">{{ $d->name }}</div>
                                        <div class="text-muted" style="font-size:11px;">{{ $d->mobile }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="salary-set">{{ $currencySymbol }} {{ number_format($d->monthly_salary, 2) }}</span>
                                <span class="text-muted" style="font-size:11px;">/month</span>
                            </td>
                            <td>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    {{ $d->present_days }} days
                                </span>
                            </td>
                            <td>
                                @if($d->absent_days > 0)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                        {{ $d->absent_days }} days
                                    </span>
                                @else
                                    <span class="text-muted" style="font-size:12px;">0</span>
                                @endif
                            </td>
                            <td>
                                @if($d->leave_days > 0)
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                        {{ $d->leave_days }} days
                                    </span>
                                @else
                                    <span class="text-muted" style="font-size:12px;">0</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary"
                                        onclick="openSidebar({{ $d->id }}, {{ $selMonth }}, {{ $selYear }})">
                                    <i class="ti ti-send me-1"></i>Send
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

{{-- ── Sidebar Backdrop ── --}}
<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeSidebar()"></div>

{{-- ── Sidebar ── --}}
<div class="salary-sidebar" id="salarySidebar">

    <div class="sidebar-spinner" id="sidebarSpinner">
        <div class="text-center">
            <div class="spinner-border text-primary" style="width:32px;height:32px;"></div>
            <div class="mt-2 text-muted" style="font-size:12px;">Loading...</div>
        </div>
    </div>

    <div class="sidebar-header">
        <div class="d-flex align-items-center gap-2">
            <div class="av" id="sbAvatar" style="background:#3b82f6;width:40px;height:40px;font-size:14px;">—</div>
            <div>
                <div class="fw-bold" style="font-size:14px;" id="sbName">Loading...</div>
                <div style="font-size:11px;color:#6b7280;" id="sbSub">Driver</div>
            </div>
            <button onclick="closeSidebar()" class="btn btn-sm btn-outline-secondary ms-auto">
                <i class="ti ti-x"></i>
            </button>
        </div>
    </div>

    <div class="sidebar-body" id="sbBody"></div>

    <div class="sidebar-footer">
          <div class="mt-2">
            <input type="text" id="sbNote" class="form-control form-control-sm"
                   placeholder="Note (optional) — e.g. advance adjusted, bonus included">
        </div>
        <div class="row g-2 align-items-center">
            <div class="col">
                <label style="font-size:11px;font-weight:600;color:#64748b;">FINAL SALARY</label>
                <input type="number" id="sbFinalSalary" class="salary-final-input"
                       placeholder="0.00" min="0" step="0.01">
            </div>
            <div class="col-auto" style="padding-top:18px;">
                <button class="btn btn-success px-4 fw-semibold" id="sbSendBtn" onclick="sendSalary()">
                    <i class="ti ti-send me-1"></i>Send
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
    var table = $('#dispatchTable').DataTable({
        pageLength: 25,
        lengthMenu: [[10,25,50,-1],[10,25,50,'All']],
        language: { search: '', searchPlaceholder: 'Search driver...' },
        dom: '<"row mb-3"<"col-sm-6"l><"col-sm-6"f>>rt<"row mt-2"<"col-sm-5"i><"col-sm-7"p>>',
        columnDefs: [{ orderable: false, targets: [0,1,6] }],
        order: [[1,'asc']],
        rowCallback: function(row, data, index) {
            var info = table.page.info();
            $('td:eq(0)', row).html(info.start + index + 1);
        }
    });
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);
});

let _uid = null, _month = null, _year = null;

function openSidebar(userId, month, year) {
    _uid = userId; _month = month; _year = year;

    document.getElementById('sbAvatar').textContent = '—';
    document.getElementById('sbName').textContent   = 'Loading...';
    document.getElementById('sbSub').textContent    = 'Driver';
    document.getElementById('sbBody').innerHTML     = '';
    document.getElementById('sbFinalSalary').value  = '';
    document.getElementById('sbNote').value =
    '🎉 Salary credited successfully!';
    document.getElementById('sidebarSpinner').classList.add('active');
    document.getElementById('salarySidebar').classList.add('open');
    document.getElementById('sidebarBackdrop').classList.add('open');
    document.body.style.overflow = 'hidden';

    const base = `{{ route('manager.salary_dispatch_driver', ['id' => 'DRIVER_ID_PLACEHOLDER']) }}`;
    const url  = base.replace('DRIVER_ID_PLACEHOLDER', userId) + `?month=${month}&year=${year}`;

    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json())
        .then(data => {
            document.getElementById('sidebarSpinner').classList.remove('active');
            renderSidebar(data);
        })
        .catch(() => {
            document.getElementById('sidebarSpinner').classList.remove('active');
            document.getElementById('sbBody').innerHTML =
                '<div class="alert alert-danger">Failed to load. Please try again.</div>';
        });
}

function closeSidebar() {
    document.getElementById('salarySidebar').classList.remove('open');
    document.getElementById('sidebarBackdrop').classList.remove('open');
    document.body.style.overflow = '';
}

function renderSidebar(d) {
    const drv = d.driver,
      sal = d.salary,
      att = d.attendance,
      lv  = d.leaves,
      ded = d.deductions,
      com = d.commission || { total: 0 };

    document.getElementById('sbAvatar').textContent = drv.name.charAt(0).toUpperCase();
    document.getElementById('sbName').textContent   = drv.name;
    document.getElementById('sbSub').textContent    = 'Driver · ' + drv.mobile;
   document.getElementById('sbFinalSalary').value  = Number(d.final_total || 0).toFixed(2);

    const monthName  = new Date(d.year, d.month - 1).toLocaleString('default', { month:'long', year:'numeric' });
    const isProrated = sal.effective_days < sal.days_in_month;
    const currencySymbol = "{{ $currencySymbol }}";

const fmt = n => currencySymbol + ' ' + Number(n).toLocaleString('en-IN', {
    minimumFractionDigits: 2
});

    let attRows = att.records.length
        ? att.records.map(r => `<tr>
            <td>${r.date}</td>
            <td><span class="badge bg-success-subtle text-success" style="font-size:10px;">Present</span></td>
            <td>${r.clock_in}</td><td>${r.clock_out}</td>
          </tr>`).join('')
        : `<tr><td colspan="4" class="text-center text-muted py-2" style="font-size:11px;">No records</td></tr>`;

    let lvRows = lv.records.length
        ? lv.records.map(l => `<tr>
            <td>${l.type_name}</td>
            <td>${l.from} → ${l.to}</td>
            <td class="text-center fw-bold">${l.days}</td>
          </tr>`).join('')
        : `<tr><td colspan="3" class="text-center text-muted py-2" style="font-size:11px;">No leaves</td></tr>`;

    document.getElementById('sbBody').innerHTML = `
    <div class="section-label">Employee Info</div>
    <div style="background:#f8fafc;border-radius:8px;padding:12px;margin-bottom:4px;">
        <div class="info-row"><span class="lbl">Name</span><span class="val">${drv.name}</span></div>
        <div class="info-row"><span class="lbl">Mobile</span><span class="val">${drv.mobile}</span></div>
        <div class="info-row"><span class="lbl">Email</span><span class="val">${drv.email||'—'}</span></div>
        <div class="info-row"><span class="lbl">Joined</span><span class="val">${drv.joined_at}</span></div>
        <div class="info-row"><span class="lbl">Bank</span><span class="val" style="font-size:11px;">${drv.bank_name||'—'} · ${drv.account_number||'—'}</span></div>
    </div>

    <div class="section-label">Pay Period · ${monthName}</div>
    <div style="background:#f8fafc;border-radius:8px;padding:12px;margin-bottom:4px;">
        <div class="info-row"><span class="lbl">Monthly Salary</span><span class="val">${fmt(sal.monthly)}</span></div>
        <div class="info-row"><span class="lbl">Per Day Rate</span><span class="val">${fmt(sal.per_day)}</span></div>
        <div class="info-row"><span class="lbl">Pay From</span><span class="val">${sal.effective_from}</span></div>
        <div class="info-row"><span class="lbl">Count Up To</span><span class="val">${sal.count_up_to}</span></div>
        <div class="info-row">
            <span class="lbl">Effective Days</span>
            <span class="val" style="${isProrated?'color:#1d4ed8;':''}">
                ${sal.effective_days} / ${sal.days_in_month} days${isProrated?' (Prorated)':''}
            </span>
        </div>
    </div>

    <div class="section-label">Attendance Summary</div>
    <div class="att-summary">
        <div class="att-box att-box-days">
            <div class="ab-val">${sal.effective_days}</div>
            <div class="ab-lbl">Working Days</div>
        </div>
        <div class="att-box att-box-present">
            <div class="ab-val" style="color:#16a34a;">${att.present_days}</div>
            <div class="ab-lbl">Present</div>
        </div>
        <div class="att-box att-box-absent">
            <div class="ab-val" style="color:#dc2626;">${ded.absent_days}</div>
            <div class="ab-lbl">Absent</div>
        </div>
        <div class="att-box att-box-leave">
            <div class="ab-val" style="color:#d97706;">${lv.total_days}</div>
            <div class="ab-lbl">On Leave</div>
        </div>
    </div>

    <div style="max-height:130px;overflow-y:auto;border:1px solid #e9ecef;border-radius:8px;margin-bottom:12px;">
        <table class="att-table">
            <thead><tr><th>Date</th><th>Status</th><th>In</th><th>Out</th></tr></thead>
            <tbody>${attRows}</tbody>
        </table>
    </div>

    <div class="section-label">Leaves (${lv.total_days} days)</div>
    <div style="max-height:100px;overflow-y:auto;border:1px solid #e9ecef;border-radius:8px;margin-bottom:12px;">
        <table class="att-table">
            <thead><tr><th>Type</th><th>Period</th><th style="text-align:center;">Days</th></tr></thead>
            <tbody>${lvRows}</tbody>
        </table>
    </div>

    <div class="section-label">Salary Breakdown</div>
    <div class="bk-row bk-base">
        <span>${isProrated ? 'Prorated Salary (' + sal.effective_days + '/' + sal.days_in_month + ' days)' : 'Full Month Salary'}</span>
        <span style="color:#1e40af;font-weight:600;">${fmt(isProrated ? sal.prorated : sal.monthly)}</span>
    </div>
    ${ded.leave > 0 ? `
    <div class="bk-row bk-deduction">
        <span>Leave Deduction (${lv.total_days} day(s))</span>
        <span style="color:#d97706;">-${fmt(ded.leave)}</span>
    </div>` : ''}
    ${ded.absent_days > 0 ? `
    <div class="bk-row bk-deduction">
        <span>Absent Deduction (${ded.absent_days} day(s))</span>
        <span style="color:#ef4444;">-${fmt(ded.absent)}</span>
    </div>` : ''}
        <div class="bk-row bk-total">
        <span>Total Deduction</span>
        <span style="color:#dc2626;">-${fmt(ded.total)}</span>
    </div>
    <div style="font-size:11px;color:#94a3b8;text-align:center;margin-top:6px;">
        Edit the final amount below if needed &nbsp;·&nbsp;
        <a href="#" onclick="document.getElementById('sbFinalSalary').value='${d.suggested_net.toFixed(2)}';return false;" style="font-size:11px;">Reset to suggested</a>
    </div>`;
}

function sendSalary() {
    const finalSalary = parseFloat(document.getElementById('sbFinalSalary').value || 0);
    const note        = document.getElementById('sbNote').value || '';
    if (!_uid) return;
    if (isNaN(finalSalary) || finalSalary < 0) { ajaxToast('danger','Please enter a valid salary amount.'); return; }
    if (!confirm(`Send salary ${finalSalary.toLocaleString('en-IN',{minimumFractionDigits:2})} for this driver?`)) return;

    const btn = document.getElementById('sbSendBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Sending...';
    document.getElementById('sidebarSpinner').classList.add('active');

    fetch('{{ route("manager.salary_dispatch_send") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({ user_id:_uid, month:_month, year:_year, final_salary:finalSalary, note:note })
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('sidebarSpinner').classList.remove('active');
        btn.disabled = false;
        btn.innerHTML = '<i class="ti ti-send me-1"></i>Send Slip';

        if (data.success) {
        ajaxToast('success', data.message);

        // small delay so user sees success message
        setTimeout(() => {
            location.reload();
        }, 1000);
    }else {
            ajaxToast('danger', data.message || 'Failed to send salary.');
        }
    })
    .catch(() => {
        document.getElementById('sidebarSpinner').classList.remove('active');
        btn.disabled = false;
        btn.innerHTML = '<i class="ti ti-send me-1"></i>Send Slip';
        ajaxToast('danger', 'Network error. Please try again.');
    });
}

function ajaxToast(type, msg) {
    const colors = { success:'#22c55e', danger:'#ef4444' };
    const icons  = { success:'ti-circle-check', danger:'ti-alert-circle' };
    const el = document.createElement('div');
    el.style.cssText = `background:#fff;border-left:4px solid ${colors[type]};border-radius:10px;padding:12px 16px;box-shadow:0 4px 20px rgba(0,0,0,.12);display:flex;align-items:center;gap:10px;margin-bottom:8px;font-size:13px;`;
    el.innerHTML = `<i class="ti ${icons[type]} fs-5" style="color:${colors[type]};"></i>
        <div style="flex:1;">${msg}</div>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;font-size:18px;color:#94a3b8;cursor:pointer;line-height:1;">×</button>`;
    document.getElementById('ajaxToastWrap').appendChild(el);
    setTimeout(() => el.remove(), 5000);
}
</script>
@endpush