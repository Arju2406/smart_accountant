@extends('layouts.admin_master')

@section('title', 'Admin Details')

@section('content')

<div class="container-fluid">

    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-3 mb-1">Admin Details</h1>
                <p class="mb-0">Full profile information</p>
            </div>
            <a href="{{ route('admin.list') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="row">

        {{-- Profile Card --}}
        <div class="col-md-4">
            <div class="card p-4 text-center">
                @if($admin->profile_image)
                    <img src="{{ asset('storage/' . $admin->profile_image) }}"
                         class="rounded-circle mx-auto mb-3" style="width:100px;height:100px;object-fit:cover;">
                @else
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3 fs-2 fw-bold"
                         style="width:100px;height:100px;">
                        {{ strtoupper(substr($admin->name, 0, 1)) }}
                    </div>
                @endif
                <h5 class="mb-1">{{ $admin->name }}</h5>
                <p class="text-muted mb-2">{{ $admin->email }}</p>
                @if($admin->status === 'ACTIVE')
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
                <hr>
                <p class="mb-1 text-muted small">Joined {{ $admin->created_at->format('d M Y') }}</p>
                @if($admin->last_login_date)
                    <p class="mb-0 text-muted small">Last login: {{ $admin->last_login_date->format('d M Y, h:i A') }}</p>
                @endif
            </div>
        </div>

        {{-- Details Card --}}
        <div class="col-md-8">
            <div class="card p-4">
                <h6 class="fw-semibold mb-3">Personal Information</h6>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">Full Name</p>
                        <p class="fw-medium">{{ $admin->name ?? '—' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">Mobile</p>
                        <p class="fw-medium">{{ $admin->mobile ?? '—' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">Date of Birth</p>
                        <p class="fw-medium">{{ $admin->dob ?? '—' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">Address</p>
                        <p class="fw-medium">{{ $admin->address ?? '—' }}</p>
                    </div>
                </div>

                <hr>
                <h6 class="fw-semibold mb-3">Contact Person</h6>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">Contact Name</p>
                        <p class="fw-medium">{{ $admin->contact_name ?? '—' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">Contact Mobile</p>
                        <p class="fw-medium">{{ $admin->contact_mobile ?? '—' }}</p>
                    </div>
                </div>

                <hr>
                <h6 class="fw-semibold mb-3">Online Presence</h6>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">Company Website</p>
                        <p class="fw-medium">
                            @if($admin->company_website)
                                <a href="{{ $admin->company_website }}" target="_blank">{{ $admin->company_website }}</a>
                            @else — @endif
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">Instagram</p>
                        <p class="fw-medium">
                            @if($admin->instagram_link)
                                <a href="{{ $admin->instagram_link }}" target="_blank">View Profile</a>
                            @else — @endif
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">YouTube</p>
                        <p class="fw-medium">
                            @if($admin->youtube_link)
                                <a href="{{ $admin->youtube_link }}" target="_blank">View Channel</a>
                            @else — @endif
                        </p>
                    </div>
                </div>

                <hr>
                <h6 class="fw-semibold mb-3">Company Document</h6>
                @if($admin->company_doc)
                    <a href="{{ asset('storage/' . $admin->company_doc) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="ti ti-file-download"></i> View / Download Document
                    </a>
                @else
                    <p class="text-muted">No document uploaded.</p>
                @endif

                <hr>
                <h6 class="fw-semibold mb-3">Account Status</h6>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">Admin Approval</p>
                        <p class="fw-medium">{{ $admin->admin_approval ?? '—' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted small mb-0">Reject Reason</p>
                        <p class="fw-medium">{{ $admin->reject_reason ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection