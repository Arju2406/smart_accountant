@extends('layouts.admin_master')

@section('title','Job History')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}
.jh-page-anim { animation: fadeUp .35s ease both; }

.toast-container-custom {
    position: fixed; top: 20px; right: 20px;
    z-index: 9999; min-width: 300px;
}
@keyframes slideInRight {
    from { transform: translateX(120%); opacity: 0; }
    to   { transform: translateX(0);    opacity: 1; }
}
.toast-custom {
    animation: slideInRight .4s ease;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,.12);
}

/* Summary Pills */
.summary-pill {
    display: inline-flex; align-items: center; gap: 10px;
    background: #fff; border-radius: 10px;
    padding: 14px 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,.07);
    border: 1px solid #e9ecef; min-width: 160px;
}
.summary-pill .pill-icon {
    width: 40px; height: 40px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.summary-pill .pill-label {
    font-size: 11px; color: #9ca3af;
    text-transform: uppercase; letter-spacing: .5px;
}
.summary-pill .pill-value {
    font-size: 19px; font-weight: 700;
    color: #111827; line-height: 1;
}

/* Filter card */
.filter-card {
    background: #fff; border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,.07);
    border: 1px solid #e9ecef;
}

/* Badges */
.badge-completed {
    background: #f0fdf4; color: #15803d;
    font-weight: 700; padding: 3px 10px;
    border-radius: 20px; font-size: 13px;
    border: 1px solid #86efac; display: inline-block;
}
.badge-zero {
    background: #fef9c3; color: #854d0e;
    font-weight: 700; padding: 3px 10px;
    border-radius: 20px; font-size: 13px;
    border: 1px solid #fde68a; display: inline-block;
}

/* Table */
.jh-table th {
    font-size: 12px; text-transform: uppercase;
    letter-spacing: .4px; color: #6b7280;
    padding: 12px 16px;
}
.jh-table td { font-size: 13px; padding: 12px 16px; }

/* Pagination */
.pagination .page-link {
    font-size: 13px; border-radius: 7px !important; margin: 0 2px;
}
.pagination .page-item.active .page-link {
    background-color: #f59e0b; border-color: #f59e0b; color: #fff;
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

<div class="container-fluid jh-page-anim">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">Job History</h1>
            <p class="text-muted mb-0" style="font-size:13px;">Driver-wise attendance session records</p>
        </div>
    </div>

    {{-- Summary Pills --}}
    <div class="d-flex flex-wrap gap-3 mb-4">

        <div class="summary-pill">
            <div class="pill-icon" style="background:#fef9c3;">
                <i class="ti ti-list-numbers" style="color:#854d0e;"></i>
            </div>
            <div>
                <div class="pill-label">Total Records</div>
                <div class="pill-value">{{ number_format($totalRecords) }}</div>
            </div>
        </div>

        <div class="summary-pill">
            <div class="pill-icon" style="background:#f0fdf4;">
                <i class="ti ti-circle-check" style="color:#15803d;"></i>
            </div>
            <div>
                <div class="pill-label">Jobs Completed</div>
                <div class="pill-value">{{ number_format($totalJobsCompleted) }}</div>
            </div>
        </div>

        <div class="summary-pill">
            <div class="pill-icon" style="background:#eff6ff;">
                <i class="ti ti-clock" style="color:#1d4ed8;"></i>
            </div>
            <div>
                <div class="pill-label">Total Worked (hrs)</div>
                <div class="pill-value">{{ number_format($totalWorkedMinutes / 60, 1) }}</div>
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="filter-card p-3 mb-4">
        <form method="GET" action="{{ route('job_history.list') }}">
            <div class="row g-3 align-items-end">

                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label fw-semibold mb-1" style="font-size:12px;">Driver</label>
                    <select name="driver_id" class="form-select form-select-sm">
                        <option value="">All Drivers</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}"
                                {{ request('driver_id') == $driver->id ? 'selected' : '' }}>
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-md-2">
                    <label class="form-label fw-semibold mb-1" style="font-size:12px;">Start Date (From)</label>
                    <input type="text" name="start_date"
                           class="form-control form-control-sm jh-date"
                           placeholder="From date"
                           value="{{ request('start_date') }}"
                           autocomplete="off">
                </div>

                <div class="col-12 col-sm-6 col-md-2">
                    <label class="form-label fw-semibold mb-1" style="font-size:12px;">Start Date (To)</label>
                    <input type="text" name="end_date"
                           class="form-control form-control-sm jh-date"
                           placeholder="To date"
                           value="{{ request('end_date') }}"
                           autocomplete="off">
                </div>

                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-warning btn-sm text-white px-3 w-100">
                        <i class="ti ti-filter me-1"></i>Filter
                    </button>
                    <a href="{{ route('job_history.list') }}" class="btn btn-outline-secondary btn-sm px-3 w-100">
                        <i class="ti ti-refresh me-1"></i>Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 jh-table">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Driver</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Hours Worked</th>
                            <th>Jobs Completed</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sessions as $idx => $session)
                            <tr>
                                {{-- # --}}
                                <td class="ps-3 text-muted">
                                    {{ ($sessions->currentPage() - 1) * $sessions->perPage() + $idx + 1 }}
                                </td>

                                {{-- Driver --}}
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($session->profile_image)
                                            <img src="{{ asset('public/uploads/users/' . $session->profile_image) }}"
                                                 class="rounded-circle"
                                                 width="34" height="34"
                                                 style="object-fit:cover;flex-shrink:0;">
                                        @else
                                            <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center text-white fw-bold"
                                                 style="width:34px;height:34px;font-size:13px;flex-shrink:0;">
                                                {{ strtoupper(substr($session->driver_name ?? 'D', 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold" style="font-size:13px;">
                                                {{ $session->driver_name ?? '—' }}
                                            </div>
                                            <div class="text-muted" style="font-size:11px;">
                                                {{ $session->driver_mobile ?? '—' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Start Date (date field) --}}
                                <td>
                                    {{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}
                                </td>

                                {{-- End Date (clock_out_day) --}}
                                <td>
                                    @if($session->clock_out_day)
                                        {{ \Carbon\Carbon::parse($session->clock_out_day)->format('d M Y') }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                {{-- Hours Worked --}}
                                <td>
                                    @php
                                        $mins = (int)($session->worked_minutes ?? 0);
                                        $wh   = intdiv($mins, 60);
                                        $wm   = $mins % 60;
                                    @endphp
                                    @if($mins > 0)
                                        <span class="fw-semibold" style="color:#374151;">
                                            {{ $wh }}h {{ $wm }}m
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                {{-- Jobs Completed --}}
                                <td>
                                    @php $jc = (int)($session->job_completed ?? 0); @endphp
                                    @if($jc > 0)
                                        <span class="badge-completed">{{ number_format($jc) }}</span>
                                    @else
                                        <span class="badge-zero">0</span>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="ti ti-database-off"
                                       style="font-size:32px;display:block;margin-bottom:8px;opacity:.4;"></i>
                                    No job history records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($sessions->hasPages())
                <div class="d-flex justify-content-between align-items-center px-3 py-3 border-top"
                     style="background:#fafafa;border-radius:0 0 8px 8px;">
                    <div class="text-muted" style="font-size:12px;">
                        Showing {{ $sessions->firstItem() }}–{{ $sessions->lastItem() }}
                        of {{ $sessions->total() }} records
                    </div>
                    <div>
                        {{ $sessions->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @else
                <div class="px-3 py-2 border-top text-muted"
                     style="font-size:12px;background:#fafafa;">
                    {{ $sessions->total() }} record(s)
                </div>
            @endif

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
$(document).ready(function () {

    flatpickr('.jh-date', {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd M Y',
        maxDate: 'today',
        allowInput: false
    });

    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

});
</script>
@endpush