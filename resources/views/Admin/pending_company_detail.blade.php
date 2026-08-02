@extends('layouts.admin_master')

@section('title', 'Review — ' . $company->name)

@push('styles')
<style>
    .page-header {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:16px;
        margin-bottom:24px;
        flex-wrap:wrap;
    }

    .header-left {
        display:flex;
        align-items:center;
        gap:14px;
        flex-wrap:wrap;
    }

    .status-pill {
        font-size:11px;
        font-weight:700;
        padding:6px 14px;
        border-radius:30px;
        background:#fef9c3;
        color:#854d0e;
        display:inline-flex;
        align-items:center;
        gap:6px;
        white-space:nowrap;
    }

    .company-card {
        background:#fff;
        border:1px solid #e2e8f0;
        border-radius:18px;
        overflow:hidden;
        height:100%;
        box-shadow:0 8px 24px rgba(15,23,42,.04);
    }

    .cover-bg {
        height:110px;
        background:linear-gradient(135deg,#d97706 0%,#f59e0b 100%);
        border-radius:18px 18px 0 0;
        position:relative;
    }

    .avatars-wrap {
        position:absolute;
        bottom:-40px;
        left:24px;
    }

    .avatars {
        width:82px;
        height:82px;
        border-radius:50%;
        border:4px solid #fff;
        background:#f59e0b;
        color:#fff;
        font-size:28px;
        font-weight:800;
        display:flex;
        align-items:center;
        justify-content:center;
        box-shadow:0 4px 12px rgba(0,0,0,.14);
        object-fit:cover;
    }

    .company-body {
        padding:56px 24px 24px;
    }

    .info-row {
        display:flex;
        align-items:flex-start;
        gap:14px;
        padding:13px 0;
        border-bottom:1px solid #f1f5f9;
    }

    .info-row:last-child {
        border-bottom:none;
    }

    .info-icon {
        width:36px;
        height:36px;
        border-radius:10px;
        display:flex;
        align-items:center;
        justify-content:center;
        flex-shrink:0;
    }

    .info-label {
        font-size:11px;
        color:#94a3b8;
        text-transform:uppercase;
        letter-spacing:.4px;
        margin-bottom:3px;
        font-weight:700;
    }

    .info-value {
        font-size:14px;
        color:#0f172a;
        font-weight:600;
        word-break:break-word;
    }

    .review-box {
        background:#fff;
        border:1px solid #e2e8f0;
        border-radius:18px;
        padding:24px;
        box-shadow:0 8px 24px rgba(15,23,42,.04);
    }

    .review-title {
        font-size:13px;
        font-weight:800;
        color:#64748b;
        text-transform:uppercase;
        letter-spacing:.5px;
        margin-bottom:18px;
        display:flex;
        align-items:center;
        gap:6px;
    }

    .action-card {
        border-radius:16px;
        padding:20px;
        height:100%;
    }

    .action-title {
        font-size:14px;
        font-weight:800;
        margin-bottom:8px;
        display:flex;
        align-items:center;
        gap:6px;
    }

    .action-text {
        font-size:12px;
        color:#4b5563;
        line-height:1.6;
        margin-bottom:16px;
    }

    .document-preview-card {
        background:#fff;
        border:1px solid #e2e8f0;
        border-radius:18px;
        padding:20px;
        margin-top:22px;
        box-shadow:0 8px 24px rgba(15,23,42,.04);
    }

    .document-frame {
        width:100%;
        height:520px;
        border:1px solid #e2e8f0;
        border-radius:14px;
        background:#f8fafc;
    }

    .document-image {
        width:100%;
        max-height:520px;
        object-fit:contain;
        border:1px solid #e2e8f0;
        border-radius:14px;
        background:#f8fafc;
        padding:10px;
    }

    @media(max-width:768px) {
        .review-box {
            padding:18px;
        }

        .document-frame {
            height:380px;
        }
    }
</style>
@endpush

@section('content')

@php
    $docUrl = null;
    $docExt = null;

    if (!empty($company->company_doc)) {
        $docExt = strtolower(pathinfo($company->company_doc, PATHINFO_EXTENSION));

        if (\Illuminate\Support\Str::startsWith($company->company_doc, 'company_docs/')) {
            $docUrl = asset('storage/app/public/' . $company->company_doc);
        } else {
            $docUrl = asset('storage/app/public/' . $company->company_doc);
        }
    }
@endphp

<div class="toast-container-custom">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center">
            <i class="ti ti-circle-check fs-5 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center">
            <i class="ti ti-alert-circle fs-5 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>

<div class="container-fluid">

    <div class="page-header">
        <div class="header-left">
            <a href="{{ route('admin.pending.companies.list') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ti ti-arrow-left me-1"></i> Back to Pending
            </a>

            <div>
                <h1 class="fs-3 fw-bold mb-0">Review: {{ $company->name }}</h1>
                <p class="mb-0 text-muted" style="font-size:13px;">
                    Registered {{ \Carbon\Carbon::parse($company->created_at)->diffForHumans() }}
                </p>
            </div>
        </div>

        <span class="status-pill">
            <i class="ti ti-clock-hour-4"></i>
            {{ $company->admin_approval ?? 'Pending' }}
        </span>
    </div>

    <div class="row g-4">

        <div class="col-xl-4">
            <div class="company-card">
                <div class="cover-bg">
                    <div class="avatars-wrap">
                        @if($company->profile_image)
                            <img src="{{ asset('public/uploads/users/'.$company->profile_image) }}" class="avatars">
                        @else
                            <div class="avatars">{{ strtoupper(substr($company->name, 0, 1)) }}</div>
                        @endif
                    </div>
                </div>

                <div class="company-body">
                    <div style="font-size:19px;font-weight:800;color:#0f172a;">{{ $company->name }}</div>
                    <div style="font-size:13px;color:#64748b;margin-top:2px;">Company / Manager</div>

                    <hr style="border-color:#f1f5f9;margin:18px 0;">

                    <!-- <div class="info-row">
                        <div class="info-icon" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                            <i class="ti ti-map-pin" style="color:#22c55e;font-size:16px;"></i>
                        </div>
                        <div>
                            <div class="info-label">Address</div>
                            <div class="info-value">{{ $company->address ?? '—' }}</div>
                        </div>
                    </div> -->
                    <div class="info-row">
                        <div class="info-icon" style="background:#eff6ff;border:1px solid #dbeafe;">
                            <i class="ti ti-mail" style="color:#3b82f6;font-size:16px;"></i>
                        </div>
                        <div>
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ $company->email ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                            <i class="ti ti-phone" style="color:#16a34a;font-size:16px;"></i>
                        </div>
                        <div>
                            <div class="info-label">Mobile</div>
                            <div class="info-value">{{ $company->mobile ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon" style="background:#faf5ff;border:1px solid #e9d5ff;">
                            <i class="ti ti-user" style="color:#9333ea;font-size:16px;"></i>
                        </div>
                        <div>
                            <div class="info-label">Contact Name</div>
                            <div class="info-value">{{ $company->contact_name ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon" style="background:#fff7ed;border:1px solid #fed7aa;">
                            <i class="ti ti-device-mobile" style="color:#ea580c;font-size:16px;"></i>
                        </div>
                        <div>
                            <div class="info-label">Contact Mobile</div>
                            <div class="info-value">{{ $company->contact_mobile ?? '—' }}</div>
                        </div>
                    </div>
                    <hr style="border-color:#f1f5f9;margin:18px 0;">

<div class="mb-3">
    <h6 class="fw-bold text-primary mb-3">
        <i class="ti ti-file-invoice me-1"></i> Invoice Details
    </h6>
</div>
<!-- 
<div class="info-row">
    <div class="info-icon" style="background:#eff6ff;border:1px solid #dbeafe;">
        <i class="ti ti-home" style="color:#2563eb;font-size:16px;"></i>
    </div>
    <div>
        <div class="info-label">Door No</div>
        <div class="info-value">{{ $company->door_no ?: '—' }}</div>
    </div>
</div> -->

<div class="info-row">
    <div class="info-icon" style="background:#f0fdf4;border:1px solid #bbf7d0;">
        <i class="ti ti-map-pin" style="color:#16a34a;font-size:16px;"></i>
    </div>
    <div>
        <div class="info-label">Address Line 1</div>
        <div class="info-value">{{ $company->address_line_1 ?: '—' }}</div>
    </div>
</div>

<div class="info-row">
    <div class="info-icon" style="background:#fefce8;border:1px solid #fde68a;">
        <i class="ti ti-map-2" style="color:#ca8a04;font-size:16px;"></i>
    </div>
    <div>
        <div class="info-label">Address Line 2</div>
        <div class="info-value">{{ $company->address_line_2 ?: '—' }}</div>
    </div>
</div>

<div class="info-row">
    <div class="info-icon" style="background:#faf5ff;border:1px solid #e9d5ff;">
        <i class="ti ti-mailbox" style="color:#9333ea;font-size:16px;"></i>
    </div>
    <div>
        <div class="info-label">Zip Code</div>
        <div class="info-value">{{ $company->zipcode ?: '—' }}</div>
    </div>
</div>

<div class="info-row">
    <div class="info-icon" style="background:#fff7ed;border:1px solid #fed7aa;">
        <i class="ti ti-printer" style="color:#ea580c;font-size:16px;"></i>
    </div>
    <div>
        <div class="info-label">Fax No</div>
        <div class="info-value">{{ $company->fax_no ?: '—' }}</div>
    </div>
</div>

<div class="info-row">
    <div class="info-icon" style="background:#fdf2f8;border:1px solid #fbcfe8;">
        <i class="ti ti-id-badge" style="color:#db2777;font-size:16px;"></i>
    </div>
    <div>
        <div class="info-label">HR No</div>
        <div class="info-value">{{ $company->hr_no ?: '—' }}</div>
    </div>
</div>

                    <div class="info-row">
                        <div class="info-icon" style="background:#eff6ff;border:1px solid #dbeafe;">
                            <i class="ti ti-world" style="color:#3b82f6;font-size:16px;"></i>
                        </div>
                        <div>
                            <div class="info-label">Website</div>
                            <div class="info-value">
                                @if($company->company_website)
                                    <a href="{{ $company->company_website }}" target="_blank" style="color:#3b82f6;font-size:13px;">
                                        {{ $company->company_website }}
                                    </a>
                                @else
                                    —
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                            <i class="ti ti-calendar" style="color:#16a34a;font-size:16px;"></i>
                        </div>
                        <div>
                            <div class="info-label">Registered</div>
                            <div class="info-value">
                                {{ \Carbon\Carbon::parse($company->created_at)->format('d M Y, h:i A') }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-xl-8">

            <div class="review-box">
                <div class="review-title">
                    <i class="ti ti-shield-check text-warning"></i>
                    Admin Decision
                </div>

                @if($company->admin_approval !== 'Pending')
                    <div class="alert {{ $company->admin_approval === 'Approved' ? 'alert-success' : 'alert-danger' }} d-flex align-items-center gap-2">
                        <i class="ti ti-{{ $company->admin_approval === 'Approved' ? 'circle-check' : 'circle-x' }} fs-5"></i>
                        <div>
                            This company has already been <strong>{{ $company->admin_approval }}</strong>.
                            @if($company->reject_reason)
                                <br>
                                <span class="text-muted" style="font-size:12px;">
                                    Reason: {{ $company->reject_reason }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="action-card" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                            <div class="action-title" style="color:#166534;">
                                <i class="ti ti-circle-check"></i> Approve Company
                            </div>

                            <p class="action-text">
                                Approving grants the company full access to the platform.
                            </p>

                            <button type="button"
                                    class="btn btn-success btn-sm w-100"
                                    data-bs-toggle="modal"
                                    data-bs-target="#approveModal"
                                    {{ $company->admin_approval !== 'Pending' ? 'disabled' : '' }}>
                                <i class="ti ti-check me-1"></i> Approve
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="action-card" style="background:#fef2f2;border:1px solid #fecaca;">
                            <div class="action-title" style="color:#991b1b;">
                                <i class="ti ti-circle-x"></i> Reject Company
                            </div>

                            <p class="action-text">
                                Rejecting will notify the company with your reason.
                            </p>

                            <button type="button"
                                    class="btn btn-danger btn-sm w-100"
                                    data-bs-toggle="modal"
                                    data-bs-target="#rejectModal"
                                    {{ $company->admin_approval !== 'Pending' ? 'disabled' : '' }}>
                                <i class="ti ti-x me-1"></i> Reject
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            @if($docUrl)
                <div class="document-preview-card" id="companyDocumentPreview">
                    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                        <div>
                            <div class="review-title mb-1">
                                <i class="ti ti-file-certificate text-primary"></i>
                                Company Document Preview
                            </div>
                            <p class="text-muted mb-0" style="font-size:12px;">
                                Preview document without opening a new page.
                            </p>
                        </div>

                        <a href="{{ $docUrl }}" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-external-link me-1"></i> Open Full
                        </a>
                    </div>

                    @if(in_array($docExt, ['jpg', 'jpeg', 'png', 'webp']))
                        <img src="{{ $docUrl }}" class="document-image" alt="Company Document">
                    @elseif($docExt === 'pdf')
                        <iframe src="{{ $docUrl }}" class="document-frame"></iframe>
                    @else
                        <div class="alert alert-warning mb-0">
                            Preview not available for this file type.
                            <a href="{{ $docUrl }}" target="_blank">Open document</a>
                        </div>
                    @endif
                </div>
            @endif

        </div>
    </div>
</div>

{{-- Approve Modal --}}
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="border-bottom:1px solid #dcfce7;background:#f0fdf4;">
                <h5 class="modal-title text-success">
                    <i class="ti ti-circle-check me-2"></i>Approve Company
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.pending.companies.approve', $company->id) }}" method="POST">
                @csrf

                <div class="modal-body">
                    <p style="font-size:14px;color:#475569;line-height:1.7;margin-bottom:0;">
                        Are you sure you want to approve
                        <strong>{{ $company->name }}</strong>?
                        Once approved, this company can login and access the dashboard.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="ti ti-check me-1"></i>Confirm Approve
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reject Modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="border-bottom:1px solid #fee2e2;background:#fef2f2;">
                <h5 class="modal-title text-danger">
                    <i class="ti ti-circle-x me-2"></i>Reject Company
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.pending.companies.reject', $company->id) }}" method="POST">
                @csrf

                <div class="modal-body">
                    <p style="font-size:13px;color:#64748b;">
                        You are rejecting <strong>{{ $company->name }}</strong>. Please provide a reason.
                    </p>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Rejection Reason <span class="text-danger">*</span>
                        </label>

                        <textarea name="reject_reason"
                                  class="form-control @error('reject_reason') is-invalid @enderror"
                                  rows="4"
                                  placeholder="e.g. Incomplete documentation, invalid business details..."
                                  required
                                  style="font-size:13px;">{{ old('reject_reason') }}</textarea>

                        @error('reject_reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="ti ti-x me-1"></i>Confirm Reject
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
setTimeout(function() {
    document.querySelectorAll('.alert').forEach(function(el) {
        el.style.transition = 'opacity .5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    });
}, 4000);

@if($errors->any())
    var rejectModal = new bootstrap.Modal(document.getElementById('rejectModal'));
    rejectModal.show();
@endif
</script>
@endpush