@extends('layouts.admin_master')

@section('title', 'Companies')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>

@keyframes slideInLeft { from{transform:translateX(-120%);opacity:0} to{transform:translateX(0);opacity:1} }
.stat-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:16px 18px; }
.stat-label { font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.4px; margin-bottom:6px; }
.stat-value { font-size:26px; font-weight:800; line-height:1; }
.badge-pill { font-size:11px; font-weight:600; padding:2px 9px; border-radius:20px; display:inline-block; }
.badge-active   { background:#dcfce7; color:#166534; }
.badge-inactive { background:#fee2e2; color:#991b1b; }
.badge-pending  { background:#fef9c3; color:#854d0e; }
.badge-approved { background:#dcfce7; color:#166534; }
.badge-rejected { background:#fee2e2; color:#991b1b; }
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
            <h1 class="fs-3 fw-bold mb-1">Companies</h1>
            <p class="mb-0 text-muted" style="font-size:13px;">All registered companies</p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Total</div>
                <div class="stat-value text-primary">{{ $totalCompanies }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Active</div>
                <div class="stat-value text-success">{{ $activeCompanies }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Inactive</div>
                <div class="stat-value text-danger">{{ $inactiveCompanies }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Pending Approval</div>
                <div class="stat-value text-warning">{{ $pendingCompanies }}</div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0" style="border-radius:14px;overflow:hidden;">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="companiesTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Company</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Status</th>
                            <!-- <th>Approval</th> -->
                            <th>Joined</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($companies as $idx => $c)
                        <tr>
                            <td style="font-size:13px;">{{ $idx + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:36px;height:36px;border-radius:9px;
                                         background:{{ $c->status === 'ACTIVE' ? '#3b82f6' : '#94a3b8' }};
                                         color:#fff;font-size:14px;font-weight:700;
                                         display:flex;align-items:center;justify-content:center;
                                         flex-shrink:0;">
                                        {{ strtoupper(substr($c->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px;">{{ $c->name }}</div>
                                        @if($c->contact_name)
                                        <div class="text-muted" style="font-size:11px;">{{ $c->contact_name }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:13px;">{{ $c->email }}</td>
                            <td style="font-size:13px;">{{ $c->mobile ?? '—' }}</td>
                            <td>
                                <span class="badge-pill {{ $c->status === 'ACTIVE' ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $c->status }}
                                </span>
                            </td>
                            <!-- <td>
                                <span class="badge-pill
                                    {{ $c->admin_approval === 'Approved' ? 'badge-approved' :
                                       ($c->admin_approval === 'Pending' ? 'badge-pending' : 'badge-rejected') }}">
                                    {{ $c->admin_approval ?? 'Pending' }}
                                </span>
                            </td> -->
                            <td style="font-size:12px;">
                                {{ \Carbon\Carbon::parse($c->created_at)->format('d M Y') }}
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.companies.detail', $c->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       style="font-size:11px;padding:3px 10px;">
                                        <i class="ti ti-eye me-1"></i>View
                                    </a>
                                    <button type="button"
                                        class="btn btn-sm {{ $c->status === 'ACTIVE' ? 'btn-outline-danger' : 'btn-outline-success' }} toggle-status-btn"
                                        style="font-size:11px;padding:3px 10px;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#statusToggleModal"
                                        data-id="{{ $c->id }}"
                                        data-name="{{ $c->name }}"
                                        data-status="{{ $c->status }}">
                                        {{ $c->status === 'ACTIVE' ? 'Deactivate' : 'Activate' }}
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
<div class="modal fade" id="statusToggleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title" id="statusToggleModalTitle">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <p class="mb-0" id="statusToggleModalText">
                    Are you sure you want to change this company status?
                </p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>

                <form id="statusToggleForm" method="POST" action="">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn" id="statusToggleConfirmBtn">
                        Confirm
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {

    var table = $('#companiesTable').DataTable({
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            search: '',
            searchPlaceholder: 'Search company...',
            paginate: {
                previous: '<i class="ti ti-chevron-left"></i>',
                next:     '<i class="ti ti-chevron-right"></i>'
            }
        },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        columnDefs: [
            { orderable: false, targets: [0, 1, 4, 6] }
        ],
        drawCallback: function() {
            var info  = this.api().page.info();
            var start = info.start;
            this.api().column(0, { page: 'current' }).nodes().each(function(cell, i) {
                cell.innerHTML = start + i + 1;
            });
        }
    });

    setTimeout(function() {
        document.querySelectorAll('.toast-container-custom .alert').forEach(function(el) {
            el.style.transition = 'opacity .5s';
            el.style.opacity    = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);

});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('statusToggleModal');
    const form = document.getElementById('statusToggleForm');
    const modalTitle = document.getElementById('statusToggleModalTitle');
    const modalText = document.getElementById('statusToggleModalText');
    const confirmBtn = document.getElementById('statusToggleConfirmBtn');

    document.querySelectorAll('.toggle-status-btn').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const status = this.dataset.status;

            const actionText = status === 'ACTIVE' ? 'deactivate' : 'activate';

            form.action = `{{ url('admin/companies') }}/${id}/toggle`;
            modalTitle.textContent = `${actionText.charAt(0).toUpperCase() + actionText.slice(1)} Company`;
            modalText.textContent = `Are you sure you want to ${actionText} "${name}"?`;

            confirmBtn.textContent = status === 'ACTIVE' ? 'Deactivate' : 'Activate';
            confirmBtn.className = status === 'ACTIVE' ? 'btn btn-danger' : 'btn btn-success';
        });
    });
});
    </script>
@endpush