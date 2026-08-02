@extends('layouts.admin_master')

@section('title', 'Salary Data')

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
            <h1 class="fs-3 mb-1">Salary Details</h1>
            <p class="mb-0 text-muted">Set monthly salary for drivers, HR and managers</p>
        </div>
    </div>

    <div class="card mb-3 p-3">
    <form method="GET" action="{{ route('admin.salary_list') }}">
        <div class="row g-2">

            <!-- Company Filter -->
            <div class="col-md-3">
                <label class="form-label" style="font-size:12px">Company</label>
                <select name="company_id" class="form-select form-select-sm">
                    <option value="">All Companies</option>
                    @foreach($companies as $c)
                        <option value="{{ $c->id }}"
                            {{ request('company_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Role Filter -->
            <div class="col-md-3">
                <label class="form-label" style="font-size:12px">Role</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    <option value="DRIVER" {{ request('role')=='DRIVER' ? 'selected' : '' }}>Driver</option>
                    <option value="HR" {{ request('role')=='HR' ? 'selected' : '' }}>HR</option>
                    <option value="SUB_MANAGER" {{ request('role')=='SUB_MANAGER' ? 'selected' : '' }}>Sub Manager</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.salary_list') }}" class="btn btn-secondary btn-sm">Clear</a>
            </div>

        </div>
    </form>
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
                        <i class="ti ti-currency-rupee fs-5 text-success"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px;text-transform:uppercase;letter-spacing:.4px;">Total Monthly Payroll</div>
                        <div class="fs-4 fw-bold text-success">
                            ₹{{ number_format($totalPayroll, 2) }}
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
                                <span class="type-badge
                                    {{ $u->user_type === 'DRIVER' ? 'type-driver' : ($u->user_type === 'HR' ? 'type-hr' : 'type-manager') }}">
                                    {{ ucfirst(strtolower($u->user_type)) }}
                                </span>
                            </td>
                            <td>
                                @if($u->monthly_salary)
                                    <span class="salary-set">₹{{ number_format($u->monthly_salary, 2) }}</span>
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
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>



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
            { orderable: false, targets: [0, 1, 4] }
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