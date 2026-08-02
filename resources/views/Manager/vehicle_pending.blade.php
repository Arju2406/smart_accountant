@extends('layouts.admin_master')

@section('title', 'Vehicle Pending Approvals')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

@endpush

@section('content')

<div class="toast-container-custom">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show toast-custom d-flex align-items-center">
        <i class="ti ti-circle-check fs-5 me-2"></i><div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show toast-custom d-flex align-items-center">
        <i class="ti ti-alert-circle fs-5 me-2"></i><div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
</div>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">Vehicle Pending Approvals</h1>
            <p class="mb-0 text-muted">Review vehicle documents submitted by drivers</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-6 px-3 py-2">
                <i class="ti ti-clock me-1"></i>{{ $vehicles->count() }} Pending
            </span>
            <a href="{{ route('manager.vehicle_approved') }}" class="btn btn-outline-success btn-sm">
                <i class="ti ti-circle-check me-1"></i>Approved Vehicles
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="vehicleTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Driver</th>
                            <th>Vehicle Type</th>
                            <th>Brand</th>
                            <th>Number</th>
                            <th>DL Status</th>
                            <th>Insurance</th>
                            <th>RC Status</th>
                            <th>Added On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicles as $idx => $v)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($v->profile_image)
                                        <img src="{{ asset('public/uploads/users/' . $v->profile_image) }}"
                                             class="rounded-circle" width="34" height="34" style="object-fit:cover;">
                                    @else
                                        <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center text-white fw-bold"
                                             style="width:34px;height:34px;font-size:13px;">
                                            {{ strtoupper(substr($v->driver_name ?? 'D', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px">{{ $v->driver_name ?? '—' }}</div>
                                        <div class="text-muted" style="font-size:11px">{{ $v->driver_mobile ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:13px">{{ $v->vehicle_type_name }}</td>
                            <td style="font-size:13px">{{ $v->brand }}</td>
                            <td style="font-size:13px">{{ $v->vehicle_number }}</td>
                            <td>
                                @php $s = $v->driving_license_status ?? 'PENDING'; @endphp
                                <span class="badge bg-{{ $s === 'APPROVED' ? 'success' : ($s === 'REJECTED' ? 'danger' : 'warning') }}-subtle
                                    text-{{ $s === 'APPROVED' ? 'success' : ($s === 'REJECTED' ? 'danger' : 'warning') }}
                                    border border-{{ $s === 'APPROVED' ? 'success' : ($s === 'REJECTED' ? 'danger' : 'warning') }}-subtle">
                                    {{ ucfirst(strtolower($s)) }}
                                </span>
                            </td>
                            <td>
                                @php $s = $v->insurance_status ?? 'PENDING'; @endphp
                                <span class="badge bg-{{ $s === 'APPROVED' ? 'success' : ($s === 'REJECTED' ? 'danger' : 'warning') }}-subtle
                                    text-{{ $s === 'APPROVED' ? 'success' : ($s === 'REJECTED' ? 'danger' : 'warning') }}
                                    border border-{{ $s === 'APPROVED' ? 'success' : ($s === 'REJECTED' ? 'danger' : 'warning') }}-subtle">
                                    {{ ucfirst(strtolower($s)) }}
                                </span>
                            </td>
                            <td>
                                @php $s = $v->vehicle_book_status ?? 'PENDING'; @endphp
                                <span class="badge bg-{{ $s === 'APPROVED' ? 'success' : ($s === 'REJECTED' ? 'danger' : 'warning') }}-subtle
                                    text-{{ $s === 'APPROVED' ? 'success' : ($s === 'REJECTED' ? 'danger' : 'warning') }}
                                    border border-{{ $s === 'APPROVED' ? 'success' : ($s === 'REJECTED' ? 'danger' : 'warning') }}-subtle">
                                    {{ ucfirst(strtolower($s)) }}
                                </span>
                            </td>
                            <td style="font-size:12px;white-space:nowrap">
                                {{ \Carbon\Carbon::parse($v->created_at)->format('d M Y') }}
                            </td>
                            <td>
                                <a href="{{ route('manager.vehicle_pending_detail', $v->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="ti ti-eye me-1"></i>Review
                                </a>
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
$(document).ready(function () {
    $('#vehicleTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        language: { search: '', searchPlaceholder: 'Search driver, vehicle...' },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        columnDefs: [{ orderable: false, targets: [0, 1, 9] }],
        order: [[8, 'desc']]
    });
    setTimeout(function () { $('.toast-container-custom .alert').fadeOut('slow'); }, 4000);
});
</script>
@endpush