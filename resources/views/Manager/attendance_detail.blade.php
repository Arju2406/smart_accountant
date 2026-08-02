@extends('layouts.admin_master')
@section('title', 'Attendance Detail')

@push('styles')
<style>
.att-wrap { max-width:1100px; }

/* Driver card */
.driver-card   { background:var(--bs-body-bg,#fff); border:1px solid rgba(0,0,0,.08); border-radius:14px; }
.driver-body   { padding:24px 20px; }
.d-avatar-lg   { width:72px; height:72px; border-radius:50%; object-fit:cover; }
.d-avatar-init { width:72px; height:72px; border-radius:50%; background:#fef3c7; display:flex; align-items:center; justify-content:center; font-size:28px; font-weight:700; color:#d97706; }
.status-pill   { display:inline-flex; align-items:center; gap:6px; padding:5px 14px; border-radius:20px; font-size:12px; font-weight:600; }
.status-pill.in  { background:#dcfce7; color:#166534; }
.status-pill.out { background:#fee2e2; color:#991b1b; }
.pulse-dot { width:8px; height:8px; border-radius:50%; background:currentColor; animation:pdot 1.6s ease-in-out infinite; }
@keyframes pdot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.4;transform:scale(.65)} }
.meta-row { display:flex; align-items:center; gap:7px; font-size:13px; color:#6b7280; }
.thin-hr  { border:none; border-top:1px solid rgba(0,0,0,.07); margin:14px 0; }
.kv-grid  { display:grid; grid-template-columns:1fr 1fr; gap:8px; }
.kv-cell  { background:#f9fafb; border-radius:8px; padding:10px 12px; }
.kv-lbl   { font-size:11px; color:#9ca3af; margin-bottom:2px; letter-spacing:.3px; text-transform:uppercase; }
.kv-val   { font-size:14px; font-weight:600; color:#111827; }

/* Log panel */
.log-panel        { background:var(--bs-body-bg,#fff); border:1px solid rgba(0,0,0,.08); border-radius:14px; overflow:hidden; }
.log-panel-header { padding:14px 20px; border-bottom:1px solid rgba(0,0,0,.07); display:flex; align-items:center; justify-content:space-between; }
.sess-badge       { background:#ede9fe; color:#4f46e5; font-size:12px; font-weight:600; padding:3px 12px; border-radius:20px; }

/* Session card */
.sess-card { border:1px solid rgba(0,0,0,.08); border-radius:12px; overflow:hidden; transition:box-shadow .18s; }
.sess-card:hover { box-shadow:0 4px 18px rgba(0,0,0,.07); }

.sess-hdr  { padding:11px 16px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; background:#fafafa; border-bottom:1px solid rgba(0,0,0,.06); }
.sess-num  { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.6px; color:#6366f1; }
.dur-chip  { display:inline-flex; align-items:center; gap:4px; font-size:12px; font-weight:600; color:#4f46e5; background:#ede9fe; padding:3px 10px; border-radius:12px; }
.open-pill { background:#fef3c7; color:#92400e; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; display:inline-flex; align-items:center; gap:5px; }
.done-pill { background:#f3f4f6; color:#6b7280; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }

.sess-body { padding:14px 16px; }

/* Clock blocks */
.clock-row   { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
@media(max-width:576px){ .clock-row { grid-template-columns:1fr; } }

.clock-block { background:#f9fafb; border-radius:10px; padding:13px 14px; border-left:3px solid #e5e7eb; }
.clock-block.cin  { border-left-color:#16a34a; }
.clock-block.cout { border-left-color:#dc2626; }

.cb-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; margin-bottom:6px; display:flex; align-items:center; gap:5px; }
.cin  .cb-label { color:#16a34a; }
.cout .cb-label { color:#dc2626; }
.cb-time  { font-size:20px; font-weight:700; color:#111827; line-height:1.1; margin-bottom:5px; }
.cb-loc   { font-size:12px; color:#6b7280; display:flex; align-items:flex-start; gap:4px; }
.cb-loc span { overflow:hidden; text-overflow:ellipsis; max-width:190px; }
.cb-coords { font-size:10px; color:#c4c9d4; margin-top:2px; }
.cb-photo  { margin-top:10px; }
.photo-thumb { width:52px; height:40px; border-radius:7px; object-fit:cover; cursor:pointer; border:1.5px solid rgba(0,0,0,.1); transition:transform .18s,box-shadow .18s; }
.photo-thumb:hover { transform:scale(1.08); box-shadow:0 4px 12px rgba(0,0,0,.15); }
.no-photo-lbl { font-size:11px; color:#d1d5db; font-style:italic; }

/* Active placeholder */
.active-ph { background:#fffbeb; border:1.5px dashed #fcd34d; border-radius:10px; padding:20px 14px; text-align:center; display:flex; flex-direction:column; align-items:center; justify-content:center; }

/* Cash row – inside each session card */
.sess-cash { display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-top:12px; padding-top:12px; border-top:1px solid rgba(0,0,0,.06); }
@media(max-width:480px){ .sess-cash { grid-template-columns:1fr 1fr; } }

.cash-cell { border:1px solid rgba(0,0,0,.07); border-radius:9px; padding:10px 12px; background:#fff; }
.cash-lbl  { font-size:11px; color:#9ca3af; text-transform:uppercase; letter-spacing:.3px; margin-bottom:3px; display:flex; align-items:center; gap:4px; }
.cash-val  { font-size:17px; font-weight:700; }
.cash-val.green  { color:#16a34a; }
.cash-val.amber  { color:#d97706; }
.cash-val.indigo { color:#4f46e5; }

/* Map */
.map-card        { background:var(--bs-body-bg,#fff); border:1px solid rgba(0,0,0,.08); border-radius:14px; overflow:hidden; }
.map-card-header { padding:14px 20px; border-bottom:1px solid rgba(0,0,0,.07); display:flex; align-items:center; gap:8px; font-weight:600; font-size:14px; }

/* Lightbox */
#lb { display:none; position:fixed; inset:0; background:rgba(0,0,0,.88); z-index:9999; align-items:center; justify-content:center; cursor:zoom-out; }
#lb img { max-width:90vw; max-height:90vh; border-radius:12px; }
</style>
@endpush

@section('content')
<div class="container-fluid att-wrap">

    {{-- Header --}}
    <div class="d-flex align-items-start justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1" style="font-size:12px">
                    <li class="breadcrumb-item">
                        <a href="{{ route('manager.attendance_today') }}" class="text-decoration-none text-muted">Today's Attendance</a>
                    </li>
                    <li class="breadcrumb-item active text-muted">Detail</li>
                </ol>
            </nav>
            <h1 class="fs-4 fw-bold mb-0">Attendance Detail</h1>
            <p class="text-muted mb-0" style="font-size:13px">
                <i class="ti ti-calendar me-1"></i>
                {{ \Carbon\Carbon::parse($record->date)->format('l, d F Y') }}
            </p>
        </div>
        <a href="{{ route('manager.attendance_today') }}" class="btn btn-sm btn-outline-secondary mt-1">
            <i class="ti ti-arrow-left me-1"></i>Back
        </a>
    </div>

    <div class="row g-4 align-items-start">

        {{-- ── Driver sidebar ── --}}
        <div class="col-md-3">
            <div class="driver-card">
                <div class="driver-body text-center">

                    @if($record->profile_image)
                        <img src="{{ asset('public/uploads/users/' . $record->profile_image) }}"
                             class="d-avatar-lg mb-3" alt="{{ $record->name }}">
                    @else
                        <div class="d-avatar-init mx-auto mb-3">
                            {{ strtoupper(substr($record->name ?? 'D', 0, 1)) }}
                        </div>
                    @endif

                    <h5 class="fw-bold mb-1" style="font-size:16px">{{ $record->name ?? '—' }}</h5>

                    <div class="meta-row justify-content-center mb-1">
                        <i class="ti ti-phone" style="font-size:13px"></i>
                        <span>{{ $record->mobile ?? '—' }}</span>
                    </div>
                    <div class="meta-row justify-content-center mb-3">
                        <i class="ti ti-mail" style="font-size:13px"></i>
                        <span style="word-break:break-all;font-size:12px">{{ $record->email ?? '—' }}</span>
                    </div>

                    @if($currentlyIn)
                        <span class="status-pill in"><span class="pulse-dot"></span>Clocked In</span>
                    @else
                        <span class="status-pill out"><i class="ti ti-circle-x" style="font-size:12px"></i>Clocked Out</span>
                    @endif

                    <hr class="thin-hr">

                    <div class="kv-grid text-start">
                        <div class="kv-cell">
                            <div class="kv-lbl">Date</div>
                            <div class="kv-val" style="font-size:12px">{{ \Carbon\Carbon::parse($record->date)->format('d M Y') }}</div>
                        </div>
                        <div class="kv-cell">
                            <div class="kv-lbl">Total Hours</div>
                            <div class="kv-val">{{ $record->total_hours ?? '—' }}</div>
                        </div>
                        <div class="kv-cell">
                            <div class="kv-lbl">Sessions</div>
                            <div class="kv-val">{{ $sessions->count() ?: 1 }}</div>
                        </div>
                        <div class="kv-cell">
                            <div class="kv-lbl">Status</div>
                            <div class="kv-val" style="font-size:12px">{{ $currentlyIn ? 'Active' : 'Completed' }}</div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ── Session cards ── --}}
        <div class="col-md-9">
            <div class="log-panel">

                <div class="log-panel-header">
                    <div class="d-flex align-items-center gap-2">
                        <i class="ti ti-timeline text-primary"></i>
                        <span style="font-size:14px;font-weight:600">Session Log</span>
                    </div>
                    <span class="sess-badge">{{ $sessions->count() ?: 1 }} {{ Str::plural('session', $sessions->count() ?: 1) }}</span>
                </div>

                <div class="p-3 d-flex flex-column gap-3">

                @if($sessions->count() > 0)

                    @foreach($sessions as $sIdx => $session)
                    <div class="sess-card">

                        {{-- Session header --}}
                        <div class="sess-hdr">
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <span class="sess-num">Session {{ $sIdx + 1 }}</span>
                                @if($session->worked_minutes && $session->status !== 'OPEN')
                                    <span class="dur-chip">
                                        <i class="ti ti-clock" style="font-size:11px"></i>
                                        @php $wh=intdiv($session->worked_minutes,60); $wm=$session->worked_minutes%60; echo $wh>0?"{$wh}h {$wm}m":"{$wm}m"; @endphp
                                    </span>
                                @endif
                            </div>
                            @if($session->status === 'OPEN')
                                <span class="open-pill"><span class="pulse-dot" style="width:6px;height:6px"></span>Active</span>
                            @else
                                <span class="done-pill">Completed</span>
                            @endif
                        </div>

                        <div class="sess-body">

                            {{-- Clock In / Out blocks --}}
                            <div class="clock-row">

                                {{-- In --}}
                                <div class="clock-block cin">
                                    <div class="cb-label"><i class="ti ti-login" style="font-size:12px"></i> Clock In</div>
                                    <div class="cb-time">
                                        {{ $session->clock_in_time ? \Carbon\Carbon::parse($session->clock_in_time)->format('h:i A') : '—' }}
                                    </div>
                                    @if($session->clock_in_location)
                                        <div class="cb-loc">
                                            <i class="ti ti-map-pin text-success" style="font-size:11px;flex-shrink:0;margin-top:1px"></i>
                                            <span title="{{ $session->clock_in_location }}">{{ $session->clock_in_location }}</span>
                                        </div>
                                    @endif
                                    @if($session->clockin_image)
                                        <div class="cb-photo">
                                            <div class="kv-lbl mb-1">Photo</div>
                                            <img src="{{ asset('public/' . $session->clockin_image) }}" class="photo-thumb"
                                              onclick="openLb('{{ asset('public/' . $session->clockin_image) }}')" alt="In">
                                        </div>
                                    @else
                                        <div class="cb-photo"><span class="no-photo-lbl">No photo</span></div>
                                    @endif
                                </div>

                                {{-- Out --}}
                                @if($session->clock_out_time)
                                <div class="clock-block cout">
                                    <div class="cb-label"><i class="ti ti-logout" style="font-size:12px"></i> Clock Out</div>
                                    <div class="cb-time">{{ \Carbon\Carbon::parse($session->clock_out_time)->format('h:i A') }}</div>
                                    @if($session->clock_out_location)
                                        <div class="cb-loc">
                                            <i class="ti ti-map-pin text-danger" style="font-size:11px;flex-shrink:0;margin-top:1px"></i>
                                            <span title="{{ $session->clock_out_location }}">{{ $session->clock_out_location }}</span>
                                        </div>
                                    @endif
                                    @if($session->clockout_image)
                                        <div class="cb-photo">
                                            <div class="kv-lbl mb-1">Photo</div>
                                            <img src="{{ asset('public/' . $session->clockout_image) }}" class="photo-thumb"
                                          onclick="openLb('{{ asset('public/' . $session->clockout_image) }}')" alt="Out">
                                        </div>
                                    @else
                                        <div class="cb-photo"><span class="no-photo-lbl">No photo</span></div>
                                    @endif
                                </div>
                                @else
                                <div class="active-ph">
                                    <span class="pulse-dot mb-2" style="background:#f59e0b;width:10px;height:10px"></span>
                                    <span style="font-size:12px;color:#92400e;font-weight:500">Still clocked in</span>
                                    <span style="font-size:11px;color:#b45309;margin-top:3px">Waiting for clock out</span>
                                </div>
                                @endif

                            </div>

                            {{-- Per-session cash --}}
                            <div class="sess-cash">
                                <div class="cash-cell">
                                    <div class="cash-lbl">
                                        <i class="ti ti-cash" style="font-size:11px;color:#16a34a"></i>
                                        Cash Collect
                                    </div>
                                    <div class="cash-val green">₹{{ number_format($session->cash_collect ?? 0, 2) }}</div>
                                </div>
                                <div class="cash-cell">
                                    <div class="cash-lbl">
                                        <i class="ti ti-wallet" style="font-size:11px;color:#d97706"></i>
                                        Cash Wallet
                                    </div>
                                    <div class="cash-val amber">₹{{ number_format($session->cash_wallet ?? 0, 2) }}</div>
                                </div>
                                <div class="cash-cell">
                                    <div class="cash-lbl">
                                        <i class="ti ti-clock" style="font-size:11px;color:#4f46e5"></i>
                                        Duration
                                    </div>
                                    <div class="cash-val indigo">
                                        @if($session->worked_minutes)
                                            @php $wh=intdiv($session->worked_minutes,60); $wm=$session->worked_minutes%60; echo $wh>0?"{$wh}h {$wm}m":"{$wm}m"; @endphp
                                        @else —
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    @endforeach

                @else

                {{-- Fallback when no sessions table data --}}
                <div class="sess-card">
                    <div class="sess-hdr">
                        <div class="d-flex align-items-center gap-3">
                            <span class="sess-num">Session 1</span>
                            @if($record->total_hours && $record->total_hours !== '—')
                                <span class="dur-chip"><i class="ti ti-clock" style="font-size:11px"></i>{{ $record->total_hours }}</span>
                            @endif
                        </div>
                        @if($currentlyIn)
                            <span class="open-pill"><span class="pulse-dot" style="width:6px;height:6px"></span>Active</span>
                        @else
                            <span class="done-pill">Completed</span>
                        @endif
                    </div>

                    <div class="sess-body">
                        <div class="clock-row">
                            <div class="clock-block cin">
                                <div class="cb-label"><i class="ti ti-login" style="font-size:12px"></i> Clock In</div>
                                <div class="cb-time">{{ $record->clock_in_time ?? '—' }}</div>
                                @if($record->clock_in_location)
                                    <div class="cb-loc">
                                        <i class="ti ti-map-pin text-success" style="font-size:11px;flex-shrink:0;margin-top:1px"></i>
                                        <span title="{{ $record->clock_in_location }}">{{ $record->clock_in_location }}</span>
                                    </div>
                                @endif
                                @if($record->clockin_image)
                                    <div class="cb-photo">
                                        <div class="kv-lbl mb-1">Photo</div>
                                        <img src="{{ asset($record->clockin_image) }}" class="photo-thumb"
                                             onclick="openLb('{{ asset($record->clockin_image) }}')" alt="In">
                                    </div>
                                @endif
                            </div>

                            @if($record->clock_out_time)
                            <div class="clock-block cout">
                                <div class="cb-label"><i class="ti ti-logout" style="font-size:12px"></i> Clock Out</div>
                                <div class="cb-time">{{ $record->clock_out_time }}</div>
                                @if($record->clock_out_location)
                                    <div class="cb-loc">
                                        <i class="ti ti-map-pin text-danger" style="font-size:11px;flex-shrink:0;margin-top:1px"></i>
                                        <span title="{{ $record->clock_out_location }}">{{ $record->clock_out_location }}</span>
                                    </div>
                                @endif
                                @if($record->clockout_image)
                                    <div class="cb-photo">
                                        <div class="kv-lbl mb-1">Photo</div>
                                        <img src="{{ asset($record->clockout_image) }}" class="photo-thumb"
                                             onclick="openLb('{{ asset($record->clockout_image) }}')" alt="Out">
                                    </div>
                                @endif
                            </div>
                            @else
                            <div class="active-ph">
                                <span class="pulse-dot mb-2" style="background:#f59e0b;width:10px;height:10px"></span>
                                <span style="font-size:12px;color:#92400e;font-weight:500">Still clocked in</span>
                            </div>
                            @endif
                        </div>

                        <div class="sess-cash">
                            <div class="cash-cell">
                                <div class="cash-lbl"><i class="ti ti-cash" style="font-size:11px;color:#16a34a"></i> Cash Collect</div>
                                <div class="cash-val green">₹{{ number_format($record->cash_collect ?? 0, 2) }}</div>
                            </div>
                            <div class="cash-cell">
                                <div class="cash-lbl"><i class="ti ti-wallet" style="font-size:11px;color:#d97706"></i> Cash Wallet</div>
                                <div class="cash-val amber">₹{{ number_format($record->cash_wallet ?? 0, 2) }}</div>
                            </div>
                            <div class="cash-cell">
                                <div class="cash-lbl"><i class="ti ti-clock" style="font-size:11px;color:#4f46e5"></i> Duration</div>
                                <div class="cash-val indigo">{{ $record->total_hours ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                @endif

                </div>
            </div>
        </div>

    </div>

    {{-- Map --}}
    @if($record->latitude && $record->longitude)
    <div class="map-card mt-4">
        <div class="map-card-header">
            <i class="ti ti-map-2 text-primary"></i>
            {{ $currentlyIn ? 'Current Location' : 'Last Known Location' }}
            <span class="ms-auto" style="font-size:12px;color:#9ca3af;font-weight:400">
                {{ $record->latitude }}, {{ $record->longitude }}
            </span>
        </div>
        <iframe
            src="https://maps.google.com/maps?q={{ $record->latitude }},{{ $record->longitude }}&t=m&z=16&ie=UTF8&iwloc=&output=embed"
            style="width:100%;height:400px;border:0;display:block;"
            allowfullscreen loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
    @endif

</div>

{{-- Lightbox --}}
<div id="lb" onclick="closeLb()">
    <img id="lb-img" src="" alt="Photo">
</div>
@endsection

@push('scripts')
<script>
function openLb(url) {
    document.getElementById('lb-img').src = url;
    document.getElementById('lb').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeLb() {
    document.getElementById('lb').style.display = 'none';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLb(); });
</script>
@endpush