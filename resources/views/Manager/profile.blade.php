@extends('layouts.admin_master')

@section('title', 'My Profile')

@push('styles')
<style>
@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }

.profile-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
}
.profile-cover {
    height: 110px;
    background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
    position: relative;
}
.profile-avatar-wrap {
    position: absolute;
    bottom: -44px;
    left: 28px;
}
.profile-avatar {
    width: 88px; height: 88px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,.12);
}
.profile-avatar-placeholder {
    width: 88px; height: 88px;
    border-radius: 50%;
    border: 4px solid #fff;
    background: #3b82f6;
    display: flex; align-items: center; justify-content: center;
    font-size: 32px; font-weight: 700; color: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,.12);
}
.profile-body { padding: 56px 28px 24px; }
.profile-name  { font-size: 20px; font-weight: 700; color: #0f172a; }
.profile-role  { font-size: 13px; color: #64748b; margin-top: 2px; }

.section-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 22px 24px;
    margin-bottom: 20px;
}
.section-card-title {
    font-size: 13px; font-weight: 700; color: #0f172a;
    margin-bottom: 16px; padding-bottom: 10px;
    border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: center; gap: 8px;
    text-transform: uppercase; letter-spacing: .4px;
}
.info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.info-item label {
    font-size: 11px; color: #94a3b8;
    text-transform: uppercase; letter-spacing: .4px;
    display: block; margin-bottom: 3px;
}
.info-item span {
    font-size: 14px; font-weight: 600; color: #0f172a;
}
.doc-preview {
    width: 100%; max-height: 220px;
    object-fit: cover; border-radius: 10px;
    border: 1px solid #e2e8f0;
}
.doc-placeholder {
    width: 100%; height: 100px;
    background: #f8fafc; border: 1px dashed #cbd5e1;
    border-radius: 10px; display: flex;
    flex-direction: column; align-items: center;
    justify-content: center; color: #94a3b8; font-size: 13px;
    gap: 6px;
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

<div class="container-fluid pb-5">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fs-3 mb-1">My Profile</h1>
            <p class="mb-0 text-muted" style="font-size:13px;">
                View and manage your account information
            </p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary btn-sm"
                data-bs-toggle="modal" data-bs-target="#editProfileModal">
                <i class="ti ti-edit me-1"></i>Edit Profile
            </button>
            <button class="btn btn-outline-secondary btn-sm"
                data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                <i class="ti ti-lock me-1"></i>Change Password
            </button>
        </div>
    </div>

    <div class="row g-4">

        {{-- LEFT --}}
        <div class="col-xl-4">

            {{-- Profile Card --}}
            <div class="profile-card mb-4">
                <div class="profile-cover">
                    <div class="profile-avatar-wrap">
                        @if($user->profile_image)
                            <img src="{{ asset('public/uploads/profiles/'.$user->profile_image) }}"
                                 class="profile-avatar" alt="Profile">
                        @else
                            <div class="profile-avatar-placeholder">
                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                            </div>
                        @endif
                    </div>
                </div>
                <div class="profile-body">
                    <div class="profile-name">{{ $user->name }}</div>
                    <div class="profile-role">
                        @php
                            $roleLabel = match($user->user_type) {
                                'MANAGER'     => 'Company Owner',
                                'SUB_MANAGER' => 'Sub Manager',
                                'HR'          => 'HR Personnel',
                                default       => $user->user_type,
                            };
                        @endphp
                        {{ $roleLabel }}
                    </div>
                    <div class="mt-3 d-flex gap-2 flex-wrap">
                        @if($user->status === 'ACTIVE')
                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                Active
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                Inactive
                            </span>
                        @endif
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                            {{ $roleLabel }}
                        </span>
                    </div>

                    <hr style="border-color:#f1f5f9;margin:16px 0;">

                    {{-- Basic Info --}}
                    <div style="display:flex;flex-direction:column;gap:12px;">
                        <div>
                            <div style="font-size:11px;color:#94a3b8;text-transform:uppercase;
                                        letter-spacing:.4px;margin-bottom:2px;">Email</div>
                            <div style="font-size:13px;font-weight:600;color:#0f172a;word-break:break-all;">
                                {{ $user->email ?? '—' }}
                            </div>
                        </div>
                        <div>
                            <div style="font-size:11px;color:#94a3b8;text-transform:uppercase;
                                        letter-spacing:.4px;margin-bottom:2px;">Mobile</div>
                            <div style="font-size:13px;font-weight:600;color:#0f172a;">
                                {{ $user->mobile ?? '—' }}
                            </div>
                        </div>
                        @if($user->address)
                        <div>
                            <div style="font-size:11px;color:#94a3b8;text-transform:uppercase;
                                        letter-spacing:.4px;margin-bottom:2px;">Address</div>
                            <div style="font-size:13px;font-weight:600;color:#0f172a;">
                                {{ $user->address }}
                            </div>
                        </div>
                        @endif
                        <div>
                            <div style="font-size:11px;color:#94a3b8;text-transform:uppercase;
                                        letter-spacing:.4px;margin-bottom:2px;">Member Since</div>
                            <div style="font-size:13px;font-weight:600;color:#0f172a;">
                                {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}
                            </div>
                        </div>
                        <div>
                            <div style="font-size:11px;color:#94a3b8;text-transform:uppercase;
                                        letter-spacing:.4px;margin-bottom:2px;">Last Login</div>
                            <div style="font-size:13px;font-weight:600;color:#0f172a;">
                                {{ $user->last_login_date
                                    ? \Carbon\Carbon::parse($user->last_login_date)->format('d M Y, h:i A')
                                    : 'Never' }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- RIGHT --}}
        <div class="col-xl-8">

            {{-- Company Info --}}
            @if($user->user_type === 'MANAGER')
            <div class="section-card">
                <div class="section-card-title">
                    <i class="ti ti-building text-primary"></i>
                    Company Information
                </div>
                <div class="info-grid mb-3">
                    <div class="info-item">
                        <label>Contact Name</label>
                        <span>{{ $user->contact_name ?? '—' }}</span>
                    </div>
                    <div class="info-item">
                        <label>Contact Mobile</label>
                        <span>{{ $user->contact_mobile ?? '—' }}</span>
                    </div>
                    <div class="info-item">
                        <label>Company Website</label>
                        <span>
                            @if($user->company_website)
                                <a href="{{ $user->company_website }}" target="_blank"
                                   style="color:#3b82f6;font-size:13px;font-weight:600;">
                                    {{ $user->company_website }}
                                </a>
                            @else
                                —
                            @endif
                        </span>
                    </div>
                    <div class="info-item">
                        <label>Instagram</label>
                        <span>
                            @if($user->instagram_link)
                                <a href="{{ $user->instagram_link }}" target="_blank"
                                   style="color:#e1306c;font-size:13px;font-weight:600;">
                                    <i class="ti ti-brand-instagram me-1"></i>View Profile
                                </a>
                            @else
                                —
                            @endif
                        </span>
                    </div>
                    <div class="info-item" style="grid-column:span 2;">
                        <label>YouTube</label>
                        <span>
                            @if($user->youtube_link)
                                <a href="{{ $user->youtube_link }}" target="_blank"
                                   style="color:#dc2626;font-size:13px;font-weight:600;">
                                    <i class="ti ti-brand-youtube me-1"></i>View Channel
                                </a>
                            @else
                                —
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            {{-- Company Document --}}
            <div class="section-card">
                <div class="section-card-title">
                    <i class="ti ti-file-certificate text-warning"></i>
                    Company Document
                </div>
                @if($user->company_doc)
                    @php
                        $docExt = strtolower(pathinfo($user->company_doc, PATHINFO_EXTENSION));
                        $isImg  = in_array($docExt, ['jpg','jpeg','png','webp']);
                    @endphp
                    @if($isImg)
                       <img src="{{ asset('storage/app/public/' . $user->company_doc) }}"
                        class="doc-preview"
                        alt="Company Document">
                    @else
                        <div class="d-flex align-items-center gap-3 p-3"
                             style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;">
                            <div style="width:48px;height:48px;border-radius:10px;background:#fef9c3;
                                 display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="ti ti-file-text" style="color:#d97706;font-size:22px;"></i>
                            </div>
                            <div style="flex:1;">
                                <div style="font-size:13px;font-weight:600;color:#0f172a;">
                                    Company Document
                                </div>
                                <div style="font-size:11px;color:#64748b;">
                                    {{ strtoupper($docExt) }} File
                                </div>
                            </div>
                            <a href="{{ asset('storage/'.$user->company_doc) }}"
                               target="_blank"
                               class="btn btn-outline-warning btn-sm">
                                <i class="ti ti-eye me-1"></i>View Doc
                            </a>
                        </div>
                    @endif
                @else
                <div class="doc-placeholder">
                    <i class="ti ti-file-off" style="font-size:28px;"></i>
                    No document uploaded
                </div>
                @endif
            </div>
            @endif

        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════ --}}
{{--  EDIT PROFILE MODAL                                     --}}
{{-- ═══════════════════════════════════════════════════════ --}}
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content"
             style="border-radius:14px;border:none;box-shadow:0 8px 40px rgba(0,0,0,.15);">
            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <h5 class="modal-title fw-bold">
                    <i class="ti ti-edit me-2 text-primary"></i>Edit Profile
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('manager.profile_update') }}" method="POST"
                  enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="padding:22px 24px;">

                    {{-- Profile Image --}}
                    <div class="mb-4 text-center">
                        <div style="position:relative;display:inline-block;">
                            @if($user->profile_image)
                                <img src="{{ asset('public/uploads/profiles/'.$user->profile_image) }}"
                                     id="previewImg"
                                     style="width:80px;height:80px;border-radius:50%;
                                            object-fit:cover;border:3px solid #e2e8f0;">
                            @else
                                <div id="previewPlaceholder"
                                     style="width:80px;height:80px;border-radius:50%;
                                            background:#3b82f6;color:#fff;font-size:28px;
                                            font-weight:700;display:flex;align-items:center;
                                            justify-content:center;border:3px solid #e2e8f0;">
                                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                </div>
                                <img id="previewImg" src="" alt=""
                                     style="display:none;width:80px;height:80px;border-radius:50%;
                                            object-fit:cover;border:3px solid #e2e8f0;">
                            @endif
                            <label for="profileImageInput"
                                   style="position:absolute;bottom:0;right:0;
                                          width:26px;height:26px;border-radius:50%;
                                          background:#3b82f6;color:#fff;display:flex;
                                          align-items:center;justify-content:center;
                                          cursor:pointer;border:2px solid #fff;font-size:13px;">
                                <i class="ti ti-camera"></i>
                            </label>
                            <input type="file" id="profileImageInput" name="profile_image"
                                   accept=".jpg,.jpeg,.png" style="display:none;"
                                   onchange="previewProfile(this)">
                        </div>
                        <div style="font-size:11px;color:#94a3b8;margin-top:6px;">
                            Click camera icon to change photo. JPG or PNG only.
                        </div>
                    </div>

                    <div class="row g-3">

                        {{-- Name --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name"
                                class="form-control form-control-sm @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Address --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                Address
                            </label>
                            <input type="text" name="address"
                                class="form-control form-control-sm"
                                value="{{ old('address', $user->address) }}"
                                placeholder="Enter your address">
                        </div>

                        {{-- Email — READ ONLY --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                Email
                                <span style="font-size:10px;color:#94a3b8;font-weight:400;">
                                    (cannot be changed)
                                </span>
                            </label>
                            <input type="email" class="form-control form-control-sm"
                                value="{{ $user->email }}"
                                disabled style="background:#f8fafc;color:#64748b;">
                        </div>

                        {{-- Mobile — READ ONLY --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                Mobile
                                <span style="font-size:10px;color:#94a3b8;font-weight:400;">
                                    (cannot be changed)
                                </span>
                            </label>
                            <input type="tel" class="form-control form-control-sm"
                                value="{{ $user->mobile }}"
                                disabled style="background:#f8fafc;color:#64748b;">
                        </div>

                        {{-- Company fields — MANAGER only --}}
                        @if($user->user_type === 'MANAGER')

                        <div class="col-12">
                            <div style="font-size:11px;font-weight:700;color:#64748b;
                                        text-transform:uppercase;letter-spacing:.5px;
                                        padding:10px 0 6px;border-top:1px dashed #e2e8f0;
                                        margin-top:6px;">
                                Company Details
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                Contact Name
                            </label>
                            <input type="text" name="contact_name"
                                class="form-control form-control-sm"
                                value="{{ old('contact_name', $user->contact_name) }}"
                                placeholder="Enter contact person name">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                Contact Mobile
                            </label>
                            <input type="tel" name="contact_mobile"
                                class="form-control form-control-sm"
                                value="{{ old('contact_mobile', $user->contact_mobile) }}"
                                placeholder="Enter contact mobile">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                Company Website
                            </label>
                            <input type="url" name="company_website"
                                class="form-control form-control-sm @error('company_website') is-invalid @enderror"
                                value="{{ old('company_website', $user->company_website) }}"
                                placeholder="https://example.com">
                            @error('company_website')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                Instagram Link
                            </label>
                            <input type="url" name="instagram_link"
                                class="form-control form-control-sm @error('instagram_link') is-invalid @enderror"
                                value="{{ old('instagram_link', $user->instagram_link) }}"
                                placeholder="https://instagram.com/...">
                            @error('instagram_link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                YouTube Link
                            </label>
                            <input type="url" name="youtube_link"
                                class="form-control form-control-sm @error('youtube_link') is-invalid @enderror"
                                value="{{ old('youtube_link', $user->youtube_link) }}"
                                placeholder="https://youtube.com/...">
                            @error('youtube_link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @endif

                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #e9ecef;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="ti ti-device-floppy me-1"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════ --}}
{{--  CHANGE PASSWORD MODAL                                  --}}
{{-- ═══════════════════════════════════════════════════════ --}}
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content"
             style="border-radius:14px;border:none;box-shadow:0 8px 40px rgba(0,0,0,.15);">
            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <h5 class="modal-title fw-bold">
                    <i class="ti ti-lock me-2 text-warning"></i>Change Password
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('manager.change_password') }}" method="POST"
                  id="changePassForm">
                @csrf
                <div class="modal-body" style="padding:22px 24px;">

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Current Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-sm">
                            <input type="password" name="current_password"
                                id="current_password"
                                class="form-control"
                                placeholder="Enter current password" required>
                            <button type="button" class="btn btn-outline-secondary"
                                onclick="togglePass('current_password', this)">
                                <i class="ti ti-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            New Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-sm">
                            <input type="password" name="password"
                                id="new_password"
                                class="form-control"
                                placeholder="Min 6 characters" required minlength="6">
                            <button type="button" class="btn btn-outline-secondary"
                                onclick="togglePass('new_password', this)">
                                <i class="ti ti-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Confirm New Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-sm">
                            <input type="password" name="password_confirmation"
                                id="confirm_new_password"
                                class="form-control"
                                placeholder="Re-enter new password" required minlength="6">
                            <button type="button" class="btn btn-outline-secondary"
                                onclick="togglePass('confirm_new_password', this)">
                                <i class="ti ti-eye"></i>
                            </button>
                        </div>
                        <div id="pass_match_error"
                             style="display:none;font-size:11px;color:#dc2626;margin-top:4px;">
                            <i class="ti ti-alert-circle me-1"></i>
                            Confirm password is incorrect.
                        </div>
                    </div>

                    <div style="background:#f8fafc;border:1px solid #e2e8f0;
                                border-radius:8px;padding:12px 14px;font-size:12px;">
                        <div style="font-weight:600;color:#64748b;margin-bottom:4px;">
                            Password must have:
                        </div>
                        <div id="req_length" style="color:#94a3b8;">
                            <i class="ti ti-circle me-1"></i>At least 6 characters
                        </div>
                    </div>

                </div>
                <div class="modal-footer" style="border-top:1px solid #e9ecef;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-sm px-4 text-white">
                        <i class="ti ti-lock me-1"></i>Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── Open password modal if server redirected back with error
@if(session('open_password'))
document.addEventListener('DOMContentLoaded', function() {
    new bootstrap.Modal(document.getElementById('changePasswordModal')).show();
});
@endif

// ── Profile image preview ─────────────────────────────────
function previewProfile(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('previewImg');
            var ph  = document.getElementById('previewPlaceholder');
            img.src = e.target.result;
            img.style.display = 'block';
            if (ph) ph.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ── Show/hide password ────────────────────────────────────
function togglePass(id, btn) {
    var input = document.getElementById(id);
    if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = '<i class="ti ti-eye-off"></i>';
    } else {
        input.type = 'password';
        btn.innerHTML = '<i class="ti ti-eye"></i>';
    }
}

// ── Password match check ──────────────────────────────────
document.getElementById('confirm_new_password').addEventListener('input', function() {
    var np  = document.getElementById('new_password').value;
    var cp  = this.value;
    var err = document.getElementById('pass_match_error');
    if (cp && np !== cp) {
        err.style.display = 'block';
        this.style.borderColor = '#dc2626';
    } else {
        err.style.display = 'none';
        this.style.borderColor = cp ? '#16a34a' : '';
    }
});

// ── Password strength ─────────────────────────────────────
document.getElementById('new_password').addEventListener('input', function() {
    var ok  = this.value.length >= 6;
    var req = document.getElementById('req_length');
    req.style.color  = ok ? '#16a34a' : '#94a3b8';
    req.innerHTML    = ok
        ? '<i class="ti ti-circle-check me-1"></i>At least 6 characters'
        : '<i class="ti ti-circle me-1"></i>At least 6 characters';
});

// ── Block submit if passwords don't match ─────────────────
document.getElementById('changePassForm').addEventListener('submit', function(e) {
    var np = document.getElementById('new_password').value;
    var cp = document.getElementById('confirm_new_password').value;
    if (np !== cp) {
        e.preventDefault();
        document.getElementById('pass_match_error').style.display = 'block';
        document.getElementById('confirm_new_password').style.borderColor = '#dc2626';
    }
});

// ── Auto dismiss toasts ───────────────────────────────────
setTimeout(function() {
    document.querySelectorAll('.toast-container-custom .alert').forEach(function(el) {
        el.style.transition = 'opacity .5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    });
}, 4000);
</script>
@endpush