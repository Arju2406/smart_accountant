@extends('layouts.admin_master')

@section('title', 'Vehicle Review')

@section('content')

<style>
.py-10 { padding-top:0rem !important; padding-bottom:0rem !important; }
</style>
@php
    $allDocsApproved =
        strtolower($vehicle->driving_license_status ?? '') === 'approved' &&
        strtolower($vehicle->insurance_status ?? '') === 'approved' &&
        strtolower($vehicle->vehicle_book_status ?? '') === 'approved';
@endphp
<div class="toast-container-custom">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show toast-custom d-flex align-items-center">
        <i class="ti ti-circle-check fs-5 me-2"></i><div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show toast-custom d-flex align-items-center">
        <i class="ti ti-alert-circle fs-5 me-2"></i><div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
</div>

@php
    $overallStatus = $vehicle->overall_status ?? 'PENDING';
    $pillClass = match(strtolower($overallStatus)) {
        'approved' => 'pill-approved',
        'rejected' => 'pill-rejected',
        default    => 'pill-pending',
    };
    $pillIcon = match(strtolower($overallStatus)) {
        'approved' => 'ti-circle-check',
        'rejected' => 'ti-circle-x',
        default    => 'ti-clock',
    };
@endphp

<div class="container-fluid pb-5">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('manager.vehicle_pending') }}" class="btn btn-sm btn-outline-secondary">
                <i class="ti ti-arrow-left me-1"></i>Back
            </a>
            <div>
                <div class="page-header-title">Vehicle Review</div>
                <p class="page-header-sub">{{ $vehicle->driver_name }} — {{ $vehicle->vehicle_number }}</p>
            </div>
        </div>
        <span class="status-pill {{ $pillClass }}">
            <i class="ti {{ $pillIcon }}"></i>
            {{ ucfirst(strtolower($overallStatus)) }}
        </span>
    </div>

    <div class="row g-4">

        {{-- LEFT — Vehicle & Driver Info --}}
        <div class="col-xl-4 col-lg-5">
            <div class="mgr-card h-100">

                <div class="mgr-card-header">
                    @if($vehicle->profile_image)
                        <img src="{{ asset('public/uploads/users/'.$vehicle->profile_image) }}" class="mgr-avatar">
                    @else
                        <div class="mgr-avatar-placeholder yellow">
                            {{ strtoupper(substr($vehicle->driver_name ?? 'D', 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;">{{ $vehicle->driver_name ?? '—' }}</div>
                        <div style="font-size:12px;color:#64748b;">Driver Account</div>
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
                            <div class="info-value">{{ $vehicle->driver_email ?? '—' }}</div>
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
                            <div class="info-value">{{ $vehicle->driver_mobile ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon purple">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9333ea" stroke-width="2">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Vehicle Type</div>
                            <div class="info-value">{{ $vehicle->vehicle_type_name }}</div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon orange">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2">
                                <rect x="1" y="3" width="15" height="13" rx="2"/>
                                <path d="M16 8h4l3 3v5h-7V8z"/>
                                <circle cx="5.5" cy="18.5" r="2.5"/>
                                <circle cx="18.5" cy="18.5" r="2.5"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Brand</div>
                            <div class="info-value">{{ $vehicle->brand }}</div>
                        </div>
                    </div>
                    <!-- Insurance Start Date -->
                    <div class="info-row">
                        <div class="info-icon blue">
                            <i class="ti ti-calendar"></i>
                        </div>
                        <div>
                            <div class="info-label">Insurance Start</div>
                            <div class="info-value">
                                {{ $vehicle->insurance_start_date ? \Carbon\Carbon::parse($vehicle->insurance_start_date)->format('d M Y') : '—' }}
                            </div>
                        </div>
                    </div>

                    <!-- Insurance End Date -->
                    @php
                        $isExpired = $vehicle->insurance_end_date && \Carbon\Carbon::parse($vehicle->insurance_end_date)->isPast();
                    @endphp

                    <div class="info-row">
                        <div class="info-icon {{ $isExpired ? 'red' : 'green' }}">
                            <i class="ti ti-calendar-time"></i>
                        </div>
                        <div>
                            <div class="info-label">Insurance End</div>
                            <div class="info-value">
                                {{ $vehicle->insurance_end_date ? \Carbon\Carbon::parse($vehicle->insurance_end_date)->format('d M Y') : '—' }}
                                @if($vehicle->insurance_end_date)
                                    <span class="ms-2 badge {{ $isExpired ? 'bg-danger' : 'bg-success' }}">
                                        {{ $isExpired ? 'Expired' : 'Active' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- COD Date -->
                    <div class="info-row">
                        <div class="info-icon purple">
                            <i class="ti ti-calendar-event"></i>
                        </div>
                        <div>
                            <div class="info-label">COD Date</div>
                            <div class="info-value">
                                {{ $vehicle->cod_date ? \Carbon\Carbon::parse($vehicle->cod_date)->format('d M Y') : '—' }}
                            </div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon teal">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <path d="M3 9h18M9 21V9"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Vehicle Number</div>
                            <div class="info-value fw-bold">{{ $vehicle->vehicle_number }}</div>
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
                            <div class="info-label">Added On</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($vehicle->created_at)->format('d M Y') }}</div>
                        </div>
                    </div>

                    @if($vehicle->reject_reason)
                    <div class="reject-notice">
                        <i class="ti ti-alert-triangle"></i>
                        <div><strong>Rejected:</strong> {{ $vehicle->reject_reason }}</div>
                    </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- RIGHT — Documents --}}
        <div class="col-xl-8 col-lg-7">

            <div class="section-label">Vehicle Documents</div>

            <div class="row g-3">

                {{-- Driving License --}}
                @php
                    $dlExt = strtolower(pathinfo($vehicle->driving_license ?? '', PATHINFO_EXTENSION));
                    $dlS   = $vehicle->driving_license_status ?? 'PENDING';
                    $dlPill = match($dlS) { 'APPROVED' => 'pill-approved', 'REJECTED' => 'pill-rejected', default => 'pill-pending' };
                @endphp
                <div class="col-md-6">
                    <div class="doc-card">
                        <div class="doc-img-wrap">
                            @if($vehicle->driving_license && in_array($dlExt, ['jpg','jpeg','png']))
                                <img src="{{ asset('public/uploads/vehicle_docs/'.$vehicle->driving_license) }}" alt="DL">
                            @elseif($vehicle->driving_license)
                                <div class="doc-pdf-placeholder">
                                    <i class="ti ti-file-type-pdf"></i>
                                    <span>PDF Document</span>
                                </div>
                            @else
                                <div class="doc-pdf-placeholder">
                                    <i class="ti ti-file-off"></i>
                                    <span>Not Uploaded</span>
                                </div>
                            @endif
                            <div class="doc-status-badge">
                                <span class="status-pill {{ $dlPill }}">{{ ucfirst(strtolower($dlS)) }}</span>
                            </div>
                        </div>
                        <div class="doc-body">
                            <div class="doc-title"><i class="ti ti-id me-1 text-primary"></i>Driving License</div>
                            <div class="doc-filename">{{ $vehicle->driving_license ?? 'No file' }}</div>
                            <div class="d-flex gap-2 flex-wrap">
                                @if($vehicle->driving_license)
                                <a href="{{ asset('public/uploads/vehicle_docs/'.$vehicle->driving_license) }}"
                                   target="_blank" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-eye me-1"></i>View
                                </a>
                                @endif
                                @if($dlS !== 'APPROVED')
                                <form action="{{ route('manager.vehicle_doc_update', $vehicle->id) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="doc_type" value="driving_license">
                                    <input type="hidden" name="status" value="APPROVED">
                                    <button class="btn btn-sm btn-success"><i class="ti ti-check me-1"></i>Approve</button>
                                </form>
                                @endif
                                @if($dlS !== 'REJECTED')
                                <button class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal" data-bs-target="#rejectDocModal"
                                    data-doc="driving_license" data-label="Driving License">
                                    <i class="ti ti-x me-1"></i>Reject
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Insurance --}}
                @php
                    $insExt = strtolower(pathinfo($vehicle->insurance ?? '', PATHINFO_EXTENSION));
                    $insS   = $vehicle->insurance_status ?? 'PENDING';
                    $insPill = match($insS) { 'APPROVED' => 'pill-approved', 'REJECTED' => 'pill-rejected', default => 'pill-pending' };
                @endphp
                <div class="col-md-6">
                    <div class="doc-card">
                        <div class="doc-img-wrap">
                            @if($vehicle->insurance && in_array($insExt, ['jpg','jpeg','png']))
                                <img src="{{ asset('public/uploads/vehicle_docs/'.$vehicle->insurance) }}" alt="Insurance">
                            @elseif($vehicle->insurance)
                                <div class="doc-pdf-placeholder">
                                    <i class="ti ti-file-type-pdf"></i><span>PDF Document</span>
                                </div>
                            @else
                                <div class="doc-pdf-placeholder">
                                    <i class="ti ti-file-off"></i><span>Not Uploaded</span>
                                </div>
                            @endif
                            <div class="doc-status-badge">
                                <span class="status-pill {{ $insPill }}">{{ ucfirst(strtolower($insS)) }}</span>
                            </div>
                        </div>
                        <div class="doc-body">
                            <div class="doc-title"><i class="ti ti-shield me-1 text-primary"></i>Insurance</div>
                            <div class="doc-filename">{{ $vehicle->insurance ?? 'No file' }}</div>
                            <div class="d-flex gap-2 flex-wrap">
                                @if($vehicle->insurance)
                                <a href="{{ asset('public/uploads/vehicle_docs/'.$vehicle->insurance) }}"
                                   target="_blank" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-eye me-1"></i>View
                                </a>
                                @endif
                                @if($insS !== 'APPROVED')
                                <form action="{{ route('manager.vehicle_doc_update', $vehicle->id) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="doc_type" value="insurance">
                                    <input type="hidden" name="status" value="APPROVED">
                                    <button class="btn btn-sm btn-success"><i class="ti ti-check me-1"></i>Approve</button>
                                </form>
                                @endif
                                @if($insS !== 'REJECTED')
                                <button class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal" data-bs-target="#rejectDocModal"
                                    data-doc="insurance" data-label="Insurance">
                                    <i class="ti ti-x me-1"></i>Reject
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Vehicle Book --}}
                @php
                    $vbExt = strtolower(pathinfo($vehicle->vehicle_book ?? '', PATHINFO_EXTENSION));
                    $vbS   = $vehicle->vehicle_book_status ?? 'PENDING';
                    $vbPill = match($vbS) { 'APPROVED' => 'pill-approved', 'REJECTED' => 'pill-rejected', default => 'pill-pending' };
                @endphp
                <div class="col-md-6">
                    <div class="doc-card">
                        <div class="doc-img-wrap">
                            @if($vehicle->vehicle_book && in_array($vbExt, ['jpg','jpeg','png']))
                                <img src="{{ asset('public/uploads/vehicle_docs/'.$vehicle->vehicle_book) }}" alt="RC">
                            @elseif($vehicle->vehicle_book)
                                <div class="doc-pdf-placeholder">
                                    <i class="ti ti-file-type-pdf"></i><span>PDF Document</span>
                                </div>
                            @else
                                <div class="doc-pdf-placeholder">
                                    <i class="ti ti-file-off"></i><span>Not Uploaded</span>
                                </div>
                            @endif
                            <div class="doc-status-badge">
                                <span class="status-pill {{ $vbPill }}">{{ ucfirst(strtolower($vbS)) }}</span>
                            </div>
                        </div>
                        <div class="doc-body">
                            <div class="doc-title"><i class="ti ti-book me-1 text-primary"></i>Vehicle Book (RC)</div>
                            <div class="doc-filename">{{ $vehicle->vehicle_book ?? 'No file' }}</div>
                            <div class="d-flex gap-2 flex-wrap">
                                @if($vehicle->vehicle_book)
                                <a href="{{ asset('public/uploads/vehicle_docs/'.$vehicle->vehicle_book) }}"
                                   target="_blank" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-eye me-1"></i>View
                                </a>
                                @endif
                                @if($vbS !== 'APPROVED')
                                <form action="{{ route('manager.vehicle_doc_update', $vehicle->id) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="doc_type" value="vehicle_book">
                                    <input type="hidden" name="status" value="APPROVED">
                                    <button class="btn btn-sm btn-success"><i class="ti ti-check me-1"></i>Approve</button>
                                </form>
                                @endif
                                @if($vbS !== 'REJECTED')
                                <button class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal" data-bs-target="#rejectDocModal"
                                    data-doc="vehicle_book" data-label="Vehicle Book (RC)">
                                    <i class="ti ti-x me-1"></i>Reject
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- STICKY ACTION BAR --}}
<div class="action-bar">
    <div>
        <div class="action-bar-title">Overall Decision</div>
        <div class="action-bar-sub">Approve or reject this vehicle entirely</div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <!-- @if(strtolower($overallStatus) !== 'approved')
        <form action="{{ route('manager.vehicle_overall_update', $vehicle->id) }}" method="POST" class="d-inline">
            @csrf @method('PATCH')
            <input type="hidden" name="action" value="approve">
            <button class="btn btn-success px-4">
                <i class="ti ti-circle-check me-1"></i>Approve Vehicle
            </button>
        </form>
        @endif -->
 <form action="{{ route('manager.vehicle_overall_update', $vehicle->id) }}"
      method="POST"
      class="d-inline"
      onsubmit="return {{ $allDocsApproved && strtolower($overallStatus) !== 'approved' ? 'true' : 'false' }}">
      
    @csrf @method('PATCH')
    <input type="hidden" name="action" value="approve">

    <button type="submit"
        class="btn btn-success px-4 
        {{ (!$allDocsApproved || strtolower($overallStatus) === 'approved') ? 'disabled' : '' }}"
        
        {{ (!$allDocsApproved || strtolower($overallStatus) === 'approved') ? 'disabled' : '' }}
        
        title="{{
            strtolower($overallStatus) === 'approved'
            ? 'Vehicle already approved'
            : (!$allDocsApproved ? 'Approve all documents first' : '')
        }}">
        
        <i class="ti ti-circle-check me-1"></i>Approve Vehicle
    </button>
</form>
        @if(strtolower($overallStatus) !== 'rejected')
        <button class="btn btn-danger px-4"
            data-bs-toggle="modal" data-bs-target="#rejectVehicleModal">
            <i class="ti ti-circle-x me-1"></i>Reject Vehicle
        </button>
        @endif
    </div>
</div>

{{-- MODAL — Reject Individual Doc --}}
<div class="modal fade mgr-modal" id="rejectDocModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="ti ti-alert-triangle me-2"></i>Reject Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('manager.vehicle_doc_update', $vehicle->id) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="doc_type" id="rejectDocType" value="">
                <input type="hidden" name="status" value="REJECTED">
                <div class="modal-body text-center py-3">
                    <div style="width:52px;height:52px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                        <i class="ti ti-x" style="font-size:24px;color:#dc2626;"></i>
                    </div>
                    <p class="mb-1 text-muted">Are you sure you want to reject</p>
                    <p class="fw-bold mb-0" id="rejectDocLabel"></p>
                </div>
                <div class="modal-footer justify-content-center gap-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm px-4">
                        <i class="ti ti-x me-1"></i>Yes, Reject
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL — Reject Vehicle Overall --}}
<div class="modal fade mgr-modal" id="rejectVehicleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="ti ti-car-off me-2"></i>Reject Vehicle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('manager.vehicle_overall_update', $vehicle->id) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="action" value="reject">
                <div class="modal-body">
                    <div style="width:56px;height:56px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                        <i class="ti ti-car-off" style="font-size:26px;color:#ef4444;"></i>
                    </div>
                    <p class="text-center fw-semibold mb-1">{{ $vehicle->driver_name }}</p>
                    <p class="text-center text-muted small mb-3">{{ $vehicle->vehicle_type_name }} — {{ $vehicle->vehicle_number }}</p>
                    <label class="form-label fw-semibold" style="font-size:13px">
                        Reason for Rejection <span class="text-danger">*</span>
                    </label>
                    <textarea class="form-control" name="reject_reason" rows="3"
                        placeholder="Explain why this vehicle is being rejected..." required>{{ $vehicle->reject_reason ?? '' }}</textarea>
                </div>
                <div class="modal-footer justify-content-center gap-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm px-4">
                        <i class="ti ti-circle-x me-1"></i>Reject Vehicle
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#rejectDocModal').on('show.bs.modal', function (e) {
        var btn = $(e.relatedTarget);
        $('#rejectDocType').val(btn.data('doc'));
        $('#rejectDocLabel').text(btn.data('label'));
    });
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);
});
</script>
@endpush