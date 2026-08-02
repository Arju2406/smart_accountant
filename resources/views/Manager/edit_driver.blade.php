@extends('layouts.admin_master')

@section('title', 'Edit Driver')

@section('content')
<style>
::placeholder            { font-weight: 400 !important; opacity: 0.6; }
::-webkit-input-placeholder { font-weight: 400 !important; opacity: 0.6; }
:-ms-input-placeholder   { font-weight: 400 !important; }

.doc-preview-box {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 6px;
    padding: 8px 12px;
    background: var(--bs-light, #f8f9fa);
    border: 1px solid #dee2e6;
    border-radius: 8px;
    font-size: 0.82rem;
    color: #495057;
}
.doc-preview-box a {
    color: #0d6efd;
    text-decoration: none;
    font-weight: 500;
}
.doc-preview-box a:hover { text-decoration: underline; }
.doc-preview-box .doc-icon { font-size: 1.3rem; color: #6c757d; }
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
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show toast-custom d-flex align-items-center">
        <i class="ti ti-alert-circle fs-5 me-2"></i>
        <div>{{ $errors->first() }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
</div>

<div class="container-fluid">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <div class="page-header-title">Edit Driver</div>
            <p class="page-header-sub">Update details for <strong>{{ $driver->name }}</strong></p>
        </div>
        <a href="{{ route('manager.approved_driver_list') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-arrow-left me-1"></i> Back to Driver List
        </a>
    </div>

    <form action="{{ route('manager.driver.update', $driver->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('POST')

        <div class="row g-4">

            {{-- ── Driver Information ── --}}
            <div class="col-12">
                <div class="mgr-card">
                    <div class="mgr-card-header">
                        <i class="ti ti-user me-2"></i>Driver Information
                    </div>
                    <div class="mgr-card-body">
                        <div class="row g-3">

                            {{-- Profile Photo --}}
                            <div class="col-12 d-flex align-items-center gap-4 mb-2">
                                <div id="profilePreviewWrap"
                                     style="width:80px;height:80px;border-radius:50%;background:#fef9c3;
                                            display:flex;align-items:center;justify-content:center;
                                            font-size:28px;font-weight:700;color:#ca8a04;overflow:hidden;flex-shrink:0;">
                                    @if(!empty($driver->profile_image))
                                        <img id="profilePreview"
                                             src="{{ asset('public/uploads/users/' . $driver->profile_image) }}"
                                             onerror="this.onerror=null;this.src='{{ asset('public/images/avatar/avatar.png') }}';"
                                             alt="Profile"
                                             style="width:100%;height:100%;object-fit:cover;display:block;">
                                        <span id="profileInitial" style="display:none;">
                                            {{ strtoupper(substr($driver->name, 0, 1)) }}
                                        </span>
                                    @else
                                        <img id="profilePreview" src="" alt=""
                                             style="width:100%;height:100%;object-fit:cover;display:none;">
                                        <span id="profileInitial">
                                            {{ strtoupper(substr($driver->name, 0, 1)) }}
                                        </span>
                                    @endif
                                </div>
                                <div>
                                    <label class="form-label fw-semibold mb-1">Profile Photo</label>
                                    <input type="file" name="profile_image" id="profileImageInput"
                                           class="form-control form-control-sm @error('profile_image') is-invalid @enderror"
                                           accept="image/jpeg,image/png,image/jpg">
                                    <div class="form-text">JPG / PNG, max 2 MB — leave blank to keep current photo</div>
                                    @error('profile_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Full Name --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $driver->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Email --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $driver->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
    <label class="form-label fw-semibold">Driver Type <span class="text-danger">*</span></label>
    <select name="driver_type_id"
            class="form-control @error('driver_type_id') is-invalid @enderror"
            required>
        <option value="">-- Select Driver Type --</option>
        @foreach($driverTypes as $type)
            <option value="{{ $type->id }}"
                {{ old('driver_type_id', $driver->driver_type_id) == $type->id ? 'selected' : '' }}>
                {{ $type->name }}
            </option>
        @endforeach
    </select>
    @error('driver_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

                            {{-- Mobile --}}
                            <div class="col-md-4">
    <label class="form-label fw-semibold">Mobile <span class="text-danger">*</span></label>
    <div class="input-group">
        <select name="mobile_country_id" id="mobile_country_id"
                class="form-select @error('mobile_country_id') is-invalid @enderror"
                style="max-width: 95px;" required>
            <option value="">Code</option>
            @foreach($countries as $country)
                <option value="{{ $country->id }}"
                    data-phonecode="{{ $country->phonecode }}"
                    data-min="{{ $country->min_digit }}"
                    data-max="{{ $country->max_digit }}"
                    {{ old('mobile_country_id', $driver->mobile_country_id) == $country->id ? 'selected' : '' }}>
                    {{ $country->phonecode }}
                </option>
            @endforeach
        </select>

        <input type="text" name="mobile" id="mobile"
               class="form-control @error('mobile') is-invalid @enderror"
               value="{{ old('mobile', $driver->mobile) }}" placeholder="Enter mobile number" required>
    </div>
    <small class="text-muted" id="mobile_help">Enter mobile number</small>
    @error('mobile_country_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    @error('mobile')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
</div>

                            {{-- Password --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">New Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="passwordInput"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Leave blank to keep current">
                                    <button type="button" class="btn btn-outline-secondary"
                                            onclick="togglePassword('passwordInput','eyePassword')">
                                        <i class="ti ti-eye" id="eyePassword"></i>
                                    </button>
                                </div>
                                @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>

                            {{-- Confirm Password --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Confirm New Password</label>
                                <div class="input-group">
                                    <input type="password" name="confirm_password" id="confirmPasswordInput"
                                           class="form-control @error('confirm_password') is-invalid @enderror"
                                           placeholder="Repeat new password">
                                    <button type="button" class="btn btn-outline-secondary"
                                            onclick="togglePassword('confirmPasswordInput','eyeConfirm')">
                                        <i class="ti ti-eye" id="eyeConfirm"></i>
                                    </button>
                                </div>
                                @error('confirm_password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>

                            {{-- Address --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Address / Location</label>
                                <input type="text" name="location"
                                       class="form-control @error('location') is-invalid @enderror"
                                       value="{{ old('location', $driver->address) }}">
                                @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Relation</label>
                                <input type="text" name="relation"
                                    class="form-control @error('relation') is-invalid @enderror"
                                    value="{{ old('relation', $driver->relation) }}"
                                    placeholder="Father / Mother / Wife / Brother">
                                @error('relation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Relation Name</label>
                                <input type="text" name="relation_name"
                                    class="form-control @error('relation_name') is-invalid @enderror"
                                    value="{{ old('relation_name', $driver->relation_name) }}"
                                    placeholder="Enter relation person name">
                                @error('relation_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Date of Birth</label>
                                <input type="date" name="dob" class="form-control"
                                    value="{{ old('dob', $driver->dob) }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Blood Group</label>

                                @php
                                    $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                                    $selectedBlood = old('blood_group', $driver->blood_group ?? '');
                                @endphp

                                <select name="blood_group" class="form-control @error('blood_group') is-invalid @enderror">
                                    <option value="">-- Select Blood Group --</option>

                                    @foreach($bloodGroups as $group)
                                        <option value="{{ $group }}"
                                            {{ $selectedBlood == $group ? 'selected' : '' }}>
                                            {{ $group }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('blood_group')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Identity Number</label>
                                <input type="text" name="identity_number" class="form-control"
                                    value="{{ old('identity_number', $driver->identity_number) }}">
                            </div>

                            <div class="col-md-4">
                            <label class="form-label fw-semibold">Emergency Contact Mobile</label>
                            <div class="input-group">
                                <select name="emergency_country_id" id="emergency_country_id"
                                        class="form-select @error('emergency_country_id') is-invalid @enderror"
                                        style="max-width: 95px;">
                                    <option value="">Code</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country->id }}"
                                                data-phonecode="{{ $country->phonecode }}"
                                                data-min="{{ $country->min_digit }}"
                                                data-max="{{ $country->max_digit }}"
                                                {{ old('emergency_country_id', $driver->emergency_country_id) == $country->id ? 'selected' : '' }}>
                                            {{ $country->phonecode }}
                                        </option>
                                    @endforeach
                                </select>

                                <input type="text" name="contact_mobile" id="contact_mobile"
                                    class="form-control @error('contact_mobile') is-invalid @enderror"
                                    value="{{ old('contact_mobile', $driver->contact_mobile) }}">
                            </div>
                            <small class="text-muted" id="emergency_help">Enter emergency contact number</small>
                            @error('emergency_country_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            @error('contact_mobile')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Date of Join</label>
                                <input type="date" name="date_of_join" class="form-control"
                                    value="{{ old('date_of_join', $driver->date_of_join) }}">
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Bank Information ── --}}
            <div class="col-12">
                <div class="mgr-card">
                    <div class="mgr-card-header">
                        <i class="ti ti-building-bank me-2"></i> Bank Information
                    </div>
                    <div class="mgr-card-body">
                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Bank Name</label>
                                <input type="text" name="bank_name"
                                       class="form-control @error('bank_name') is-invalid @enderror"
                                       value="{{ old('bank_name', $driver->bank_name ?? '') }}">
                                @error('bank_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Account Number</label>
                                <input type="text" name="account_number"
                                       class="form-control @error('account_number') is-invalid @enderror"
                                       value="{{ old('account_number', $driver->account_number ?? '') }}"
                                       placeholder="XXXX XXXX XXXX">
                                @error('account_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Branch Name</label>
                                <input type="text" name="branch_name"
                                       class="form-control @error('branch_name') is-invalid @enderror"
                                       value="{{ old('branch_name', $driver->branch_name ?? '') }}">
                                @error('branch_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                            <label class="form-label fw-semibold">Basic Salary</label>
                            <input type="number"
                                step="0.01"
                                name="basic_salary"
                                class="form-control @error('basic_salary') is-invalid @enderror"
                                value="{{ old('basic_salary', $salary->monthly_salary ?? '') }}"
                                placeholder="Enter basic salary">
                            @error('basic_salary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Commission Effective From</label>
                            <input type="number"
                                step="0.01"
                                name="commission_effective_from"
                                class="form-control @error('commission_effective_from') is-invalid @enderror"
                                value="{{ old('commission_effective_from', $salary->commission_effective_from ?? 0) }}"
                                placeholder="Enter commission effective from">
                            @error('commission_effective_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Documents ── --}}
            <div class="col-12">
                <div class="mgr-card">
                    <div class="mgr-card-header">
                        <i class="ti ti-file-upload me-2"></i> Documents
                    </div>
                    <div class="mgr-card-body">
                        <div class="row g-3">

                            {{-- Government ID --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Government ID</label>
                                <input type="file" name="government_id"
                                       class="form-control @error('government_id') is-invalid @enderror"
                                       accept=".jpg,.jpeg,.png,.pdf">
                                <div class="form-text">JPG / PNG / PDF, max 5 MB — leave blank to keep current</div>
                                @error('government_id')<div class="invalid-feedback">{{ $message }}</div>@enderror

                                @if(!empty($document->goverment_proof))
                                <div class="doc-preview-box mt-2">
                                    <i class="ti ti-file-description doc-icon"></i>
                                    <span>Current file:</span>
                                    <a href="{{ asset('public/uploads/documents/' . $document->goverment_proof) }}"
                                       target="_blank">
                                        {{ $document->goverment_proof }}
                                    </a>
                                </div>
                                @endif
                            </div>

                            {{-- Passport / Visa --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Passport / Visa</label>
                                <input type="file" name="passport"
                                       class="form-control @error('passport') is-invalid @enderror"
                                       accept=".jpg,.jpeg,.png,.pdf">
                                <div class="form-text">JPG / PNG / PDF, max 5 MB — leave blank to keep current</div>
                                @error('passport')<div class="invalid-feedback">{{ $message }}</div>@enderror

                                @if(!empty($document->passport_proof))
                                <div class="doc-preview-box mt-2">
                                    <i class="ti ti-file-description doc-icon"></i>
                                    <span>Current file:</span>
                                    <a href="{{ asset('public/uploads/documents/' . $document->passport_proof) }}"
                                       target="_blank">
                                        {{ $document->passport_proof }}
                                    </a>
                                </div>
                                @endif
                            </div>

                            {{-- Legal Document --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Employment contract</label>
                                <input type="file" name="legal_doc"
                                    class="form-control @error('legal_doc') is-invalid @enderror"
                                    accept=".jpg,.jpeg,.png,.pdf">
                                <div class="form-text">JPG / PNG / PDF, max 5 MB — leave blank to keep current</div>

                                @error('legal_doc')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                @if(!empty($document->legal_doc))
                                <div class="doc-preview-box mt-2">
                                    <i class="ti ti-file-description doc-icon"></i>
                                    <span>Current file:</span>
                                    <a href="{{ asset('public/uploads/documents/' . $document->legal_doc) }}"
                                    target="_blank">
                                        {{ $document->legal_doc }}
                                    </a>
                                </div>
                                @endif
                            </div>

                            {{-- Offer Letter --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Employment letter</label>
                                <input type="file" name="offer_letter"
                                    class="form-control @error('offer_letter') is-invalid @enderror"
                                    accept=".jpg,.jpeg,.png,.pdf">
                                <div class="form-text">JPG / PNG / PDF, max 5 MB — leave blank to keep current</div>

                                @error('offer_letter')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                @if(!empty($document->offer_letter))
                                <div class="doc-preview-box mt-2">
                                    <i class="ti ti-file-description doc-icon"></i>
                                    <span>Current file:</span>
                                    <a href="{{ asset('public/uploads/documents/' . $document->offer_letter) }}"
                                    target="_blank">
                                        {{ $document->offer_letter }}
                                    </a>
                                </div>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Submit ── --}}
            <div class="col-12 d-flex justify-content-end gap-2 pb-4">
                <a href="{{ route('manager.approved_driver_list') }}" class="btn btn-light">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="ti ti-device-floppy me-1"></i> Save Changes
                </button>
            </div>

        </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
/* Profile image live preview */
document.getElementById('profileImageInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById('profilePreview');
        const initial = document.getElementById('profileInitial');
        preview.src = e.target.result;
        preview.style.display = 'block';
        if (initial) initial.style.display = 'none';
    };
    reader.readAsDataURL(file);
});

/* Password toggle */
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('ti-eye', 'ti-eye-off');
    } else {
        input.type = 'password';
        icon.classList.replace('ti-eye-off', 'ti-eye');
    }
}

/* Auto-dismiss toasts */
setTimeout(() => {
    document.querySelectorAll('.toast-container-custom .alert').forEach(el => {
        el.classList.remove('show');
    });
}, 4000);
</script>
<script>
document.getElementById('profileImageInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById('profilePreview');
        const initial = document.getElementById('profileInitial');
        preview.src = e.target.result;
        preview.style.display = 'block';
        if (initial) initial.style.display = 'none';
    };
    reader.readAsDataURL(file);
});

function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('ti-eye', 'ti-eye-off');
    } else {
        input.type = 'password';
        icon.classList.replace('ti-eye-off', 'ti-eye');
    }
}

setTimeout(() => {
    document.querySelectorAll('.toast-container-custom .alert').forEach(el => {
        el.classList.remove('show');
    });
}, 4000);

document.querySelector('input[name="name"]').addEventListener('input', function () {
    const initial = document.getElementById('profileInitial');
    if (initial && this.value.trim() !== '') {
        initial.textContent = this.value.trim().charAt(0).toUpperCase();
    }
});

function setCountryValidation(selectId, inputId, helpId, fieldName) {
    const select = document.getElementById(selectId);
    const input = document.getElementById(inputId);
    const help = document.getElementById(helpId);

    if (!select || !input || !help) return;

    const selectedOption = select.options[select.selectedIndex];
    const minDigit = selectedOption ? (selectedOption.getAttribute('data-min') || '') : '';
    const maxDigit = selectedOption ? (selectedOption.getAttribute('data-max') || '') : '';
    const phonecode = selectedOption ? (selectedOption.getAttribute('data-phonecode') || '') : '';

    input.value = input.value.replace(/\D/g, '');

    if (minDigit && maxDigit) {
        input.setAttribute('minlength', minDigit);
        input.setAttribute('maxlength', maxDigit);

        if (minDigit === maxDigit) {
            help.innerText = fieldName + ' must be exactly ' + minDigit + ' digits' + (phonecode ? ' (' + phonecode + ')' : '');
        } else {
            help.innerText = fieldName + ' must be between ' + minDigit + ' and ' + maxDigit + ' digits' + (phonecode ? ' (' + phonecode + ')' : '');
        }
    } else {
        input.removeAttribute('minlength');
        input.removeAttribute('maxlength');
        help.innerText = 'Enter ' + fieldName.toLowerCase();
    }
}

document.getElementById('mobile_country_id')?.addEventListener('change', function () {
    setCountryValidation('mobile_country_id', 'mobile', 'mobile_help', 'Mobile number');
});

document.getElementById('emergency_country_id')?.addEventListener('change', function () {
    setCountryValidation('emergency_country_id', 'contact_mobile', 'emergency_help', 'Emergency contact number');
});

document.getElementById('mobile')?.addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '');
});

document.getElementById('contact_mobile')?.addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '');
});

document.addEventListener('DOMContentLoaded', function () {
    setCountryValidation('mobile_country_id', 'mobile', 'mobile_help', 'Mobile number');
    setCountryValidation('emergency_country_id', 'contact_mobile', 'emergency_help', 'Emergency contact number');
});
</script>
@endpush