@extends('layouts.admin_master')

@section('title', 'Approved Drivers')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')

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

<div class="container-fluid">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <div class="page-header-title">Approved Drivers</div>
            <p class="page-header-sub">All drivers approved under your company</p>
        </div>
        <div class="d-flex gap-2">
            <span class="status-pill pill-active">
                <i class="ti ti-users"></i> {{ $drivers->where('status','ACTIVE')->count() }} Active
            </span>
            <span class="status-pill pill-inactive">
                <i class="ti ti-user-off"></i> {{ $drivers->where('status','INACTIVE')->count() }} Inactive
            </span>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="mgr-card">
        <div class="mgr-card-body">
            <div class="table-responsive">
                <table id="driverTable" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Driver</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Status</th>
                            <th>Address</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drivers as $index => $driver)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ (!empty($driver->profile_image)) 
                                                ? asset('public/uploads/users/'.$driver->profile_image) 
                                                : asset('public/images/avatar/avatar.png') }}"
                                        onerror="this.onerror=null;this.src='{{ asset('public/images/avatar/avatar.png') }}';"
                                        style="width:34px;height:34px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                                    <span class="fw-semibold">{{ $driver->name ?? '—' }}</span>
                                </div>
                            </td>
                            <td>{{ $driver->email ?? '—' }}</td>
                            <td>{{ $driver->mobile ?? '—' }}</td>
                            <td>
                                @if($driver->status === 'ACTIVE')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $driver->address }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('manager.approved_driver_detail', $driver->id) }}"
                                       class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    @if(auth()->user()->user_type === 'HR')
                                    <a href="{{ route('manager.driver.edit', $driver->id) }}"
                                    class="btn btn-sm btn-outline-info" title="Edit Driver">
                                        <i class="ti ti-pencil"></i>
                                    </a>
                                    <a href="{{ route('manager.driver.wallet', $driver->id) }}"
                                        class="btn btn-sm btn-outline-success" title="Wallet">
                                            <i class="ti ti-wallet"></i>
                                        </a>
                                    @endif
                                    <form action="{{ route('manager.driver_toggle_status', $driver->id) }}" method="POST" class="d-inline toggle-form">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="new_status" value="{{ $driver->status === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE' }}">
                                        @if($driver->status === 'ACTIVE')
                                            <button type="button" class="btn btn-sm btn-outline-warning toggle-btn"
                                                data-name="{{ $driver->name }}"
                                                data-action="deactivate"
                                                title="Set Inactive">
                                                <i class="ti ti-user-off"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-success toggle-btn"
                                                data-name="{{ $driver->name }}"
                                                data-action="activate"
                                                title="Set Active">
                                                <i class="ti ti-user-check"></i>
                                            </button>
                                        @endif
                                    </form>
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



{{-- Confirmation Modal --}}
<div class="modal fade" id="toggleConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold" id="modalTitle">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div id="modalIcon" class="mb-3" style="font-size: 3rem;"></div>
                <p class="mb-0 fs-6" id="modalMessage"></p>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn" id="modalConfirmBtn">Confirm</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {
    $('#driverTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        ordering:  true,
        searching: true,
        paging:    true,
        info:      true,
        language: {
            search:            '',
            searchPlaceholder: 'Search driver...',
            lengthMenu:        'Show _MENU_ entries',
            info:              'Showing _START_ to _END_ of _TOTAL_ entries',
            infoEmpty:         'No drivers found',
            infoFiltered:      '(filtered from _MAX_ total entries)',
            paginate: { previous: 'Previous', next: 'Next' }
        },
        columnDefs: [
            { orderable: false, targets: [0, 1, 6] }
        ],
        order: []
    });

    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);
});
let targetForm = null;

$(document).on('click', '.toggle-btn', function () {
    const btn    = $(this);
    const name   = btn.data('name');
    const action = btn.data('action');
    targetForm   = btn.closest('.toggle-form');

    if (action === 'deactivate') {
        $('#modalTitle').text('Deactivate Driver');
        $('#modalIcon').html('<i class="ti ti-user-off text-warning"></i>');
        $('#modalMessage').html(`Are you sure you want to <strong>deactivate</strong> <strong>${name}</strong>?<br><small class="text-muted">They will lose access immediately.</small>`);
        $('#modalConfirmBtn').removeClass('btn-success').addClass('btn-warning').text('Deactivate');
    } else {
        $('#modalTitle').text('Activate Driver');
        $('#modalIcon').html('<i class="ti ti-user-check text-success"></i>');
        $('#modalMessage').html(`Are you sure you want to <strong>activate</strong> <strong>${name}</strong>?<br><small class="text-muted">They will regain access immediately.</small>`);
        $('#modalConfirmBtn').removeClass('btn-warning').addClass('btn-success').text('Activate');
    }

    $('#toggleConfirmModal').modal('show');
});

$('#modalConfirmBtn').on('click', function () {
    if (targetForm) {
        targetForm.submit();
        targetForm = null;
    }
    $('#toggleConfirmModal').modal('hide');
});
</script>
@endpush