@extends('layouts.admin_master')

@section('title', 'Incident Detail')

@section('content')

<style>
#incident-map {
    height: 380px;
    width: 100%;
    border-radius: 12px;
    overflow: hidden;
    background: #f3f4f6;
}
</style>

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

@php
    $statusPill = match($emergency->status) {
        'OPEN'        => ['pill-rejected',  'ti-alert-triangle', 'Open'],
        'IN_PROGRESS' => ['pill-pending',   'ti-loader',         'In Progress'],
        'CLOSED'      => ['pill-approved',  'ti-circle-check',   'Closed'],
        default       => ['pill-pending',   'ti-clock',          $emergency->status],
    };
@endphp

@php

    $reportImages = [];
    if (!empty($emergency->report_images)) {
        $decoded = json_decode($emergency->report_images, true);
        $reportImages = is_array($decoded) ? $decoded : [];
    }
@endphp

<div class="container-fluid pb-5">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('manager.emergency_list') }}"
               class="btn btn-sm btn-outline-secondary">
                <i class="ti ti-arrow-left me-1"></i>Back
            </a>
            <div>
                <div class="page-header-title">Incident Report #{{ $emergency->id }}</div>
                <p class="page-header-sub">
                    {{ $emergency->incident_type_name ?? 'Emergency' }} —
                    {{ \Carbon\Carbon::parse($emergency->created_at)->format('d M Y, h:i A') }}
                </p>
            </div>
        </div>
        <span class="status-pill {{ $statusPill[0] }}">
            <i class="ti {{ $statusPill[1] }}"></i> {{ $statusPill[2] }}
        </span>
    </div>

    <div class="row g-4">

        {{-- LEFT — Driver + Incident Info --}}
        <div class="col-xl-4 col-lg-5">

            {{-- Driver Card --}}
            <div class="mgr-card mb-4">
                <div class="mgr-card-header">
                    @if($emergency->profile_image)
                        <img src="{{ asset('public/uploads/users/'.$emergency->profile_image) }}"
                             class="mgr-avatar">
                    @else
                        <div class="mgr-avatar-placeholder"
                             style="background:#fee2e2;color:#dc2626;">
                            {{ strtoupper(substr($emergency->driver_name ?? 'D', 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;">
                            {{ $emergency->driver_name ?? '—' }}
                        </div>
                        <div style="font-size:12px;color:#64748b;">Driver</div>
                    </div>
                </div>
                <div class="mgr-card-body">

                    <div class="info-row">
                        <div class="info-icon blue">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ $emergency->driver_email ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon green">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                                <rect x="5" y="2" width="14" height="20" rx="2"/>
                                <line x1="12" y1="18" x2="12.01" y2="18"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Mobile</div>
                            <div class="info-value">{{ $emergency->driver_mobile ?? '—' }}</div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Incident Info Card --}}
            <div class="mgr-card mb-4">
                <div class="mgr-card-header">
                    <div style="width:38px;height:38px;border-radius:10px;background:#fee2e2;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="ti ti-alert-triangle" style="font-size:18px;color:#dc2626;"></i>
                    </div>
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;">
                            Incident Details
                        </div>
                        <div style="font-size:12px;color:#64748b;">
                            Report #{{ $emergency->id }}
                        </div>
                    </div>
                </div>
                <div class="mgr-card-body">

                    <div class="info-row">
                        <div class="info-icon orange">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Vehicle Type</div>
                            <div class="info-value">{{ $emergency->incident_type_name ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon sky">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Incident Time</div>
                            <div class="info-value">{{ $emergency->time ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon sky">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        </div>

                        <div>
                            <div class="info-label">Incident Date</div>

                            <div class="info-value">
                                {{ !empty($emergency->emergency_date) 
                                    ? \Carbon\Carbon::parse($emergency->emergency_date)->format('d M Y') 
                                    : '—' }}
                            </div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon purple">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9333ea" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Location</div>
                            <div class="info-value">{{ $emergency->location ?? '—' }}</div>
                        </div>
                    </div>

                    @if($emergency->latitude && $emergency->longitude)
                    <div class="info-row">
                        <div class="info-icon teal">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="2" y1="12" x2="22" y2="12"/>
                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Coordinates</div>
                            <div class="info-value" style="font-size:12px;font-family:monospace;">
                                {{ $emergency->latitude }}, {{ $emergency->longitude }}
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="info-row">
                        <div class="info-icon blue">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Reported On</div>
                            <div class="info-value">
                                {{ \Carbon\Carbon::parse($emergency->created_at)->format('d M Y, h:i A') }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Update Status --}}
            @if($emergency->status !== 'CLOSED')
            <div class="mgr-card">
                <div class="mgr-card-header">
                    <div style="width:38px;height:38px;border-radius:10px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="ti ti-settings" style="font-size:18px;color:#16a34a;"></i>
                    </div>
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;">Update Status</div>
                        <div style="font-size:12px;color:#64748b;">Change incident status</div>
                    </div>
                </div>
                <div class="mgr-card-body">
                    <form action="{{ route('manager.emergency_status_update', $emergency->id) }}"
                          method="POST">
                        @csrf @method('PATCH')
                        <div class="mb-3">
                            <select name="status" class="form-select form-select-sm">
                                <option value="OPEN"
                                    {{ $emergency->status === 'OPEN' ? 'selected' : '' }}>
                                    Open
                                </option>
                                <option value="IN_PROGRESS"
                                    {{ $emergency->status === 'IN_PROGRESS' ? 'selected' : '' }}>
                                    In Progress
                                </option>
                                <option value="CLOSED"
                                    {{ $emergency->status === 'CLOSED' ? 'selected' : '' }}>
                                    Closed
                                </option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm w-100">
                            <i class="ti ti-device-floppy me-1"></i>Update Status
                        </button>
                    </form>
                </div>
            </div>
            @else
            <div class="mgr-card">
                <div class="mgr-card-body text-center py-3">
                    <span class="status-pill pill-approved">
                        <i class="ti ti-circle-check me-1"></i>Incident Closed
                    </span>
                    <p class="text-muted mt-2 mb-0" style="font-size:12px;">
                        This incident has been resolved.
                    </p>
                </div>
            </div>
            @endif

        </div>

        {{-- RIGHT — Map + Timeline --}}
        <div class="col-xl-8 col-lg-7">

        {{-- Description + Report Images --}}
<div class="mgr-card mb-4">
    <div class="mgr-card-header">
        <div style="width:38px;height:38px;border-radius:10px;background:#fef3c7;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="ti ti-file-description" style="font-size:18px;color:#d97706;"></i>
        </div>
        <div>
            <div style="font-size:15px;font-weight:700;color:#0f172a;">
                Report Details
            </div>
            <div style="font-size:12px;color:#64748b;">
                Description and uploaded evidence
            </div>
        </div>
    </div>

    <div class="mgr-card-body">
        {{-- Description --}}
        <div class="mb-4">
            <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.6px;margin-bottom:8px;">
                Description
            </div>

            @if(!empty($emergency->description))
                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:14px 16px;font-size:13px;color:#334155;line-height:1.7;">
                    {{ $emergency->description }}
                </div>
            @else
                <div style="background:#f8fafc;border:1px dashed #cbd5e1;border-radius:12px;padding:14px 16px;font-size:13px;color:#94a3b8;">
                    No description provided.
                </div>
            @endif
        </div>

        {{-- Images --}}
        <div>
            <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.6px;margin-bottom:10px;">
                Report Images
            </div>

            @if(!empty($reportImages))
                <div class="row g-3">
                    @foreach($reportImages as $img)
                        <div class="col-md-4 col-sm-6">
                            <a href="{{ asset($img) }}" target="_blank" style="text-decoration:none;">
                                <div style="border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.04);">
                                    <img src="{{ asset($img) }}"
                                         alt="Report Image"
                                         style="width:100%;height:180px;object-fit:cover;display:block;">
                                    <div style="padding:8px 10px;font-size:11px;color:#64748b;text-align:center;background:#f8fafc;">
                                        Click to view
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="background:#f8fafc;border:1px dashed #cbd5e1;border-radius:12px;padding:14px 16px;font-size:13px;color:#94a3b8;">
                    No report images uploaded.
                </div>
            @endif
        </div>
    </div>
</div>

            {{-- Map --}}
            <div class="mgr-card mb-4">
                <div class="mgr-card-header">
                    <div style="width:38px;height:38px;border-radius:10px;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="ti ti-map" style="font-size:18px;color:#3b82f6;"></i>
                    </div>
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;">
                            Incident Location
                        </div>
                        <div style="font-size:12px;color:#64748b;">
                            {{ $emergency->location ?? 'Location data' }}
                        </div>
                    </div>
                    @if($emergency->latitude && $emergency->longitude)
                    <a href="https://www.google.com/maps?q={{ $emergency->latitude }},{{ $emergency->longitude }}"
                       target="_blank"
                       class="btn btn-sm btn-outline-primary ms-auto"
                       style="font-size:12px;">
                        <i class="ti ti-external-link me-1"></i>Open in Maps
                    </a>
                    @endif
                </div>
                <div class="mgr-card-body p-2">
                    <div id="incident-map">
                        @if($emergency->latitude && $emergency->longitude)
                            <iframe
                                src="https://maps.google.com/maps?q={{ $emergency->latitude }},{{ $emergency->longitude }}&t=m&z=16&ie=UTF8&iwloc=&output=embed"
                                style="width:100%;height:380px;border:0;display:block;"
                                allowfullscreen loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        @else
                            <div style="height:380px;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#9ca3af;gap:10px;">
                                <i class="ti ti-map-off" style="font-size:48px;"></i>
                                <div style="font-size:14px;">No location coordinates available</div>
                                @if($emergency->location)
                                <div style="font-size:12px;color:#6b7280;">
                                    Location: {{ $emergency->location }}
                                </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Timeline --}}
            <div class="mgr-card">
                <div class="mgr-card-header">
                    <div style="width:38px;height:38px;border-radius:10px;background:#faf5ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="ti ti-timeline" style="font-size:18px;color:#9333ea;"></i>
                    </div>
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;">Timeline</div>
                        <div style="font-size:12px;color:#64748b;">Incident activity log</div>
                    </div>
                </div>
                <div class="mgr-card-body">
                    <div style="position:relative;padding-left:28px;">

                        {{-- Reported --}}
                        <div style="position:relative;margin-bottom:24px;">
                            <div style="position:absolute;left:-28px;top:2px;width:16px;height:16px;border-radius:50%;background:#fee2e2;border:2px solid #dc2626;display:flex;align-items:center;justify-content:center;">
                                <div style="width:6px;height:6px;border-radius:50%;background:#dc2626;"></div>
                            </div>
                            <div style="position:absolute;left:-21px;top:18px;width:2px;height:calc(100% + 6px);background:#e2e8f0;"></div>
                            <div style="font-size:13px;font-weight:600;color:#111827;">
                                Incident Reported
                            </div>
                            <div style="font-size:12px;color:#6b7280;margin-top:2px;">
                                {{ \Carbon\Carbon::parse($emergency->created_at)->format('d M Y, h:i A') }}
                            </div>
                            <div style="font-size:12px;color:#374151;margin-top:4px;background:#f8fafc;border-radius:8px;padding:8px 12px;border-left:3px solid #dc2626;">
                                <strong>Type:</strong> {{ $emergency->incident_type_name ?? '—' }}<br>
                                <strong>Driver:</strong> {{ $emergency->driver_name }}<br>
                                <strong>Time of incident:</strong> {{ $emergency->time }}<br>
                                <strong>Location:</strong> {{ $emergency->location }}
                            </div>
                        </div>

                        {{-- In Progress --}}
                        @if(in_array($emergency->status, ['IN_PROGRESS', 'CLOSED']))
                        <div style="position:relative;margin-bottom:24px;">
                            <div style="position:absolute;left:-28px;top:2px;width:16px;height:16px;border-radius:50%;background:#fef9c3;border:2px solid #d97706;display:flex;align-items:center;justify-content:center;">
                                <div style="width:6px;height:6px;border-radius:50%;background:#d97706;"></div>
                            </div>
                            @if($emergency->status !== 'CLOSED')
                            @else
                            <div style="position:absolute;left:-21px;top:18px;width:2px;height:calc(100% + 6px);background:#e2e8f0;"></div>
                            @endif
                            <div style="font-size:13px;font-weight:600;color:#111827;">
                                Marked as In Progress
                            </div>
                            <div style="font-size:12px;color:#6b7280;margin-top:2px;">
                                {{ \Carbon\Carbon::parse($emergency->updated_at)->format('d M Y') }}
                            </div>
                        </div>
                        @endif

                        {{-- Closed --}}
                        @if($emergency->status === 'CLOSED')
                        <div style="position:relative;">
                            <div style="position:absolute;left:-28px;top:2px;width:16px;height:16px;border-radius:50%;background:#dcfce7;border:2px solid #16a34a;display:flex;align-items:center;justify-content:center;">
                                <div style="width:6px;height:6px;border-radius:50%;background:#16a34a;"></div>
                            </div>
                            <div style="font-size:13px;font-weight:600;color:#111827;">
                                Incident Closed
                            </div>
                            <div style="font-size:12px;color:#6b7280;margin-top:2px;">
                                {{ \Carbon\Carbon::parse($emergency->updated_at)->format('d M Y') }}
                            </div>
                        </div>
                        @endif

                        {{-- Still Open --}}
                        @if($emergency->status === 'OPEN')
                        <div style="position:relative;">
                            <div style="position:absolute;left:-28px;top:2px;width:16px;height:16px;border-radius:50%;background:#f1f5f9;border:2px dashed #94a3b8;"></div>
                            <div style="font-size:12px;color:#94a3b8;font-style:italic;">
                                Awaiting response...
                            </div>
                        </div>
                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);
});
</script>
@endpush