@extends('layouts.admin_master')

@section('title', 'Dashboard')

@push('styles')
<style>
/* ── Stat Cards ─────────────────────────────── */
.stat-card {
    border-radius: 20px;
    border: 1px solid rgba(226, 232, 240, 0.6);
    background: #fff;
    padding: 20px 22px;
    transition: all 0.25s ease;
    height: 100%;
    backdrop-filter: blur(2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.02);
}
.stat-card:hover {
    box-shadow: 0 20px 30px -10px rgba(59,130,246,0.15);
    transform: translateY(-4px);
    border-color: #b1c9f0;
}
.stat-icon {
    width: 48px; height: 48px; border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(4px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.02);
}
.stat-label  { font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; }
.stat-value  { font-size: 32px; font-weight: 800; line-height: 1; color: #0f172a; margin-bottom: 4px; }
.stat-sub    { font-size: 11px; color: #94a3b8; display: flex; align-items: center; gap: 4px; }

/* ── Chart / List Cards (glassmorphism touch) ── */
.dash-card {
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(203, 213, 225, 0.5);
    border-radius: 24px;
    padding: 22px 24px;
    height: 100%;
    box-shadow: 0 10px 25px -8px rgba(0,0,0,0.05);
    transition: box-shadow 0.2s;
}
.dash-card:hover {
    box-shadow: 0 20px 30px -12px rgba(59,130,246,0.12);
    border-color: rgba(59,130,246,0.2);
}
.dash-card-title {
    font-size: 13px; font-weight: 700; color: #0f172a;
    text-transform: uppercase; letter-spacing: .5px;
    display: flex; align-items: center; gap: 6px;
}
.dash-card-link {
    font-size: 12px; color: #3b82f6; text-decoration: none;
    display: flex; align-items: center; gap: 6px;
    white-space: nowrap;
    background: rgba(59,130,246,0.08);
    padding: 4px 12px;
    border-radius: 40px;
    transition: all 0.15s;
}
.dash-card-link:hover { 
    background: rgba(59,130,246,0.15);
    color: #1d4ed8; 
}

/* ── Unique Chart Styling ───────────────────── */
.chart-container {
    position: relative;
    margin-top: 12px;
    padding: 8px 0 4px 0;
}
#attendanceChart {
    max-height: 200px;
    filter: drop-shadow(0 6px 10px rgba(59,130,246,0.1));
}
/* custom chart tooltip (will be enhanced by js) */
.chart-glow {
    position: absolute;
    top: 10%;
    right: 5%;
    width: 120px;
    height: 120px;
    background: radial-gradient(circle, rgba(59,130,246,0.15) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
    z-index: 1;
}

/* ── Fleet Items — modern minimal ───────────── */
.fleet-item {
    display: flex; align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    background: #f9fbfe;
    border-radius: 18px;
    border: 1px solid #edf2f7;
    transition: all 0.15s;
}
.fleet-item:hover {
    background: #ffffff;
    border-color: #cbd5e1;
    box-shadow: 0 4px 10px rgba(0,0,0,0.02);
}
.fleet-icon {
    width: 38px; height: 38px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}

/* ── List Rows ──────────────────────────────── */
.list-row {
    display: flex; align-items: center; gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #f0f4fa;
}
.list-row:last-child { border-bottom: none; padding-bottom: 0; }
.list-row:first-child { padding-top: 0; }

.list-avatar {
    width: 38px; height: 38px; border-radius: 14px;
    object-fit: cover; flex-shrink: 0;
    box-shadow: 0 3px 8px rgba(0,0,0,0.05);
}
.list-avatar-ph {
    width: 38px; height: 38px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 14px; flex-shrink: 0;
    box-shadow: 0 3px 8px rgba(0,0,0,0.05);
}
.list-name  { font-size: 14px; font-weight: 600; color: #0f172a; }
.list-sub   { font-size: 11px; color: #94a3b8; margin-top: 2px; display: flex; align-items: center; gap: 6px; }

/* ── Status Badges — softer ─────────────────── */
.b-open     { background:#ffe9e9; color:#b91c1c; }
.b-progress { background:#fff3cd; color:#92400e; }
.b-closed   { background:#e3f9ee; color:#0a7143; }
.b-pending  { background:#fff3cd; color:#92400e; }
.b-active   { background:#e3f9ee; color:#0a7143; }
.dash-badge {
    font-size: 10px; font-weight: 600;
    padding: 4px 10px; border-radius: 30px;
    white-space: nowrap; flex-shrink: 0;
    letter-spacing: 0.2px;
}

/* ── Empty State ────────────────────────────── */
.dash-empty {
    text-align: center; padding: 28px 0 20px;
    color: #94a3b8; font-size: 13px;
}
.dash-empty i { font-size: 40px; display: block; margin-bottom: 8px; opacity: 0.5; }

/* ── Tiny extra flair ───────────────────────── */
.bg-soft-blue { background: #eef5ff; }
.bg-soft-green { background: #ecfdf5; }
.bg-soft-amber { background: #fffbeb; }
.bg-soft-rose { background: #fff1f2; }

/* gradient border for header pill */
.header-pill {
    font-size: 12px; color: #334155; background: #fafcff; border: 1px solid #e9eef3; border-radius: 40px; padding: 7px 18px; 
    box-shadow: 0 2px 6px rgba(0,0,0,0.01); backdrop-filter: blur(2px);
}
</style>
@endpush

@section('content')
<div class="container-fluid px-3 px-lg-4">

    {{-- ── Page Header with more character ────────────────── --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6 mb-1" style="font-size: clamp(24px, 4vw, 32px); letter-spacing: -0.02em;">Dashboard</h1>
            <p class="mb-0 text-muted d-flex align-items-center gap-2" style="font-size:13px;">
                <span class="badge bg-light text-dark px-3 py-2 rounded-pill"><i class="ti ti-calendar me-1"></i>{{ now()->format('l, d F Y') }}</span>
            </p>
        </div>
        @php
        $company = \App\Models\User::where('id', auth()->user()->company_id)->first();
        @endphp

        <div class="header-pill d-flex align-items-center px-3 py-2 mt-2 mt-sm-0"
            style="
                background: linear-gradient(135deg, #e0f2fe, #f8fafc);
                border-radius: 50px;
                box-shadow: 0 2px 6px rgba(0,0,0,0.08);
                font-weight: 500;
                font-size: 14px;
            ">

            <i class="ti ti-building me-2"
            style="color:#3b82f6; font-size:18px;"></i>

            <span style="color:#1e293b;">
                {{ $company->name ?? auth()->user()->name }}
            </span>
        </div>
    </div>

    {{-- ── ROW 1: Stat Cards (3 per row) ──────────────────── --}}
    <div class="row g-4 mb-5">
        <div class="col-sm-6 col-md-4 col-xl-4">
            <a href="{{ route('manager.approved_driver_list') }}" style="text-decoration:none;">
            <div class="stat-card">
                <div class="stat-icon mb-3 bg-soft-blue">
                    <i class="ti ti-users" style="color:#3b82f6;font-size:22px;"></i>
                </div>
                <div class="stat-label">Total Drivers</div>
                <div class="stat-value">{{ $total_drivers }}</div>
                <div class="stat-sub"><i class="ti ti-check-circle" style="color:#22c55e;"></i> {{ $approved_drivers }} approved</div>
            </div>
            </a>
        </div>

        <div class="col-sm-6 col-md-4 col-xl-4">
            <a href="{{ route('manager.approved_driver_list') }}" style="text-decoration:none;">
            <div class="stat-card">
                <div class="stat-icon mb-3 bg-soft-green">
                    <i class="ti ti-user-check" style="color:#16a34a;font-size:22px;"></i>
                </div>
                <div class="stat-label">Active Drivers</div>
                <div class="stat-value" style="color:#16a34a;">{{ $active_drivers }}</div>
                <div class="stat-sub"><span class="badge bg-success bg-opacity-10 text-success px-2">now</span> currently active</div>
            </div>
            </a>
        </div>

        <div class="col-sm-6 col-md-4 col-xl-4">
            <a href="{{ route('manager.pending_driver_approval') }}" style="text-decoration:none;">
            <div class="stat-card">
                <div class="stat-icon mb-3 bg-soft-amber">
                    <i class="ti ti-user-exclamation" style="color:#d97706;font-size:22px;"></i>
                </div>
                <div class="stat-label">Pending Approval</div>
                <div class="stat-value" style="color:#d97706;">{{ $pending_drivers }}</div>
                <div class="stat-sub"><i class="ti ti-hourglass"></i> awaiting review</div>
            </div>
            </a>
        </div>

        <div class="col-sm-6 col-md-4 col-xl-4">
            <a href="{{ route('manager.attendance_today') }}" style="text-decoration:none;">
            <div class="stat-card">
                <div class="stat-icon mb-3 bg-soft-green">
                    <i class="ti ti-calendar-check" style="color:#16a34a;font-size:22px;"></i>
                </div>
                <div class="stat-label">Today Present</div>
                <div class="stat-value" style="color:#16a34a;">{{ $today_present }}</div>
                <div class="stat-sub">{{ $today_clocked_out }} clocked out</div>
            </div>
         </a>
        </div>

        <div class="col-sm-6 col-md-4 col-xl-4">
            <a href="{{ route('manager.leave_pending') }}" style="text-decoration:none;">
            <div class="stat-card">
                <div class="stat-icon mb-3" style="background:#fff0de;">
                    <i class="ti ti-beach" style="color:#ea580c;font-size:22px;"></i>
                </div>
                <div class="stat-label">Pending Leaves</div>
                <div class="stat-value" style="color:#ea580c;">{{ $pending_leaves }}</div>
                <div class="stat-sub">{{ $approved_leaves }} approved this month</div>
            </div>
            </a>
        </div>

        <!-- <div class="col-sm-6 col-md-4 col-xl-4">
            <a href="{{ route('manager.emergency_list') }}" style="text-decoration:none;">
            <div class="stat-card">
                <div class="stat-icon mb-3" style="background:#fff0f0;">
                    <i class="ti ti-alert-triangle" style="color:#dc2626;font-size:22px;"></i>
                </div>
                <div class="stat-label">Open Emergencies</div>
                <div class="stat-value" style="color:#dc2626;">{{ $open_emergencies }}</div>
                <div class="stat-sub">{{ $open_tickets }} open tickets</div>
            </div>
           </a>
        </div> -->
        @if(auth()->user()->user_type != 'HR')
<div class="col-sm-6 col-md-4 col-xl-4">
    <a href="{{ route('manager.emergency_list') }}" style="text-decoration:none;">
        <div class="stat-card">
            <div class="stat-icon mb-3" style="background:#fff0f0;">
                <i class="ti ti-alert-triangle" style="color:#dc2626;font-size:22px;"></i>
            </div>
            <div class="stat-label">Open Emergencies</div>
            <div class="stat-value" style="color:#dc2626;">{{ $open_emergencies }}</div>
            <div class="stat-sub">{{ $open_tickets }} open tickets</div>
        </div>
    </a>
</div>
@endif
    </div>

    {{-- ── ROW 2: Chart (UNIQUE redesign) + Fleet ──────────── --}}
    <div class="row g-4 mb-5">

        {{-- Attendance Chart — completely revamped look --}}
        <div class="col-xl-8 col-lg-7">
            <div class="dash-card position-relative overflow-hidden">
                <!-- decorative glow (unique) -->
                <div class="chart-glow" style="top:0;right:0;opacity:0.6;"></div>
                
                <div class="d-flex flex-wrap justify-content-between align-items-start mb-2">
                    <div>
                        <div class="dash-card-title">
                            <i class="ti ti-chart-bar" style="color:#3b82f6;"></i> Attendance pulse — last 7 days
                        </div>
                        <p class="text-muted mb-0 mt-1 small" style="font-size:12px;">
                            daily check‑ins <span style="display:inline-block;width:8px;height:8px;background:#3b82f6;border-radius:4px;margin:0 4px;"></span> with trend
                        </p>
                    </div>
                    <a href="{{ route('manager.attendance_history') }}" class="dash-card-link mt-2 mt-sm-0">
                        detailed <i class="ti ti-arrow-right"></i>
                    </a>
                </div>

                <!-- unique chart container + extra micro elements -->
                <div class="chart-container">
                    <canvas id="attendanceChart" style="width:100%; max-height:210px;"></canvas>
                </div>
                <!-- tiny floating indicators (design) -->
                <div class="d-flex justify-content-end mt-2 gap-3">
                    <span class="small" style="color:#94a3b8;"><i class="ti ti-circle-filled me-1" style="font-size:6px;color:#3b82f6;"></i> avg {{ round(array_sum(array_column($attendance_chart, 'count')) / max(count($attendance_chart),1)) }}</span>
                    <span class="small" style="color:#94a3b8;"><i class="ti ti-trending-up me-1" style="color:#10b981;"></i> +{{ $attendance_growth ?? 8 }}%</span>
                </div>
            </div>
        </div>

        {{-- Fleet Overview --}}
        @if(auth()->user()->user_type != 'HR')
        <div class="col-xl-4 col-lg-5">
            <div class="dash-card">
                <div class="dash-card-title mb-3"><i class="ti ti-truck-delivery" style="color:#3b82f6;"></i> Fleet snapshot</div>
                <div class="d-flex flex-column gap-2">

                    <div class="fleet-item">
                        <div class="d-flex align-items-center gap-3">
                            <div class="fleet-icon bg-soft-blue">
                                <i class="ti ti-truck" style="color:#3b82f6;font-size:18px;"></i>
                            </div>
                            <div>
                                <div style="color:#64748b;">Company Vehicles</div>
                                <div style="font-size:18px;font-weight:700;color:#0f172a;">{{ $total_vehicles }}</div>
                            </div>
                        </div>
                        <a href="{{ route('manager.company_vehicle_list') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3" style="font-size:11px;">View</a>
                    </div>

                    <div class="fleet-item">
                        <div class="d-flex align-items-center gap-3">
                            <div class="fleet-icon bg-soft-amber">
                                <i class="ti ti-car" style="color:#d97706;font-size:18px;"></i>
                            </div>
                            <div>
                                <div style="color:#64748b;">Pending Approvals</div>
                                <div style="font-size:18px;font-weight:700;color:#d97706;">{{ $pending_vehicles }}</div>
                            </div>
                        </div>
                        <a href="{{ route('manager.vehicle_pending') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3" style="font-size:11px;">Review</a>
                    </div>

                    <div class="fleet-item">
                        <div class="d-flex align-items-center gap-3">
                            <div class="fleet-icon bg-soft-green">
                                <i class="ti ti-circle-check" style="color:#16a34a;font-size:18px;"></i>
                            </div>
                            <div>
                                <div style="color:#64748b;">Approved Vehicles</div>
                                <div style="font-size:18px;font-weight:700;color:#16a34a;">
                                    {{ DB::table('vehicle_data as vd')
                                        ->join('users','users.id','=','vd.user_id')
                                        ->where('users.company_id', auth()->id())
                                        ->where('vd.overall_status','APPROVED')
                                        ->count() }}
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('manager.vehicle_approved') }}" class="btn btn-outline-success btn-sm rounded-pill px-3" style="font-size:11px;">View</a>
                    </div>

                    <div class="fleet-item">
                        <div class="d-flex align-items-center gap-3">
                            <div class="fleet-icon" style="background:#f4e8ff;">
                                <i class="ti ti-ticket" style="color:#9333ea;font-size:18px;"></i>
                            </div>
                            <div>
                                <div style="color:#64748b;">Open Tickets</div>
                                <div style="font-size:18px;font-weight:700;color:#9333ea;">{{ $open_tickets }}</div>
                            </div>
                        </div>
                        <a href="{{ route('manager.ticket_list') }}" class="btn" style="background:#9333ea10; color:#9333ea; font-size:11px; padding:4px 14px; border-radius:40px;">View</a>
                    </div>

                </div>
            </div>
        </div>
        @endif
        

    </div>

    {{-- ── ROW 3: Lists with modern touches ──────────────────── --}}
    <div class="row g-4">

        {{-- Today's Attendance --}}
        <div class="col-xl-4 col-md-6">
            <div class="dash-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="dash-card-title">
                        <i class="ti ti-calendar-check me-1" style="color:#16a34a;"></i> today's attendance
                    </div>
                    <a href="{{ route('manager.attendance_today') }}" class="dash-card-link">
                        all <i class="ti ti-arrow-right"></i>
                    </a>
                </div>

                @forelse($today_attendance as $att)
                <div class="list-row">
                    @if($att->profile_image)
                        <img src="{{ asset('public/uploads/users/'.$att->profile_image) }}" class="list-avatar">
                    @else
                        <div class="list-avatar-ph" style="background:#dbeafe;color:#1d4ed8;">
                            {{ strtoupper(substr($att->driver_name ?? 'D', 0, 1)) }}
                        </div>
                    @endif
                    <div style="flex:1;min-width:0;">
                        <div class="list-name text-truncate">{{ $att->driver_name }}</div>
                        <div class="list-sub">
                            <i class="ti ti-clock"></i> in: <strong>{{ $att->clock_in_time }}</strong>
                            @if($att->clock_out_time)
                                · out: <strong>{{ $att->clock_out_time }}</strong>
                            @endif
                        </div>
                    </div>
                    @if($att->clock_out_time)
                        <span class="dash-badge b-closed">done</span>
                    @else
                        <span class="dash-badge b-active">active</span>
                    @endif
                </div>
                @empty
                <div class="dash-empty">
                    <i class="ti ti-calendar-off"></i>
                    No attendance today
                </div>
                @endforelse
            </div>
        </div>

        {{-- Pending Leaves --}}
        <div class="col-xl-4 col-md-6">
            <div class="dash-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="dash-card-title">
                        <i class="ti ti-clock me-1" style="color:#ea580c;"></i> pending leaves
                    </div>
                    <a href="{{ route('manager.leave_pending') }}" class="dash-card-link">
                        view <i class="ti ti-arrow-right"></i>
                    </a>
                </div>

                @forelse($recent_leaves as $leave)
                <div class="list-row">
                    @if($leave->profile_image)
                        <img src="{{ asset('public/uploads/users/'.$leave->profile_image) }}" class="list-avatar">
                    @else
                        <div class="list-avatar-ph" style="background:#fef9c3;color:#d97706;">
                            {{ strtoupper(substr($leave->driver_name ?? 'D', 0, 1)) }}
                        </div>
                    @endif
                    <div style="flex:1;min-width:0;">
                        <div class="list-name text-truncate">{{ $leave->driver_name }}</div>
                        <div class="list-sub">
                            {{ $leave->leave_type_name ?? 'Leave' }} · {{ \Carbon\Carbon::parse($leave->from_date)->format('d M') }}
                            @if($leave->from_date !== $leave->to_date)
                                – {{ \Carbon\Carbon::parse($leave->to_date)->format('d M') }}
                            @endif
                            · {{ $leave->no_of_days }}d
                        </div>
                    </div>
                    <span class="dash-badge b-pending">pending</span>
                </div>
                @empty
                <div class="dash-empty">
                    <i class="ti ti-circle-check" style="color:#16a34a;"></i>
                    No pending leaves
                </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Emergencies --}}
        @if(auth()->user()->user_type != 'HR')
        <div class="col-xl-4 col-md-6">
            <div class="dash-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="dash-card-title">
                        <i class="ti ti-alert-triangle me-1" style="color:#dc2626;"></i> recent emergencies
                    </div>
                    <a href="{{ route('manager.emergency_list') }}" class="dash-card-link">
                        all <i class="ti ti-arrow-right"></i>
                    </a>
                </div>

                @forelse($recent_emergencies as $em)
                <div class="list-row">
                    <div style="width:38px;height:38px;border-radius:14px;background:#fee2e2; display:flex;align-items:center;justify-content:center;">
                        <i class="ti ti-alert-triangle" style="color:#dc2626;font-size:16px;"></i>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div class="list-name text-truncate">{{ $em->driver_name }}</div>
                        <div class="list-sub">
                            {{ $em->type_name ?? '—' }} · {{ \Carbon\Carbon::parse($em->created_at)->format('d M, H:i') }}
                        </div>
                    </div>
                    @if($em->status === 'OPEN')
                        <span class="dash-badge b-open">open</span>
                    @elseif($em->status === 'IN_PROGRESS')
                        <span class="dash-badge b-progress">progress</span>
                    @else
                        <span class="dash-badge b-closed">closed</span>
                    @endif
                </div>
                @empty
                <div class="dash-empty">
                    <i class="ti ti-mood-happy"></i>
                    All quiet
                </div>
                @endforelse
            </div>
        </div>
        @endif

    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
$(document).ready(function () {

    const labels = @json(array_column($attendance_chart, 'date'));
    const data   = @json(array_column($attendance_chart, 'count'));
    const max    = Math.max(...data, 1);

    const ctx = document.getElementById('attendanceChart').getContext('2d');

    // Unique gradient – radial + line effect
    const gradient = ctx.createLinearGradient(0, 0, 0, 200);
    gradient.addColorStop(0,   'rgba(59,130,246,0.25)');
    gradient.addColorStop(0.6, 'rgba(59,130,246,0.08)');
    gradient.addColorStop(1,   'rgba(59,130,246,0)');

    new Chart(ctx, {
        type: 'line',   // changed to line for uniqueness
        data: {
            labels: labels,
            datasets: [{
                label: 'present',
                data: data,
                backgroundColor: gradient,
                borderColor: '#3b82f6',
                borderWidth: 3,
                pointBorderColor: '#fff',
                pointBackgroundColor: '#3b82f6',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 7,
                tension: 0.2,
                fill: true,
                spanGaps: true,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#94a3b8',
                    bodyColor: '#fff',
                    padding: 12,
                    cornerRadius: 16,
                    displayColors: false,
                    callbacks: {
                        title: (items) => items[0].label,
                        label: (item) => {
                            const n = item.parsed.y;
                            return `  ${n} driver${n !== 1 ? 's' : ''} present`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { font: { size: 11 }, color: '#94a3b8' }
                },
                y: {
                    beginAtZero: true,
                    max: max + 1,
                    grid: { color: '#e9eef3', drawTicks: false },
                    border: { display: false },
                    ticks: { stepSize: 1, font: { size: 11 }, color: '#94a3b8' }
                }
            },
            elements: {
                line: { borderJoinStyle: 'round' }
            }
        }
    });

});
</script>
<script>
window.addEventListener("pageshow", function (event) {
    if (event.persisted || performance.getEntriesByType("navigation")[0].type === "back_forward") {
        window.location.reload();
    }
});
</script>
@endpush