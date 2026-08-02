@extends('layouts.admin_master')

@section('title','HR List')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }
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
</div>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">HR List</h1>
            <p class="mb-0 text-muted">Manage HR personnel</p>
        </div>
        <button type="button" class="btn btn-success btn-sm"
            data-bs-toggle="modal" data-bs-target="#addHrModal">
            <i class="ti ti-plus me-1"></i>Add HR
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="hrTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>HR Personnel</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hrs as $idx => $hr)
                        <tr>
                            <td class="text-muted" style="font-size:13px;">{{ $idx + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($hr->profile_image)
                                        <img src="{{ asset('storage/'.$hr->profile_image) }}"
                                             class="rounded-circle" width="36" height="36"
                                             style="object-fit:cover;flex-shrink:0;">
                                    @else
                                        <div class="rounded-circle bg-success d-flex align-items-center
                                             justify-content-center text-white fw-bold"
                                             style="width:36px;height:36px;font-size:14px;flex-shrink:0;">
                                            {{ strtoupper(substr($hr->name ?? 'H', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px;">{{ $hr->name }}</div>
                                        <div class="text-muted" style="font-size:11px;">HR</div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:13px;">{{ $hr->email }}</td>
                            <td style="font-size:13px;">{{ $hr->mobile ?? '—' }}</td>
                            <td>
                                @if($hr->status === 'ACTIVE')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Inactive</span>
                                @endif
                            </td>
                            <td style="font-size:12px;">
                                {{ \Carbon\Carbon::parse($hr->created_at)->format('d M Y') }}
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-outline-info" title="View"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewHrModal{{ $hr->id }}">
                                        <i class="ti ti-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary" title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editHrModal{{ $hr->id }}">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteHrModal{{ $hr->id }}">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@php
    $minDigit = $companyCountry->min_digit ?? 8;
    $maxDigit = $companyCountry->max_digit ?? 15;
@endphp
{{-- ═══════════ MODALS ═══════════ --}}
@foreach($hrs as $hr)

{{-- VIEW --}}
<div class="modal fade" id="viewHrModal{{ $hr->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:460px;">
        <div class="modal-content"
             style="border-radius:12px;overflow:hidden;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div style="background:#f8f9fa;padding:20px 24px;border-bottom:1px solid #e9ecef;
                        display:flex;align-items:center;gap:14px;">
                @if($hr->profile_image)
                    <img src="{{ asset('storage/'.$hr->profile_image) }}"
                         style="width:52px;height:52px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                @else
                    <div style="width:52px;height:52px;border-radius:50%;background:#dcfce7;
                         display:flex;align-items:center;justify-content:center;
                         font-weight:700;font-size:20px;color:#166534;flex-shrink:0;">
                        {{ strtoupper(substr($hr->name ?? 'H', 0, 1)) }}
                    </div>
                @endif
                <div style="flex:1;">
                    <div style="font-size:16px;font-weight:600;color:#111827;">{{ $hr->name }}</div>
                    <div style="font-size:13px;color:#6b7280;">HR Personnel</div>
                </div>
                @if($hr->status === 'ACTIVE')
                    <span style="background:#dcfce7;color:#166534;font-size:11px;font-weight:600;
                                 padding:3px 10px;border-radius:20px;flex-shrink:0;">Active</span>
                @else
                    <span style="background:#fee2e2;color:#991b1b;font-size:11px;font-weight:600;
                                 padding:3px 10px;border-radius:20px;flex-shrink:0;">Inactive</span>
                @endif
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    style="flex-shrink:0;margin-left:4px;"></button>
            </div>
            <div style="padding:8px 24px 16px;">
                <div style="display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid #f3f4f6;">
                    <div style="width:34px;height:34px;border-radius:8px;background:#eff6ff;
                         border:1px solid #dbeafe;display:flex;align-items:center;
                         justify-content:center;flex-shrink:0;">
                        <i class="ti ti-mail" style="color:#3b82f6;font-size:15px;"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;
                                    letter-spacing:.6px;margin-bottom:2px;">Email</div>
                        <div style="font-size:14px;color:#111827;font-weight:500;">{{ $hr->email }}</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid #f3f4f6;">
                    <div style="width:34px;height:34px;border-radius:8px;background:#f0fdf4;
                         border:1px solid #bbf7d0;display:flex;align-items:center;
                         justify-content:center;flex-shrink:0;">
                        <i class="ti ti-phone" style="color:#16a34a;font-size:15px;"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;
                                    letter-spacing:.6px;margin-bottom:2px;">Mobile</div>
                        <div style="font-size:14px;color:#111827;font-weight:500;">{{ $companyCountry->phonecode ?? '' }} {{ $hr->mobile ?? '—' }}</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:14px;padding:12px 0;">
                    <div style="width:34px;height:34px;border-radius:8px;background:#faf5ff;
                         border:1px solid #e9d5ff;display:flex;align-items:center;
                         justify-content:center;flex-shrink:0;">
                        <i class="ti ti-calendar" style="color:#9333ea;font-size:15px;"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;
                                    letter-spacing:.6px;margin-bottom:2px;">Joined</div>
                        <div style="font-size:14px;color:#111827;font-weight:500;">
                            {{ \Carbon\Carbon::parse($hr->created_at)->format('d M Y, h:i A') }}
                        </div>
                    </div>
                </div>
            </div>
            <div style="padding:12px 24px;border-top:1px solid #e9ecef;display:flex;
                        justify-content:flex-end;gap:8px;background:#fafafa;">
                <button type="button" class="btn btn-secondary btn-sm"
                    data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success btn-sm"
                    data-bs-dismiss="modal"
                    data-bs-toggle="modal"
                    data-bs-target="#editHrModal{{ $hr->id }}">
                    <i class="ti ti-edit me-1"></i>Edit
                </button>
            </div>
        </div>
    </div>
</div>

{{-- EDIT --}}
<div class="modal fade" id="editHrModal{{ $hr->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content"
             style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <h5 class="modal-title fw-bold">
                    <i class="ti ti-edit me-2 text-success"></i>Edit HR
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('manager.hr_update', $hr->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-body" style="padding:22px 24px;">

                    {{-- ── Edit validation errors ── --}}
                    @if($errors->hasBag('editHr_'.$hr->id) && $errors->getBag('editHr_'.$hr->id)->any())
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2 mb-3"
                         style="font-size:13px;">
                        <i class="ti ti-alert-circle mt-1" style="flex-shrink:0;"></i>
                        <div>
                            @foreach($errors->getBag('editHr_'.$hr->id)->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    {{-- Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                            class="form-control form-control-sm {{ $errors->getBag('editHr_'.$hr->id)->has('name') ? 'is-invalid' : '' }}"
                            name="name"
                            value="{{ old('name', $hr->name) }}" required>
                        @if($errors->getBag('editHr_'.$hr->id)->has('name'))
                            <div class="invalid-feedback" style="font-size:11px;">
                                {{ $errors->getBag('editHr_'.$hr->id)->first('name') }}
                            </div>
                        @endif
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Email <span class="text-danger">*</span>
                        </label>
                        <input type="email"
                            class="form-control form-control-sm {{ $errors->getBag('editHr_'.$hr->id)->has('email') ? 'is-invalid' : '' }}"
                            name="email"
                            value="{{ old('email', $hr->email) }}" required>
                        @if($errors->getBag('editHr_'.$hr->id)->has('email'))
                            <div class="invalid-feedback" style="font-size:11px;">
                                {{ $errors->getBag('editHr_'.$hr->id)->first('email') }}
                            </div>
                        @endif
                    </div>

                    {{-- Mobile --}}
                    <div class="mb-3">
    <label class="form-label fw-semibold" style="font-size:13px;">
        Mobile <span class="text-danger">*</span>
    </label>

    <div class="input-group input-group-sm">
        <span class="input-group-text">
            {{ $companyCountry->phonecode ?? '' }}
        </span>

       <input type="tel"
    class="form-control hr-mobile"
    name="mobile"
    value="{{ old('mobile', $hr->mobile ?? '') }}"
    placeholder="Enter mobile number"
    required
    minlength="{{ $minDigit }}"
    maxlength="{{ $maxDigit }}"
    data-min="{{ $minDigit }}"
    data-max="{{ $maxDigit }}">

<div class="text-danger mobile-error" style="display:none;font-size:11px;margin-top:4px;">
    Mobile number must be between {{ $minDigit }} and {{ $maxDigit }} digits.
</div>
    </div>
</div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select class="form-select form-select-sm" name="status" required>
                            <option value="ACTIVE"
                                {{ old('status', $hr->status) === 'ACTIVE' ? 'selected' : '' }}>Active</option>
                            <option value="INACTIVE"
                                {{ old('status', $hr->status) === 'INACTIVE' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer" style="border-top:1px solid #e9ecef;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success btn-sm px-4">
                        <i class="ti ti-device-floppy me-1"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- DELETE --}}
<div class="modal fade" id="deleteHrModal{{ $hr->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content"
             style="border-radius:12px;border:none;
                    box-shadow:0 8px 32px rgba(0,0,0,.15);overflow:hidden;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center px-4 pt-2 pb-3">
                <div style="width:56px;height:56px;border-radius:50%;background:#fee2e2;
                     display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                    <i class="ti ti-trash" style="font-size:26px;color:#dc2626;"></i>
                </div>
                <h5 class="fw-bold mb-1" style="font-size:15px;">Delete HR?</h5>
                <p class="text-muted mb-1" style="font-size:13px;">You are about to delete</p>
                <p class="fw-bold mb-0" style="font-size:14px;">{{ $hr->name }}</p>
                <p class="text-danger small mt-2">This action cannot be undone.</p>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2 pt-0 pb-4">
                <button type="button" class="btn btn-outline-secondary btn-sm px-4"
                    data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('manager.hr_delete', $hr->id) }}"
                      method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm px-4">
                        <i class="ti ti-trash me-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endforeach

{{-- ═══════════ ADD HR MODAL ═══════════ --}}
<div class="modal fade" id="addHrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content"
             style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <h5 class="modal-title fw-bold">
                    <i class="ti ti-user-plus me-2 text-success"></i>Add HR
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('hr.store') }}" method="POST" id="addHrForm">
                @csrf
                <div class="modal-body" style="padding:22px 24px;">

                    {{-- ── Inline validation errors ── --}}
                    @if($errors->hasBag('addHr') && $errors->getBag('addHr')->any())
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2 mb-3"
                         style="font-size:13px;">
                        <i class="ti ti-alert-circle mt-1" style="flex-shrink:0;"></i>
                        <div>
                            @foreach($errors->getBag('addHr')->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    {{-- Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                            class="form-control form-control-sm {{ $errors->getBag('addHr')->has('name') ? 'is-invalid' : '' }}"
                            name="name" placeholder="Enter full name"
                            value="{{ old('name') }}" required>
                        @if($errors->getBag('addHr')->has('name'))
                            <div class="invalid-feedback" style="font-size:11px;">
                                {{ $errors->getBag('addHr')->first('name') }}
                            </div>
                        @endif
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Email <span class="text-danger">*</span>
                        </label>
                        <input type="email"
                            class="form-control form-control-sm {{ $errors->getBag('addHr')->has('email') ? 'is-invalid' : '' }}"
                            name="email" placeholder="Enter email address"
                            value="{{ old('email') }}" required>
                        @if($errors->getBag('addHr')->has('email'))
                            <div class="invalid-feedback" style="font-size:11px;">
                                {{ $errors->getBag('addHr')->first('email') }}
                            </div>
                        @endif
                    </div>

                    {{-- Mobile --}}
                    <div class="mb-3">
    <label class="form-label fw-semibold" style="font-size:13px;">
        Mobile <span class="text-danger">*</span>
    </label>

    <div class="input-group input-group-sm">
        <span class="input-group-text">
            {{ $companyCountry->phonecode ?? '' }}
        </span>

       <input type="tel"
    class="form-control hr-mobile"
    name="mobile"
    value="{{ old('mobile') }}"
    placeholder="Enter mobile number"
    required
    minlength="{{ $minDigit }}"
    maxlength="{{ $maxDigit }}"
    data-min="{{ $minDigit }}"
    data-max="{{ $maxDigit }}">

<div class="text-danger mobile-error" style="display:none;font-size:11px;margin-top:4px;">
    Mobile number must be between {{ $minDigit }} and {{ $maxDigit }} digits.
</div>
    </div>
</div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-sm">
                            <input type="password"
                                class="form-control {{ $errors->getBag('addHr')->has('password') ? 'is-invalid' : '' }}"
                                name="password" id="hr_password"
                                placeholder="Min 6 characters" required minlength="6">
                            <button type="button" class="btn btn-outline-secondary"
                                onclick="togglePass('hr_password', this)">
                                <i class="ti ti-eye"></i>
                            </button>
                        </div>
                        @if($errors->getBag('addHr')->has('password'))
                            <div style="font-size:11px;color:#dc2626;margin-top:4px;">
                                {{ $errors->getBag('addHr')->first('password') }}
                            </div>
                        @endif
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Confirm Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-sm">
                            <input type="password" class="form-control"
                                name="password_confirmation" id="hr_confirm_password"
                                placeholder="Re-enter password" required minlength="6">
                            <button type="button" class="btn btn-outline-secondary"
                                onclick="togglePass('hr_confirm_password', this)">
                                <i class="ti ti-eye"></i>
                            </button>
                        </div>
                        <div id="hr_pass_error"
                             style="display:none;font-size:11px;color:#dc2626;margin-top:4px;">
                            <i class="ti ti-alert-circle me-1"></i>Confirm password does not match the password.
                        </div>
                    </div>

                </div>
                <div class="modal-footer" style="border-top:1px solid #e9ecef;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success btn-sm px-4" id="hrSubmitBtn">
                        <i class="ti ti-plus me-1"></i>Save HR
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {

    var table = $('#hrTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        language: { search: '', searchPlaceholder: 'Search HR...' },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        columnDefs: [{ orderable: false, targets: [0, 6] }],
        order: [[5, 'desc']],
        drawCallback: function() {
            var info = this.api().page.info();
            this.api().rows({ page: 'current' }).every(function(rowIdx) {
                var row = this.node();
                $('td:eq(0)', row).html(info.start + rowIdx + 1);
            });
        }
    });

    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

    // ── Reopen Add HR modal on error ──────────────────────
    @if($errors->hasBag('addHr') && $errors->getBag('addHr')->any())
        $('#addHrModal').modal('show');
    @endif

    // ── Reopen Edit HR modal on error ─────────────────────
    @foreach($hrs as $hr)
        @if($errors->hasBag('editHr_'.$hr->id) && $errors->getBag('editHr_'.$hr->id)->any())
            $('#editHrModal{{ $hr->id }}').modal('show');
        @endif
    @endforeach

    // ── Password match validation ─────────────────────────
    $('#addHrForm').on('submit', function(e) {
        var pass    = $('#hr_password').val();
        var confirm = $('#hr_confirm_password').val();
        if (pass !== confirm) {
            e.preventDefault();
            $('#hr_pass_error').show();
            $('#hr_confirm_password').css('border-color', '#dc2626');
            return false;
        }
        $('#hr_pass_error').hide();
        $('#hr_confirm_password').css('border-color', '');
    });

    $('#hr_confirm_password').on('input', function() {
        var pass    = $('#hr_password').val();
        var confirm = $(this).val();
        if (pass !== confirm) {
            $('#hr_pass_error').show();
            $(this).css('border-color', '#dc2626');
        } else {
            $('#hr_pass_error').hide();
            $(this).css('border-color', '#16a34a');
        }
    });

});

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
</script>
<script>
$('form').on('submit', function () {

    var $form = $(this);
    var $submitBtn = $form.find('button[type="submit"]');

    // Disable button
    $submitBtn.prop('disabled', true);
    $submitBtn.html('<i class="ti ti-loader me-1"></i> Processing...');

    // Close modal instantly
    var modal = $form.closest('.modal');
    if (modal.length) {
        var bsModal = bootstrap.Modal.getInstance(modal[0]);
        if (bsModal) {
            bsModal.hide();
        }
    }

});

$('#mobile').on('input', function () {

    let min = {{ $companyCountry->min_digit ?? 8 }};
    let max = {{ $companyCountry->max_digit ?? 15 }};

    let value = $(this).val().replace(/\D/g, '');

    $(this).val(value);

    if (value.length < min || value.length > max) {
        $('#mobile_error').show();
        $(this).addClass('is-invalid');
    } else {
        $('#mobile_error').hide();
        $(this).removeClass('is-invalid');
    }

});
    </script>
@endpush