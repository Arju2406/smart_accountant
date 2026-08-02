@extends('layouts.admin_master')

@section('title', 'Leave Types')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 fw-bold mb-1">Leave Types</h1>
            <p class="mb-0 text-muted">Manage leave types</p>
        </div>

        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            + Add Leave Type
        </button>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table id="leaveTable" class="table table-hover align-middle">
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
                        @foreach($leaveTypes as $i => $l)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td class="fw-semibold">{{ $l->name }}</td>

                            <td>
                                <span class="badge {{ $l->status=='ACTIVE' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $l->status }}
                                </span>
                            </td>

                            <td>{{ \Carbon\Carbon::parse($l->created_at)->format('d M Y') }}</td>

                            <td>
                                <div class="d-flex gap-1">

                                    {{-- Edit --}}
                                    <button class="btn btn-sm btn-outline-primary edit-btn"
                                            data-url="{{ route('admin.leave_type.update', $l->id) }}"
                                            data-name="{{ $l->name }}"
                                            data-status="{{ $l->status }}">
                                        <i class="ti ti-edit"></i>
                                    </button>

                                    {{-- Delete --}}
                                    <button class="btn btn-sm btn-outline-danger delete-btn"
                                            data-url="{{ route('admin.leave_type.delete', $l->id) }}"
                                            data-name="{{ $l->name }}">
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

{{-- ADD MODAL --}}
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.leave_type.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Add Leave Type</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="text" name="name" class="form-control" placeholder="Leave Type Name" required>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary btn-sm">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <form method="POST" id="editForm">
            @csrf
            @method('PUT')

            <div class="modal-content">

                <div class="modal-header">
                    <h5>Edit Leave Type</h5>

                    {{-- FIX 1 --}}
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

                    {{-- FIX 2 --}}
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    {{-- ONLY THIS SHOULD SUBMIT --}}
                    <button type="submit" class="btn btn-primary btn-sm">
                        Update
                    </button>

                </div>

            </div>
        </form>
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center">

            <div class="modal-body">
                <h5>Delete</h5>
                <p>Delete <b id="deleteName"></b> ?</p>

                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">Yes Delete</button>
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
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

    $('#leaveTable').DataTable();

    // EDIT
    $('.edit-btn').click(function(){
    let url = $(this).data('url');

    $('#editName').val($(this).data('name'));
    $('#editStatus').val($(this).data('status'));

    $('#editForm').attr('action', url);

    $('#editModal').modal('show');
});

    // DELETE
    $('.delete-btn').click(function(){
        $('#deleteName').text($(this).data('name'));
        $('#deleteForm').attr('action', $(this).data('url'));
        $('#deleteModal').modal('show');
    });

});
</script>
@endpush