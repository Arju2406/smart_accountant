{{-- ============================================================
     BLADE FILE: resources/views/Admin/maintenance.blade.php
     ============================================================ --}}

@extends('layouts.admin_master')
@section('title', 'App Maintenance')

@push('styles')
<style>
.toast-container-custom {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    min-width: 300px;
}
.toast-custom {
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,.12);
    font-size: 13px;
    animation: slideInRight .35s ease;
}
@keyframes slideInRight {
    from { transform: translateX(120%); opacity: 0; }
    to   { transform: translateX(0);   opacity: 1; }
}

.maintenance-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
    overflow: hidden;
}
.maintenance-card-header {
    padding: 18px 24px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f8fafc;
}
.maintenance-card-body {
    padding: 28px 24px;
}

.status-toggle-wrap {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 18px 20px;
    border-radius: 12px;
    border: 2px solid #e2e8f0;
    background: #f8fafc;
    transition: border-color .2s, background .2s;
}
.status-toggle-wrap.is-on  { border-color: #fca5a5; background: #fff5f5; }
.status-toggle-wrap.is-off { border-color: #86efac; background: #f0fdf4; }

.status-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}
.status-icon.on  { background: #fee2e2; color: #dc2626; }
.status-icon.off { background: #dcfce7; color: #16a34a; }

/* Toggle switch */
.form-switch .form-check-input {
    width: 3em;
    height: 1.6em;
    cursor: pointer;
}
.form-check-input:checked { background-color: #dc2626; border-color: #dc2626; }

.section-divider {
    border: none;
    border-top: 1px solid #f1f5f9;
    margin: 24px 0;
}

.field-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}
</style>
@endpush

@section('content')
<div class="container-fluid">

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

    {{-- Page Header --}}
    <div class="page-header mb-4 d-flex justify-content-between align-items-center">
        <div>
            <div class="page-header-title">Support contact details</div>
        </div>
        {{-- Live status pill --}}
        @if($maintenance->maintenance_status == 1)
            <span style="background:#fee2e2;color:#991b1b;font-size:12px;padding:6px 16px;border-radius:20px;font-weight:600;border:1px solid #fca5a5;">
                <i class="ti ti-alert-triangle me-1"></i>Maintenance ON
            </span>
        @else
            <!-- <span style="background:#dcfce7;color:#166534;font-size:12px;padding:6px 16px;border-radius:20px;font-weight:600;border:1px solid #86efac;">
                <i class="ti ti-circle-check me-1"></i>App is Live
            </span> -->
        @endif
    </div>

    <form action="{{ route('admin.maintenance.update') }}" method="POST">
        @csrf
        @method('POST')

        <div class="row g-4">

            {{-- LEFT — Maintenance Toggle --}}
            <!-- <div class="col-lg-5">
                <div class="maintenance-card h-100">
                    <div class="maintenance-card-header">
                        <div class="field-icon" style="background:#fff7ed;">
                            <i class="ti ti-tool" style="color:#ea580c;"></i>
                        </div>
                        <div>
                            <div style="font-size:15px;font-weight:700;color:#0f172a;">Maintenance Mode</div>
                            <div style="font-size:12px;color:#64748b;">Turn app on/off for users</div>
                        </div>
                    </div>
                    <div class="maintenance-card-body">

                        {{-- Toggle --}}
                        <div id="statusToggleWrap"
                             class="status-toggle-wrap {{ $maintenance->maintenance_status == 1 ? 'is-on' : 'is-off' }} mb-4">
                            <div id="statusIcon"
                                 class="status-icon {{ $maintenance->maintenance_status == 1 ? 'on' : 'off' }}">
                                <i id="statusIconI"
                                   class="ti {{ $maintenance->maintenance_status == 1 ? 'ti-alert-triangle' : 'ti-circle-check' }}"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div id="statusLabel"
                                     style="font-size:14px;font-weight:700;color:#0f172a;">
                                    {{ $maintenance->maintenance_status == 1 ? 'Maintenance is ON' : 'App is Live' }}
                                </div>
                                <div id="statusSub" style="font-size:12px;color:#64748b;">
                                    {{ $maintenance->maintenance_status == 1
                                        ? 'Users cannot access the app right now.'
                                        : 'Users can access the app normally.' }}
                                </div>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox"
                                       name="maintenance_status" id="maintenanceToggle"
                                       value="1"
                                       {{ $maintenance->maintenance_status == 1 ? 'checked' : '' }}>
                            </div>
                        </div>

                        <p class="text-muted mb-0" style="font-size:12px;line-height:1.6;">
                            <i class="ti ti-info-circle me-1"></i>
                            When <strong>ON</strong> (status = 1), the app is under maintenance and
                            users will see a maintenance screen. When <strong>OFF</strong> (status = 2),
                            the app runs normally.
                        </p>

                    </div>
                </div>
            </div> -->

            {{-- RIGHT — Contact Details --}}
            <div class="col-lg-12">
                <div class="maintenance-card h-100">
                    <div class="maintenance-card-header">
                        <div class="field-icon" style="background:#eff6ff;">
                            <i class="ti ti-address-book" style="color:#3b82f6;"></i>
                        </div>
                        <div>
                            <div style="font-size:15px;font-weight:700;color:#0f172a;">Support Contact</div>
                            <div style="font-size:12px;color:#64748b;">Shown to users during maintenance</div>
                        </div>
                    </div>
                    <div class="maintenance-card-body">

                        {{-- Contact Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                <i class="ti ti-user me-1 text-primary"></i>Contact Name
                            </label>
                            <input type="text" name="contact_name"
                                   class="form-control @error('contact_name') is-invalid @enderror"
                                   placeholder="e.g. Employee App"
                                   value="{{ old('contact_name', $maintenance->contact_name) }}">
                            @error('contact_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Contact Email --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                <i class="ti ti-mail me-1 text-info"></i>Contact Email
                            </label>
                            <input type="email" name="contact_email"
                                   class="form-control @error('contact_email') is-invalid @enderror"
                                   placeholder="e.g. support@gmail.com"
                                   value="{{ old('contact_email', $maintenance->contact_email) }}">
                            @error('contact_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            {{-- Contact Mobile --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size:13px;">
                                    <i class="ti ti-device-mobile me-1 text-success"></i>Mobile
                                </label>
                                <input type="text" name="contact_mobile"
                                       class="form-control @error('contact_mobile') is-invalid @enderror"
                                       placeholder="e.g. 9876543210"
                                       value="{{ old('contact_mobile', $maintenance->contact_mobile) }}">
                                @error('contact_mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- WhatsApp --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size:13px;">
                                    <i class="ti ti-brand-whatsapp me-1 text-success"></i>WhatsApp
                                </label>
                                <input type="text" name="contact_watsapp"
                                       class="form-control @error('contact_watsapp') is-invalid @enderror"
                                       placeholder="e.g. 9876543210"
                                       value="{{ old('contact_watsapp', $maintenance->contact_watsapp) }}">
                                @error('contact_watsapp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- Save Button --}}
        <div class="d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-primary px-5">
                <i class="ti ti-device-floppy me-1"></i> Save Settings
            </button>
        </div>

    </form>

</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {

    // Auto-dismiss session toasts
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

    // Live toggle UI update (no page reload needed for visual feedback)
    $('#maintenanceToggle').on('change', function () {
        var isOn = $(this).is(':checked');

        var $wrap = $('#statusToggleWrap');
        var $icon = $('#statusIcon');
        var $iconI = $('#statusIconI');

        $wrap.removeClass('is-on is-off').addClass(isOn ? 'is-on' : 'is-off');
        $icon.removeClass('on off').addClass(isOn ? 'on' : 'off');
        $iconI.removeClass('ti-alert-triangle ti-circle-check')
              .addClass(isOn ? 'ti-alert-triangle' : 'ti-circle-check');

        $('#statusLabel').text(isOn ? 'Maintenance is ON' : 'Support');
        $('#statusSub').text(
            isOn
            ? 'Users cannot access the app right now.'
            : 'Users can access the app normally.'
        );
    });

});
</script>
@endpush
