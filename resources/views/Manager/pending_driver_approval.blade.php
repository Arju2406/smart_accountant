@extends('layouts.admin_master')

@section('title', 'Pending Driver Approvals')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
@keyframes slideInLeft {
    from { transform: translateX(-120%); opacity: 0; }
    to   { transform: translateX(0); opacity: 1; }
}

.driver-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
}

.avatar-placeholder {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #fef3c7;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 14px;
    color: #d97706;
}
</style>
@endpush

@section('content')

<div class="toast-container-custom">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show toast-custom d-flex align-items-center" role="alert">
            <i class="ti ti-circle-check fs-5 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show toast-custom d-flex align-items-center" role="alert">
            <i class="ti ti-alert-circle fs-5 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">Pending Driver Approvals</h1>
            <p class="mb-0 text-muted">Review and approve drivers awaiting verification</p>
        </div>
        <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-6 px-3 py-2">
            <i class="ti ti-clock me-1"></i>{{ count($drivers) }} Pending
        </span>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table id="driverTable" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Driver</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $driver)
                        <tr>
                            <td></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($driver->profile_image)
                                        <img src="{{ asset('public/uploads/users/' . $driver->profile_image) }}" class="driver-avatar" alt="Driver">
                                    @else
                                        <div class="avatar-placeholder">
                                            {{ strtoupper(substr($driver->name ?? $driver->email ?? 'D', 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <div class="fw-semibold">{{ $driver->name ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $driver->email ?? '—' }}</td>
                            <td>{{ $driver->mobile ?? '—' }}</td>
                            <td>{{ $driver->address ?? '—' }}</td>
                            <td>
                                <a href="{{ route('manager.pending_driver_detail', $driver->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="ti ti-eye me-1"></i>Review
                                </a>
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    var table = $('#driverTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        ordering: true,
        searching: true,
        paging: true,
        info: true,
        language: {
            search: '',
            searchPlaceholder: 'Search...',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
            infoEmpty: 'Showing 0 to 0 of 0 entries',
            infoFiltered: '(filtered from _MAX_ total entries)',
            zeroRecords: 'No matching drivers found',
            emptyTable: 'No pending driver approvals',
            paginate: {
                previous: 'Previous',
                next: 'Next'
            }
        },
        columnDefs: [
            { orderable: false, searchable: false, targets: 0 },
            { orderable: false, targets: [1, 5] }
        ],
        order: [[2, 'asc']]
    });

    table.on('order.dt search.dt draw.dt', function () {
        let info = table.page.info();
        table.column(0, { search: 'applied', order: 'applied', page: 'current' }).nodes().each(function (cell, i) {
            cell.innerHTML = info.start + i + 1;
        });
    }).draw();

    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);
});
</script>
@endpush