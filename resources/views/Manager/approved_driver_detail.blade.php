@extends('layouts.admin_master')

@section('title', 'Driver Details')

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
                <div class="page-header-title">Driver Details</div>
                <p class="page-header-sub">Full profile information</p>
            </div>
            <div class="d-flex gap-2 align-items-center">

                {{-- Toggle Status Button (not inside form) --}}
                @if($driver->status === 'ACTIVE')
                    <button type="button"
                        class="btn btn-sm btn-outline-warning"
                        id="toggleBtn"
                        data-name="{{ $driver->name }}"
                        data-action="deactivate">
                        <i class="ti ti-user-off me-1"></i>Set Inactive
                    </button>
                @else
                    <button type="button"
                        class="btn btn-sm btn-outline-success"
                        id="toggleBtn"
                        data-name="{{ $driver->name }}"
                        data-action="activate">
                        <i class="ti ti-user-check me-1"></i>Set Active
                    </button>
                @endif

                {{-- Hidden Form --}}
                <form action="{{ route('manager.driver_toggle_status', $driver->id) }}"
                      method="POST"
                      id="toggleStatusForm"
                      style="display:none;">
                    @csrf
                    @method('PATCH')
                </form>

                <a href="{{ route('manager.approved_driver_list') }}" class="btn btn-outline-secondary btn-sm">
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

                    <img src="{{ (!empty($driver->profile_image))
                            ? asset('public/uploads/users/'.$driver->profile_image)
                            : asset('public/images/avatar/avatar.png') }}"
                    class="rounded-circle mx-auto mb-3"
                    style="width:100px;height:100px;object-fit:cover;border:3px solid #e2e8f0;">

                    <h5 class="mb-1 fw-bold">{{ $driver->name ?? '—' }}</h5>
                    <p class="text-muted mb-2" style="font-size:13px;">{{ $driver->email ?? '—' }}</p>

                    @if($driver->status === 'ACTIVE')
                        <span class="status-pill pill-active"><i class="ti ti-circle-check me-1"></i>Active</span>
                    @else
                        <span class="status-pill pill-inactive"><i class="ti ti-circle-x me-1"></i>Inactive</span>
                    @endif

                    <hr class="my-3">

                    <p class="mb-1 text-muted small">
                        <i class="ti ti-calendar me-1"></i>
                        Joined {{ \Carbon\Carbon::parse($driver->date_of_join)->format('d-m-Y') }}
                    </p>
                    

                    <hr class="my-3">

                    <div class="text-start px-2">
                        <p class="text-muted small mb-1">Approval Status</p>
                        @php
                            $approvalClass = match(strtolower($driver->admin_approval ?? 'pending')) {
                                'approved' => 'pill-approved',
                                'rejected' => 'pill-rejected',
                                default    => 'pill-pending',
                            };
                        @endphp
                        <span class="status-pill {{ $approvalClass }}">{{ $driver->admin_approval ?? 'Pending' }}</span>

                        @if($driver->reject_reason)
                        <div class="reject-notice mt-2">
                            <i class="ti ti-alert-triangle"></i>
                            <div><strong>Reason:</strong> {{ $driver->reject_reason }}</div>
                        </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>

        {{-- ── RIGHT: Details Card ── --}}
        <div class="col-md-8">
            <div class="mgr-card">
                <div class="mgr-card-body">

                    <h6 class="fw-bold mb-3" style="font-size:13px;text-transform:uppercase;letter-spacing:.5px;color:#64748b;">
                        <i class="ti ti-user me-1"></i>Personal Information
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Full Name</p>
                            <p class="fw-medium mb-0">{{ $driver->name ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Mobile</p>
                            <p class="fw-medium mb-0">{{ $driver->mobile ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Email</p>
                            <p class="fw-medium mb-0">{{ $driver->email ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Driver Type</p>
                            <p class="fw-medium mb-0">{{ $driver->driver_type_name ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Date of Birth</p>
                            <p class="fw-medium mb-0">{{ $driver->dob ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Identity Number</p>
                            <p class="fw-medium mb-0">{{ $driver->identity_number ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Blood Group</p>
                            <p class="fw-medium mb-0">{{ $driver->blood_group ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Emergency Contact Number</p>
                            <p class="fw-medium mb-0">{{ $driver->contact_mobile ?? '—' }}</p>
                        </div>

                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Emergency Contact Person</p>
                            <p class="fw-medium mb-0">{{ $driver->relation_name ?? '—' }}</p>
                        </div>

                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Relationship</p>
                            <p class="fw-medium mb-0">{{ $driver->relation ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Address / Location</p>
                            <p class="fw-medium mb-0">{{ $driver->address ?? '—' }}</p>
                        </div>
                    </div>

                    <hr class="my-3">

                    <h6 class="fw-bold mb-3" style="font-size:13px;text-transform:uppercase;letter-spacing:.5px;color:#64748b;">
                        <i class="ti ti-building-bank me-1"></i>Bank Information
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Bank Name</p>
                            <p class="fw-medium mb-0">{{ $driver->bank_name ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Account Number</p>
                            <p class="fw-medium mb-0">{{ $driver->account_number ?? '—' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-muted small mb-1">Branch Name</p>
                            <p class="fw-medium mb-0">{{ $driver->branch_name ?? '—' }}</p>
                        </div>
                    </div>

                    <hr class="my-3">

                    <h6 class="fw-bold mb-3" style="font-size:13px;text-transform:uppercase;letter-spacing:.5px;color:#64748b;">
                        <i class="ti ti-file-description me-1"></i>Uploaded Documents
                    </h6>

                    @if($document)
                    <div class="row g-3">

                        @if($document->goverment_proof)
                        @php
                            $govExt = strtolower(pathinfo($document->goverment_proof, PATHINFO_EXTENSION));
                            $gs     = $document->goverment_proof_approval ?? 'PENDING';
                            $gPill  = match($gs) { 'APPROVED' => 'pill-approved', 'REJECTED' => 'pill-rejected', default => 'pill-pending' };
                        @endphp
                        <div class="col-sm-6">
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
                                    <a href="{{ asset('public/uploads/documents/'.$document->goverment_proof) }}"
                                       target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="ti ti-eye me-1"></i>View
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($document->passport_proof)
                        @php
                            $ppExt = strtolower(pathinfo($document->passport_proof, PATHINFO_EXTENSION));
                            $ps    = $document->passport_proof_approval ?? 'PENDING';
                            $pPill = match($ps) { 'APPROVED' => 'pill-approved', 'REJECTED' => 'pill-rejected', default => 'pill-pending' };
                        @endphp
                        <div class="col-sm-6">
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
                                    <a href="{{ asset('public/uploads/documents/'.$document->passport_proof) }}"
                                       target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="ti ti-eye me-1"></i>View
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($document->legal_doc)
@php
    $legalExt = strtolower(pathinfo($document->legal_doc, PATHINFO_EXTENSION));
    $ls = $document->legal_doc_approval ?? 'PENDING';
    $lPill = match($ls) {
        'APPROVED' => 'pill-approved',
        'REJECTED' => 'pill-rejected',
        default => 'pill-pending'
    };
@endphp

<div class="col-sm-6">
    <div class="doc-card">
        <div class="doc-img-wrap">
            @if(in_array($legalExt, ['jpg','jpeg','png']))
                <img src="{{ asset('public/uploads/documents/'.$document->legal_doc) }}" alt="Legal Document">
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
                <i class="ti ti-file-certificate me-1 text-primary"></i>
                Legal Document
            </div>

            <div class="doc-filename">{{ $document->legal_doc }}</div>

            <a href="{{ asset('public/uploads/documents/'.$document->legal_doc) }}"
               target="_blank"
               class="btn btn-sm btn-outline-secondary">
                <i class="ti ti-eye me-1"></i>View
            </a>
        </div>
    </div>
</div>
@endif

@if($document->offer_letter)
@php
    $offerExt = strtolower(pathinfo($document->offer_letter, PATHINFO_EXTENSION));
    $os = $document->offer_letter_approval ?? 'PENDING';
    $oPill = match($os) {
        'APPROVED' => 'pill-approved',
        'REJECTED' => 'pill-rejected',
        default => 'pill-pending'
    };
@endphp

<div class="col-sm-6">
    <div class="doc-card">
        <div class="doc-img-wrap">
            @if(in_array($offerExt, ['jpg','jpeg','png']))
                <img src="{{ asset('public/uploads/documents/'.$document->offer_letter) }}" alt="Offer Letter">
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
                <i class="ti ti-file-description me-1 text-primary"></i>
                Offer Letter
            </div>

            <div class="doc-filename">{{ $document->offer_letter }}</div>

            <a href="{{ asset('public/uploads/documents/'.$document->offer_letter) }}"
               target="_blank"
               class="btn btn-sm btn-outline-secondary">
                <i class="ti ti-eye me-1"></i>View
            </a>
        </div>
    </div>
</div>
@endif

                      @if(
    !$document->goverment_proof &&
    !$document->passport_proof &&
    !$document->legal_doc &&
    !$document->offer_letter
)
                        <div class="col-12">
                            <div class="empty-state">
                                <i class="ti ti-file-off"></i>
                                <p>No documents uploaded yet.</p>
                            </div>
                        </div>
                        @endif

                    </div>
                    @else
                    <div class="empty-state">
                        <i class="ti ti-file-off"></i>
                        <p>No documents found for this driver.</p>
                    </div>
                    @endif

                </div>
            </div>
        </div>

    </div>
</div>

{{-- Confirmation Modal --}}
<div class="modal fade" id="toggleConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold" id="modalTitle">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div id="modalIcon" class="mb-3" style="font-size: 3rem;"></div>
                <p class="mb-0 fs-6" id="modalMessage"></p>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn" id="modalConfirmBtn">Confirm</button>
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

    $('#toggleBtn').on('click', function () {
        const name   = $(this).data('name');
        const action = $(this).data('action');

        if (action === 'deactivate') {
            $('#modalTitle').text('Deactivate Driver');
            $('#modalIcon').html('<i class="ti ti-user-off text-warning" style="font-size:3rem;"></i>');
            $('#modalMessage').html('Are you sure you want to <strong>deactivate</strong> <strong>' + name + '</strong>?<br><small class="text-muted">They will lose access immediately.</small>');
            $('#modalConfirmBtn').removeClass('btn-success').addClass('btn-warning').text('Deactivate');
        } else {
            $('#modalTitle').text('Activate Driver');
            $('#modalIcon').html('<i class="ti ti-user-check text-success" style="font-size:3rem;"></i>');
            $('#modalMessage').html('Are you sure you want to <strong>activate</strong> <strong>' + name + '</strong>?<br><small class="text-muted">They will regain access immediately.</small>');
            $('#modalConfirmBtn').removeClass('btn-warning').addClass('btn-success').text('Activate');
        }

        $('#toggleConfirmModal').modal('show');
    });

    $('#modalConfirmBtn').on('click', function () {
        $('#toggleStatusForm').submit();
    });

});
</script>
@endpush