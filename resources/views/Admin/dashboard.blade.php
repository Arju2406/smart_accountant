@extends('layouts.admin_master')

@section('title', 'Admin Dashboard')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; }

.dash-wrap {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

/* ─── HEADER ─────────────────────────────── */
.dh {
    display: flex; justify-content: space-between;
    align-items: center; margin-bottom: 28px;
}
.dh-title { font-size: 23px; font-weight: 800; color: #0f172a; margin: 0 0 4px; }
.dh-sub   { font-size: 12px; color: #94a3b8; display: flex; align-items: center; gap: 5px; }
.dh-badge {
    display: inline-flex; align-items: center; gap: 7px;
    background: linear-gradient(135deg,#1e3a5f,#2563eb);
    color: #fff; font-size: 12px; font-weight: 700;
    padding: 9px 20px; border-radius: 50px;
    box-shadow: 0 4px 16px rgba(37,99,235,.32);
}

/* ─── SECTION LABEL ──────────────────────── */
.sec-lbl {
    font-size: 11px; font-weight: 800; color: #94a3b8;
    text-transform: uppercase; letter-spacing: 1.1px;
    display: flex; align-items: center; gap: 6px;
    margin-bottom: 12px; margin-top: 6px;
}

/* ─── STAT GRID ──────────────────────────── */
.sg { display: grid; grid-template-columns: repeat(3,1fr); gap: 14px; margin-bottom: 24px; }

/* Gradient stat cards */
.sc {
    border-radius: 18px; padding: 20px 20px 22px;
    position: relative; overflow: hidden;
    text-decoration: none; color: #fff;
    display: flex; flex-direction: column; justify-content: space-between;
    transition: transform .2s, box-shadow .2s;
    min-height: 150px;
}
.sc:hover { transform: translateY(-3px); box-shadow: 0 14px 36px rgba(0,0,0,.2); color: #fff; text-decoration: none; }

/* Card themes */
.sc-blue   { background: linear-gradient(135deg, #1d4ed8, #3b82f6); box-shadow: 0 6px 22px rgba(59,130,246,.38); }
.sc-green  { background: linear-gradient(135deg, #059669, #10b981); box-shadow: 0 6px 22px rgba(5,150,105,.35); }
.sc-amber  { background: linear-gradient(135deg, #b45309, #f59e0b); box-shadow: 0 6px 22px rgba(245,158,11,.35); }
.sc-indigo { background: linear-gradient(135deg, #5b21b6, #8b5cf6); box-shadow: 0 6px 22px rgba(139,92,246,.38); }
.sc-sky    { background: linear-gradient(135deg, #0369a1, #0ea5e9); box-shadow: 0 6px 22px rgba(56,189,248,.35); }
.sc-rose   { background: linear-gradient(135deg, #be123c, #f43f5e); box-shadow: 0 6px 22px rgba(244,63,94,.35); }

/* Large decorative circle top-right */
.sc::before {
    content: ''; position: absolute;
    width: 160px; height: 160px; border-radius: 50%;
    background: rgba(255,255,255,.10);
    top: -50px; right: -50px; pointer-events: none;
}
/* Small decorative circle bottom-left */
.sc::after {
    content: ''; position: absolute;
    width: 90px; height: 90px; border-radius: 50%;
    background: rgba(255,255,255,.07);
    bottom: -28px; left: -18px; pointer-events: none;
}

/* Top row: icon pinned to right */
.sc-top {
    display: flex; justify-content: flex-end;
    position: relative; z-index: 1;
}
.sc-icon {
    width: 46px; height: 46px; border-radius: 13px;
    background: rgba(255,255,255,.22);
    display: flex; align-items: center; justify-content: center;
    font-size: 21px; flex-shrink: 0;
}

/* Bottom content */
.sc-body { position: relative; z-index: 1; margin-top: 10px; }
.sc-label {
    font-size: 11px; font-weight: 700; opacity: .78;
    text-transform: uppercase; letter-spacing: .6px;
    margin-bottom: 6px;
}
.sc-value {
    font-size: 38px; font-weight: 800; line-height: 1;
    margin-bottom: 4px;
    font-variant-numeric: tabular-nums;
}
.sc-sub { font-size: 11.5px; opacity: .68; }

/* ─── PANEL ──────────────────────────────── */
.panel {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    overflow: hidden;
}

/* Panel header */
.ph {
    padding: 16px 20px 12px;
    border-bottom: 1px solid #f1f5f9;
}
.ph-top {
    display: flex; align-items: center;
    justify-content: space-between; margin-bottom: 10px;
    gap: 12px;
}
.ph-title {
    font-size: 14px; font-weight: 800; color: #0f172a;
    display: flex; align-items: center; gap: 8px;
    white-space: nowrap;
}
.ph-title i { font-size: 17px; }

/* Count pills row */
.ph-counts {
    display: flex; gap: 6px; align-items: center; flex-wrap: wrap;
}
.cnt-pill {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11.5px; font-weight: 700;
    padding: 4px 11px; border-radius: 20px;
    font-family: 'DM Mono', monospace; white-space: nowrap;
}
.cnt-pill .dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.cnt-pill.open     { background: #fef3c7; color: #92400e; }
.cnt-pill.open .dot     { background: #f59e0b; }
.cnt-pill.progress { background: #dbeafe; color: #1e40af; }
.cnt-pill.progress .dot { background: #3b82f6; }
.cnt-pill.closed   { background: #dcfce7; color: #166534; }
.cnt-pill.closed .dot   { background: #22c55e; }

.btn-va {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11.5px; font-weight: 700;
    padding: 6px 14px; border-radius: 9px;
    text-decoration: none; white-space: nowrap;
    transition: all .15s; flex-shrink: 0;
}
.btn-va.orange { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }
.btn-va.orange:hover { background: #ea580c; color: #fff; border-color: #ea580c; }
.btn-va.blue   { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
.btn-va.blue:hover   { background: #2563eb; color: #fff; border-color: #2563eb; }

/* ─── TABLE ──────────────────────────────── */
.dt { width: 100%; border-collapse: collapse; }
.dt th {
    font-size: 10px; font-weight: 700; color: #94a3b8;
    text-transform: uppercase; letter-spacing: .8px;
    padding: 9px 16px; background: #f8fafc;
    border-bottom: 1px solid #f1f5f9; text-align: left;
    white-space: nowrap;
}
.dt td {
    padding: 10px 16px; font-size: 12.5px; color: #334155;
    border-bottom: 1px solid #f8fafc; vertical-align: middle;
}
.dt tbody tr:last-child td { border-bottom: none; }
.dt tbody tr:hover td { background: #f8faff; }

.t-id  { display: flex; align-items: center; gap: 7px; }
.t-num { font-weight: 700; color: #0f172a; font-size: 13px; }
.t-muted { color: #94a3b8; font-size: 12px; max-width: 110px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: block; }
.t-mono { font-family: 'DM Mono', monospace; font-size: 11px; color: #64748b; white-space: nowrap; }

.idot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.idot.open     { background: #f59e0b; }
.idot.progress { background: #3b82f6; }
.idot.closed   { background: #22c55e; }

.chip {
    display: inline-block; font-size: 10px; font-weight: 700;
    padding: 3px 9px; border-radius: 20px;
    font-family: 'DM Mono', monospace; white-space: nowrap;
}
.chip.open     { background: #fef3c7; color: #92400e; }
.chip.progress { background: #dbeafe; color: #1e40af; }
.chip.closed   { background: #dcfce7; color: #166534; }

.tbadge {
    font-size: 10.5px; font-weight: 600; padding: 2px 9px;
    border-radius: 6px; background: #f1f5f9; color: #475569;
    white-space: nowrap;
}

/* ─── TWO COL GRID ───────────────────────── */
.two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 20px; }

/* ─── COMPANY LIST ───────────────────────── */
.co-row {
    display: flex; align-items: center; gap: 12px;
    padding: 11px 20px; border-bottom: 1px solid #f8fafc;
    transition: background .12s;
}
.co-row:last-child { border-bottom: none; }
.co-row:hover { background: #f8faff; }
.co-av {
    width: 38px; height: 38px; border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 15px; color: #fff; flex-shrink: 0;
}
.co-name { font-size: 13px; font-weight: 700; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.co-sub  { font-size: 11px; color: #94a3b8; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

/* ─── OVERVIEW PANEL ─────────────────────── */
.ov-body { padding: 18px 20px; }
.ov-sec { margin-bottom: 18px; }
.ov-sec:last-child { margin-bottom: 0; }
.ov-sec + .ov-sec { padding-top: 18px; border-top: 1px solid #f1f5f9; }
.ov-ttl { font-size: 12px; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 6px; margin-bottom: 12px; }
.pr-row { margin-bottom: 10px; }
.pr-row:last-child { margin-bottom: 0; }
.pr-meta { display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 12px; }
.pr-meta .lbl  { color: #64748b; font-weight: 500; }
.pr-meta .val  { color: #0f172a; font-weight: 700; }
.pr-meta .pct  { color: #94a3b8; font-weight: 400; margin-left: 3px; }
.pr-bar { height: 7px; background: #f1f5f9; border-radius: 20px; overflow: hidden; }
.pr-fill { height: 100%; border-radius: 20px; transition: width .5s ease; }

/* Summary mini boxes */
.sm-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.sm-box { border-radius: 13px; padding: 14px 14px; }
.sm-box.inc { background: linear-gradient(135deg,#fffbeb,#fef3c7); border: 1px solid #fde68a; }
.sm-box.tkt { background: linear-gradient(135deg,#f5f3ff,#ede9fe); border: 1px solid #ddd6fe; }
.sm-ttl { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: .6px; margin-bottom: 6px; }
.sm-ttl.inc { color: #92400e; }
.sm-ttl.tkt { color: #4c1d95; }
.sm-num { font-size: 28px; font-weight: 800; line-height: 1; margin-bottom: 10px; }
.sm-num.inc { color: #d97706; }
.sm-num.tkt { color: #7c3aed; }
.sm-row { display: flex; justify-content: space-between; font-size: 11px; color: #78716c; margin-bottom: 3px; }
.sm-row:last-child { margin-bottom: 0; }
.sm-val { font-family: 'DM Mono', monospace; font-weight: 700; }

/* ─── EMPTY ──────────────────────────────── */
.empty-st { text-align: center; padding: 32px 20px; color: #94a3b8; }
.empty-st i { font-size: 26px; display: block; margin-bottom: 7px; opacity: .35; }
.empty-st p { font-size: 12.5px; margin: 0; }

/* ─── RESPONSIVE ─────────────────────────── */
@media (max-width: 1100px) { .two-col { grid-template-columns: 1fr; } }
@media (max-width: 900px)  { .sg { grid-template-columns: repeat(2,1fr); } }
@media (max-width: 576px)  {
    .sg { grid-template-columns: repeat(2,1fr); }
    .dash-wrap { padding: 14px 12px 36px; }
    .sc-value { font-size: 28px; }
}

.incident-stats{
    display:flex;
    gap:15px;
    margin-top:15px;
}

.stat-card{
    flex:1;
    border-radius:16px;
    padding:20px;
    text-align:center;
    color:#fff;

    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;

    min-height:110px;
}

.stat-value{
    font-size:42px;
    font-weight:700;
    line-height:1;
    margin-bottom:8px;
}

.stat-label{
    font-size:14px;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:.8px;
}

.stat-card.open{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

.stat-card.progress{
    background:linear-gradient(135deg,#f59e0b,#d97706);
}

.stat-card.closed{
    background:linear-gradient(135deg,#10b981,#059669);
}
</style>
@endpush

@section('content')
<div class="dash-wrap">

    {{-- ── HEADER ── --}}
    <div class="dh">
        <div>
            <div class="dh-title">Super Admin Dashboard</div>
            <div class="dh-sub"><i class="ti ti-calendar-event"></i>{{ now()->format('l, d F Y') }}</div>
        </div>
        <div class="dh-badge"><i class="ti ti-shield-check"></i> Administrator</div>
    </div>

    {{-- ── COMPANIES ── --}}
    <div class="sec-lbl"><i class="ti ti-building"></i> Companies</div>
    <div class="sg">

        <a href="{{ route('admin.companies.list') }}" class="sc sc-blue">
            <div class="sc-top"><div class="sc-icon"><i class="ti ti-building"></i></div></div>
            <div class="sc-body">
                <div class="sc-label">Total Companies</div>
                <div class="sc-value">{{ $totalCompanies }}</div>
                <div class="sc-sub">All registered</div>
            </div>
        </a>

        <a href="{{ route('admin.companies.list') }}" class="sc sc-green">
            <div class="sc-top"><div class="sc-icon"><i class="ti ti-circle-check"></i></div></div>
            <div class="sc-body">
                <div class="sc-label">Active Companies</div>
                <div class="sc-value">{{ $approvedCompanies }}</div>
                <div class="sc-sub">Currently active</div>
            </div>
        </a>

        <a href="{{ route('admin.pending.companies.list') }}" class="sc sc-amber">
            <div class="sc-top"><div class="sc-icon"><i class="ti ti-clock-pause"></i></div></div>
            <div class="sc-body">
                <div class="sc-label">Companies Waiting for Approval</div>
                <div class="sc-value">{{ $pendingCompanies }}</div>
                <div class="sc-sub">Awaiting review</div>
            </div>
        </a>

    </div>

    {{-- ── DRIVERS ── --}}
    <div class="sec-lbl"><i class="ti ti-steering-wheel"></i> Drivers</div>
    <div class="sg" style="margin-bottom:26px;">

        <a href="{{ route('admin.drivers') }}" class="sc sc-indigo">
            <div class="sc-top"><div class="sc-icon"><i class="ti ti-users"></i></div></div>
            <div class="sc-body">
                <div class="sc-label">Total Drivers</div>
                <div class="sc-value">{{ $totalDrivers }}</div>
                <div class="sc-sub">All registered</div>
            </div>
        </a>

        <a href="{{ route('admin.drivers') }}" class="sc sc-sky">
            <div class="sc-top"><div class="sc-icon"><i class="ti ti-user-check"></i></div></div>
            <div class="sc-body">
                <div class="sc-label">Active Drivers</div>
                <div class="sc-value">{{ $activeDrivers }}</div>
                <div class="sc-sub">Currently active</div>
            </div>
        </a>

        <a href="{{ route('admin.drivers') }}" class="sc sc-rose">
            <div class="sc-top"><div class="sc-icon"><i class="ti ti-user-off"></i></div></div>
            <div class="sc-body">
                <div class="sc-label">Inactive Drivers</div>
                <div class="sc-value">{{ $inactiveDrivers }}</div>
                <div class="sc-sub">Deactivated</div>
            </div>
        </a>

    </div>

    {{-- ── INCIDENTS + TICKETS ── --}}
    <div class="two-col">

        {{-- Incident Reports --}}
        <div class="panel">
            <div class="ph">
                <div class="ph-top">
                    <div class="ph-title">
                        <i class="ti ti-alert-triangle" style="color:#f59e0b;"></i>
                        Incident Reports
                    </div>
                   <a href="{{ route('admin.emergency_list') }}" class="btn-va orange">
                        View All <i class="ti ti-arrow-right" style="font-size:11px;"></i>
                    </a>
                </div>
               <div class="incident-stats">
    <div class="stat-card open">
        <div class="stat-value">{{ $openEmergencies }}</div>
        <div class="stat-label">Open</div>
    </div>

    <div class="stat-card progress">
        <div class="stat-value">{{ $inProgressEmergencies }}</div>
        <div class="stat-label">In Progress</div>
    </div>

    <div class="stat-card closed">
        <div class="stat-value">{{ $closedEmergencies }}</div>
        <div class="stat-label">Closed</div>
    </div>
</div>
            </div>

            @if(count($recentEmergencies) === 0)
                <div class="empty-st"><i class="ti ti-alert-circle"></i><p>No incident reports found.</p></div>
            @else
            <table class="dt">
                <thead>
                    <tr>
                        <th style="width:80px;">#</th>
                        <th>Driver</th>
                        <th>Location</th>
                        <th style="width:110px;">Status</th>
                        <th style="width:70px;">Date</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($recentEmergencies as $e)
                    @php
                        $es = strtolower($e->status);
                        $ec = ($es==='open') ? 'open' : (in_array($es,['in_progress','in progress','progress']) ? 'progress' : 'closed');
                    @endphp
                    <tr>
                        <td>
    <div class="t-id">
        <span class="idot {{ $ec }}"></span>
        <span class="t-num">{{ $loop->iteration }}</span>
    </div>
</td>
                        <td><span class="t-num" style="font-size:12.5px;">{{ $e->driver_name ?? '—' }}</span></td>
                        <td><span class="t-muted">{{ Str::limit($e->location ?? '—', 14) }}</span></td>
                        <td>
                            @if($ec==='open')<span class="chip open">OPEN</span>
                            @elseif($ec==='progress')<span class="chip progress">IN PROGRESS</span>
                            @else<span class="chip closed">CLOSED</span>@endif
                        </td>
                        <td><span class="t-mono">{{ \Carbon\Carbon::parse($e->created_at)->format('d M') }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @endif
        </div>

        {{-- Support Tickets --}}
        <div class="panel">
            <div class="ph">
                <div class="ph-top">
                    <div class="ph-title">
                        <i class="ti ti-ticket" style="color:#8b5cf6;"></i>
                        Support Tickets
                    </div>
                    <a href="{{ route('admin.ticket_list') }}" class="btn-va blue">
                            View All <i class="ti ti-arrow-right" style="font-size:11px;"></i>
                    </a>
                </div>
                <div class="incident-stats">
    <div class="stat-card open">
        <div class="stat-value">{{ $openTickets }}</div>
        <div class="stat-label">Open</div>
    </div>

    <div class="stat-card progress">
        <div class="stat-value">{{ $inProgressTickets }}</div>
        <div class="stat-label">In Progress</div>
    </div>

    <div class="stat-card closed">
        <div class="stat-value">{{ $closedTickets }}</div>
        <div class="stat-label">Closed</div>
    </div>
</div>
            </div>

            @if(count($recentTickets) === 0)
                <div class="empty-st"><i class="ti ti-ticket-off"></i><p>No support tickets found.</p></div>
            @else
            <table class="dt">
                <thead>
                    <tr>
                        <th style="width:70px;">#</th>
                        <th style="width:80px;">Type</th>
                        <th>Description</th>
                        <th style="width:110px;">Status</th>
                        <th style="width:70px;">Date</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($recentTickets as $t)
                    @php
                        $ts = strtolower($t->status);
                        $tc = ($ts==='open') ? 'open' : (in_array($ts,['in_progress','in progress','progress']) ? 'progress' : 'closed');
                    @endphp
                    <tr>
                        <td><span class="t-num">{{ $loop->iteration }}</span></td>
                        <td>
                            <span class="tbadge">
                                {{ $t->ticket_type==1 ? 'General' : ($t->ticket_type==2 ? 'Billing' : 'Type '.$t->ticket_type) }}
                            </span>
                        </td>
                        <td><span class="t-muted">{{ Str::limit($t->description ?? '—', 22) }}</span></td>
                        <td>
                            @if($tc==='open')<span class="chip open">OPEN</span>
                            @elseif($tc==='progress')<span class="chip progress">IN PROGRESS</span>
                            @else<span class="chip closed">CLOSED</span>@endif
                        </td>
                        <td><span class="t-mono">{{ \Carbon\Carbon::parse($t->created_at)->format('d M') }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @endif
        </div>

    </div>

    {{-- ── RECENT COMPANIES + OVERVIEW ── --}}
    <div class="two-col">

        {{-- Recent Companies --}}
        <div class="panel">
            <div class="ph">
                <div class="ph-top" style="padding-bottom:14px;">
                    <div class="ph-title">
                        <i class="ti ti-building" style="color:#3b82f6;"></i>
                        Recent Companies
                    </div>
                    <a href="{{ route('admin.companies.list') }}" class="btn-va blue">
                        View All <i class="ti ti-arrow-right" style="font-size:11px;"></i>
                    </a>
                </div>
            </div>

            @forelse($recentCompanies as $company)
            <div class="co-row">
                <div class="co-av" style="background:{{ $company->status==='ACTIVE'
                    ? 'linear-gradient(135deg,#3b82f6,#93c5fd)'
                    : 'linear-gradient(135deg,#94a3b8,#cbd5e1)' }};">
                    {{ strtoupper(substr($company->name??'C',0,1)) }}
                </div>
                <div style="flex:1;min-width:0;">
                    <div class="co-name">{{ $company->name }}</div>
                    <div class="co-sub">{{ $company->email }} · {{ \Carbon\Carbon::parse($company->created_at)->format('d M Y') }}</div>
                </div>
                @if($company->status==='ACTIVE')
                    <span class="chip closed">Active</span>
                @else
                    <span class="chip open">Inactive</span>
                @endif
            </div>
            @empty
            <div class="empty-st"><i class="ti ti-building-off"></i><p>No companies yet.</p></div>
            @endforelse
        </div>

        {{-- Quick Overview --}}
        <div class="panel">
            <div class="ph">
                <div class="ph-top" style="padding-bottom:14px;">
                    <div class="ph-title">
                        <i class="ti ti-chart-bar" style="color:#22c55e;"></i>
                        Quick Overview
                    </div>
                </div>
            </div>
            <div class="ov-body">

                {{-- Company Status --}}
                <div class="ov-sec">
                    <div class="ov-ttl"><i class="ti ti-building" style="color:#3b82f6;font-size:14px;"></i>Company Status</div>
                    @php
                        $ct = max($totalCompanies,1);
                        $ap = round(($activeCompanies/$ct)*100);
                        $ip = round(($inactiveCompanies/$ct)*100);
                        $pp = round(($pendingCompanies/$ct)*100);
                    @endphp
                    <div class="pr-row">
                        <div class="pr-meta"><span class="lbl">Active</span><span class="val">{{ $activeCompanies }}<span class="pct">({{ $ap }}%)</span></span></div>
                        <div class="pr-bar"><div class="pr-fill" style="width:{{ $ap }}%;background:linear-gradient(90deg,#22c55e,#86efac);"></div></div>
                    </div>
                    <div class="pr-row">
                        <div class="pr-meta"><span class="lbl">Inactive</span><span class="val">{{ $inactiveCompanies }}<span class="pct">({{ $ip }}%)</span></span></div>
                        <div class="pr-bar"><div class="pr-fill" style="width:{{ $ip }}%;background:linear-gradient(90deg,#ef4444,#fca5a5);"></div></div>
                    </div>
                    <div class="pr-row">
                        <div class="pr-meta"><span class="lbl">Pending</span><span class="val">{{ $pendingCompanies }}<span class="pct">({{ $pp }}%)</span></span></div>
                        <div class="pr-bar"><div class="pr-fill" style="width:{{ $pp }}%;background:linear-gradient(90deg,#f59e0b,#fcd34d);"></div></div>
                    </div>
                </div>

                {{-- Driver Status --}}
                <div class="ov-sec">
                    <div class="ov-ttl"><i class="ti ti-steering-wheel" style="color:#8b5cf6;font-size:14px;"></i>Driver Status</div>
                    @php
                        $dt  = max($totalDrivers,1);
                        $dap = round(($activeDrivers/$dt)*100);
                        $dip = round(($inactiveDrivers/$dt)*100);
                    @endphp
                    <div class="pr-row">
                        <div class="pr-meta"><span class="lbl">Active</span><span class="val">{{ $activeDrivers }}<span class="pct">({{ $dap }}%)</span></span></div>
                        <div class="pr-bar"><div class="pr-fill" style="width:{{ $dap }}%;background:linear-gradient(90deg,#3b82f6,#93c5fd);"></div></div>
                    </div>
                    <div class="pr-row">
                        <div class="pr-meta"><span class="lbl">Inactive</span><span class="val">{{ $inactiveDrivers }}<span class="pct">({{ $dip }}%)</span></span></div>
                        <div class="pr-bar"><div class="pr-fill" style="width:{{ $dip }}%;background:linear-gradient(90deg,#94a3b8,#cbd5e1);"></div></div>
                    </div>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection