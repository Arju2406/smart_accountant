@extends('layouts.admin_master')

@section('title', 'Countries')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
    .flag-thumb {
        width: 36px;
        height: 24px;
        object-fit: cover;
        border-radius: 3px;
        border: 1px solid #dee2e6;
    }

    .flag-placeholder {
        width: 36px;
        height: 24px;
        background: #f0f0f0;
        border-radius: 3px;
        border: 1px dashed #ccc;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: #aaa;
    }

    .flag-preview-img {
        width: 90px;
        height: 58px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #dee2e6;
        display: block;
        margin: 0 auto 8px;
    }

    .upload-zone {
        cursor: pointer;
        background: #f8f9fa;
        transition: all 0.2s ease;
        min-height: 130px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        user-select: none;
    }

    .upload-zone:hover {
        background: #eef4ff;
        border-color: #86b7fe !important;
    }

    .field-error {
        font-size: 12px;
        color: #dc3545;
        margin-top: 4px;
        display: none;
    }

    .table td, .table th {
        vertical-align: middle;
    }
</style>
@endpush

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 fw-bold mb-1">Countries</h1>
            <p class="mb-0 text-muted">Manage countries and their flags</p>
        </div>

        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            + Add Country
        </button>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table id="countriesTable" class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Flag</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Phone Code</th>
                            <th>Digits (Min–Max)</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($countries as $i => $c)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                @if($c->country_flag && file_exists(public_path('storage/flags/' . $c->country_flag)))
                                    <img src="{{ asset('storage/flags/' . $c->country_flag) }}"
                                         alt="{{ $c->name }}" class="flag-thumb">
                                @else
                                    <span class="flag-placeholder">N/A</span>
                                @endif
                            </td>
                            <td><span class="badge bg-light text-dark border fw-bold">{{ $c->code }}</span></td>
                            <td class="fw-semibold">{{ $c->name }}</td>
                            <td>{{ $c->phonecode }}</td>
                            <td>{{ $c->min_digit }} – {{ $c->max_digit }}</td>
                            <td>{{ $c->position }}</td>
                            <td>
                                <span class="badge {{ $c->status == 'ACTIVE' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $c->status }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">

                                    {{-- Edit --}}
                                    <button class="btn btn-sm btn-outline-primary edit-btn"
                                            data-url="{{ route('admin.countries.update', $c->id) }}"
                                            data-code="{{ $c->code }}"
                                            data-name="{{ $c->name }}"
                                            data-phonecode="{{ $c->phonecode }}"
                                            data-min="{{ $c->min_digit }}"
                                            data-max="{{ $c->max_digit }}"
                                            data-position="{{ $c->position }}"
                                            data-status="{{ $c->status }}"
                                            data-flag="{{ $c->country_flag ? asset('storage/flags/' . $c->country_flag) : '' }}">
                                        <i class="ti ti-edit"></i>
                                    </button>

                                    {{-- Delete --}}
                                    <button class="btn btn-sm btn-outline-danger delete-btn"
                                            data-url="{{ route('admin.countries.delete', $c->id) }}"
                                            data-name="{{ $c->name }}">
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
        <form method="POST" action="{{ route('admin.countries.store') }}" enctype="multipart/form-data" id="addForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Add Country</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-2">

                        <div class="col-4">
                            <label class="form-label small fw-semibold">Code <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control form-control-sm upper-text" placeholder="IN" required maxlength="5">
                        </div>

                        <div class="col-8">
                            <label class="form-label small fw-semibold">Country Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-sm" placeholder="India" required>
                        </div>

                        <div class="col-4">
                            <label class="form-label small fw-semibold">Phone Code <span class="text-danger">*</span></label>
                            <input type="text" name="phonecode" class="form-control form-control-sm" placeholder="+91" required>
                        </div>

                        <div class="col-4">
                            <label class="form-label small fw-semibold">Min Digit <span class="text-danger">*</span></label>
                            <input type="number" name="min_digit" class="form-control form-control-sm" min="1" required>
                        </div>

                        <div class="col-4">
                            <label class="form-label small fw-semibold">Max Digit <span class="text-danger">*</span></label>
                            <input type="number" name="max_digit" class="form-control form-control-sm" min="1" required>
                        </div>

                        <div class="col-6">
                            <label class="form-label small fw-semibold">Position <span class="text-danger">*</span></label>
                            <input type="number" name="position" class="form-control form-control-sm" min="1" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Country Flag</label>

                            <div class="border rounded p-3 text-center upload-zone" id="addFlagZone">
                                <img id="addFlagPreview" src="" alt="Preview" class="flag-preview-img d-none">
                                <div id="addFlagPlaceholder">
                                    <i class="ti ti-photo-up fs-3 text-muted"></i>
                                    <p class="mb-0 small text-muted mt-1">Click to upload flag image</p>
                                    <p class="mb-0 text-muted" style="font-size:11px;">JPG, JPEG, PNG, WEBP, SVG · Max 2MB</p>
                                </div>
                            </div>

                            <input type="file" name="flag" id="addFlagInput" class="d-none" accept=".jpg,.jpeg,.png,.webp,.svg,image/*">
                            <div class="field-error" id="addFlagError"></div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm">Save Country</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <form method="POST" id="editForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="modal-content">

                <div class="modal-header">
                    <h5>Edit Country</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-2">

                        <div class="col-4">
                            <label class="form-label small fw-semibold">Code <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="editCode" class="form-control form-control-sm upper-text" required maxlength="5">
                        </div>

                        <div class="col-8">
                            <label class="form-label small fw-semibold">Country Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="editName" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-4">
                            <label class="form-label small fw-semibold">Phone Code <span class="text-danger">*</span></label>
                            <input type="text" name="phonecode" id="editPhonecode" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-4">
                            <label class="form-label small fw-semibold">Min Digit <span class="text-danger">*</span></label>
                            <input type="number" name="min_digit" id="editMin" class="form-control form-control-sm" min="1" required>
                        </div>

                        <div class="col-4">
                            <label class="form-label small fw-semibold">Max Digit <span class="text-danger">*</span></label>
                            <input type="number" name="max_digit" id="editMax" class="form-control form-control-sm" min="1" required>
                        </div>

                        <div class="col-6">
                            <label class="form-label small fw-semibold">Position <span class="text-danger">*</span></label>
                            <input type="number" name="position" id="editPosition" class="form-control form-control-sm" min="1" required>
                        </div>

                        <div class="col-6">
                            <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" id="editStatus" class="form-control form-control-sm">
                                <option value="ACTIVE">ACTIVE</option>
                                <option value="INACTIVE">INACTIVE</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Country Flag</label>

                            <div class="border rounded p-3 text-center upload-zone" id="editFlagZone">
                                <img id="editFlagPreview" src="" alt="Preview" class="flag-preview-img d-none">
                                <div id="editFlagPlaceholder">
                                    <i class="ti ti-photo-up fs-3 text-muted"></i>
                                    <p class="mb-0 small text-muted mt-1">Click to change flag image</p>
                                    <p class="mb-0 text-muted" style="font-size:11px;">Leave blank to keep existing</p>
                                </div>
                            </div>

                            <input type="file" name="flag" id="editFlagInput" class="d-none" accept=".jpg,.jpeg,.png,.webp,.svg,image/*">
                            <div class="field-error" id="editFlagError"></div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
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

                    <button type="submit" class="btn btn-danger btn-sm">Yes Delete</button>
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
$(function () {

    $('#countriesTable').DataTable();

    $('.upper-text').on('input', function () {
        this.value = this.value.toUpperCase();
    });

    function validateImage(file, errorBoxId, inputId) {
        $('#' + errorBoxId).hide().text('');

        if (!file) return true;

        let ext = file.name.split('.').pop().toLowerCase();
        let allowed = ['jpg', 'jpeg', 'png', 'webp', 'svg'];

        if ($.inArray(ext, allowed) === -1) {
            $('#' + errorBoxId).text('Only JPG, JPEG, PNG, WEBP, SVG files are allowed.').show();
            $('#' + inputId).val('');
            return false;
        }

        if (file.size > 2 * 1024 * 1024) {
            $('#' + errorBoxId).text('Image must be less than or equal to 2MB.').show();
            $('#' + inputId).val('');
            return false;
        }

        return true;
    }

    function previewImage(input, previewId, placeholderId, errorBoxId, inputId) {
        let file = input.files[0];
        if (!file) return;

        if (!validateImage(file, errorBoxId, inputId)) {
            $('#' + previewId).attr('src', '').addClass('d-none');
            $('#' + placeholderId).removeClass('d-none');
            return;
        }

        let reader = new FileReader();
        reader.onload = function (e) {
            $('#' + previewId).attr('src', e.target.result).removeClass('d-none');
            $('#' + placeholderId).addClass('d-none');
        };
        reader.readAsDataURL(file);
    }

    $('#addFlagZone').click(function () {
        $('#addFlagInput').trigger('click');
    });

    $('#editFlagZone').click(function () {
        $('#editFlagInput').trigger('click');
    });

    $('#addFlagInput').change(function () {
        previewImage(this, 'addFlagPreview', 'addFlagPlaceholder', 'addFlagError', 'addFlagInput');
    });

    $('#editFlagInput').change(function () {
        previewImage(this, 'editFlagPreview', 'editFlagPlaceholder', 'editFlagError', 'editFlagInput');
    });

    // EDIT
    $('.edit-btn').click(function () {
        let url = $(this).data('url');

        $('#editCode').val($(this).data('code'));
        $('#editName').val($(this).data('name'));
        $('#editPhonecode').val($(this).data('phonecode'));
        $('#editMin').val($(this).data('min'));
        $('#editMax').val($(this).data('max'));
        $('#editPosition').val($(this).data('position'));
        $('#editStatus').val($(this).data('status'));

        $('#editForm').attr('action', url);

        let flag = $(this).data('flag');
        if (flag) {
            $('#editFlagPreview').attr('src', flag).removeClass('d-none');
            $('#editFlagPlaceholder').addClass('d-none');
        } else {
            $('#editFlagPreview').attr('src', '').addClass('d-none');
            $('#editFlagPlaceholder').removeClass('d-none');
        }

        $('#editFlagInput').val('');
        $('#editFlagError').hide().text('');

        $('#editModal').modal('show');
    });

    // DELETE
    $('.delete-btn').click(function () {
        $('#deleteName').text($(this).data('name'));
        $('#deleteForm').attr('action', $(this).data('url'));
        $('#deleteModal').modal('show');
    });

    $('#addModal').on('hidden.bs.modal', function () {
        $('#addForm')[0].reset();
        $('#addFlagPreview').attr('src', '').addClass('d-none');
        $('#addFlagPlaceholder').removeClass('d-none');
        $('#addFlagInput').val('');
        $('#addFlagError').hide().text('');
    });

    $('#editModal').on('hidden.bs.modal', function () {
        $('#editFlagInput').val('');
        $('#editFlagError').hide().text('');
    });

});
</script>
@endpush