@extends('layouts.admin_master')
@section('title', 'Company Policies')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .dataTables_filter { display: none; }
    #editorPanel       { display: none; }

    .policy-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    /* Toast */
    .toast-container-custom {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
    }
    .toast-custom {
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,.12);
        font-size: 13px;
        animation: slideInRight .35s ease;
    }
    @keyframes slideInRight {
        from { transform: translateX(120%); opacity: 0; }
        to   { transform: translateX(0);   opacity: 1; }
    }

    /* Summernote fixes */
    .note-editor .dropdown-toggle::after       { all: unset; }
    .note-editor .note-dropdown-menu,
    .note-editor .note-modal-footer            { box-sizing: content-box; }
    .note-editor.note-frame                    { border: 1px solid #dee2e6; border-radius: 8px; }
    .note-editor.note-frame .note-editing-area .note-editable { background-color: #fff; }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- ── Session Toasts ── --}}
    <div class="toast-container-custom" id="toastContainer">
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

    {{-- ── Page Header ── --}}
    <div class="page-header mb-4 d-flex justify-content-between align-items-center">
        <div>
            <div class="page-header-title">Company Policies</div>
            <p class="page-header-sub">Manage company policies content</p>
        </div>
        <!-- <button type="button" class="btn btn-primary btn-sm" id="btnAdd">
            <i class="ti ti-plus me-1"></i> Add Policy
        </button> -->
    </div>

    {{-- ── Table Card ── --}}
    <div class="mgr-card mb-4">
        <div class="mgr-card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="ti ti-search"></i></span>
                        <input type="text" id="searchInput" class="form-control"
                               placeholder="Search by policy type...">
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table id="policyTable" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th style="width:60px;">#</th>
                            <th>Policy Type</th>
                            <th>Updated At</th>
                            <th style="width:120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ── Editor Panel (Add / Edit) ── --}}
    <div id="editorPanel">
        <div class="mgr-card">
            <div class="mgr-card-header d-flex align-items-center justify-content-between">
                <span>
                    <i class="ti ti-file-text me-2"></i>
                    <span id="editorTitle">Add Company Policy</span>
                </span>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnCloseEditor">
                    <i class="ti ti-x me-1"></i> Close
                </button>
            </div>
            <div class="mgr-card-body">
                <form id="policyForm">
                    @csrf
                    <input type="hidden" name="id" id="policyId" value="0">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Policy Type <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="type" id="policyType" class="form-control"
                               placeholder="e.g. COMPANY_TERMS">
                        <small class="text-muted">Use uppercase letters, numbers and underscores only.</small>
                        <div class="text-danger small mt-1 type_error"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Content <span class="text-danger">*</span>
                        </label>
                        <textarea name="message" id="policyMessage" class="form-control"></textarea>
                        <div class="text-danger small mt-1 message_error"></div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-2">
                        <button type="button" class="btn btn-secondary px-4" id="btnCancelEditor">Cancel</button>
                        <button type="submit" class="btn btn-primary px-5" id="btnSave">
                            <i class="ti ti-device-floppy me-1"></i> Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

{{-- ══════════════════════════════
     DELETE CONFIRM MODAL
     (same pattern as Revenue page — standard data-bs-dismiss on Cancel)
══════════════════════════════ --}}
<div class="modal fade" id="deletePolicyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold">Delete Policy</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3" style="font-size:3rem;">
                    <i class="ti ti-trash text-danger"></i>
                </div>
                <p class="mb-1 fs-6">Are you sure you want to delete</p>
                <p class="fw-bold mb-2" id="deletePolicyType" style="color:#dc2626;font-size:1rem;"></p>
                <small class="text-muted">This action cannot be undone.</small>
                <input type="hidden" id="deletePolicyId">
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2">
                <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger px-4" id="confirmDeleteBtn">
                    <i class="ti ti-trash me-1"></i> Yes, Delete
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
$(document).ready(function () {

    // ── CSRF ──────────────────────────────────────────────────────────
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

    // ── Toast helper (same style as Revenue page) ─────────────────────
    // Controller returns 'success' or 'FAILED' — we handle both cases
    function showToast(type, message) {
        // type: 'success' | 'danger' | 'warning'
        var iconMap = {
            success : 'ti ti-circle-check',
            danger  : 'ti ti-alert-circle',
            warning : 'ti ti-alert-triangle'
        };
        var html =
            '<div class="alert alert-' + type + ' alert-dismissible fade show toast-custom d-flex align-items-center mt-2">' +
                '<i class="' + (iconMap[type] || 'ti ti-info-circle') + ' fs-5 me-2"></i>' +
                '<div>' + message + '</div>' +
                '<button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>' +
            '</div>';

        $('#toastContainer').append(html);

        // Auto-dismiss after 4s
        var $last = $('#toastContainer .alert:last');
        setTimeout(function () { $last.fadeOut('slow', function () { $(this).remove(); }); }, 4000);
    }

    // Auto-dismiss session toasts
    setTimeout(function () {
        $('#toastContainer .alert').fadeOut('slow');
    }, 4000);

    // ── Summernote ────────────────────────────────────────────────────
    $('#policyMessage').summernote({
        height: 300,
        placeholder: 'Write policy content here...',
        tabsize: 2,
        toolbar: [
            ['style',    ['style']],
            ['font',     ['bold','italic','underline','strikethrough','clear']],
            ['fontsize', ['fontsize']],
            ['color',    ['color']],
            ['para',     ['ul','ol','paragraph']],
            ['table',    ['table']],
            ['insert',   ['link','hr']],
            ['view',     ['fullscreen','codeview','help']]
        ]
    });

    // ── DataTable ─────────────────────────────────────────────────────
    var dt = $('#policyTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("admin.company_policies.data") }}',
            type: 'GET',
            error: function () { showToast('danger', 'Failed to load data.'); }
        },
        columns: [
            {
                data: 'DT_RowIndex', name: 'DT_RowIndex',
                orderable: false, searchable: false, className: 'text-center'
            },
            {
                data: 'type', name: 'type',
                render: function (data) {
                    return '<span class="policy-badge">' + $('<div>').text(data).html() + '</span>';
                }
            },
            { data: 'updated_at', name: 'updated_at' },
            {
                data: 'id', name: 'id',
                orderable: false, searchable: false,
                render: function (data, type, row) {
                    return `
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-outline-primary btnEdit"
                                    data-id="${row.id}" title="Edit">
                                <i class="ti ti-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger btnDelete"
                                    data-id="${row.id}" data-type="${row.type}" title="Delete">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>`;
                }
            }
        ],
        order: [[1, 'asc']],
        language: {
            emptyTable  : 'No policies found',
            zeroRecords : 'No matching records found'
        }
    });

    // Custom search
    $('#searchInput').on('keyup', function () { dt.search(this.value).draw(); });

    // ── Editor helpers ────────────────────────────────────────────────
    function openEditor(mode, label) {
        $('.type_error, .message_error').text('');
        $('#editorTitle').text(mode === 'add' ? 'Add Company Policy' : 'Edit — ' + label);
        $('#editorPanel').slideDown(300, function () {
            $('html, body').animate({ scrollTop: $('#editorPanel').offset().top - 100 }, 300);
        });
    }

    function closeEditor() {
        $('#editorPanel').slideUp(200);
        $('#policyForm')[0].reset();
        $('#policyId').val(0);
        $('#policyType').prop('readonly', false).val('');
        $('#policyMessage').summernote('code', '');
        $('.type_error, .message_error').text('');
    }

    // ── Add ───────────────────────────────────────────────────────────
    $('#btnAdd').on('click', function () {
        closeEditor();
        setTimeout(function () { openEditor('add'); }, 250);
    });

    $('#btnCloseEditor, #btnCancelEditor').on('click', closeEditor);

    // ── Edit ──────────────────────────────────────────────────────────
    $('#policyTable').on('click', '.btnEdit', function () {
        var id = $(this).data('id');

        $.get('{{ route("admin.company_policies.fetch") }}', { id: id }, function (res) {
            // Controller returns 'SUCCESS' on fetch
            if (res.status === 'SUCCESS') {
                var d = res.data;
                closeEditor();
                setTimeout(function () {
                    openEditor('edit', d.type);
                    $('#policyId').val(d.id);
                    $('#policyType').val(d.type).prop('readonly', true);
                    $('#policyMessage').summernote('code', d.message || '');
                }, 250);
            } else {
                showToast('danger', res.message || 'Failed to load policy.');
            }
        }, 'json').fail(function () {
            showToast('danger', 'Failed to fetch policy.');
        });
    });

    // ── Save (Add / Update) ───────────────────────────────────────────
    $('#policyForm').on('submit', function (e) {
        e.preventDefault();
        $('.type_error, .message_error').text('');

        var formData = {
            _token  : '{{ csrf_token() }}',
            id      : $('#policyId').val(),
            type    : $('#policyType').val(),
            message : $('#policyMessage').summernote('code')
        };

        var $btn = $('#btnSave');
        $btn.prop('disabled', true).html('<i class="ti ti-loader me-1"></i>Saving...');

        $.post('{{ route("admin.company_policies.save") }}', formData, function (res) {
            $btn.prop('disabled', false).html('<i class="ti ti-device-floppy me-1"></i>Save');

            // Controller returns lowercase 'success' on success, 'FAILED' on failure
            var ok = (res.status === 'success' || res.status === 'SUCCESS');

            if (ok) {
                showToast('success', res.message || 'Policy saved successfully.');
                closeEditor();
                dt.ajax.reload(null, false);
            } else if (res.errors) {
                $.each(res.errors, function (field, msgs) {
                    $('.' + field + '_error').text(msgs[0]);
                });
                showToast('warning', 'Please fix the errors below.');
            } else {
                showToast('danger', res.message || 'Something went wrong.');
            }
        }, 'json').fail(function () {
            $btn.prop('disabled', false).html('<i class="ti ti-device-floppy me-1"></i>Save');
            showToast('danger', 'Failed to save policy.');
        });
    });

    // ── Delete Modal (same pattern as Revenue page) ───────────────────
    // Open: set id + label, show via jQuery .modal()
    $('#policyTable').on('click', '.btnDelete', function () {
        $('#deletePolicyId').val($(this).data('id'));
        $('#deletePolicyType').text('"' + $(this).data('type') + '"');
        $('#deletePolicyModal').modal('show');
    });

    // Confirm delete
    $('#confirmDeleteBtn').on('click', function () {
        var id  = $('#deletePolicyId').val();
        var $btn = $(this);
        $btn.prop('disabled', true).html('<i class="ti ti-loader me-1"></i>Deleting...');

        $.post('{{ route("admin.company_policies.delete") }}', { id: id }, function (res) {
            $btn.prop('disabled', false).html('<i class="ti ti-trash me-1"></i>Yes, Delete');
            $('#deletePolicyModal').modal('hide');

            // Controller returns lowercase 'success' on delete
            var ok = (res.status === 'success' || res.status === 'SUCCESS');

            if (ok) {
                showToast('success', res.message || 'Policy deleted successfully.');
                dt.ajax.reload(null, false);
            } else {
                showToast('danger', res.message || 'Failed to delete.');
            }
        }, 'json').fail(function () {
            $btn.prop('disabled', false).html('<i class="ti ti-trash me-1"></i>Yes, Delete');
            $('#deletePolicyModal').modal('hide');
            showToast('danger', 'Failed to delete policy.');
        });
    });

});
</script>
@endpush