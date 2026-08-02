@extends('layouts.admin_master')

@section('title', 'Complaint Types')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 fw-bold mb-1">Complaint Types</h1>
            <p class="text-muted mb-0">Manage complaint types</p>
        </div>

        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            + Add Complaint Type
        </button>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">

                <table id="complaintTable" class="table table-hover align-middle">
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
                        @foreach($complaintTypes as $i => $type)
                        <tr>
                            <td>{{ $i + 1 }}</td>

                            <td class="fw-semibold">{{ $type->name }}</td>

                            <td>
                                <span class="badge {{ $type->status == 'ACTIVE' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $type->status }}
                                </span>
                            </td>

                            <td>{{ \Carbon\Carbon::parse($type->created_at)->format('d M Y') }}</td>

                            <td>
                                <div class="d-flex gap-1">

                                    {{-- EDIT --}}
                                    <button class="btn btn-sm btn-outline-primary edit-btn"
                                        data-id="{{ $type->id }}"
                                        data-name="{{ $type->name }}"
                                        data-status="{{ $type->status }}">
                                        <i class="ti ti-edit"></i>
                                    </button>

                                    {{-- DELETE --}}
                                    <button class="btn btn-sm btn-outline-danger delete-btn"
                                        data-id="{{ $type->id }}"
                                        data-name="{{ $type->name }}">
                                        <i class="ti ti-trash"></i>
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

{{-- ================= ADD MODAL ================= --}}
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.complaint_types.store') }}">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5>Add Complaint Type</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="text" name="name" class="form-control" placeholder="Complaint Type Name" required>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                </div>
            </div>

        </form>
    </div>
</div>

{{-- ================= EDIT MODAL ================= --}}
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <form method="POST" id="editForm">
            @csrf
            @method('PUT')

            <div class="modal-content">

                <div class="modal-header">
                    <h5>Edit Complaint Type</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="text" name="name" id="editName" class="form-control mb-2" required>

                    <select name="status" id="editStatus" class="form-control">
                        <option value="ACTIVE">ACTIVE</option>
                        <option value="INACTIVE">INACTIVE</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary btn-sm">
                        Update
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- ================= DELETE MODAL ================= --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content"
             style="border-radius:12px;border:none;
                    box-shadow:0 8px 32px rgba(0,0,0,.15);overflow:hidden;">

            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center px-4 pt-2 pb-3">

                <div style="width:56px;height:56px;border-radius:50%;background:#fee2e2;
                     display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                    <i class="ti ti-trash" style="font-size:26px;color:#dc2626;"></i>
                </div>

                <h5 class="fw-bold mb-1">Delete Item?</h5>
                <p class="text-muted mb-1">You are about to delete</p>

                <p class="fw-bold mb-0" id="deleteName"></p>

                <p class="text-danger small mt-2">This action cannot be undone.</p>
            </div>

            <div class="modal-footer border-0 justify-content-center gap-2 pt-0 pb-4">

                <button type="button"
                        class="btn btn-outline-secondary btn-sm px-4"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm px-4">
                        <i class="ti ti-trash me-1"></i>Delete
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
$(function(){

    // DataTable
    $('#complaintTable').DataTable({
        pageLength: 10
    });

    // EDIT
    $('.edit-btn').click(function(){

        let id = $(this).data('id');

        let url = "{{ route('admin.complaint_types.update', ':id') }}";
        url = url.replace(':id', id);

        $('#editForm').attr('action', url);

        $('#editName').val($(this).data('name'));
        $('#editStatus').val($(this).data('status'));

        $('#editModal').modal('show');
    });

    // DELETE
    $('.delete-btn').click(function(){

        let id = $(this).data('id');

        let url = "{{ route('admin.complaint_types.delete', ':id') }}";
        url = url.replace(':id', id);

        $('#deleteForm').attr('action', url);
        $('#deleteName').text($(this).data('name'));

        $('#deleteModal').modal('show');
    });

});
</script>
@endpush