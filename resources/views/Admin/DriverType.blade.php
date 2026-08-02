@extends('layouts.admin_master')

@section('title', 'Driver Types')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
@endpush

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 fw-bold mb-1">Driver Types</h1>
            <p class="text-muted mb-0" style="font-size:13px;">Manage driver types</p>
        </div>

        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            + Add Driver Type
        </button>
    </div>

    {{-- Success / Error Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover align-middle" id="driverTypeTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($driverTypes as $index => $type)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td class="fw-semibold">{{ $type->name }}</td>

                        <td>
                            <span class="badge {{ $type->status == 'ACTIVE' ? 'bg-success' : 'bg-danger' }}">
                                {{ $type->status }}
                            </span>
                        </td>

                        <td>{{ \Carbon\Carbon::parse($type->created_at)->format('d M Y') }}</td>

                        <td>
                            <div class="d-flex gap-1">

                                {{-- Edit --}}
                                <button class="btn btn-sm btn-outline-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $type->id }}">
                                    <i class="ti ti-edit"></i>
                                </button>

                                {{-- Delete --}}
                                <button type="button"
                                    class="btn btn-sm btn-danger open-delete-modal"
                                    data-name="{{ $type->name }}"
                                    data-url="{{ route('admin.driver_types.delete', $type->id) }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal">
                                    <i class="ti ti-trash"></i>
                                </button>

                            </div>
                        </td>
                    </tr>

                    {{-- EDIT MODAL --}}
                    <div class="modal fade" id="editModal{{ $type->id }}">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('driver-type.update', $type->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Driver Type</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Name</label>
                                            <input type="text" name="name" class="form-control"
                                                   value="{{ $type->name }}" required>
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label fw-semibold">Status</label>
                                            <select name="status" class="form-select">
                                                <option value="ACTIVE"   {{ $type->status == 'ACTIVE'   ? 'selected' : '' }}>ACTIVE</option>
                                                <option value="INACTIVE" {{ $type->status == 'INACTIVE' ? 'selected' : '' }}>INACTIVE</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    {{-- END EDIT MODAL --}}

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- DELETE MODAL (single, outside loop) --}}
<div class="modal fade" id="deleteModal">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">

            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <div style="width:56px;height:56px;border-radius:50%;background:#fee2e2;
                     display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                    <i class="ti ti-trash" style="font-size:26px;color:#dc2626;"></i>
                </div>

                <h5 class="fw-bold">Delete Item?</h5>
                <p class="text-muted mb-1">You are about to delete</p>
                <p class="fw-bold" id="delete-item-name"></p>
                <p class="text-danger small">This action cannot be undone.</p>
            </div>

            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    Cancel
                </button>

                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>

        </div>
    </div>
</div>

{{-- ADD MODAL --}}
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('driver-type.store') }}">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Driver Type</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" class="form-control"
                               placeholder="e.g. Motorcycle Delivery Man" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
$(document).ready(function () {

    $('#driverTypeTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
    });

    // Open Add modal again if validation failed (errors present)
    @if($errors->any() && old('_from') === 'add')
        $('#addModal').modal('show');
    @endif

});

// Delete modal — populate name and action URL dynamically
$(document).on('click', '.open-delete-modal', function () {
    $('#delete-item-name').text($(this).data('name'));
    $('#deleteForm').attr('action', $(this).data('url'));
});
</script>

@endpush