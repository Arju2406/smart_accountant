@extends('layouts.admin_master')

@section('title', 'Company Settings')

@push('styles')
<style>
@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }
.settings-card {
    background:#fff; border:1px solid #e2e8f0;
    border-radius:14px; padding:24px 28px;
    margin-bottom:24px;
}
.settings-title {
    font-size:14px; font-weight:700; color:#0f172a;
    margin-bottom:4px;
}
.settings-sub {
    font-size:12px; color:#94a3b8; margin-bottom:20px;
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

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">Company Settings</h1>
            <p class="mb-0 text-muted">Configure logo, paid leave and salary slip settings</p>
        </div>
    </div>

    <form action="{{ route('manager.settings_update') }}" method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="row g-4">

            {{-- Left Column --}}
            <div class="col-xl-6">

                {{-- Company Logo --}}
                <div class="settings-card">
                    <div class="settings-title">
                        <i class="ti ti-photo me-1 text-primary"></i>Company Logo
                    </div>
                    <div class="settings-sub">
                        This logo appears on generated salary slip documents
                    </div>

                    @if($settings && $settings->company_logo)
                    <div class="mb-3">
                        <div style="font-size:12px;color:#64748b;margin-bottom:6px;">
                            Current Logo
                        </div>
                        <img src="{{ asset('public/'.$settings->company_logo) }}"
                             alt="Company Logo"
                             style="height:70px;max-width:200px;object-fit:contain;
                                    border:1px solid #e2e8f0;border-radius:8px;padding:8px;background:#f8fafc;">
                    </div>
                    @endif

                    <div>
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Upload Logo
                            @if($settings && $settings->company_logo)
                                <span class="text-muted fw-normal">(leave blank to keep current)</span>
                            @endif
                        </label>
                        <input type="file" name="company_logo"
                               class="form-control form-control-sm @error('company_logo') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png">
                        @error('company_logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="text-muted mt-1" style="font-size:11px;">
                            JPG or PNG only. Recommended size: 300×100px
                        </div>
                    </div>
                </div>

            </div>

            {{-- Right Column --}}
            

        </div>

    

        <div class="d-flex justify-content-end gap-2">
            <a href=""
               class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary px-5">
                <i class="ti ti-device-floppy me-1"></i>Save Settings
            </button>
        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
setTimeout(function () {
    document.querySelectorAll('.toast-container-custom .alert').forEach(function (el) {
        el.style.transition = 'opacity .5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    });
}, 4000);
</script>
@endpush