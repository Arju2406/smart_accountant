@extends('layouts.admin_master')

@section('title', 'Profit & Loss')

@push('styles')
<style>
/* ── KPI Cards ─────────────────────────────────────────────────────────────── */
.kpi-card {
    border-radius: 18px; padding: 22px 24px; color: #fff;
    position: relative; overflow: hidden; border: none;
    box-shadow: 0 6px 24px rgba(0,0,0,.13);
    transition: transform .2s ease, box-shadow .2s ease;
}
.kpi-card:hover { transform: translateY(-4px); box-shadow: 0 10px 32px rgba(0,0,0,.18); }
.kpi-card .kpi-icon {
    width:48px; height:48px; border-radius:12px;
    background:rgba(255,255,255,.22);
    display:flex; align-items:center; justify-content:center;
    font-size:1.5rem; margin-bottom:14px;
}
.kpi-card .kpi-value  { font-size:1.75rem; font-weight:700; letter-spacing:-.5px; line-height:1.1; }
.kpi-card .kpi-label  { font-size:.72rem; opacity:.82; margin-top:5px; text-transform:uppercase; letter-spacing:1px; font-weight:600; }
.kpi-card::after  { content:''; position:absolute; right:-28px; bottom:-28px; width:110px; height:110px; border-radius:50%; background:rgba(255,255,255,.08); }
.kpi-card::before { content:''; position:absolute; right:20px; top:-20px; width:70px; height:70px; border-radius:50%; background:rgba(255,255,255,.05); }

.bg-revenue  { background: linear-gradient(135deg,#0f9b8e,#43cea2); }
.bg-expense  { background: linear-gradient(135deg,#c0392b,#e74c3c); }
.bg-profit   { background: linear-gradient(135deg,#2980b9,#6dd5fa); }
.bg-loss     { background: linear-gradient(135deg,#f85032,#e73827); }
.bg-margin   { background: linear-gradient(135deg,#f7971e,#ffd200); }

/* ── Breakdown Cards ───────────────────────────────────────────────────────── */
.breakdown-card {
    border-radius:14px; padding:16px 18px; background:#fff;
    border:1px solid #e2e8f0; box-shadow:0 2px 10px rgba(0,0,0,.05);
    display:flex; align-items:center; gap:14px;
}
.breakdown-card .bc-icon {
    width:44px; height:44px; border-radius:10px;
    display:flex; align-items:center; justify-content:center;
    font-size:1.3rem; flex-shrink:0;
}
.breakdown-card .bc-value { font-size:1.1rem; font-weight:700; color:#1e293b; }
.breakdown-card .bc-label { font-size:.72rem; color:#64748b; text-transform:uppercase; letter-spacing:.8px; font-weight:600; }
.breakdown-card .bc-pct   { font-size:.75rem; margin-top:2px; }

/* ── Chart Card ────────────────────────────────────────────────────────────── */
.chart-card { border-radius:16px; border:none; box-shadow:0 2px 16px rgba(0,0,0,.07); padding:20px 22px; background:#fff; height:100%; }
.chart-card .chart-title { font-weight:700; font-size:.9rem; color:#1e293b; margin-bottom:16px; display:flex; align-items:center; gap:6px; }

/* ── Filter Bar ────────────────────────────────────────────────────────────── */
.filter-bar { background:#fff; border-radius:14px; padding:16px 20px; box-shadow:0 2px 12px rgba(0,0,0,.06); margin-bottom:24px; }
.filter-tab { border:2px solid #e2e8f0; border-radius:8px; padding:6px 18px; font-size:.82rem; font-weight:600; cursor:pointer; background:#fff; color:#64748b; transition:all .2s; }
.filter-tab.active { background:#6366f1; border-color:#6366f1; color:#fff; }

/* ── Net Banner ────────────────────────────────────────────────────────────── */
.net-banner { border-radius:14px; padding:16px 22px; margin-bottom:24px; display:flex; align-items:center; gap:14px; font-weight:600; }
.net-banner.profit-banner { background:linear-gradient(90deg,#d1fae5,#ecfdf5); border-left:5px solid #10b981; color:#065f46; }
.net-banner.loss-banner   { background:linear-gradient(90deg,#fee2e2,#fff5f5); border-left:5px solid #ef4444; color:#991b1b; }
.net-banner .banner-icon  { font-size:1.8rem; }
.net-banner .banner-value { font-size:1.4rem; font-weight:800; }
.net-banner .banner-label { font-size:.78rem; opacity:.75; text-transform:uppercase; letter-spacing:.8px; }

/* ── Badges ────────────────────────────────────────────────────────────────── */
.badge-profit { background:#d1fae5; color:#065f46; border-radius:8px; padding:3px 9px; font-size:.78rem; font-weight:600; }
.badge-loss   { background:#fee2e2; color:#991b1b; border-radius:8px; padding:3px 9px; font-size:.78rem; font-weight:600; }

/* ── Tables ────────────────────────────────────────────────────────────────── */
.monthly-table thead th { font-size:.78rem; text-transform:uppercase; letter-spacing:.5px; color:#64748b; font-weight:600; background:#f8fafc; border-bottom:1px solid #e2e8f0; padding:8px 10px; }
.monthly-table td       { font-size:.85rem; padding:8px 10px; vertical-align:middle; border-bottom:1px solid #f1f5f9; }
.monthly-table tr:last-child td { border-bottom:none; }

.section-label { font-size:.7rem; text-transform:uppercase; letter-spacing:1.2px; font-weight:700; color:#94a3b8; margin:20px 0 10px 2px; }

.dot { width:10px; height:10px; border-radius:50%; display:inline-block; flex-shrink:0; }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- ── Header ─────────────────────────────────────────────────────── --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 fw-bold mb-1">Profit &amp; Loss</h1>
            <p class="mb-0 text-muted" style="font-size:13px;">
                Financial overview &middot;
                <strong>{{ $selectedCompany->name ?? '—' }}</strong>
                &middot;
                @if($filterType === 'month')
                    {{ \Carbon\Carbon::create($year, $month, 1)->format('F Y') }}
                @else
                    {{ $year }}
                @endif
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.revenue.list') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ti ti-arrow-left me-1"></i> Revenue
            </a>
            <a href="{{ route('admin.expense.list') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ti ti-receipt me-1"></i> Expenses
            </a>
        </div>
    </div>

    {{-- ── Filter Bar ──────────────────────────────────────────────────── --}}
    <div class="filter-bar">
        <form method="GET" id="filterForm" class="row g-2 align-items-end">

            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:.82rem;">Company</label>
                <select name="company_id" class="form-select form-select-sm"
                        onchange="document.getElementById('filterForm').submit()">
                    @foreach($companies as $c)
                        <option value="{{ $c->id }}" {{ $companyId == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:.82rem;">View By</label>
                <div class="d-flex gap-2">
                    <button type="button"
                            class="filter-tab {{ $filterType === 'year' ? 'active' : '' }}"
                            onclick="setFilterType('year', event)">Year</button>
                    <button type="button"
                            class="filter-tab {{ $filterType === 'month' ? 'active' : '' }}"
                            onclick="setFilterType('month', event)">Month</button>
                    <input type="hidden" name="filter_type" id="filter_type" value="{{ $filterType }}">
                </div>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.82rem;">Year</label>
                <select name="year" class="form-select form-select-sm"
                        onchange="document.getElementById('filterForm').submit()">
                    @for($y = now()->year; $y >= now()->year - 5; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <div class="col-md-2" id="monthWrapper"
                 style="{{ $filterType === 'month' ? '' : 'display:none;' }}">
                <label class="form-label fw-semibold mb-1" style="font-size:.82rem;">Month</label>
                <select name="month" class="form-select form-select-sm"
                        onchange="document.getElementById('filterForm').submit()">
                    @foreach(['January','February','March','April','May','June',
                              'July','August','September','October','November','December'] as $mi => $mn)
                        <option value="{{ $mi + 1 }}" {{ $month == ($mi + 1) ? 'selected' : '' }}>
                            {{ $mn }}
                        </option>
                    @endforeach
                </select>
            </div>

        </form>
    </div>

    {{-- ── Net Result Banner ───────────────────────────────────────────── --}}
    <div class="net-banner {{ $netProfit >= 0 ? 'profit-banner' : 'loss-banner' }}">
        <div class="banner-icon">{{ $netProfit >= 0 ? '📈' : '📉' }}</div>
        <div>
            <div class="banner-value">{{ $currencySymbol }} {{ number_format(abs($netProfit), 2) }}</div>
            <div class="banner-label">
                {{ $netProfit >= 0 ? 'Net Profit' : 'Net Loss' }}
                @if($filterType === 'month')
                    &mdash; {{ \Carbon\Carbon::create($year, $month, 1)->format('F Y') }}
                @else
                    &mdash; {{ $year }}
                @endif
                @if($profitMargin > 0) &mdash; Margin {{ $profitMargin }}% @endif
            </div>
        </div>
    </div>

    {{-- ── KPI Cards ───────────────────────────────────────────────────── --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="kpi-card bg-revenue">
                <div class="kpi-icon"><i class="ti ti-trending-up"></i></div>
                <div class="kpi-value">{{ $currencySymbol }} {{ number_format($totalRevenue, 0) }}</div>
                <div class="kpi-label">Total Revenue</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card bg-expense">
                <div class="kpi-icon"><i class="ti ti-trending-down"></i></div>
                <div class="kpi-value">{{ $currencySymbol }} {{ number_format($totalExpense, 0) }}</div>
                <div class="kpi-label">Total Expenses</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card {{ $netProfit >= 0 ? 'bg-profit' : 'bg-loss' }}">
                <div class="kpi-icon"><i class="ti ti-wallet"></i></div>
                <div class="kpi-value">{{ $currencySymbol }} {{ number_format(abs($netProfit), 0) }}</div>
                <div class="kpi-label">{{ $netProfit >= 0 ? 'Net Profit' : 'Net Loss' }}</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="kpi-card bg-margin">
                <div class="kpi-icon"><i class="ti ti-percentage"></i></div>
                <div class="kpi-value">{{ $profitMargin }}%</div>
                <div class="kpi-label">Profit Margin</div>
            </div>
        </div>
    </div>

    {{-- ── Revenue Breakdown Cards ──────────────────────────────────────── --}}
    <div class="section-label">Revenue Breakdown</div>
    <div class="row g-3 mb-4">

        {{-- Base Revenue --}}
        <div class="col-md-4 col-6">
            <div class="breakdown-card">
                <div class="bc-icon" style="background:#d1fae5;">
                    <i class="ti ti-report-money" style="color:#059669; font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="bc-value">{{ $currencySymbol }} {{ number_format($totalBaseRevenue, 0) }}</div>
                    <div class="bc-label">Base Revenue</div>
                    @if($totalRevenue > 0)
                        <div class="bc-pct" style="color:#059669;">
                            {{ round(($totalBaseRevenue / $totalRevenue) * 100, 1) }}% of total
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Cash Collect --}}
        <div class="col-md-4 col-6">
            <div class="breakdown-card">
                <div class="bc-icon" style="background:#dbeafe;">
                    <i class="ti ti-cash" style="color:#2563eb; font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="bc-value">{{ $currencySymbol }} {{ number_format($totalCashCollect, 0) }}</div>
                    <div class="bc-label">Cash Collect</div>
                    @if($totalRevenue > 0)
                        <div class="bc-pct" style="color:#2563eb;">
                            {{ round(($totalCashCollect / $totalRevenue) * 100, 1) }}% of total
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Cash Wallet --}}
        <div class="col-md-4 col-6">
            <div class="breakdown-card">
                <div class="bc-icon" style="background:#fce7f3;">
                    <i class="ti ti-wallet" style="color:#db2777; font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="bc-value">{{ $currencySymbol }} {{ number_format($totalCashWallet, 0) }}</div>
                    <div class="bc-label">Cash Wallet</div>
                    @if($totalRevenue > 0)
                        <div class="bc-pct" style="color:#db2777;">
                            {{ round(($totalCashWallet / $totalRevenue) * 100, 1) }}% of total
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- ── Expense Breakdown Cards ──────────────────────────────────────── --}}
    <div class="section-label">Expense Breakdown</div>
    <div class="row g-3 mb-4">

        <div class="col-md-3 col-6">
            <div class="breakdown-card">
                <div class="bc-icon" style="background:#fee2e2;">
                    <i class="ti ti-receipt" style="color:#ef4444; font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="bc-value">{{ $currencySymbol }} {{ number_format($totalCoreExpense, 0) }}</div>
                    <div class="bc-label">Core Expenses</div>
                    @if($totalExpense > 0)
                        <div class="bc-pct" style="color:#ef4444;">
                            {{ round(($totalCoreExpense / $totalExpense) * 100, 1) }}% of total
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="breakdown-card">
                <div class="bc-icon" style="background:#ede9fe;">
                    <i class="ti ti-gas-station" style="color:#7c3aed; font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="bc-value">{{ $currencySymbol }} {{ number_format($totalPetrolExpense, 0) }}</div>
                    <div class="bc-label">Petrol</div>
                    @if($totalExpense > 0)
                        <div class="bc-pct" style="color:#7c3aed;">
                            {{ round(($totalPetrolExpense / $totalExpense) * 100, 1) }}% of total
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="breakdown-card">
                <div class="bc-icon" style="background:#fff7ed;">
                    <i class="ti ti-coin" style="color:#f97316; font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="bc-value">{{ $currencySymbol }} {{ number_format($totalCommission, 0) }}</div>
                    <div class="bc-label">Commission</div>
                    @if($totalExpense > 0)
                        <div class="bc-pct" style="color:#f97316;">
                            {{ round(($totalCommission / $totalExpense) * 100, 1) }}% of total
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="breakdown-card">
                <div class="bc-icon" style="background:#dcfce7;">
                    <i class="ti ti-users" style="color:#16a34a; font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="bc-value">{{ $currencySymbol }} {{ number_format($totalSalary, 0) }}</div>
                    <div class="bc-label">Salary</div>
                    @if($totalExpense > 0)
                        <div class="bc-pct" style="color:#16a34a;">
                            {{ round(($totalSalary / $totalExpense) * 100, 1) }}% of total
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- ── Charts ───────────────────────────────────────────────────────── --}}
    <div class="section-label">
        @if($filterType === 'month')
            Daily Overview — {{ \Carbon\Carbon::create($year, $month, 1)->format('F Y') }}
        @else
            Monthly Overview — {{ $year }}
        @endif
    </div>
    <div class="row g-3 mb-3">
        <div class="col-md-12">
            <div class="chart-card">
                <div class="chart-title">📊 Revenue vs Expenses</div>
                <canvas id="barChart" height="110"></canvas>
            </div>
        </div>
    </div>

    {{-- ── Donuts + Tables ─────────────────────────────────────────────── --}}
    <div class="section-label">Breakdown</div>
    <div class="row g-3 mb-4">

        {{-- Expense Donut --}}
        <div class="col-md-4">
            <div class="chart-card">
                <div class="chart-title">🏷️ Expense by Category</div>
                @if($expenseByCategory->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i class="ti ti-database-off fs-2"></i>
                        <p class="mt-2 mb-0">No expense data</p>
                    </div>
                @else
                    <canvas id="expensePie"></canvas>
                @endif
            </div>
        </div>

        {{-- Revenue Donut --}}
        <div class="col-md-4">
            <div class="chart-card">
                <div class="chart-title">💰 Revenue by Source</div>
                @if($revenueBySource->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i class="ti ti-database-off fs-2"></i>
                        <p class="mt-2 mb-0">No revenue data</p>
                    </div>
                @else
                    <canvas id="revenuePie"></canvas>
                @endif
            </div>
        </div>

        {{-- Net P&L Line --}}
        <div class="col-md-4">
            <div class="chart-card">
                <div class="chart-title">📈 Net Profit / Loss Trend</div>
                <canvas id="profitLine" height="225"></canvas>
            </div>
        </div>

        {{-- Daily/Monthly Summary Table --}}
        <div class="col-md-6">
            <div class="chart-card" style="padding:18px 16px;">
                <div class="chart-title">
                    📋 {{ $filterType === 'month' ? 'Daily' : 'Monthly' }} Summary
                </div>
                <div style="max-height:310px; overflow-y:auto;">
                    <table class="table table-sm monthly-table mb-0">
                        <thead>
                            <tr>
                                <th>{{ $filterType === 'month' ? 'Day' : 'Month' }}</th>
                                <th>Revenue</th>
                                <th>Expense</th>
                                <th>P&amp;L</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($profits as $i => $p)
                                @if($filterType === 'year' || $revenues[$i] > 0 || $expenses[$i] > 0)
                                <tr>
                                    <td class="fw-semibold">{{ $labels[$i] }}</td>
                                    <td style="color:#10b981; font-weight:600;">
                                        {{ $currencySymbol }}{{ number_format($revenues[$i], 0) }}
                                    </td>
                                    <td style="color:#ef4444;">
                                        {{ $currencySymbol }}{{ number_format($expenses[$i], 0) }}
                                    </td>
                                    <td>
                                        <span class="{{ $p >= 0 ? 'badge-profit' : 'badge-loss' }}">
                                            {{ $p >= 0 ? '+' : '-' }}{{ $currencySymbol }}{{ number_format(abs($p), 0) }}
                                        </span>
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background:#f8fafc; font-weight:700;">
                                <td>Total</td>
                                <td style="color:#10b981;">{{ $currencySymbol }}{{ number_format($totalRevenue, 0) }}</td>
                                <td style="color:#ef4444;">{{ $currencySymbol }}{{ number_format($totalExpense, 0) }}</td>
                                <td>
                                    <span class="{{ $netProfit >= 0 ? 'badge-profit' : 'badge-loss' }}">
                                        {{ $netProfit >= 0 ? '+' : '-' }}{{ $currencySymbol }}{{ number_format(abs($netProfit), 0) }}
                                    </span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Revenue Type Summary --}}
        <div class="col-md-3">
            <div class="chart-card" style="padding:18px 16px;">
                <div class="chart-title">📥 Revenue Type Summary</div>
                <table class="table table-sm monthly-table mb-0">
                    <thead>
                        <tr>
                            <th>Source</th>
                            <th>Amount</th>
                            <th>Share</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <span class="d-flex align-items-center gap-1">
                                    <span class="dot" style="background:#10b981;"></span> Base
                                </span>
                            </td>
                            <td style="font-weight:600;">{{ $currencySymbol }}{{ number_format($totalBaseRevenue, 0) }}</td>
                            <td style="font-size:.8rem; color:#64748b;">
                                {{ $totalRevenue > 0 ? round(($totalBaseRevenue / $totalRevenue) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="d-flex align-items-center gap-1">
                                    <span class="dot" style="background:#2563eb;"></span> Collect
                                </span>
                            </td>
                            <td style="font-weight:600;">{{ $currencySymbol }}{{ number_format($totalCashCollect, 0) }}</td>
                            <td style="font-size:.8rem; color:#64748b;">
                                {{ $totalRevenue > 0 ? round(($totalCashCollect / $totalRevenue) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="d-flex align-items-center gap-1">
                                    <span class="dot" style="background:#db2777;"></span> Wallet
                                </span>
                            </td>
                            <td style="font-weight:600;">{{ $currencySymbol }}{{ number_format($totalCashWallet, 0) }}</td>
                            <td style="font-size:.8rem; color:#64748b;">
                                {{ $totalRevenue > 0 ? round(($totalCashWallet / $totalRevenue) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr style="background:#f8fafc; font-weight:700;">
                            <td>Total</td>
                            <td>{{ $currencySymbol }}{{ number_format($totalRevenue, 0) }}</td>
                            <td style="font-size:.8rem; color:#64748b;">100%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Expense Type Summary --}}
        <div class="col-md-3">
            <div class="chart-card" style="padding:18px 16px;">
                <div class="chart-title">📑 Expense Type Summary</div>
                <table class="table table-sm monthly-table mb-0">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Share</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <span class="d-flex align-items-center gap-1">
                                    <span class="dot" style="background:#ef4444;"></span> Core
                                </span>
                            </td>
                            <td style="font-weight:600;">{{ $currencySymbol }}{{ number_format($totalCoreExpense, 0) }}</td>
                            <td style="font-size:.8rem; color:#64748b;">
                                {{ $totalExpense > 0 ? round(($totalCoreExpense / $totalExpense) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="d-flex align-items-center gap-1">
                                    <span class="dot" style="background:#7c3aed;"></span> Petrol
                                </span>
                            </td>
                            <td style="font-weight:600;">{{ $currencySymbol }}{{ number_format($totalPetrolExpense, 0) }}</td>
                            <td style="font-size:.8rem; color:#64748b;">
                                {{ $totalExpense > 0 ? round(($totalPetrolExpense / $totalExpense) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="d-flex align-items-center gap-1">
                                    <span class="dot" style="background:#f97316;"></span> Comm.
                                </span>
                            </td>
                            <td style="font-weight:600;">{{ $currencySymbol }}{{ number_format($totalCommission, 0) }}</td>
                            <td style="font-size:.8rem; color:#64748b;">
                                {{ $totalExpense > 0 ? round(($totalCommission / $totalExpense) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="d-flex align-items-center gap-1">
                                    <span class="dot" style="background:#16a34a;"></span> Salary
                                </span>
                            </td>
                            <td style="font-weight:600;">{{ $currencySymbol }}{{ number_format($totalSalary, 0) }}</td>
                            <td style="font-size:.8rem; color:#64748b;">
                                {{ $totalExpense > 0 ? round(($totalSalary / $totalExpense) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr style="background:#f8fafc; font-weight:700;">
                            <td>Total</td>
                            <td>{{ $currencySymbol }}{{ number_format($totalExpense, 0) }}</td>
                            <td style="font-size:.8rem; color:#64748b;">100%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const labels   = @json($labels);
const revenues = @json($revenues);
const expenses = @json($expenses);
const profits  = @json($profits);

const expenseCats   = @json($expenseByCategory->pluck('category'));
const expenseTotals = @json($expenseByCategory->pluck('total')->map(fn($v) => (float)$v));
const revSrcs       = @json($revenueBySource->pluck('source'));
const revTotals     = @json($revenueBySource->pluck('total')->map(fn($v) => (float)$v));

const currencySymbol = @json($currencySymbol);

Chart.defaults.font.family = "'Segoe UI', Tahoma, sans-serif";
Chart.defaults.font.size   = 12;

const expensePalette = ['#ef4444','#7c3aed','#f97316','#16a34a','#6366f1',
                        '#f59e0b','#14b8a6','#ec4899','#84cc16','#3b82f6'];

const revenuePalette = ['#10b981','#2563eb','#db2777','#f59e0b','#8b5cf6',
                        '#14b8a6','#f97316','#6366f1'];

// ── Bar: Revenue vs Expense ───────────────────────────────────────────────────
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [
            { label:'Revenue',  data:revenues, backgroundColor:'rgba(16,185,129,.78)', borderRadius:6, borderSkipped:false },
            { label:'Expenses', data:expenses, backgroundColor:'rgba(239,68,68,.78)',  borderRadius:6, borderSkipped:false }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode:'index', intersect:false },
        plugins: {
            legend: { position:'top', labels:{ boxWidth:13, padding:16 } },
            tooltip: {
                callbacks: {
                    label: ctx => ' ' + currencySymbol + ' ' + ctx.parsed.y.toLocaleString('en-IN')
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: v => currencySymbol + (v >= 1000 ? (v/1000).toFixed(0)+'k' : v) },
                grid: { color:'#f1f5f9' }
            },
            x: { grid: { display:false } }
        }
    }
});

// ── Line: Net P&L ─────────────────────────────────────────────────────────────
new Chart(document.getElementById('profitLine'), {
    type: 'line',
    data: {
        labels,
        datasets: [{
            label: 'Net P&L',
            data: profits,
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99,102,241,.1)',
            borderWidth: 2.5,
            pointBackgroundColor: profits.map(p => p >= 0 ? '#10b981' : '#ef4444'),
            pointBorderColor:     profits.map(p => p >= 0 ? '#10b981' : '#ef4444'),
            pointRadius: 5,
            tension: 0.38,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display:false },
            tooltip: {
                callbacks: {
                    label: ctx => (ctx.parsed.y >= 0 ? 'Profit: ' : 'Loss: ') +
                                  currencySymbol + ' ' + Math.abs(ctx.parsed.y).toLocaleString('en-IN')
                }
            }
        },
        scales: {
            y: {
                ticks: {
                    callback: v => (v < 0 ? '-' : '') + currencySymbol +
                                   Math.abs(v >= 1000 ? (v/1000).toFixed(0)+'k' : v)
                },
                grid: { color:'#f1f5f9' }
            },
            x: { grid: { display:false } }
        }
    }
});

// ── Donut: Expense by Category ────────────────────────────────────────────────
@if(!$expenseByCategory->isEmpty())
new Chart(document.getElementById('expensePie'), {
    type: 'doughnut',
    data: {
        labels: expenseCats,
        datasets: [{
            data: expenseTotals,
            backgroundColor: expensePalette,
            borderWidth: 2, borderColor: '#fff', hoverOffset: 8
        }]
    },
    options: {
        responsive: true, cutout: '62%',
        plugins: {
            legend: { position:'bottom', labels:{ boxWidth:12, padding:12, font:{size:11} } },
            tooltip: {
                callbacks: {
                    label: ctx => ' ' + currencySymbol + ' ' + Number(ctx.parsed).toLocaleString('en-IN')
                }
            }
        }
    }
});
@endif

// ── Donut: Revenue by Source (includes Cash Collect & Cash Wallet) ────────────
@if(!$revenueBySource->isEmpty())
new Chart(document.getElementById('revenuePie'), {
    type: 'doughnut',
    data: {
        labels: revSrcs,
        datasets: [{
            data: revTotals,
            backgroundColor: revenuePalette,
            borderWidth: 2, borderColor: '#fff', hoverOffset: 8
        }]
    },
    options: {
        responsive: true, cutout: '62%',
        plugins: {
            legend: { position:'bottom', labels:{ boxWidth:12, padding:12, font:{size:11} } },
            tooltip: {
                callbacks: {
                    label: ctx => ' ' + currencySymbol + ' ' + Number(ctx.parsed).toLocaleString('en-IN')
                }
            }
        }
    }
});
@endif

// ── Toggle month/year ─────────────────────────────────────────────────────────
function setFilterType(type, event) {
    document.getElementById('filter_type').value = type;
    document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('active'));
    event.target.classList.add('active');
    document.getElementById('monthWrapper').style.display = type === 'month' ? '' : 'none';
    document.getElementById('filterForm').submit();
}
</script>
@endpush