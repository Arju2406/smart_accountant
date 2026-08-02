@extends('layouts.admin_master')

@section('title', 'Salary Management')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }
.type-badge {
    font-size:11px; font-weight:600; padding:3px 9px;
    border-radius:10px; white-space:nowrap;
}
.type-driver  { background:#dbeafe; color:#1d4ed8; }
.type-hr      { background:#f3e8ff; color:#7e22ce; }
.type-manager { background:#dcfce7; color:#166534; }
.salary-set   { background:#dcfce7; color:#166534; font-size:13px; font-weight:700; }
.salary-notset{ color:#94a3b8; font-size:12px; font-style:italic; }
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

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">Basic Salary</h1>
            <p class="mb-0 text-muted">Set monthly salary for drivers, HR and managers</p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                        <i class="ti ti-users fs-5 text-primary"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.4px;">Total Employees</div>
                        <div class="fs-4 fw-bold">{{ $users->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3">
                        <i class="ti ti-wallet fs-5 text-success"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.4px;">Total Monthly Payroll</div>
                        <div class="fs-4 fw-bold text-success">
                           {{ $currencySymbol }} {{ number_format($totalPayroll, 2) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                        <i class="ti ti-alert-circle fs-5 text-warning"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.4px;">Salary Not Set</div>
                        <div class="fs-4 fw-bold text-warning">{{ $notSet }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="salaryTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Role</th>
                            <th>Monthly Salary</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $idx => $u)
                        <tr>
                            <td class="text-muted" style="font-size:13px;">{{ $idx + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($u->profile_image)
                                        <img src="{{ asset('public/uploads/users/'.$u->profile_image) }}"
                                             class="rounded-circle" width="36" height="36"
                                             style="object-fit:cover;flex-shrink:0;">
                                    @else
                                        <div class="rounded-circle d-flex align-items-center
                                             justify-content-center text-white fw-bold"
                                             style="width:36px;height:36px;font-size:13px;flex-shrink:0;
                                             background:{{ $u->user_type === 'DRIVER' ? '#3b82f6' : ($u->user_type === 'HR' ? '#9333ea' : '#16a34a') }};">
                                            {{ strtoupper(substr($u->name ?? 'U', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px;">{{ $u->name ?? '—' }}</div>
                                        <div class="text-muted" style="font-size:11px;">{{ $u->mobile ?? $u->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $type = $u->user_type === 'SUB_MANAGER' ? 'MANAGER' : $u->user_type;
                                @endphp

                                <span class="type-badge
                                    {{ $type === 'DRIVER' ? 'type-driver' : ($type === 'HR' ? 'type-hr' : 'type-manager') }}">
                                    
                                    {{ ucfirst(strtolower($type)) }}
                                </span>
                            </td>
                            <td>
                                @if($u->monthly_salary)
                                    <span class="salary-set">{{ $currencySymbol }} {{ number_format($u->monthly_salary, 2) }}</span>
                                    <span class="text-muted" style="font-size:11px;">/month</span>
                                @else
                                    <span class="salary-notset">Not set</span>
                                @endif
                            </td>
                            <td>
                                @if($u->salary_id)
                                    @if($u->salary_status === 'ACTIVE')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Inactive</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    {{-- Set / Edit Salary --}}
                                    <button class="btn btn-sm btn-outline-primary" title="Set Salary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#salaryModal{{ $u->id }}">
                                        <i class="ti ti-{{ $u->salary_id ? 'edit' : 'plus' }}"></i>
                                    </button>

                                    {{-- Delete --}}
                                    @if($u->salary_id)
                                    <button class="btn btn-sm btn-outline-danger" title="Remove"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal{{ $u->salary_id }}">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                    @endif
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

{{-- ═══════════════════════════════════════════════════════ --}}
{{--  PER-USER MODALS                                        --}}
{{-- ═══════════════════════════════════════════════════════ --}}
@foreach($users as $u)

{{-- SET / EDIT SALARY MODAL --}}
<div class="modal fade" id="salaryModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">

            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center
                         text-white fw-bold"
                         style="width:38px;height:38px;font-size:14px;flex-shrink:0;
                         background:{{ $u->user_type === 'DRIVER' ? '#3b82f6' : ($u->user_type === 'HR' ? '#9333ea' : '#16a34a') }};">
                        {{ strtoupper(substr($u->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-bold" style="font-size:14px;">{{ $u->name }}</div>
                        <div style="font-size:11px;color:#6b7280;">
                            {{ ucfirst(strtolower($u->user_type)) }}
                            @if($u->salary_id) — Edit Salary @else — Set Salary @endif
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('manager.salary_store') }}" method="POST">
                @csrf
                <input type="hidden" name="user_id" value="{{ $u->id }}">

                <div class="modal-body" style="padding:22px 24px;">
                    <div class="row g-3">

                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                Monthly Salary <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">{{ $currencySymbol }}</span>
                                <input type="number" name="monthly_salary"
                                    class="form-control"
                                    value="{{ $u->monthly_salary ?? '' }}"
                                    min="1" step="0.01" required>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                Commission Amount Effective From
                            </label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">{{ $currencySymbol }}</span>
                                <input type="number" name="commission_effective_from"
                                    class="form-control"
                                    value="{{ $u->commission_effective_from ?? '' }}"
                                    min="0" step="0.01">
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                Status <span class="text-danger">*</span>
                            </label>
                            <select name="status" class="form-select form-select-sm" required>
                                <option value="ACTIVE"
                                    {{ ($u->salary_status ?? 'ACTIVE') === 'ACTIVE' ? 'selected' : '' }}>
                                    Active
                                </option>
                                <option value="INACTIVE"
                                    {{ ($u->salary_status ?? '') === 'INACTIVE' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="modal-footer" style="border-top:1px solid #e9ecef;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="ti ti-device-floppy me-1"></i>
                        {{ $u->salary_id ? 'Update Salary' : 'Set Salary' }}
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- DELETE MODAL --}}
@if($u->salary_id)
<div class="modal fade" id="deleteModal{{ $u->salary_id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);overflow:hidden;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center px-4 pt-2 pb-3">
                <div style="width:56px;height:56px;border-radius:50%;background:#fee2e2;
                     display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                    <i class="ti ti-trash" style="font-size:24px;color:#dc2626;"></i>
                </div>
                <h5 class="fw-bold mb-1" style="font-size:15px;">Remove Salary?</h5>
                <p class="text-muted mb-1" style="font-size:13px;">
                    Remove salary record for
                </p>
                <p class="fw-bold mb-0" style="font-size:14px;">{{ $u->name }}</p>
                <p style="font-size:12px;color:#dc2626;margin-top:4px;">
                    This cannot be undone.
                </p>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2 pt-0 pb-4">
                <button type="button" class="btn btn-outline-secondary btn-sm px-4"
                    data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('manager.salary_delete', $u->salary_id) }}"
                      method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm px-4">
                        <i class="ti ti-trash me-1"></i>Yes, Remove
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

@endforeach

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function () {

    // ✅ Destroy if already initialized (important fix)
    if ($.fn.DataTable.isDataTable('#salaryTable')) {
        $('#salaryTable').DataTable().destroy();
    }

    // ✅ Initialize DataTable
    var table = $('#salaryTable').DataTable({
        pageLength: 25,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],

        language: {
            search: '',
            searchPlaceholder: 'Search name, role, mobile...'
        },

        dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>rt<"row mt-2"<"col-md-5"i><"col-md-7"p>>',

        columnDefs: [
            { orderable: false, targets: [0, 1, 5] }
        ],

        order: [[2, 'asc']],

        // ✅ Serial number fix
        drawCallback: function () {
            var api = this.api();
            var start = api.page.info().start;

            api.column(0, { page: 'current' }).nodes().each(function (cell, i) {
                cell.innerHTML = start + i + 1;
            });
        }
    });

    // ❌ REMOVE your old custom search event completely
    // It was breaking default DataTables behavior

});
</script>
@endpush