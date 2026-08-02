@extends('layouts.admin_master')

@section('title', 'Revenues')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')

{{-- ── Toast ── --}}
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
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show toast-custom d-flex align-items-center">
        <i class="ti ti-alert-circle fs-5 me-2"></i>
        <div>{{ $errors->first() }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
</div>

<div class="container-fluid">

    {{-- ── Header ── --}}
    <div class="page-header">
        <div>
            <div class="page-header-title">Revenues</div>
            <p class="page-header-sub">Manage company revenues</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.profit.loss') }}" class="btn btn-outline-success btn-sm">
                <i class="ti ti-chart-bar me-1"></i> Profit &amp; Loss
            </a>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addRevenueModal">
                <i class="ti ti-plus me-1"></i> Add Revenue
            </button>
        </div>
    </div>

    {{-- ── Filter ── --}}
    <div class="mgr-card mb-3">
        <div class="mgr-card-body py-3">
            <form method="GET">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="font-size:12px;">Company</label>
                        <select name="company_id" class="form-select form-select-sm">
                            <option value="">All Companies</option>
                            @foreach($companies as $c)
                                <option value="{{ $c->id }}" {{ request('company_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="font-size:12px;">From Date</label>
                        <input type="date" name="from_date" class="form-control form-control-sm"
                               value="{{ request('from_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="font-size:12px;">To Date</label>
                        <input type="date" name="to_date" class="form-control form-control-sm"
                               value="{{ request('to_date') }}">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="ti ti-filter me-1"></i> Filter
                        </button>
                        <a href="{{ route('admin.revenue.list') }}" class="btn btn-secondary btn-sm w-100">
                            <i class="ti ti-refresh me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Table ── --}}
    <div class="mgr-card">
        <div class="mgr-card-body">
            <div class="table-responsive">
                <table id="revenueTable" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                           <th>S.No</th>
                            <th>Company</th>
                            <th>Source</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Notes</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($revenues as $i => $r)
                        <tr>
                            <td></td>
                            <td class="fw-semibold">{{ $r->company_name }}</td>
                            <td>
                                <span class="badge rounded-pill bg-info bg-opacity-10 text-info fw-semibold"
                                      style="font-size:.78rem;">
                                    {{ $r->source ?? 'General' }}
                                </span>
                            </td>
                            <td class="fw-bold" style="color:#10b981;">
                             {{ number_format($r->amount, 2) }}
                            </td>
                            <td>{{ \Carbon\Carbon::parse($r->revenue_date)->format('d M Y') }}</td>
                            <td class="text-muted" style="font-size:.87rem;max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $r->notes ?? '—' }}
                            </td>
                            <td>
                                <div class="d-flex gap-1">

                                    {{-- Edit: all values passed via data-* using Blade route helper --}}
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary edit-btn"
                                            title="Edit"
                                            data-update-url="{{ route('admin.revenue.update', $r->id) }}"
                                            data-company="{{ $r->company_id }}"
                                            data-source="{{ $r->source ?? '' }}"
                                            data-amount="{{ $r->amount }}"
                                            data-date="{{ $r->revenue_date }}"
                                            data-notes="{{ $r->notes ?? '' }}">
                                        <i class="ti ti-edit"></i>
                                    </button>

                                    {{-- Delete: URL from Blade route helper --}}
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger delete-btn"
                                            title="Delete"
                                            data-delete-url="{{ route('admin.revenue.delete', $r->id) }}"
                                            data-source="{{ $r->source ?? 'this entry' }}">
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

{{-- ══════════════════════════════
     ADD REVENUE MODAL
══════════════════════════════ --}}
<div class="modal fade" id="addRevenueModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.revenue.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Revenue</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <label class="form-label">Company <span class="text-danger">*</span></label>
                    <select name="company_id" class="form-control mb-3" required>
                        <option value="">Select Company</option>
                        @foreach($companies as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>

                    <label class="form-label">Source</label>
                    <input type="text" name="source" class="form-control mb-3"
                           placeholder="e.g. Product Sales, Service Fee, Consulting">

                    <label class="form-label">Amount <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="amount"
                           class="form-control mb-3" placeholder="0.00" required>

                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="revenue_date"
                           class="form-control mb-3" value="{{ date('Y-m-d') }}" required>

                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"
                              placeholder="Optional notes..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary btn-sm">Save Revenue</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════════════
     EDIT REVENUE MODAL (single shared modal)
══════════════════════════════ --}}
<div class="modal fade" id="editRevenueModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="editRevenueForm" action="">
            @csrf
            @method('PUT')

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Revenue</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <label class="form-label">Company <span class="text-danger">*</span></label>
                    <select name="company_id" id="editCompanyId" class="form-control mb-3" required>
                        <option value="">Select Company</option>
                        @foreach($companies as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>

                    <label class="form-label">Source</label>
                    <input type="text" name="source" id="editSource"
                           class="form-control mb-3"
                           placeholder="e.g. Product Sales, Service Fee, Consulting">

                    <label class="form-label">Amount <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="amount" id="editAmount"
                           class="form-control mb-3"
                           placeholder="0.00" required>

                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="revenue_date" id="editDate"
                           class="form-control mb-3" required>

                    <label class="form-label">Notes</label>
                    <textarea name="notes" id="editNotes"
                              class="form-control"
                              rows="2"
                              placeholder="Optional notes..."></textarea>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary btn-sm">
                        Update Revenue
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

{{-- ══════════════════════════════
     DELETE CONFIRM MODAL
══════════════════════════════ --}}
<div class="modal fade" id="deleteRevenueModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold">Delete Revenue</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3" style="font-size:3rem;">
                    <i class="ti ti-trash text-danger"></i>
                </div>
                <p class="mb-1 fs-6">Are you sure you want to delete</p>
                <p class="fw-bold mb-2" id="deleteSourceLabel" style="color:#dc2626;font-size:1rem;"></p>
                <small class="text-muted">This action cannot be undone.</small>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteRevenueForm" method="POST" action="" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="ti ti-trash me-1"></i> Yes, Delete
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
$(document).ready(function () {

    // ── DataTable ──────────────────────────────────────────
   $('#revenueTable').DataTable({
    pageLength: 10,
    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
    ordering: true,
    searching: true,
    paging: true,
    info: true,
    order: [[4, 'desc']],
    language: {
        search: '',
        searchPlaceholder: 'Search revenues...',
        lengthMenu: 'Show _MENU_ entries',
        info: 'Showing _START_ to _END_ of _TOTAL_ entries',
        infoEmpty: 'No entries to show',
        infoFiltered: '(filtered from _MAX_ total)',
        paginate: { previous: 'Previous', next: 'Next' },
        emptyTable: 'No revenue records found'
    },

    columnDefs: [
        {
            targets: 0,
            searchable: false,
            orderable: false
        },
        { orderable: false, targets: [2, 5, 6] }
    ],

    drawCallback: function(settings) {
        var api = this.api();

        api.column(0, {page:'current'}).nodes().each(function(cell, i) {
            cell.innerHTML = api.page.info().start + i + 1;
        });
    }
});

    // ── Auto-dismiss toasts ────────────────────────────────
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

    // ── Edit Modal ─────────────────────────────────────────
    // Reads all values from data-* on the button → no hardcoded URLs
    $(document).on('click', '.edit-btn', function () {
        const url     = $(this).data('update-url');
        const company = $(this).data('company');
        const source  = $(this).data('source');
        const amount  = $(this).data('amount');
        const date    = $(this).data('date');
        const notes   = $(this).data('notes');

        $('#editRevenueForm').attr('action', url);
        $('#editCompanyId').val(company);
        $('#editSource').val(source);
        $('#editAmount').val(amount);
        $('#editDate').val(date);
        $('#editNotes').val(notes);

        $('#editRevenueModal').modal('show');
    });

    // ── Delete Modal ───────────────────────────────────────
    $(document).on('click', '.delete-btn', function () {
        const url    = $(this).data('delete-url');
        const source = $(this).data('source');

        $('#deleteSourceLabel').text('"' + source + '"');
        $('#deleteRevenueForm').attr('action', url);

        $('#deleteRevenueModal').modal('show');
    });

});
</script>
@endpush