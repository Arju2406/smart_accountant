@extends('layouts.admin_master')

@section('title', 'Vehicle Details')

@section('content')

{{-- Toast --}}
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
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <div class="page-header-title">Vehicle Details</div>
                <p class="page-header-sub">Full vehicle and driver information</p>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('manager.vehicle_approved') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="ti ti-arrow-left me-1"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- ── LEFT: Profile Card ── --}}
        <div class="col-md-4">
            <div class="mgr-card text-center">
                <div class="mgr-card-body py-4">

                    {{-- Driver Avatar --}}
                    @if($vehicle->profile_image)
                        <img src="{{ asset('public/uploads/users/'.$vehicle->profile_image) }}"
                             class="rounded-circle mx-auto mb-3"
                             style="width:100px;height:100px;object-fit:cover;border:3px solid #e2e8f0;">
                    @else
                        <div class="mgr-avatar-placeholder yellow mx-auto mb-3"
                             style="width:100px;height:100px;font-size:36px;">
                            {{ strtoupper(substr($vehicle->driver_name ?? 'D', 0, 1)) }}
                        </div>
                    @endif

                    <h5 class="mb-1 fw-bold">{{ $vehicle->driver_name ?? '—' }}</h5>
                    <p class="text-muted mb-2" style="font-size:13px;">{{ $vehicle->driver_email ?? '—' }}</p>

                    {{-- Driver Status --}}
                    @if($vehicle->driver_status === 'ACTIVE')
                        <span class="status-pill pill-active"><i class="ti ti-circle-check me-1"></i>Active</span>
                    @else
                        <span class="status-pill pill-inactive"><i class="ti ti-circle-x me-1"></i>Inactive</span>
                    @endif

                    <hr class="my-3">

                    <p class="mb-1 text-muted small">
                        <i class="ti ti-calendar me-1"></i>
                        Joined {{ \Carbon\Carbon::parse($vehicle->driver_joined)->format('d M Y') }}
                    </p>
                    @if($vehicle->last_login_date)
                    <p class="mb-0 text-muted small">
                        <i class="ti ti-login me-1"></i>
                        Last login: {{ \Carbon\Carbon::parse($vehicle->last_login_date)->format('d M Y, h:i A') }}
                    </p>
                    @endif

                    <hr class="my-3">

                    {{-- Vehicle Overall Status --}}
                    <div class="text-start px-2">
                        <p class="text-muted small mb-2">Vehicle Approval Status</p>
                        <span class="status-pill pill-approved">
                            <i class="ti ti-circle-check me-1"></i>Approved
                        </span>
                    </div>

                    <hr class="my-3">

                    {{-- Vehicle Quick Info --}}
                    <div class="text-start px-2">
                        <p class="text-muted small mb-2">Vehicle Info</p>
                        <div class="d-flex flex-column gap-2">
                            <div style="background:#f8fafc;border-radius:8px;padding:10px 12px;">
                                <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">Type</div>
                                <div class="fw-semibold" style="font-size:13px;">{{ $vehicle->vehicle_type_name }}</div>
                            </div>
                            <div style="background:#f8fafc;border-radius:8px;padding:10px 12px;">
                                <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">Brand</div>
                                <div class="fw-semibold" style="font-size:13px;">{{ $vehicle->brand }}</div>
                            </div>
                            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:10px 12px;">
                                <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">Number Plate</div>
                                <div class="fw-bold" style="font-size:15px;color:#166534;letter-spacing:1px;">{{ $vehicle->vehicle_number }}</div>
                            </div>
                            <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:10px 12px;">
                            <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">
                                Insurance Start Date
                            </div>
                            <div class="fw-semibold" style="font-size:13px;color:#1d4ed8;">
                                {{ $vehicle->insurance_start_date ? \Carbon\Carbon::parse($vehicle->insurance_start_date)->format('d M Y') : '—' }}
                            </div>
                        </div>

                        <div style="background:#fefce8;border:1px solid #fde68a;border-radius:8px;padding:10px 12px;">
                            <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">
                                Insurance End Date
                            </div>
                            <div class="fw-semibold" style="font-size:13px;color:#92400e;">
                                {{ $vehicle->insurance_end_date ? \Carbon\Carbon::parse($vehicle->insurance_end_date)->format('d M Y') : '—' }}
                            </div>
                        </div>

                        <div style="background:#f5f3ff;border:1px solid #ddd6fe;border-radius:8px;padding:10px 12px;">
                            <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">
                                COD Date
                            </div>
                            <div class="fw-semibold" style="font-size:13px;color:#5b21b6;">
                                {{ $vehicle->cod_date ? \Carbon\Carbon::parse($vehicle->cod_date)->format('d M Y') : '—' }}
                            </div>
                        </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ── RIGHT: Details ── --}}
        <div class="col-md-8">
            <div class="mgr-card">
                <div class="mgr-card-body">

                    {{-- Driver Personal Info --}}
                    <h6 class="fw-bold mb-3" style="font-size:13px;text-transform:uppercase;letter-spacing:.5px;color:#64748b;">
                        <i class="ti ti-user me-1"></i>Driver Information
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Full Name</p>
                            <p class="fw-medium mb-0">{{ $vehicle->driver_name ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Mobile</p>
                            <p class="fw-medium mb-0">{{ $vehicle->driver_mobile ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Email</p>
                            <p class="fw-medium mb-0">{{ $vehicle->driver_email ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Address / Location</p>
                            <p class="fw-medium mb-0">{{ $vehicle->address ?? '—' }}</p>
                        </div>
                    </div>

                    <hr class="my-3">

                    {{-- Bank Info --}}
                    <h6 class="fw-bold mb-3" style="font-size:13px;text-transform:uppercase;letter-spacing:.5px;color:#64748b;">
                        <i class="ti ti-building-bank me-1"></i>Bank Information
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Bank Name</p>
                            <p class="fw-medium mb-0">{{ $vehicle->bank_name ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Account Number</p>
                            <p class="fw-medium mb-0">{{ $vehicle->account_number ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Branch Name</p>
                            <p class="fw-medium mb-0">{{ $vehicle->branch_name ?? '—' }}</p>
                        </div>
                    </div>

                    <hr class="my-3">

                    {{-- Document Status --}}
                    <h6 class="fw-bold mb-3" style="font-size:13px;text-transform:uppercase;letter-spacing:.5px;color:#64748b;">
                        <i class="ti ti-file-description me-1"></i>Vehicle Documents
                    </h6>

                    <div class="row g-3">

                        {{-- Driving License --}}
                        @php
                            $dlExt  = strtolower(pathinfo($vehicle->driving_license ?? '', PATHINFO_EXTENSION));
                            $dlS    = $vehicle->driving_license_status ?? 'PENDING';
                            $dlPill = match($dlS) { 'APPROVED' => 'pill-approved', 'REJECTED' => 'pill-rejected', default => 'pill-pending' };
                        @endphp
                        <div class="col-sm-4">
                            <div class="doc-card">
                                <div class="doc-img-wrap">
                                    @if($vehicle->driving_license && in_array($dlExt, ['jpg','jpeg','png']))
                                        <img src="{{ asset('public/uploads/vehicle_docs/'.$vehicle->driving_license) }}" alt="Driving License">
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
                                    <div class="doc-title">
                                        <i class="ti ti-id me-1 text-primary"></i>Driving License
                                    </div>
                                    <div class="doc-filename">{{ $vehicle->driving_license ?? 'No file' }}</div>
                                    @if($vehicle->driving_license)
                                    <a href="{{ asset('public/uploads/vehicle_docs/'.$vehicle->driving_license) }}"
                                       target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="ti ti-eye me-1"></i>View
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Insurance --}}
                        @php
                            $insExt  = strtolower(pathinfo($vehicle->insurance ?? '', PATHINFO_EXTENSION));
                            $insS    = $vehicle->insurance_status ?? 'PENDING';
                            $insPill = match($insS) { 'APPROVED' => 'pill-approved', 'REJECTED' => 'pill-rejected', default => 'pill-pending' };
                        @endphp
                        <div class="col-sm-4">
                            <div class="doc-card">
                                <div class="doc-img-wrap">
                                    @if($vehicle->insurance && in_array($insExt, ['jpg','jpeg','png']))
                                        <img src="{{ asset('public/uploads/vehicle_docs/'.$vehicle->insurance) }}" alt="Insurance">
                                    @elseif($vehicle->insurance)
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
                                        <span class="status-pill {{ $insPill }}">{{ ucfirst(strtolower($insS)) }}</span>
                                    </div>
                                </div>
                                <div class="doc-body">
                                    <div class="doc-title">
                                        <i class="ti ti-shield me-1 text-primary"></i>Insurance
                                    </div>
                                    <div class="doc-filename">{{ $vehicle->insurance ?? 'No file' }}</div>
                                    @if($vehicle->insurance)
                                    <a href="{{ asset('public/uploads/vehicle_docs/'.$vehicle->insurance) }}"
                                       target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="ti ti-eye me-1"></i>View
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Vehicle Book --}}
                        @php
                            $vbExt  = strtolower(pathinfo($vehicle->vehicle_book ?? '', PATHINFO_EXTENSION));
                            $vbS    = $vehicle->vehicle_book_status ?? 'PENDING';
                            $vbPill = match($vbS) { 'APPROVED' => 'pill-approved', 'REJECTED' => 'pill-rejected', default => 'pill-pending' };
                        @endphp
                        <div class="col-sm-4">
                            <div class="doc-card">
                                <div class="doc-img-wrap">
                                    @if($vehicle->vehicle_book && in_array($vbExt, ['jpg','jpeg','png']))
                                        <img src="{{ asset('public/uploads/vehicle_docs/'.$vehicle->vehicle_book) }}" alt="Vehicle Book">
                                    @elseif($vehicle->vehicle_book)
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
                                        <span class="status-pill {{ $vbPill }}">{{ ucfirst(strtolower($vbS)) }}</span>
                                    </div>
                                </div>
                                <div class="doc-body">
                                    <div class="doc-title">
                                        <i class="ti ti-book me-1 text-primary"></i>Vehicle Book (RC)
                                    </div>
                                    <div class="doc-filename">{{ $vehicle->vehicle_book ?? 'No file' }}</div>
                                    @if($vehicle->vehicle_book)
                                    <a href="{{ asset('public/uploads/vehicle_docs/'.$vehicle->vehicle_book) }}"
                                       target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="ti ti-eye me-1"></i>View
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>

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