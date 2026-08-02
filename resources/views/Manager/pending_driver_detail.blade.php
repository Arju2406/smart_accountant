@extends('layouts.admin_master')

@section('title', 'Driver Review')

@section('content')

<style>
.content {
    margin-left: 220px;
}
</style>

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

@php
    $overallStatus = $driver->admin_approval ?? 'Pending';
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

  $gs = $document->goverment_proof_approval ?? 'PENDING';
$ps = $document->passport_proof_approval ?? 'PENDING';
$ls = $document->legal_doc_approval ?? 'PENDING';
$os = $document->offer_letter_approval ?? 'PENDING';

$hasGovDoc = !empty($document->goverment_proof);
$hasPassportDoc = !empty($document->passport_proof);
$hasLegalDoc = !empty($document->legal_doc);
$hasOfferLetter = !empty($document->offer_letter);
    // Build blocking logic
    $pendingDocs  = [];
    $rejectedDocs = [];

    if ($hasGovDoc && $gs === 'PENDING')   $pendingDocs[]  = 'Government ID';
    if ($hasGovDoc && $gs === 'REJECTED')  $rejectedDocs[] = 'Government ID';
    if ($hasPassportDoc && $ps === 'PENDING')  $pendingDocs[]  = 'Passport';
    if ($hasPassportDoc && $ps === 'REJECTED') $rejectedDocs[] = 'Passport';
if ($hasLegalDoc && $ls === 'PENDING') {
    $pendingDocs[] = 'Employment contract';
}

if ($hasLegalDoc && $ls === 'REJECTED') {
    $rejectedDocs[] = 'Employment contract';
}

if ($hasOfferLetter && $os === 'PENDING') {
    $pendingDocs[] = 'Employment letter';
}

if ($hasOfferLetter && $os === 'REJECTED') {
    $rejectedDocs[] = 'Employment letter';
}
    $canApproveDriver = empty($pendingDocs) && empty($rejectedDocs);
@endphp

<div class="container-fluid pb-5">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('manager.pending_driver_approval') }}" class="btn btn-sm btn-outline-secondary">
                <i class="ti ti-arrow-left me-1"></i>Back
            </a>
            <div>
                <div class="page-header-title">Driver Review</div>
                <p class="page-header-sub">{{ $driver->name ?? $driver->email ?? 'Driver #'.$driver->id }}</p>
            </div>
        </div>
        <span class="status-pill {{ $pillClass }}">
            <i class="ti {{ $pillIcon }}"></i>
            {{ ucfirst(strtolower($overallStatus)) }}
        </span>
    </div>

    <div class="row g-4">

        {{-- ══════════ LEFT — Driver Info ══════════ --}}
        <div class="col-xl-4 col-lg-5">
            <div class="mgr-card h-100">

                <div class="mgr-card-header">
                    @if($driver->profile_image)
                        <img src="{{ asset('public/uploads/users/'.$driver->profile_image) }}" class="mgr-avatar">
                    @else
                        <div class="mgr-avatar-placeholder yellow">
                            {{ strtoupper(substr($driver->name ?? $driver->email ?? 'D', 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a;">{{ $driver->name ?? '—' }}</div>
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
                            <div class="info-value">{{ $driver->email ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon green">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                                <rect x="5" y="2" width="14" height="20" rx="2" ry="2"/>
                                <line x1="12" y1="18" x2="12.01" y2="18"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Mobile</div>
                            <div class="info-value">{{ $driver->mobile ?? '—' }}</div>
                        </div>
                    </div>
                    {{-- Emergency Contact Number --}}
                    <div class="info-row">
                        <div class="info-icon purple">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9333ea" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3.11 4.18 2 2 0 0 1 5.11 2h3a2 2 0 0 1 2 1.72c.12.89.37 1.76.72 2.57a2 2 0 0 1-.45 2.11L9.91 9.91a16 16 0 0 0 4.18 4.18l1.51-1.51a2 2 0 0 1 2.11-.45c.81.35 1.68.6 2.57.72A2 2 0 0 1 22 16.92z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Emergency Contact Number</div>
                            <div class="info-value">{{ $driver->contact_mobile ?? '—' }}</div>
                        </div>
                    </div>

                    {{-- Emergency Contact Person --}}
                    <div class="info-row">
                        <div class="info-icon purple">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9333ea" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M4 21v-2a4 4 0 0 1 3-3.87"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Emergency Contact Person</div>
                            <div class="info-value">{{ $driver->relation_name ?? '—' }}</div>
                        </div>
                    </div>

                    {{-- Relationship --}}
                    <div class="info-row">
                        <div class="info-icon purple">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9333ea" stroke-width="2">
                                <path d="M16 7a4 4 0 0 1-8 0"/>
                                <path d="M12 14v7"/>
                                <path d="M8 21h8"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Relationship</div>
                            <div class="info-value">{{ $driver->relation ?? '—' }}</div>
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
                            <div class="info-label">Location / Address</div>
                            <div class="info-value">{{ $driver->address ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon teal">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2">
                                <rect x="2" y="5" width="20" height="14" rx="2"/>
                                <line x1="2" y1="10" x2="22" y2="10"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Bank Name</div>
                            <div class="info-value">{{ $driver->bank_name ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon teal">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2">
                                <rect x="2" y="5" width="20" height="14" rx="2"/>
                                <line x1="6" y1="14" x2="10" y2="14"/>
                                <line x1="2" y1="10" x2="22" y2="10"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Account Number</div>
                            <div class="info-value">{{ $driver->account_number ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon teal">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2">
                                <line x1="6" y1="3" x2="6" y2="15"/>
                                <circle cx="18" cy="6" r="3"/>
                                <circle cx="6" cy="18" r="3"/>
                                <path d="M18 9a9 9 0 0 1-9 9"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Branch Name</div>
                            <div class="info-value">{{ $driver->branch_name ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon sky">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        </div>
                        <div>
                            <div class="info-label">Registered</div>
                            <div class="info-value">{{ $driver->created_at->format('d M Y') }}</div>
                        </div>
                    </div>

                    @if($driver->reject_reason)
                    <div class="reject-notice">
                        <i class="ti ti-alert-triangle"></i>
                        <div><strong>Rejected:</strong> {{ $driver->reject_reason }}</div>
                    </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- ══════════ RIGHT — Documents ══════════ --}}
        <div class="col-xl-8 col-lg-7">

            <div class="section-label">Uploaded Documents</div>

            {{-- Doc status checklist notice --}}
            @if(!$canApproveDriver && $overallStatus !== 'Approved')
            <div class="alert alert-warning d-flex align-items-start gap-2 mb-3">
                <i class="ti ti-alert-triangle mt-1"></i>
                <div>
                    <strong>All documents must be Approved before approving the driver.</strong>
                    <ul class="mb-0 mt-1 ps-3" style="font-size:13px;">
                        @foreach($pendingDocs as $doc)
                            <li><span class="text-warning fw-semibold">{{ $doc }}</span> — Pending review</li>
                        @endforeach
                        @foreach($rejectedDocs as $doc)
                            <li><span class="text-danger fw-semibold">{{ $doc }}</span> — Rejected</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

           @if(
    $document &&
    (
        $document->goverment_proof ||
        $document->passport_proof ||
        $document->legal_doc ||
        $document->offer_letter
    )
)
            <div class="row g-3">

                {{-- Government ID --}}
                @if($document->goverment_proof)
                @php
                    $govExt = strtolower(pathinfo($document->goverment_proof, PATHINFO_EXTENSION));
                    $gPill  = match($gs) { 'APPROVED' => 'pill-approved', 'REJECTED' => 'pill-rejected', default => 'pill-pending' };
                @endphp
                <div class="col-md-6">
                    <div class="doc-card">
                        <div class="doc-img-wrap">
                            @if(in_array($govExt, ['jpg','jpeg','png']))
                                <img src="{{ asset('public/uploads/documents/'.$document->goverment_proof) }}" alt="Government ID">
                            @else
                                <div class="doc-pdf-placeholder">
                                    <i class="ti ti-file-type-pdf"></i>
                                    <span>PDF Document</span>
                                </div>
                            @endif
                            <div class="doc-status-badge">
                                <span class="status-pill {{ $gPill }}">{{ ucfirst(strtolower($gs)) }}</span>
                            </div>
                        </div>
                        <div class="doc-body">
                            <div class="doc-title"><i class="ti ti-id-badge me-1 text-primary"></i>Government ID</div>
                            <div class="doc-filename">{{ $document->goverment_proof }}</div>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ asset('public/uploads/documents/'.$document->goverment_proof) }}"
                                   target="_blank" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-eye me-1"></i>View
                                </a>
                                {{-- Hidden approve form --}}
                                <form id="approveGovForm" action="{{ route('manager.driver_doc_update', $driver->id) }}" method="POST" style="display:none;">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="doc_type" value="government_id">
                                    <input type="hidden" name="status" value="APPROVED">
                                </form>
                                @if($gs !== 'APPROVED')
                                <button type="button" class="btn btn-sm btn-success doc-approve-btn"
                                    data-form="approveGovForm"
                                    data-label="Government ID">
                                    <i class="ti ti-check me-1"></i>Approve
                                </button>
                                @endif
                                @if($gs !== 'REJECTED')
                                <button type="button" class="btn btn-sm btn-danger doc-reject-btn"
                                    data-doc="government_id"
                                    data-label="Government ID">
                                    <i class="ti ti-x me-1"></i>Reject
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Passport --}}
                @if($document->passport_proof)
                @php
                    $ppExt = strtolower(pathinfo($document->passport_proof, PATHINFO_EXTENSION));
                    $pPill = match($ps) { 'APPROVED' => 'pill-approved', 'REJECTED' => 'pill-rejected', default => 'pill-pending' };
                @endphp
                <div class="col-md-6">
                    <div class="doc-card">
                        <div class="doc-img-wrap">
                            @if(in_array($ppExt, ['jpg','jpeg','png']))
                                <img src="{{ asset('public/uploads/documents/'.$document->passport_proof) }}" alt="Passport">
                            @else
                                <div class="doc-pdf-placeholder">
                                    <i class="ti ti-file-type-pdf"></i>
                                    <span>PDF Document</span>
                                </div>
                            @endif
                            <div class="doc-status-badge">
                                <span class="status-pill {{ $pPill }}">{{ ucfirst(strtolower($ps)) }}</span>
                            </div>
                        </div>
                        <div class="doc-body">
                            <div class="doc-title"><i class="ti ti-passport me-1 text-primary"></i>Passport</div>
                            <div class="doc-filename">{{ $document->passport_proof }}</div>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ asset('public/uploads/documents/'.$document->passport_proof) }}"
                                   target="_blank" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-eye me-1"></i>View
                                </a>
                                {{-- Hidden approve form --}}
                                <form id="approvePassportForm" action="{{ route('manager.driver_doc_update', $driver->id) }}" method="POST" style="display:none;">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="doc_type" value="passport">
                                    <input type="hidden" name="status" value="APPROVED">
                                </form>
                                @if($ps !== 'APPROVED')
                                <button type="button" class="btn btn-sm btn-success doc-approve-btn"
                                    data-form="approvePassportForm"
                                    data-label="Passport">
                                    <i class="ti ti-check me-1"></i>Approve
                                </button>
                                @endif
                                @if($ps !== 'REJECTED')
                                <button type="button" class="btn btn-sm btn-danger doc-reject-btn"
                                    data-doc="passport"
                                    data-label="Passport">
                                    <i class="ti ti-x me-1"></i>Reject
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif
@if($document->legal_doc)
@php
    $legalExt = strtolower(pathinfo($document->legal_doc, PATHINFO_EXTENSION));
    $lPill = match($ls) {
        'APPROVED' => 'pill-approved',
        'REJECTED' => 'pill-rejected',
        default => 'pill-pending'
    };
@endphp

<div class="col-md-6">
    <div class="doc-card">
        <div class="doc-img-wrap">
            @if(in_array($legalExt,['jpg','jpeg','png']))
                <img src="{{ asset('public/uploads/documents/'.$document->legal_doc) }}">
            @else
                <div class="doc-pdf-placeholder">
                    <i class="ti ti-file-type-pdf"></i>
                    <span>PDF Document</span>
                </div>
            @endif

            <div class="doc-status-badge">
                <span class="status-pill {{ $lPill }}">
                    {{ ucfirst(strtolower($ls)) }}
                </span>
            </div>
        </div>

        <div class="doc-body">
            <div class="doc-title">
                <i class="ti ti-file-text me-1 text-primary"></i>
                Employment contract
            </div>

            <div class="doc-filename">{{ $document->legal_doc }}</div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ asset('public/uploads/documents/'.$document->legal_doc) }}"
                   target="_blank"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-eye me-1"></i>View
                </a>

                <form id="approveLegalForm"
                      action="{{ route('manager.driver_doc_update',$driver->id) }}"
                      method="POST"
                      style="display:none;">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="doc_type" value="legal_doc">
                    <input type="hidden" name="status" value="APPROVED">
                </form>

                @if($ls !== 'APPROVED')
                <button type="button"
                        class="btn btn-sm btn-success doc-approve-btn"
                        data-form="approveLegalForm"
                        data-label="Legal Document">
                    Approve
                </button>
                @endif

                @if($ls !== 'REJECTED')
                <button type="button"
                        class="btn btn-sm btn-danger doc-reject-btn"
                        data-doc="legal_doc"
                        data-label="Legal Document">
                    Reject
                </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endif


{{-- Employment letter --}}
@if($document->offer_letter)
@php
    $offerExt = strtolower(pathinfo($document->offer_letter, PATHINFO_EXTENSION));

    $oPill = match($os) {
        'APPROVED' => 'pill-approved',
        'REJECTED' => 'pill-rejected',
        default    => 'pill-pending'
    };
@endphp

<div class="col-md-6">
    <div class="doc-card">
        <div class="doc-img-wrap">

            @if(in_array($offerExt, ['jpg','jpeg','png']))
                <img src="{{ asset('public/uploads/documents/'.$document->offer_letter) }}"
                     alt="Employment letter">
            @else
                <div class="doc-pdf-placeholder">
                    <i class="ti ti-file-type-pdf"></i>
                    <span>PDF Document</span>
                </div>
            @endif

            <div class="doc-status-badge">
                <span class="status-pill {{ $oPill }}">
                    {{ ucfirst(strtolower($os)) }}
                </span>
            </div>
        </div>

        <div class="doc-body">
            <div class="doc-title">
                <i class="ti ti-file-certificate me-1 text-primary"></i>
                Employment letter
            </div>

            <div class="doc-filename">
                {{ $document->offer_letter }}
            </div>

            <div class="d-flex gap-2 flex-wrap">

                <a href="{{ asset('public/uploads/documents/'.$document->offer_letter) }}"
                   target="_blank"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-eye me-1"></i>View
                </a>

                {{-- Hidden approve form --}}
                <form id="approveOfferForm"
                      action="{{ route('manager.driver_doc_update', $driver->id) }}"
                      method="POST"
                      style="display:none;">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="doc_type" value="offer_letter">
                    <input type="hidden" name="status" value="APPROVED">
                </form>

                @if($os !== 'APPROVED')
                <button type="button"
                        class="btn btn-sm btn-success doc-approve-btn"
                        data-form="approveOfferForm"
                        data-label="Offer Letter">
                    <i class="ti ti-check me-1"></i>Approve
                </button>
                @endif

                @if($os !== 'REJECTED')
                <button type="button"
                        class="btn btn-sm btn-danger doc-reject-btn"
                        data-doc="offer_letter"
                        data-label="Offer Letter">
                    <i class="ti ti-x me-1"></i>Reject
                </button>
                @endif

            </div>
        </div>
    </div>
</div>
@endif
            </div>
            @else
            <div class="empty-state">
                <i class="ti ti-file-off"></i>
                <p>No documents uploaded yet.</p>
            </div>
            @endif

        </div>
    </div>
</div>

{{-- ══════════ Sticky Action Bar ══════════ --}}
<div class="action-bar">
    <div>
        <div class="action-bar-title">Overall Decision</div>
        <div class="action-bar-sub">
            @if(!$canApproveDriver)
                All documents must be approved before approving the driver
            @else
                Approve or reject this driver account entirely
            @endif
        </div>
    </div>
    <div class="d-flex gap-2 flex-wrap align-items-center">

        {{-- Hidden overall approve form --}}
        <form id="approveDriverForm" action="{{ route('manager.driver_overall_update', $driver->id) }}" method="POST" style="display:none;">
            @csrf @method('PATCH')
            <input type="hidden" name="action" value="approve">
        </form>

        @if($driver->admin_approval !== 'Approved')
            @if($canApproveDriver)
                <button type="button" class="btn btn-success px-4" id="approveDriverBtn">
                    <i class="ti ti-circle-check me-1"></i>Approve Driver
                </button>
            @else
                <button type="button" class="btn btn-success px-4 disabled" id="approveDriverBtnBlocked"
                    title="Approve or reject all documents first">
                    <i class="ti ti-lock me-1"></i>Approve Driver
                </button>
            @endif
        @endif

        @if($driver->admin_approval !== 'Rejected')
        <button type="button" class="btn btn-danger px-4" id="rejectDriverBtn">
            <i class="ti ti-circle-x me-1"></i>Reject Driver
        </button>
        @endif
    </div>
</div>

{{-- ══════════ MODAL — Blocked (docs not all approved) ══════════ --}}
<div class="modal fade mgr-modal" id="blockedModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-warning"><i class="ti ti-lock me-2"></i>Cannot Approve Driver</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div style="width:56px;height:56px;border-radius:50%;background:#fef9c3;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                    <i class="ti ti-alert-triangle" style="font-size:26px;color:#ca8a04;"></i>
                </div>
                <p class="fw-semibold mb-2">All documents must be <span class="text-success">Approved</span> first</p>
                <div id="blockedDocList" style="font-size:13px;"></div>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">OK, I'll review documents</button>
            </div>
        </div>
    </div>
</div>

{{-- ══════════ MODAL — Confirm Doc Approve ══════════ --}}
<div class="modal fade mgr-modal" id="confirmApproveDocModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-success"><i class="ti ti-circle-check me-2"></i>Approve Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-3">
                <p class="mb-1 text-muted">Are you sure you want to approve</p>
                <p class="fw-bold mb-0" id="approveDocLabel"></p>
            </div>
            <div class="modal-footer justify-content-center gap-2">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success btn-sm" id="approveDocConfirmBtn">
                    <i class="ti ti-check me-1"></i>Yes, Approve
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══════════ MODAL — Confirm Doc Reject ══════════ --}}
<div class="modal fade mgr-modal" id="confirmRejectDocModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="ti ti-alert-triangle me-2"></i>Reject Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('manager.driver_doc_update', $driver->id) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="doc_type" id="rejectDocType" value="">
                <input type="hidden" name="status" value="REJECTED">
                <div class="modal-body text-center py-3">
                    <p class="mb-1 text-muted">Are you sure you want to reject</p>
                    <p class="fw-bold mb-0" id="rejectDocLabel"></p>
                </div>
                <div class="modal-footer justify-content-center gap-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="ti ti-x me-1"></i>Yes, Reject
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ══════════ MODAL — Confirm Approve Driver ══════════ --}}
<div class="modal fade mgr-modal" id="confirmApproveDriverModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-success"><i class="ti ti-circle-check me-2"></i>Approve Driver</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div style="width:56px;height:56px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                    <i class="ti ti-circle-check" style="font-size:26px;color:#16a34a;"></i>
                </div>
                <p class="fw-semibold mb-1">{{ $driver->name ?? $driver->email ?? 'This driver' }}</p>
                <p class="text-muted small mb-0">All documents are verified. This will approve the driver account.</p>
            </div>
            <div class="modal-footer justify-content-center gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="approveDriverConfirmBtn">
                    <i class="ti ti-circle-check me-1"></i>Yes, Approve
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══════════ MODAL — Reject Driver with Reason ══════════ --}}
<div class="modal fade mgr-modal" id="rejectDriverModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="ti ti-user-x me-2"></i>Reject Driver Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('manager.driver_overall_update', $driver->id) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="action" value="reject">
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div style="width:56px;height:56px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                            <i class="ti ti-user-x" style="font-size:26px;color:#ef4444;"></i>
                        </div>
                        <p class="fw-semibold mb-1">{{ $driver->name ?? $driver->email ?? 'This driver' }}</p>
                        <p class="text-muted small mb-0">This will permanently mark the driver as rejected.</p>
                    </div>
                    <div>
                        <label class="form-label fw-semibold">Reason for rejection <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="reject_reason" rows="3"
                            placeholder="Explain why this driver is being rejected..." required>{{ $driver->reject_reason }}</textarea>
                    </div>
                </div>
                <div class="modal-footer justify-content-center gap-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="ti ti-circle-x me-1"></i>Reject Driver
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

    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

    var canApprove   = {{ $canApproveDriver ? 'true' : 'false' }};
    var pendingDocs  = @json($pendingDocs);
    var rejectedDocs = @json($rejectedDocs);

    // ── Doc Approve ──
    var pendingApproveForm = null;

    $(document).on('click', '.doc-approve-btn', function () {
        var formId = $(this).data('form');
        var label  = $(this).data('label');
        pendingApproveForm = $('#' + formId);
        $('#approveDocLabel').text(label);
        $('#confirmApproveDocModal').modal('show');
    });

    $('#approveDocConfirmBtn').on('click', function () {
        if (pendingApproveForm) {
            pendingApproveForm.submit();
            pendingApproveForm = null;
        }
        $('#confirmApproveDocModal').modal('hide');
    });

    // ── Doc Reject ──
    $(document).on('click', '.doc-reject-btn', function () {
        $('#rejectDocType').val($(this).data('doc'));
        $('#rejectDocLabel').text($(this).data('label'));
        $('#confirmRejectDocModal').modal('show');
    });

    // ── Overall Approve Driver ──
    $('#approveDriverBtn').on('click', function () {
        if (!canApprove) {
            // Build blocked list
            var html = '<ul class="list-unstyled mb-0">';
            pendingDocs.forEach(function (doc) {
                html += '<li class="text-warning mb-1"><i class="ti ti-clock me-1"></i>' + doc + ' — Pending</li>';
            });
            rejectedDocs.forEach(function (doc) {
                html += '<li class="text-danger mb-1"><i class="ti ti-x me-1"></i>' + doc + ' — Rejected</li>';
            });
            html += '</ul>';
            $('#blockedDocList').html(html);
            $('#blockedModal').modal('show');
            return;
        }
        $('#confirmApproveDriverModal').modal('show');
    });

    // Blocked button click — show blocked modal
    $('#approveDriverBtnBlocked').on('click', function () {
        var html = '<ul class="list-unstyled mb-0">';
        pendingDocs.forEach(function (doc) {
            html += '<li class="text-warning mb-1"><i class="ti ti-clock me-1"></i>' + doc + ' — Pending</li>';
        });
        rejectedDocs.forEach(function (doc) {
            html += '<li class="text-danger mb-1"><i class="ti ti-x me-1"></i>' + doc + ' — Rejected</li>';
        });
        html += '</ul>';
        $('#blockedDocList').html(html);
        $('#blockedModal').modal('show');
    });

    $('#approveDriverConfirmBtn').on('click', function () {
        $('#approveDriverForm').submit();
    });

    // ── Overall Reject Driver ──
    $('#rejectDriverBtn').on('click', function () {
        $('#rejectDriverModal').modal('show');
    });

});
</script>
@endpush
