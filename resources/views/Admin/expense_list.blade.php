@extends('layouts.admin_master')

@section('title', 'Expense Categories')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 fw-bold mb-1">Expense Categories</h1>
            <p class="mb-0 text-muted" style="font-size:13px;">Manage expense types</p>
        </div>

        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            + Add Category
        </button>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0" style="border-radius:14px;">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="categoryTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Category Name</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $index => $cat)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $cat->name }}</td>
                            <td>
                                <span class="badge-pill {{ $cat->status == 'ACTIVE' ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $cat->status }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($cat->created_at)->format('d M Y') }}</td>
                            <td>
    <div class="d-flex gap-1">

        {{-- Edit --}}
        <button class="btn btn-sm btn-outline-primary"
                data-bs-toggle="modal"
                data-bs-target="#editModal{{ $cat->id }}"
                title="Edit">
            <i class="ti ti-edit"></i>
        </button>

        {{-- Delete --}}
        <form action="{{ route('expense-category.delete', $cat->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-outline-danger"
                    onclick="return confirm('Delete this category?')"
                    title="Delete">
                <i class="ti ti-trash"></i>
            </button>
        </form>

    </div>
</td>
                        </tr>

                        {{-- Edit Modal --}}
                        <div class="modal fade" id="editModal{{ $cat->id }}">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('expense-category.update', $cat->id) }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Edit Category</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <input type="text" name="name" class="form-control mb-2"
                                                   value="{{ $cat->name }}" required>

                                            <select name="status" class="form-control">
                                                <option value="ACTIVE" {{ $cat->status=='ACTIVE'?'selected':'' }}>ACTIVE</option>
                                                <option value="INACTIVE" {{ $cat->status=='INACTIVE'?'selected':'' }}>INACTIVE</option>
                                            </select>
                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-primary btn-sm">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- ADD MODAL --}}
<div class="modal fade" id="addCategoryModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('expense-category.store') }}">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5>Add Expense Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="text" name="name" class="form-control" placeholder="Category Name" required>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary btn-sm">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#categoryTable').DataTable({
        pageLength: 10
    });
});
</script>
@endpush