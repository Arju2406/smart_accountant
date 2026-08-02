@extends('layouts.admin_master')

@section('title', 'Leave Planner')

@push('styles')
<style>
@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }

.cal-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 6px;
    margin-top: 12px;
}
.cal-day-header {
    text-align: center;
    font-size: 11px;
    font-weight: 700;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: .5px;
    padding: 4px 0;
}
.cal-day {
    aspect-ratio: 1;
    border-radius: 8px;
    border: 1.5px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 500;
    color: #0f172a;
    cursor: pointer;
    transition: all .15s;
    user-select: none;
    position: relative;
}
.cal-day:hover:not(.cal-empty):not(.cal-past) {
    border-color: #3b82f6;
    background: #eff6ff;
    color: #1d4ed8;
}
.cal-day.cal-selected {
    background: #3b82f6;
    border-color: #3b82f6;
    color: #fff;
    font-weight: 700;
}
.cal-day.cal-selected:hover {
    background: #1d4ed8;
    border-color: #1d4ed8;
    color: #fff;
}
.cal-day.cal-today {
    border-color: #f59e0b;
    background: #fefce8;
    color: #d97706;
    font-weight: 700;
}
.cal-day.cal-today.cal-selected {
    background: #3b82f6;
    border-color: #3b82f6;
    color: #fff;
}
.cal-day.cal-today::after {
    content: '';
    position: absolute;
    bottom: 3px;
    left: 50%;
    transform: translateX(-50%);
    width: 4px; height: 4px;
    border-radius: 50%;
    background: #f59e0b;
}
.cal-day.cal-today.cal-selected::after {
    background: rgba(255,255,255,.7);
}
.cal-day.cal-past {
    opacity: .38;
    cursor: not-allowed;
    /* background: #f8fafc; */
}
.cal-day.cal-empty {
    border: none;
    cursor: default;
    background: transparent;
}
.counter-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #3b82f6;
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 13px;
    border-radius: 20px;
    transition: background .2s;
}
.counter-pill.zero {
    background: #e2e8f0;
    color: #94a3b8;
}
.legend-dot {
    width: 10px; height: 10px;
    border-radius: 3px;
    display: inline-block;
}
.month-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 22px 24px;
    height: 100%;
}
.month-title { font-size: 18px; font-weight: 700; color: #0f172a; }
.month-sub   { font-size: 12px; color: #94a3b8; margin-bottom: 0; }
.val-error {
    font-size: 11px;
    color: #dc2626;
    margin-top: 6px;
    display: none;
    align-items: center;
    gap: 4px;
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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">Leave Planner</h1>
            <p class="mb-0 text-muted" style="font-size:13px;">
                Select leave days for current and next month
            </p>
        </div>
        <div class="d-flex gap-3 align-items-center" style="font-size:12px;color:#64748b;">
            <span>
                <span class="legend-dot" style="background:#3b82f6;"></span>
                &nbsp;Selected
            </span>
            <span>
                <span class="legend-dot" style="background:#fefce8;border:1.5px solid #f59e0b;"></span>
                &nbsp;Today
            </span>
            <span>
                <span class="legend-dot" style="background:#f8fafc;border:1.5px solid #e2e8f0;opacity:.5;"></span>
                &nbsp;Past
            </span>
        </div>
    </div>

    {{-- ── Calendar Row ─────────────────────────────────── --}}
    <div class="row g-4">

        {{-- ── CURRENT MONTH ──────────────────────────────── --}}
        @php
            $cm         = \Carbon\Carbon::create($currentYear, $currentMonth, 1);
            $cmLabel    = $cm->format('F Y');
            $cmToday    = now()->format('Y-m-d');
            $cmStartDow = $cm->copy()->startOfMonth()->dayOfWeek;
            $cmDays     = $cm->daysInMonth;
        @endphp

        <div class="col-xl-6">
            <div class="month-card">

                <div class="d-flex align-items-start justify-content-between mb-1">
                    <div>
                        <div class="month-title">{{ $cmLabel }}</div>
                        <p class="month-sub">Current month</p>
                    </div>
                    <span class="counter-pill {{ count($currentDates) === 0 ? 'zero' : '' }}"
                          id="current-pill">
                        <i class="ti ti-calendar-check" style="font-size:13px;"></i>
                        <span id="current-count">{{ count($currentDates) }}</span>&nbsp;days selected
                    </span>
                </div>

                {{-- Calendar --}}
                <div class="cal-grid" id="cal-current">
                    @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $dh)
                        <div class="cal-day-header">{{ $dh }}</div>
                    @endforeach

                    @for($e = 0; $e < $cmStartDow; $e++)
                        <div class="cal-day cal-empty"></div>
                    @endfor

                    @for($d = 1; $d <= $cmDays; $d++)
                        @php
                            $dateStr  = $cm->copy()->day($d)->format('Y-m-d');
                            $isToday  = $dateStr === $cmToday;
                            $isPast   = $dateStr < $cmToday;
                            $isSelect = in_array($dateStr, $currentDates);
                            $cls      = 'cal-day';
                            if ($isPast)   $cls .= ' cal-past';
                            if ($isToday)  $cls .= ' cal-today';
                            if ($isSelect) $cls .= ' cal-selected';
                        @endphp
                        <div class="{{ $cls }}"
                             data-date="{{ $dateStr }}"
                             data-month="current"
                             onclick="{{ !$isPast ? 'toggleDay(this)' : '' }}">
                            {{ $d }}
                        </div>
                    @endfor
                </div>

                {{-- Validation Error --}}
                <div class="val-error" id="current-error">
                    <i class="ti ti-alert-circle" style="font-size:13px;"></i>
                    Please select at least 1 day before saving.
                </div>

                {{-- Actions --}}
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <button type="button" class="btn btn-outline-secondary btn-sm"
                        onclick="clearMonth('current')">
                        <i class="ti ti-x me-1"></i>Clear All
                    </button>
                    <button type="button" class="btn btn-primary btn-sm px-4"
                        onclick="savePlan('current')">
                        <i class="ti ti-device-floppy me-1"></i>Save Holiday
                    </button>
                </div>

                {{-- Hidden Form --}}
                <form id="form-current"
                      action="{{ route('manager.leave_planner_store') }}"
                      method="POST" style="display:none;">
                    @csrf
                    <input type="hidden" name="month" value="{{ $currentMonth }}">
                    <input type="hidden" name="year"  value="{{ $currentYear }}">
                    <div id="current-hidden-dates"></div>
                </form>

            </div>
        </div>

        {{-- ── NEXT MONTH ──────────────────────────────────── --}}
        @php
            $nm         = \Carbon\Carbon::create($nextYear, $nextMonth, 1);
            $nmLabel    = $nm->format('F Y');
            $nmStartDow = $nm->copy()->startOfMonth()->dayOfWeek;
            $nmDays     = $nm->daysInMonth;
        @endphp

        <div class="col-xl-6">
            <div class="month-card">

                <div class="d-flex align-items-start justify-content-between mb-1">
                    <div>
                        <div class="month-title">{{ $nmLabel }}</div>
                        <p class="month-sub">Next month</p>
                    </div>
                    <span class="counter-pill {{ count($nextDates) === 0 ? 'zero' : '' }}"
                          style="{{ count($nextDates) > 0 ? 'background:#16a34a;' : '' }}"
                          id="next-pill">
                        <i class="ti ti-calendar-plus" style="font-size:13px;"></i>
                        <span id="next-count">{{ count($nextDates) }}</span>&nbsp;days selected
                    </span>
                </div>

                {{-- Calendar --}}
                <div class="cal-grid" id="cal-next">
                    @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $dh)
                        <div class="cal-day-header">{{ $dh }}</div>
                    @endforeach

                    @for($e = 0; $e < $nmStartDow; $e++)
                        <div class="cal-day cal-empty"></div>
                    @endfor

                    @for($d = 1; $d <= $nmDays; $d++)
                        @php
                            $dateStr  = $nm->copy()->day($d)->format('Y-m-d');
                            $isSelect = in_array($dateStr, $nextDates);
                            $cls      = 'cal-day';
                            if ($isSelect) $cls .= ' cal-selected';
                        @endphp
                        <div class="{{ $cls }}"
                             data-date="{{ $dateStr }}"
                             data-month="next"
                             onclick="toggleDay(this)">
                            {{ $d }}
                        </div>
                    @endfor
                </div>

                {{-- Validation Error --}}
                <div class="val-error" id="next-error">
                    <i class="ti ti-alert-circle" style="font-size:13px;"></i>
                    Please select at least 1 day before saving.
                </div>

                {{-- Actions --}}
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <button type="button" class="btn btn-outline-secondary btn-sm"
                        onclick="clearMonth('next')">
                        <i class="ti ti-x me-1"></i>Clear All
                    </button>
                    <button type="button" class="btn btn-success btn-sm px-4"
                        onclick="savePlan('next')">
                        <i class="ti ti-device-floppy me-1"></i>Save Holiday
                    </button>
                </div>

                {{-- Hidden Form --}}
                <form id="form-next"
                      action="{{ route('manager.leave_planner_store') }}"
                      method="POST" style="display:none;">
                    @csrf
                    <input type="hidden" name="month" value="{{ $nextMonth }}">
                    <input type="hidden" name="year"  value="{{ $nextYear }}">
                    <div id="next-hidden-dates"></div>
                </form>

            </div>
        </div>

    </div>

    {{-- ── Summary Row ───────────────────────────────────── --}}
    <div class="row g-3 mt-2">

        {{-- Current Month Summary --}}
        <div class="col-md-6">
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px 20px;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-bold" style="font-size:13px;">
                        <i class="ti ti-calendar me-1 text-primary"></i>
                        {{ $cmLabel }} — Saved Plan
                    </span>
                    @if($currentPlan && count($currentDates) > 0)
                        <span style="background:#dcfce7;color:#166534;font-size:11px;padding:2px 9px;border-radius:10px;font-weight:600;">
                            {{ count($currentDates) }} days saved
                        </span>
                    @else
                        <span style="background:#f1f5f9;color:#94a3b8;font-size:11px;padding:2px 9px;border-radius:10px;font-weight:600;">
                            Not set
                        </span>
                    @endif
                </div>
                @if($currentPlan && count($currentDates) > 0)
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($currentDates as $date)
                        <span style="background:#dbeafe;color:#1d4ed8;font-size:11px;padding:2px 9px;border-radius:8px;font-weight:500;">
                            {{ \Carbon\Carbon::parse($date)->format('d M') }}
                        </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0" style="font-size:12px;">
                        No leave days planned for this month yet.
                    </p>
                @endif
            </div>
        </div>

        {{-- Next Month Summary --}}
        <div class="col-md-6">
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px 20px;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-bold" style="font-size:13px;">
                        <i class="ti ti-calendar-plus me-1 text-success"></i>
                        {{ $nmLabel }} — Saved Plan
                    </span>
                    @if($nextPlan && count($nextDates) > 0)
                        <span style="background:#dcfce7;color:#166534;font-size:11px;padding:2px 9px;border-radius:10px;font-weight:600;">
                            {{ count($nextDates) }} days saved
                        </span>
                    @else
                        <span style="background:#f1f5f9;color:#94a3b8;font-size:11px;padding:2px 9px;border-radius:10px;font-weight:600;">
                            Not set
                        </span>
                    @endif
                </div>
                @if($nextPlan && count($nextDates) > 0)
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($nextDates as $date)
                        <span style="background:#dcfce7;color:#166534;font-size:11px;padding:2px 9px;border-radius:8px;font-weight:500;">
                            {{ \Carbon\Carbon::parse($date)->format('d M') }}
                        </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0" style="font-size:12px;">
                        No leave days planned for next month yet.
                    </p>
                @endif
            </div>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
// ── Toggle day ────────────────────────────────────────────
function toggleDay(el) {
    if (el.classList.contains('cal-past') ||
        el.classList.contains('cal-empty')) return;

    el.classList.toggle('cal-selected');
    updateCounter(el.dataset.month);

    // Hide error when user selects something
    const count = getCount(el.dataset.month);
    if (count > 0) {
        document.getElementById(el.dataset.month + '-error').style.display = 'none';
    }
}

// ── Get selected count ────────────────────────────────────
function getCount(month) {
    return document.querySelectorAll(
        '#cal-' + month + ' .cal-day.cal-selected'
    ).length;
}

// ── Update counter pill ───────────────────────────────────
function updateCounter(month) {
    const count = getCount(month);
    const pill  = document.getElementById(month + '-pill');
    const span  = document.getElementById(month + '-count');

    span.textContent = count;

    if (count === 0) {
        pill.classList.add('zero');
        pill.style.background = '';
    } else {
        pill.classList.remove('zero');
        pill.style.background = month === 'next' ? '#16a34a' : '#3b82f6';
    }
}

// ── Clear all selections ──────────────────────────────────
function clearMonth(month) {
    document.querySelectorAll(
        '#cal-' + month + ' .cal-day.cal-selected'
    ).forEach(el => el.classList.remove('cal-selected'));
    updateCounter(month);
    document.getElementById(month + '-error').style.display = 'none';
}

// ── Validate + submit ─────────────────────────────────────
function savePlan(month) {
    const count    = getCount(month);
    const errorEl  = document.getElementById(month + '-error');

    // Validation
    // if (count === 0) {
    //     errorEl.style.display = 'flex';
    //     return;
    // }

    errorEl.style.display = 'none';

    // Collect selected dates
    const selected = [];
    document.querySelectorAll(
        '#cal-' + month + ' .cal-day.cal-selected'
    ).forEach(el => {
        if (el.dataset.date) selected.push(el.dataset.date);
    });

    // Build hidden inputs
    const container = document.getElementById(month + '-hidden-dates');
    container.innerHTML = '';
    selected.forEach(function(date) {
        const inp = document.createElement('input');
        inp.type  = 'hidden';
        inp.name  = 'leave_dates[]';
        inp.value = date;
        container.appendChild(inp);
    });

    // Submit
    document.getElementById('form-' + month).submit();
}

// ── Auto-dismiss toasts ───────────────────────────────────
setTimeout(function () {
    document.querySelectorAll('.toast-container-custom .alert').forEach(function (el) {
        el.style.transition = 'opacity .5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    });
}, 4000);
</script>
@endpush