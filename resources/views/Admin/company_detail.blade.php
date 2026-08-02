@extends('layouts.admin_master')

@section('title', $company->name)

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }
.stat-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:16px 18px; height:100%; }
.stat-label { font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.4px; margin-bottom:6px; }
.stat-value { font-size:26px; font-weight:800; line-height:1; }
.badge-pill { font-size:11px; font-weight:600; padding:2px 9px; border-radius:20px; display:inline-block; }
.badge-active   { background:#dcfce7; color:#166534; }
.badge-inactive { background:#fee2e2; color:#991b1b; }
.badge-pending  { background:#fef9c3; color:#854d0e; }
.badge-approved { background:#dcfce7; color:#166534; }
.badge-rejected { background:#fee2e2; color:#991b1b; }
.info-row { display:flex; align-items:center; gap:14px; padding:12px 0; border-bottom:1px solid #f1f5f9; }
.info-row:last-child { border-bottom:none; }
.info-icon { width:34px; height:34px; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.info-label { font-size:11px; color:#94a3b8; text-transform:uppercase; letter-spacing:.4px; margin-bottom:2px; }
.info-value { font-size:14px; color:#0f172a; font-weight:600; }
.cover-bg { height:110px; background:linear-gradient(135deg,#1e40af 0%,#3b82f6 100%); border-radius:14px 14px 0 0; position:relative; }
.avatars-wrap { position:absolute; bottom:-40px; left:24px; }
.avatars { width:80px; height:80px; border-radius:50%; border:4px solid #fff; background:#3b82f6; color:#fff; font-size:28px; font-weight:700; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 12px rgba(0,0,0,.12); }

.dataTables_wrapper .dataTables_filter input {
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 6px 10px;
    margin-left: 8px;
}
.dataTables_wrapper .dataTables_length select {
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 4px 28px 4px 8px;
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
</div>

<div class="container-fluid">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('admin.companies.list') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-arrow-left me-1"></i>Back
        </a>
        <div>
            <h1 class="fs-3 fw-bold mb-0">{{ $company->name }}</h1>
            <p class="mb-0 text-muted" style="font-size:13px;">Company Details</p>
        </div>
    </div>

    <div class="row g-4">

        {{-- LEFT --}}
        <div class="col-xl-4">
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden;">
                <div class="cover-bg">
                    <div class="avatars-wrap">
                        @if($company->profile_image)
                            <img src="{{ asset('public/uploads/users/'.$company->profile_image) }}"
                                 class="avatars" style="object-fit:cover;">
                        @else
                            <div class="avatars">
                                {{ strtoupper(substr($company->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                </div>

                <div style="padding:52px 24px 20px;">
                    <div style="font-size:18px;font-weight:700;color:#0f172a;">
                        {{ $company->name }}
                    </div>
                    <div style="font-size:13px;color:#64748b;margin-top:2px;">
                        Company / Manager
                    </div>

                    <div class="d-flex gap-2 mt-3 flex-wrap">
                        <span class="badge-pill {{ $company->status === 'ACTIVE' ? 'badge-active' : 'badge-inactive' }}">
                            {{ $company->status }}
                        </span>

                        <span class="badge-pill
                            {{ $company->admin_approval === 'Approved' ? 'badge-approved' :
                               ($company->admin_approval === 'Pending' ? 'badge-pending' : 'badge-rejected') }}">
                            {{ $company->admin_approval ?? 'Pending' }}
                        </span>
                    </div>

                    <hr style="border-color:#f1f5f9;margin:16px 0;">

                    <div class="info-row">
                        <div class="info-icon" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                            <i class="ti ti-map-pin" style="color:#22c55e;font-size:16px;"></i>
                        </div>
                        <div>
                            <div class="info-label">Address</div>
                            <div class="info-value">{{ $company->address ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon" style="background:#eff6ff;border:1px solid #dbeafe;">
                            <i class="ti ti-mail" style="color:#3b82f6;font-size:15px;"></i>
                        </div>
                        <div>
                            <div class="info-label">Email</div>
                            <div class="info-value" style="font-size:13px;word-break:break-all;">
                                {{ $company->email }}
                            </div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                            <i class="ti ti-phone" style="color:#16a34a;font-size:15px;"></i>
                        </div>
                        <div>
                            <div class="info-label">Mobile</div>
                            <div class="info-value">{{ $company->mobile ?? '—' }}</div>
                        </div>
                    </div>

                    @if($company->contact_name)
                        <div class="info-row">
                            <div class="info-icon" style="background:#faf5ff;border:1px solid #e9d5ff;">
                                <i class="ti ti-user" style="color:#9333ea;font-size:15px;"></i>
                            </div>
                            <div>
                                <div class="info-label">Contact Name</div>
                                <div class="info-value">{{ $company->contact_name }}</div>
                            </div>
                        </div>
                    @endif

                    @if($company->contact_mobile)
                        <div class="info-row">
                            <div class="info-icon" style="background:#fff7ed;border:1px solid #fed7aa;">
                                <i class="ti ti-device-mobile" style="color:#ea580c;font-size:15px;"></i>
                            </div>
                            <div>
                                <div class="info-label">Contact Mobile</div>
                                <div class="info-value">{{ $company->contact_mobile }}</div>
                            </div>
                        </div>
                    @endif

                    @if($company->company_website)
                        <div class="info-row">
                            <div class="info-icon" style="background:#eff6ff;border:1px solid #dbeafe;">
                                <i class="ti ti-world" style="color:#3b82f6;font-size:15px;"></i>
                            </div>
                            <div>
                                <div class="info-label">Website</div>
                                <div class="info-value">
                                    <a href="{{ $company->company_website }}" target="_blank" style="color:#3b82f6;font-size:13px;">
                                        {{ $company->company_website }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="info-row">
                        <div class="info-icon" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                            <i class="ti ti-calendar" style="color:#16a34a;font-size:15px;"></i>
                        </div>
                        <div>
                            <div class="info-label">Joined</div>
                            <div class="info-value">
                                {{ \Carbon\Carbon::parse($company->created_at)->format('d M Y') }}
                            </div>
                        </div>
                    </div>

                    <hr style="border-color:#f1f5f9;margin:16px 0;">

                    <form action="{{ route('admin.companies.toggle', $company->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="btn w-100 btn-sm {{ $company->status === 'ACTIVE' ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                onclick="return confirm('{{ $company->status === 'ACTIVE' ? 'Deactivate' : 'Activate' }} this company?')">
                            <i class="ti ti-{{ $company->status === 'ACTIVE' ? 'ban' : 'circle-check' }} me-1"></i>
                            {{ $company->status === 'ACTIVE' ? 'Deactivate Company' : 'Activate Company' }}
                        </button>
                    </form>

                    @if($company->company_doc)
                        <div style="margin-top:12px;">
                            <a href="{{ asset('storage/app/public/'.$company->company_doc) }}" target="_blank"
                               class="btn btn-outline-warning btn-sm w-100">
                                <i class="ti ti-file-certificate me-1"></i>View Company Document
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- RIGHT --}}
        <div class="col-xl-8">

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-label"><i class="ti ti-users me-1"></i>Total Drivers</div>
                        <div class="stat-value text-primary">{{ $totalDrivers }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-label"><i class="ti ti-user-check me-1"></i>Active</div>
                        <div class="stat-value text-success">{{ $activeDrivers }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-label"><i class="ti ti-car me-1"></i>Vehicles</div>
                        <div class="stat-value text-primary">{{ $totalVehicles }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                       <div class="stat-label">
    <i class="ti ti-cash me-1"></i>Total Paid
</div>
                        <div class="stat-value text-success" style="font-size:18px;">
                            {{ number_format($totalPaid, 0) }}
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-label"><i class="ti ti-alert-triangle me-1"></i>Emergencies</div>
                        <div class="stat-value text-danger">{{ $totalEmergencies }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-label"><i class="ti ti-ticket me-1"></i>Tickets</div>
                        <div class="stat-value" style="color:#7c3aed;">{{ $totalTickets }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-label"><i class="ti ti-user-off me-1"></i>Inactive Drivers</div>
                        <div class="stat-value text-danger">{{ $inactiveDrivers }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-label"><i class="ti ti-clock me-1"></i>Pending Drivers</div>
                        <div class="stat-value text-warning">{{ $pendingDrivers }}</div>
                    </div>
                </div>
            </div>

            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:18px 20px;">
                <div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid #f1f5f9;">
                    <i class="ti ti-users me-1 text-primary"></i>
                    All Drivers
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle w-100" id="driversTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width:60px;">#</th>
                                <th>Driver</th>
                                <th>Mobile</th>
                                <th>Status</th>
                                <th>Approval</th>
                                <th>Joined</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($drivers as $idx => $d)
                                <tr>
                                    <td style="font-size:13px;">{{ $idx + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($d->profile_image)
                                                <img src="{{ asset('public/uploads/users/'.$d->profile_image) }}"
                                                     class="rounded-circle" width="32" height="32"
                                                     style="object-fit:cover;flex-shrink:0;">
                                            @else
                                                <div style="width:32px;height:32px;border-radius:50%;background:#3b82f6;color:#fff;font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                                    {{ strtoupper(substr($d->name, 0, 1)) }}
                                                </div>
                                            @endif

                                            <div>
                                                <div class="fw-semibold" style="font-size:13px;">{{ $d->name }}</div>
                                                <div class="text-muted" style="font-size:11px;">{{ $d->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="font-size:13px;">{{ $d->mobile ?? '—' }}</td>
                                    <td>
                                        <span class="badge-pill {{ $d->status === 'ACTIVE' ? 'badge-active' : 'badge-inactive' }}">
                                            {{ $d->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-pill
                                            {{ $d->admin_approval === 'Approved' ? 'badge-approved' :
                                               ($d->admin_approval === 'Pending' ? 'badge-pending' : 'badge-rejected') }}">
                                            {{ $d->admin_approval ?? 'Pending' }}
                                        </span>
                                    </td>
                                    <td style="font-size:12px;"
                                        data-order="{{ \Carbon\Carbon::parse($d->created_at)->timestamp }}">
                                        {{ \Carbon\Carbon::parse($d->created_at)->format('d M Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- IMPORTANT: jQuery must come before DataTables --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    if ($.fn.DataTable.isDataTable('#driversTable')) {
        $('#driversTable').DataTable().destroy();
    }

    var table = $('#driversTable').DataTable({
        processing: false,
        serverSide: false,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        searching: true,
        ordering: true,
        paging: true,
        info: true,
        autoWidth: false,
        responsive: false,
        destroy: true,
        order: [[5, 'desc']],
        columnDefs: [
            { targets: 0, orderable: false, searchable: false },
            { targets: 3, orderable: true, searchable: true },
            { targets: 4, orderable: true, searchable: true }
        ],
        language: {
            search: "",
            searchPlaceholder: "Search driver name, email, mobile...",
            lengthMenu: "Show _MENU_ entries",
            zeroRecords: "No matching drivers found",
            info: "Showing _START_ to _END_ of _TOTAL_ drivers",
            infoEmpty: "No drivers available",
            infoFiltered: "(filtered from _MAX_ total drivers)",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Prev"
            }
        },
        dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-md-end"f>>rt<"row mt-3"<"col-md-5"i><"col-md-7"p>>',
        drawCallback: function () {
            var api = this.api();
            var start = api.page.info().start;

            api.column(0, { page: 'current' }).nodes().each(function (cell, i) {
                cell.innerHTML = start + i + 1;
            });
        }
    });

    setTimeout(function () {
        document.querySelectorAll('.toast-container-custom .alert').forEach(function (el) {
            el.style.transition = 'opacity .5s';
            el.style.opacity = '0';
            setTimeout(function () {
                el.remove();
            }, 500);
        });
    }, 4000);
});
</script>
@endpush