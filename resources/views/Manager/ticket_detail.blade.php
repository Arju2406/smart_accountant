@extends('layouts.admin_master')

@section('title', 'Ticket Detail')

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

@php
    $statusPill = match($ticket->status) {
        'OPEN'        => ['pill-rejected', 'ti-ticket',       'Open'],
        'IN_PROGRESS' => ['pill-pending',  'ti-loader',       'In Progress'],
        'CLOSED'      => ['pill-approved', 'ti-circle-check', 'Closed'],
        default       => ['pill-pending',  'ti-clock',        $ticket->status],
    };
@endphp

<div class="container-fluid pb-5">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('manager.ticket_list') }}"
               class="btn btn-sm btn-outline-secondary">
                <i class="ti ti-arrow-left me-1"></i>Back
            </a>
            <div>
                <div class="page-header-title">Ticket #{{ $ticket->id }}</div>
                <p class="page-header-sub">
                    {{ $ticket->ticket_type_name ?? 'Support Ticket' }} —
                    {{ \Carbon\Carbon::parse($ticket->created_at)->format('d M Y, h:i A') }}
                </p>
            </div>
        </div>
        <span class="status-pill {{ $statusPill[0] }}">
            <i class="ti {{ $statusPill[1] }}"></i> {{ $statusPill[2] }}
        </span>
    </div>

    <div class="row g-4">

        {{-- LEFT — Driver + Ticket Info + Status Update --}}
        <div class="col-xl-4 col-lg-5">

            {{-- Driver Card --}}
            <div class="mgr-card mb-4">
                <div class="mgr-card-header">
                    @if($ticket->profile_image)
                        <img src="{{ asset('public/uploads/users/'.$ticket->profile_image) }}"
                             class="mgr-avatar">
                    @else
                        <div class="mgr-avatar-placeholder yellow">
                            {{ strtoupper(substr($ticket->driver_name ?? 'D', 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;">
                            {{ $ticket->driver_name ?? '—' }}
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
                            <div class="info-value">{{ $ticket->driver_email ?? '—' }}</div>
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
                            <div class="info-value">{{ $ticket->driver_mobile ?? '—' }}</div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Ticket Info Card --}}
            <div class="mgr-card mb-4">
                <div class="mgr-card-header">
                    <div style="width:38px;height:38px;border-radius:10px;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="ti ti-ticket" style="font-size:18px;color:#3b82f6;"></i>
                    </div>
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;">
                            Ticket Info
                        </div>
                        <div style="font-size:12px;color:#64748b;">
                            #{{ $ticket->id }}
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
                            <div class="info-label">Ticket Type</div>
                            <div class="info-value">{{ $ticket->ticket_type_name ?? '—' }}</div>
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
                            <div class="info-label">Raised On</div>
                            <div class="info-value">
                                {{ \Carbon\Carbon::parse($ticket->created_at)->format('d M Y, h:i A') }}
                            </div>
                        </div>
                    </div>

                    

                    <div class="info-row">
                        <div class="info-icon teal">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Attachments</div>
                            <div class="info-value">
                                {{ count($attachments) }} file{{ count($attachments) !== 1 ? 's' : '' }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Status Update --}}
            @if($ticket->status !== 'CLOSED')
            <div class="mgr-card">
                <div class="mgr-card-header">
                    <div style="width:38px;height:38px;border-radius:10px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="ti ti-settings" style="font-size:18px;color:#16a34a;"></i>
                    </div>
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;">
                            Update Status
                        </div>
                        <div style="font-size:12px;color:#64748b;">
                            Change ticket status
                        </div>
                    </div>
                </div>
                <div class="mgr-card-body">
                    <form action="{{ route('manager.ticket_status_update', $ticket->id) }}"
                          method="POST">
                        @csrf @method('PATCH')
                        <div class="mb-3">
                            <select name="status" class="form-select form-select-sm">
                                <option value="OPEN"
                                    {{ $ticket->status === 'OPEN' ? 'selected' : '' }}>
                                    Open
                                </option>
                                <option value="IN_PROGRESS"
                                    {{ $ticket->status === 'IN_PROGRESS' ? 'selected' : '' }}>
                                    In Progress
                                </option>
                                <option value="CLOSED"
                                    {{ $ticket->status === 'CLOSED' ? 'selected' : '' }}>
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
                        <i class="ti ti-circle-check me-1"></i>Ticket Closed
                    </span>
                    <p class="text-muted mt-2 mb-0" style="font-size:12px;">
                        This ticket has been resolved.
                    </p>
                </div>
            </div>
            @endif

        </div>

        {{-- RIGHT — Description + Attachments + Timeline --}}
        <div class="col-xl-8 col-lg-7">

            {{-- Description --}}
            <div class="mgr-card mb-4">
                <div class="mgr-card-header">
                    <div style="width:38px;height:38px;border-radius:10px;background:#faf5ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="ti ti-message" style="font-size:18px;color:#9333ea;"></i>
                    </div>
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;">Description</div>
                        <div style="font-size:12px;color:#64748b;">Issue details from driver</div>
                    </div>
                </div>
                <div class="mgr-card-body">
                    <div style="background:#f8fafc;border-left:3px solid #9333ea;border-radius:0 8px 8px 0;padding:14px 16px;font-size:14px;color:#374151;line-height:1.7;">
                        {{ $ticket->description ?? '—' }}
                    </div>
                </div>
            </div>

            {{-- Attachments --}}
            <div class="mgr-card mb-4">
                <div class="mgr-card-header">
                    <div style="width:38px;height:38px;border-radius:10px;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="ti ti-paperclip" style="font-size:18px;color:#3b82f6;"></i>
                    </div>
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;">
                            Attachments
                        </div>
                        <div style="font-size:12px;color:#64748b;">
                            {{ count($attachments) }} of 5 files
                        </div>
                    </div>
                </div>
                <div class="mgr-card-body">
                    @if(count($attachments) > 0)
                    <div class="row g-3">
                        @foreach($attachments as $fileIdx => $file)
                        @php
                            $fileName  = basename($file);
                            $ext       = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                            $isImage   = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                            $isPdf     = $ext === 'pdf';
                            // Handle both relative and full URL paths
                            $fileUrl   = Str::startsWith($file, 'http')
                                ? $file
                                : asset('public/' . $file);
                        @endphp
                        <div class="col-sm-4 col-md-4">
                            <div class="doc-card">
                                <div class="doc-img-wrap">
                                    @if($isImage)
                                        <img src="{{ $fileUrl }}" alt="Attachment {{ $fileIdx + 1 }}"
                                             style="width:100%;height:100%;object-fit:cover;cursor:pointer;"
                                             onclick="openLightbox('{{ $fileUrl }}')">
                                    @elseif($isPdf)
                                        <div class="doc-pdf-placeholder">
                                            <i class="ti ti-file-type-pdf"></i>
                                            <span>PDF File</span>
                                        </div>
                                    @else
                                        <div class="doc-pdf-placeholder">
                                            <i class="ti ti-file"></i>
                                            <span>{{ strtoupper($ext) }} File</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="doc-body">
                                    <div class="doc-filename">
                                        Attachment {{ $fileIdx + 1 }}
                                    </div>
                                    <a href="{{ $fileUrl }}" target="_blank"
                                       class="btn btn-sm btn-outline-secondary w-100"
                                       style="font-size:11px;">
                                        <i class="ti ti-eye me-1"></i>
                                        {{ $isImage ? 'View Image' : 'Open File' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="empty-state" style="padding:28px;">
                        <i class="ti ti-paperclip-off"></i>
                        <p>No attachments uploaded for this ticket.</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Timeline --}}
            <div class="mgr-card">
                <div class="mgr-card-header">
                    <div style="width:38px;height:38px;border-radius:10px;background:#fff7ed;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="ti ti-timeline" style="font-size:18px;color:#ea580c;"></i>
                    </div>
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;">Timeline</div>
                        <div style="font-size:12px;color:#64748b;">Ticket activity log</div>
                    </div>
                </div>
                <div class="mgr-card-body">
                    <div style="position:relative;padding-left:28px;">

                        {{-- Ticket Raised --}}
                        <div style="position:relative;margin-bottom:24px;">
                            <div style="position:absolute;left:-28px;top:2px;width:16px;height:16px;border-radius:50%;background:#eff6ff;border:2px solid #3b82f6;display:flex;align-items:center;justify-content:center;">
                                <div style="width:6px;height:6px;border-radius:50%;background:#3b82f6;"></div>
                            </div>
                            @if(in_array($ticket->status, ['IN_PROGRESS','CLOSED']))
                            <div style="position:absolute;left:-21px;top:18px;width:2px;height:calc(100% + 6px);background:#e2e8f0;"></div>
                            @endif
                            <div style="font-size:13px;font-weight:600;color:#111827;">
                                Ticket Raised
                            </div>
                            <div style="font-size:12px;color:#6b7280;margin-top:2px;">
                                {{ \Carbon\Carbon::parse($ticket->created_at)->format('d M Y, h:i A') }}
                            </div>
                            <div style="font-size:12px;color:#374151;margin-top:6px;background:#f8fafc;border-radius:8px;padding:8px 12px;border-left:3px solid #3b82f6;">
                                <strong>Type:</strong> {{ $ticket->ticket_type_name ?? '—' }}<br>
                                <strong>Driver:</strong> {{ $ticket->driver_name }}<br>
                                @if(count($attachments) > 0)
                                <strong>Files:</strong> {{ count($attachments) }} attachment{{ count($attachments) > 1 ? 's' : '' }}
                                @endif
                            </div>
                        </div>

                        {{-- In Progress --}}
                        @if(in_array($ticket->status, ['IN_PROGRESS', 'CLOSED']))
                        <div style="position:relative;margin-bottom:24px;">
                            <div style="position:absolute;left:-28px;top:2px;width:16px;height:16px;border-radius:50%;background:#fef9c3;border:2px solid #d97706;display:flex;align-items:center;justify-content:center;">
                                <div style="width:6px;height:6px;border-radius:50%;background:#d97706;"></div>
                            </div>
                            @if($ticket->status === 'CLOSED')
                            <div style="position:absolute;left:-21px;top:18px;width:2px;height:calc(100% + 6px);background:#e2e8f0;"></div>
                            @endif
                            <div style="font-size:13px;font-weight:600;color:#111827;">
                                Marked as In Progress
                            </div>
                            <div style="font-size:12px;color:#6b7280;margin-top:2px;">
                                {{ \Carbon\Carbon::parse($ticket->updated_at)->format('d M Y, h:i A') }}
                            </div>
                        </div>
                        @endif

                        {{-- Closed --}}
                        @if($ticket->status === 'CLOSED')
                        <div style="position:relative;">
                            <div style="position:absolute;left:-28px;top:2px;width:16px;height:16px;border-radius:50%;background:#dcfce7;border:2px solid #16a34a;display:flex;align-items:center;justify-content:center;">
                                <div style="width:6px;height:6px;border-radius:50%;background:#16a34a;"></div>
                            </div>
                            <div style="font-size:13px;font-weight:600;color:#111827;">
                                Ticket Closed
                            </div>
                            <div style="font-size:12px;color:#6b7280;margin-top:2px;">
                                {{ \Carbon\Carbon::parse($ticket->updated_at)->format('d M Y, h:i A') }}
                            </div>
                        </div>
                        @endif

                        {{-- Still Open --}}
                        @if($ticket->status === 'OPEN')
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

{{-- Lightbox for image preview --}}
<div id="lightbox" onclick="closeLightbox()"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.85);z-index:9999;
            align-items:center;justify-content:center;cursor:zoom-out;">
    <img id="lightbox-img" src="" alt="Preview"
         style="max-width:90vw;max-height:90vh;border-radius:8px;box-shadow:0 8px 40px rgba(0,0,0,.5);">
    <button onclick="closeLightbox()"
        style="position:absolute;top:20px;right:24px;background:rgba(255,255,255,.15);
               border:none;color:#fff;width:36px;height:36px;border-radius:50%;
               font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;">
        ✕
    </button>
</div>

@endsection

@push('scripts')
<script>
function openLightbox(src) {
    document.getElementById('lightbox-img').src = src;
    const lb = document.getElementById('lightbox');
    lb.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
});
$(document).ready(function () {
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);
});
</script>
@endpush