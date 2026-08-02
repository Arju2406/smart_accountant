@extends('layouts.admin_master')

@section('title', 'Company Reports')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.report-header {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    border-radius: 14px;
    padding: 22px 26px;
    color: #fff;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
}
.report-header::before {
    content: '';
    position: absolute; top: -40px; right: -40px;
    width: 160px; height: 160px; border-radius: 50%;
    background: rgba(255,255,255,.07);
}
.filter-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 20px;
    margin-bottom: 24px;
}
.stat-box {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 18px;
    height: 100%;
    transition: box-shadow .2s, transform .2s;
}
.stat-box:hover {
    box-shadow: 0 4px 20px rgba(0,0,0,.08);
    transform: translateY(-2px);
}
.stat-box .label {
    font-size: 11px; font-weight: 700; color: #64748b;
    text-transform: uppercase; letter-spacing: .4px;
    margin-bottom: 8px;
}
.stat-box .value {
    font-size: 26px; font-weight: 800;
    line-height: 1; color: #0f172a;
}
.stat-box .sub {
    font-size: 11px; color: #94a3b8; margin-top: 4px;
}
.section-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 20px;
    margin-bottom: 20px;
}
.section-title {
    font-size: 12px; font-weight: 700; color: #64748b;
    text-transform: uppercase; letter-spacing: .5px;
    margin-bottom: 14px; padding-bottom: 10px;
    border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: center; justify-content: space-between;
}
.badge-pill {
    font-size: 11px; font-weight: 600;
    padding: 2px 9px; border-radius: 20px;
    display: inline-block;
}
.badge-open       { background:#fee2e2; color:#dc2626; }
.badge-progress   { background:#fefce8; color:#d97706; }
.badge-closed     { background:#dcfce7; color:#16a34a; }
.badge-pending    { background:#fef9c3; color:#854d0e; }
.badge-active     { background:#dcfce7; color:#166534; }
.badge-inactive   { background:#f1f5f9; color:#475569; }

#loadingOverlay {
    display: none;
    position: absolute; top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(255,255,255,.8);
    z-index: 10;
    align-items: center; justify-content: center;
    border-radius: 14px;
}
.chart-wrap { position: relative; min-height: 200px; }

.empty-state {
    text-align: center; padding: 60px 20px; color: #94a3b8;
}
.empty-state i { font-size: 48px; display: block; margin-bottom: 12px; }
.empty-state p { font-size: 14px; }
</style>
@endpush

@section('content')

<div class="container-fluid pb-5">

    {{-- Header --}}
    <div class="report-header">
        <div style="position:relative;z-index:1;">
            <h1 style="font-size:22px;font-weight:800;margin-bottom:4px;">
                Company Reports
            </h1>
            <p style="font-size:13px;opacity:.8;margin:0;">
                Select a company to view complete summary with charts and filters
            </p>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="filter-card">
        <div class="row g-3 align-items-end">

            {{-- Company Selector --}}
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:13px;">
                    <i class="ti ti-building me-1 text-primary"></i>
                    Select Company <span class="text-danger">*</span>
                </label>
                <select id="companySelect" class="form-select form-select-sm">
                    <option value="">— Choose a company —</option>
                    @foreach($companies as $c)
                    <option value="{{ $c->id }}">
                        {{ $c->name }}
                        ({{ $c->status }})
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Period Selector --}}
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="font-size:13px;">
                    <i class="ti ti-calendar me-1 text-primary"></i>
                    Period
                </label>
                <select id="periodSelect" class="form-select form-select-sm">
                    <option value="this_month">This Month</option>
                    <option value="last_month">Last Month</option>
                    <option value="last_3_months">Last 3 Months</option>
                    <option value="this_year">This Year</option>
                    <option value="custom">Custom Range</option>
                </select>
            </div>

            {{-- Custom Date Range --}}
            <div class="col-md-2" id="fromDateWrap" style="display:none;">
                <label class="form-label fw-semibold" style="font-size:13px;">From</label>
                <input type="date" id="fromDate" class="form-control form-control-sm">
            </div>
            <div class="col-md-2" id="toDateWrap" style="display:none;">
                <label class="form-label fw-semibold" style="font-size:13px;">To</label>
                <input type="date" id="toDate" class="form-control form-control-sm">
            </div>

            {{-- Load Button --}}
            <div class="col-md-1">
                <button id="loadBtn" class="btn btn-primary btn-sm w-100"
                    style="min-width:80px;" disabled>
                    <i class="ti ti-search me-1"></i>Load
                </button>
            </div>

        </div>
    </div>

    {{-- Empty State --}}
    <div id="emptyState" class="section-card">
        <div class="empty-state">
            <i class="ti ti-building-search"></i>
            <p>Select a company and period above to view the report</p>
        </div>
    </div>

    {{-- Report Container (hidden until loaded) --}}
    <div id="reportContainer" style="display:none;">

        {{-- Company Info Bar --}}
        <div id="companyInfoBar"
             style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;
                    padding:14px 20px;margin-bottom:20px;
                    display:flex;align-items:center;justify-content:space-between;
                    flex-wrap:wrap;gap:10px;">
            <div class="d-flex align-items-center gap-3">
                <div id="companyAvatar"
                     style="width:44px;height:44px;border-radius:10px;
                            background:#3b82f6;color:#fff;font-size:18px;
                            font-weight:700;display:flex;align-items:center;
                            justify-content:center;flex-shrink:0;">
                </div>
                <div>
                    <div id="companyName" style="font-size:16px;font-weight:700;color:#0f172a;"></div>
                    <div id="periodLabel" style="font-size:11px;color:#64748b;margin-top:2px;"></div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button onclick="downloadFullPDF()"
                    class="btn btn-sm btn-outline-danger" style="font-size:12px;">
                    <i class="ti ti-file-type-pdf me-1"></i>Download Full Report
                </button>
            </div>
        </div>

        {{-- ── STAT CARDS ─────────────────────────────── --}}
        <div class="row g-3 mb-4" id="statCards">

            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="label"><i class="ti ti-users me-1"></i>Total Drivers</div>
                    <div class="value text-primary" id="statTotalDrivers">—</div>
                    <div class="sub" id="statDriversSub"></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="label"><i class="ti ti-calendar-check me-1"></i>Attendance</div>
                    <div class="value text-warning" id="statAttendance">—</div>
                    <div class="sub">Total records</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="label"><i class="ti ti-currency-rupee me-1"></i>Total Paid</div>
                    <div class="value text-success" id="statTotalPaid">—</div>
                    <div class="sub" id="statPendingPay"></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="label"><i class="ti ti-ticket me-1"></i>Tickets</div>
                    <div class="value" style="color:#7c3aed;" id="statTickets">—</div>
                    <div class="sub" id="statTicketsSub"></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="label"><i class="ti ti-hourglass me-1"></i>Leave Requests</div>
                    <div class="value text-info" id="statLeaves">—</div>
                    <div class="sub" id="statLeavesSub"></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="label"><i class="ti ti-car me-1"></i>Vehicles</div>
                    <div class="value text-primary" id="statVehicles">—</div>
                    <div class="sub" id="statVehiclesSub"></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="label"><i class="ti ti-alert-triangle me-1"></i>Emergencies</div>
                    <div class="value text-danger" id="statEmergencies">—</div>
                    <div class="sub" id="statEmergenciesSub"></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <div class="label"><i class="ti ti-cash me-1"></i>Pending Pay</div>
                    <div class="value text-danger" id="statPendingAmount">—</div>
                    <div class="sub">Pending payouts</div>
                </div>
            </div>

        </div>

        {{-- ── CHARTS ──────────────────────────────────── --}}
        <div class="row g-4 mb-4">

            {{-- Daily Attendance Chart --}}
            <div class="col-xl-8">
                <div class="section-card">
                    <div class="section-title">
                        <span><i class="ti ti-chart-line me-1 text-warning"></i>Daily Attendance</span>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="attendanceChart" height="120"></canvas>
                    </div>
                </div>
            </div>

            {{-- Driver Status Doughnut --}}
            <div class="col-xl-4">
                <div class="section-card h-100">
                    <div class="section-title">
                        <span><i class="ti ti-chart-donut me-1 text-primary"></i>Driver Status</span>
                    </div>
                    <div class="chart-wrap d-flex align-items-center justify-content-center">
                        <canvas id="driverChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            {{-- Salary Bar Chart --}}
            <div class="col-xl-6">
                <div class="section-card">
                    <div class="section-title">
                        <span><i class="ti ti-chart-bar me-1 text-success"></i>Salary Payouts</span>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="salaryChart" height="150"></canvas>
                    </div>
                </div>
            </div>

            {{-- Leave Doughnut --}}
            <div class="col-xl-3">
                <div class="section-card h-100">
                    <div class="section-title">
                        <span><i class="ti ti-chart-donut me-1 text-info"></i>Leave Status</span>
                    </div>
                    <div class="chart-wrap d-flex align-items-center justify-content-center">
                        <canvas id="leaveChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            {{-- Incidents + Tickets Doughnut --}}
            <div class="col-xl-3">
                <div class="section-card h-100">
                    <div class="section-title">
                        <span><i class="ti ti-chart-donut me-1 text-danger"></i>Incidents & Tickets</span>
                    </div>
                    <div class="chart-wrap d-flex align-items-center justify-content-center">
                        <canvas id="incidentChart" height="200"></canvas>
                    </div>
                </div>
            </div>

        </div>

        {{-- ── DRIVERS TABLE ───────────────────────────── --}}
        <div class="section-card">
            <div class="section-title">
                <span><i class="ti ti-users me-1 text-primary"></i>Driver List</span>
                <button onclick="downloadTablePDF('driversTable', 'Driver List')"
                    class="btn btn-sm btn-outline-danger" style="font-size:11px;padding:2px 10px;">
                    <i class="ti ti-file-type-pdf me-1"></i>PDF
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="driversTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Status</th>
                            <th>Approval</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody id="driversTableBody">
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
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

<script>
let attendanceChartInst = null;
let driverChartInst     = null;
let salaryChartInst     = null;
let leaveChartInst      = null;
let incidentChartInst   = null;
let driversTableInst    = null;
let currentData         = null;

// ── Period toggle ─────────────────────────────────────
$('#periodSelect').on('change', function() {
    if ($(this).val() === 'custom') {
        $('#fromDateWrap, #toDateWrap').show();
    } else {
        $('#fromDateWrap, #toDateWrap').hide();
    }
});

$('#companySelect').on('change', function() {
    $('#loadBtn').prop('disabled', !$(this).val());
});

// ── Load Report ───────────────────────────────────────
$('#loadBtn').on('click', loadReport);

function loadReport() {
    const companyId = $('#companySelect').val();
    const period    = $('#periodSelect').val();
    const fromDate  = $('#fromDate').val();
    const toDate    = $('#toDate').val();

    if (!companyId) return;

    if (period === 'custom' && (!fromDate || !toDate)) {
        alert('Please select both From and To dates.');
        return;
    }
    if (period === 'custom' && toDate < fromDate) {
        alert('To date cannot be before From date.');
        return;
    }

    $('#loadBtn').html('<i class="ti ti-loader me-1"></i>Loading...').prop('disabled', true);

    $.get('{{ route("admin.report_data") }}', {
        company_id: companyId,
        period:     period,
        from_date:  fromDate,
        to_date:    toDate,
    })
    .done(function(data) {
        currentData = data;
        renderReport(data);
        $('#emptyState').hide();
        $('#reportContainer').show();
    })
    .fail(function() {
        alert('Failed to load report. Please try again.');
    })
    .always(function() {
        $('#loadBtn').html('<i class="ti ti-search me-1"></i>Load').prop('disabled', false);
    });
}

function renderReport(d) {
    // ── Company info bar ──────────────────────────────
    $('#companyName').text(d.company.name);
    $('#periodLabel').text('Period: ' + d.period_label);
    $('#companyAvatar').text(d.company.name.charAt(0).toUpperCase());

    // ── Stat cards ────────────────────────────────────
    $('#statTotalDrivers').text(d.drivers.totalDrivers);
    $('#statDriversSub').text(d.drivers.activeDrivers + ' active, ' + d.drivers.inactiveDrivers + ' inactive');
    $('#statAttendance').text(d.attendance.totalAttendance);
    $('#statTotalPaid').text('₹' + formatNum(d.salary.totalPaid));
    $('#statPendingPay').text('Pending: ₹' + formatNum(d.salary.totalPending));
    $('#statPendingAmount').text('₹' + formatNum(d.salary.totalPending));
    $('#statTickets').text(d.tickets.totalTickets);
    $('#statTicketsSub').text(d.tickets.openTickets + ' open, ' + d.tickets.closedTickets + ' closed');
    $('#statLeaves').text(d.leaves.totalLeaves);
    $('#statLeavesSub').text(d.leaves.approvedLeaves + ' approved, ' + d.leaves.pendingLeaves + ' pending');
    $('#statVehicles').text(parseInt(d.vehicles.driverVehicles) + parseInt(d.vehicles.companyVehicles));
    $('#statVehiclesSub').text(d.vehicles.driverVehicles + ' own, ' + d.vehicles.companyVehicles + ' company');
    $('#statEmergencies').text(d.emergencies.totalEmergencies);
    $('#statEmergenciesSub').text(d.emergencies.openEmergencies + ' open, ' + d.emergencies.closedEmergencies + ' closed');

    // ── Charts ────────────────────────────────────────
    renderAttendanceChart(d.attendance.dailyAttendance);
    renderDriverChart(d.drivers);
    renderSalaryChart(d.salary.salaryChart);
    renderLeaveChart(d.leaves);
    renderIncidentChart(d.emergencies, d.tickets);

    // ── Drivers Table ─────────────────────────────────
    renderDriversTable(d.recentDrivers);
}

// Attendance Line Chart
function renderAttendanceChart(daily) {
    if (attendanceChartInst) attendanceChartInst.destroy();
    const labels = daily.map(r => r.date);
    const data   = daily.map(r => r.count);
    attendanceChartInst = new Chart(
        document.getElementById('attendanceChart'), {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'Attendance',
                data,
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245,158,11,.1)',
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: '#f59e0b',
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            }
        }
    });
}

// Driver Doughnut
function renderDriverChart(drivers) {
    if (driverChartInst) driverChartInst.destroy();
    driverChartInst = new Chart(
        document.getElementById('driverChart'), {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Inactive', 'Pending'],
            datasets: [{
                data: [drivers.activeDrivers, drivers.inactiveDrivers, drivers.pendingDrivers],
                backgroundColor: ['#16a34a', '#dc2626', '#d97706'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            cutout: '70%',
            plugins: {
                legend: { position: 'bottom', labels: { font: { size: 11 } } }
            }
        }
    });
}

// Salary Bar Chart
function renderSalaryChart(salaryData) {
    if (salaryChartInst) salaryChartInst.destroy();
    const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const labels = salaryData.map(r => months[r.month - 1] + ' ' + r.year);
    const data   = salaryData.map(r => parseFloat(r.total));
    salaryChartInst = new Chart(
        document.getElementById('salaryChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Net Salary Paid',
                data,
                backgroundColor: '#22c55e',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
}

// Leave Doughnut
function renderLeaveChart(leaves) {
    if (leaveChartInst) leaveChartInst.destroy();
    leaveChartInst = new Chart(
        document.getElementById('leaveChart'), {
        type: 'doughnut',
        data: {
            labels: ['Approved', 'Pending', 'Rejected'],
            datasets: [{
                data: [leaves.approvedLeaves, leaves.pendingLeaves, leaves.rejectedLeaves],
                backgroundColor: ['#16a34a', '#d97706', '#dc2626'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            cutout: '70%',
            plugins: {
                legend: { position: 'bottom', labels: { font: { size: 10 } } }
            }
        }
    });
}

// Incident + Ticket Chart
function renderIncidentChart(em, tk) {
    if (incidentChartInst) incidentChartInst.destroy();
    incidentChartInst = new Chart(
        document.getElementById('incidentChart'), {
        type: 'doughnut',
        data: {
            labels: ['Em: Open', 'Em: Closed', 'Tk: Open', 'Tk: Closed'],
            datasets: [{
                data: [em.openEmergencies, em.closedEmergencies, tk.openTickets, tk.closedTickets],
                backgroundColor: ['#dc2626', '#16a34a', '#d97706', '#3b82f6'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            cutout: '70%',
            plugins: {
                legend: { position: 'bottom', labels: { font: { size: 10 } } }
            }
        }
    });
}

// Drivers DataTable
function renderDriversTable(drivers) {
    if (driversTableInst) {
        driversTableInst.destroy();
        $('#driversTableBody').empty();
    }

    let rows = '';
    if (drivers.length === 0) {
        rows = '<tr><td colspan="6" class="text-center py-4 text-muted">No drivers found for this period.</td></tr>';
    } else {
        drivers.forEach(function(d, i) {
            const statusBadge  = d.status === 'ACTIVE'
                ? '<span class="badge-pill badge-active">Active</span>'
                : '<span class="badge-pill badge-inactive">Inactive</span>';
            const approvalBadge = d.admin_approval === 'Approved'
                ? '<span class="badge-pill badge-closed">Approved</span>'
                : d.admin_approval === 'Pending'
                    ? '<span class="badge-pill badge-pending">Pending</span>'
                    : '<span class="badge-pill badge-open">Rejected</span>';
            const date = new Date(d.created_at).toLocaleDateString('en-GB', {
                day: '2-digit', month: 'short', year: 'numeric'
            });
            rows += `<tr>
                <td style="font-size:13px;">${i+1}</td>
                <td class="fw-semibold" style="font-size:13px;">${d.name}</td>
                <td style="font-size:13px;">${d.mobile ?? '—'}</td>
                <td>${statusBadge}</td>
                <td>${approvalBadge}</td>
                <td style="font-size:12px;">${date}</td>
            </tr>`;
        });
    }

    $('#driversTableBody').html(rows);

    driversTableInst = $('#driversTable').DataTable({
        pageLength: 5,
        lengthMenu: [[5, 10, 25], [5, 10, 25]],
        language: { search: '', searchPlaceholder: 'Search driver...' },
        dom: '<"row mb-2"<"col-sm-6"l><"col-sm-6"f>>rt<"row mt-2"<"col-sm-5"i><"col-sm-7"p>>',
        columnDefs: [{ orderable: false, targets: 0 }],
        order: [[1, 'asc']],
    });
}

// ── PDF Downloads ─────────────────────────────────────
function downloadTablePDF(tableId, title) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('l', 'mm', 'a4');
    doc.setFontSize(14); doc.setFont('helvetica', 'bold');
    doc.text(title + ' — ' + (currentData ? currentData.company.name : ''), 14, 16);
    doc.setFontSize(9); doc.setFont('helvetica', 'normal');
    doc.setTextColor(100);
    doc.text('Period: ' + (currentData ? currentData.period_label : ''), 14, 23);
    doc.text('Generated: ' + new Date().toLocaleString(), 14, 29);
    doc.setTextColor(0);
    doc.autoTable({
        html: '#' + tableId,
        startY: 34,
        styles: { fontSize: 9, cellPadding: 3 },
        headStyles: { fillColor: [59, 130, 246], textColor: 255, fontStyle: 'bold' },
        alternateRowStyles: { fillColor: [248, 250, 252] },
    });
    doc.save(title.replace(/ /g, '_') + '.pdf');
}

function downloadFullPDF() {
    if (!currentData) return;
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('l', 'mm', 'a4');
    const d   = currentData;
    const name = d.company.name;

    doc.setFontSize(18); doc.setFont('helvetica', 'bold');
    doc.text('Company Report — ' + name, 14, 18);
    doc.setFontSize(9); doc.setFont('helvetica', 'normal');
    doc.setTextColor(100);
    doc.text('Period: ' + d.period_label, 14, 25);
    doc.text('Generated: ' + new Date().toLocaleString(), 14, 30);
    doc.setTextColor(0);

    // Summary table
    doc.autoTable({
        startY: 35,
        head: [['Metric', 'Value']],
        body: [
            ['Total Drivers',    d.drivers.totalDrivers],
            ['Active Drivers',   d.drivers.activeDrivers],
            ['Inactive Drivers', d.drivers.inactiveDrivers],
            ['Total Attendance', d.attendance.totalAttendance],
            ['Leave Requests',   d.leaves.totalLeaves],
            ['Approved Leaves',  d.leaves.approvedLeaves],
            ['Total Paid',       '₹' + formatNum(d.salary.totalPaid)],
            ['Pending Pay',      '₹' + formatNum(d.salary.totalPending)],
            ['Driver Vehicles',  d.vehicles.driverVehicles],
            ['Company Vehicles', d.vehicles.companyVehicles],
            ['Emergencies',      d.emergencies.totalEmergencies],
            ['Open Emergencies', d.emergencies.openEmergencies],
            ['Total Tickets',    d.tickets.totalTickets],
            ['Open Tickets',     d.tickets.openTickets],
        ],
        styles: { fontSize: 10, cellPadding: 3 },
        headStyles: { fillColor: [30, 64, 175], textColor: 255, fontStyle: 'bold' },
        alternateRowStyles: { fillColor: [248, 250, 252] },
        columnStyles: { 0: { fontStyle: 'bold' } },
    });

    // Drivers table
    const finalY = doc.lastAutoTable.finalY + 10;
    doc.setFontSize(12); doc.setFont('helvetica', 'bold');
    doc.text('Driver List', 14, finalY);

    const driverRows = d.recentDrivers.map((dr, i) => [
        i + 1, dr.name, dr.mobile ?? '—',
        dr.status, dr.admin_approval ?? 'Pending',
        new Date(dr.created_at).toLocaleDateString('en-GB')
    ]);

    doc.autoTable({
        startY: finalY + 5,
        head: [['#', 'Name', 'Mobile', 'Status', 'Approval', 'Joined']],
        body: driverRows,
        styles: { fontSize: 9, cellPadding: 3 },
        headStyles: { fillColor: [59, 130, 246], textColor: 255, fontStyle: 'bold' },
        alternateRowStyles: { fillColor: [248, 250, 252] },
    });

    doc.save('Full_Report_' + name.replace(/ /g, '_') + '.pdf');
}

function formatNum(n) {
    return parseFloat(n || 0).toLocaleString('en-IN', {
        minimumFractionDigits: 2, maximumFractionDigits: 2
    });
}
</script>
@endpush