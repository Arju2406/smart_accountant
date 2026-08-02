@extends('layouts.admin_master')

@section('title', 'Complaints Report')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.filter-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 20px;
    margin-bottom: 20px;
}
.stat-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 16px;
}
.stat-label {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: .4px;
    margin-bottom: 4px;
}
.stat-value {
    font-size: 22px;
    font-weight: 800;
}
</style>
@endpush

@section('content')

{{-- Toast Notifications --}}
<div class="toast-container-custom">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" style="position:fixed;top:20px;right:20px;z-index:9999;min-width:280px;border-radius:10px;">
        <i class="ti ti-circle-check fs-5 me-2"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" style="position:fixed;top:20px;right:20px;z-index:9999;min-width:280px;border-radius:10px;">
        <i class="ti ti-alert-circle fs-5 me-2"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
</div>

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 fw-bold mb-1">Complaints Report</h1>
            
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.complaints') }}" id="filterForm">
            <div class="row g-3 align-items-end">

                {{-- Complaint Type --}}
                <div class="col-md-3">
                    <label class="form-label fw-semibold" style="font-size:13px;">
                        <i class="ti ti-tag me-1 text-primary"></i>Complaint Type
                    </label>
                    <select name="complaint_type_id" id="complaintTypeSelect"
                        class="form-select form-select-sm">
                        <option value="">All Types</option>
                        @foreach($complaintTypes as $type)
                        <option value="{{ $type->id }}"
                            {{ $typeId == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- From Date --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">From Date</label>
                    <input type="date" name="from_date" id="fromDate"
                        class="form-control form-control-sm"
                        value="{{ $fromDate }}">
                </div>

                {{-- To Date --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:13px;">To Date</label>
                    <input type="date" name="to_date" id="toDate"
                        class="form-control form-control-sm"
                        value="{{ $toDate }}">
                </div>

                {{-- Buttons --}}
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="ti ti-search me-1"></i>Search
                    </button>
                    <a href="{{ route('admin.complaints') }}"
                       class="btn btn-outline-secondary btn-sm px-3">
                        <i class="ti ti-x"></i>
                    </a>
                </div>

            </div>

            {{-- Active Filter Badges --}}
            @if($typeId || $fromDate !== now()->toDateString() || $toDate !== now()->toDateString())
            <div class="mt-3 d-flex flex-wrap gap-2">
                @if($typeId)
                   @php $selectedType = $complaintTypes->where('id', $typeId)->first(); @endphp
                    @if($selectedType)
                    <span style="background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:600;padding:3px 10px;border-radius:10px;">
                        <i class="ti ti-tag me-1"></i>{{ $selectedType->name }}
                    </span>
                    @endif
                @endif
                @if($fromDate)
                <span style="background:#f0fdf4;color:#166534;font-size:11px;font-weight:600;padding:3px 10px;border-radius:10px;">
                    <i class="ti ti-calendar me-1"></i>
                    {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}
                    → {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}
                </span>
                @endif
            </div>
            @endif

        </form>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6">
            <div class="stat-card">
                <div class="stat-label">Total Complaints</div>
                <div class="stat-value text-primary">{{ $complaints->count() }}</div>
            </div>
        </div>
        <div class="col-6 ">
            <div class="stat-card">
                <div class="stat-label">Types Active</div>
                <div class="stat-value text-info">
                    {{ $complaintTypes->count() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0" style="border-radius:14px;overflow:hidden;">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="complaintsTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Complaint Type</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($complaints as $idx => $c)
                        <tr id="row-{{ $c->id }}">
                            <td style="font-size:13px;">{{ $idx + 1 }}</td>

                            {{-- User --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:32px;height:32px;border-radius:50%;
                                         background:{{ $c->user_id ? '#3b82f6' : '#94a3b8' }};
                                         color:#fff;font-size:12px;font-weight:700;
                                         display:flex;align-items:center;
                                         justify-content:center;flex-shrink:0;">
                                        {{ $c->user_name ? strtoupper(substr($c->user_name, 0, 1)) : '?' }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px;">
                                            {{ $c->user_name ?? 'Anonymous' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Complaint Type --}}
                            <td>
                                @if($c->complaint_type_name)
                                    <span style="background:#eff6ff;color:#1d4ed8;font-size:11px;
                                                 font-weight:600;padding:2px 10px;border-radius:8px;">
                                        {{ $c->complaint_type_name }}
                                    </span>
                                @else
                                    <span class="text-muted" style="font-size:12px;">—</span>
                                @endif
                            </td>

                            {{-- Description --}}
                            <td style="font-size:13px;max-width:260px;">
                                <span title="{{ $c->description }}">
                                    {{ \Str::limit($c->description, 60) }}
                                </span>
                            </td>

                            {{-- Date --}}
                            <td style="font-size:13px;white-space:nowrap;">
                                {{ \Carbon\Carbon::parse($c->created_at)->format('d M Y') }}
                                <div class="text-muted" style="font-size:11px;">
                                    {{ \Carbon\Carbon::parse($c->created_at)->format('h:i A') }}
                                </div>
                            </td>

                            {{-- Delete --}}
                            <td>
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger delete-btn"
                                    data-id="{{ $c->id }}"
                                    data-url="{{ route('admin.complaints.delete', $c->id) }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal">
                                    <i class="ti ti-trash me-1"></i>Delete
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- Delete Confirm Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:380px;">
        <div class="modal-content" style="border-radius:14px;border:none;">
            <div class="modal-body text-center p-4">
                <div style="width:56px;height:56px;border-radius:50%;background:#fee2e2;
                            display:flex;align-items:center;justify-content:center;
                            margin:0 auto 16px;">
                    <i class="ti ti-trash text-danger fs-3"></i>
                </div>
                <h5 class="fw-bold mb-1">Delete Complaint?</h5>
                <p class="text-muted mb-4" style="font-size:13px;">
                    This action cannot be undone.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button class="btn btn-outline-secondary btn-sm px-4"
                            data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm px-4">
                            Yes, Delete
                        </button>
                    </form>
                </div>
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

    // ── DataTable ──────────────────────────────────────
    var table = $('#complaintsTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            search: '',
            searchPlaceholder: 'Search...',
            paginate: {
                previous: '<i class="ti ti-chevron-left"></i>',
                next:     '<i class="ti ti-chevron-right"></i>'
            }
        },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        columnDefs: [
            { orderable: false, targets: [0, 5] }
        ],
        order: [[4, 'desc']],
        drawCallback: function () {
            var info  = this.api().page.info();
            var start = info.start;
            this.api().column(0, { page: 'current' }).nodes().each(function (cell, i) {
                cell.innerHTML = start + i + 1;
            });
        }
    });

    // ── Date validation ────────────────────────────────
    $('#fromDate').on('change', function () {
        var from = $(this).val(), to = $('#toDate').val();
        if (to && from && from > to) {
            alert('From date cannot be later than To date.');
            $(this).val('');
        }
    });

    $('#toDate').on('change', function () {
        var from = $('#fromDate').val(), to = $(this).val();
        if (from && to && to < from) {
            alert('To date cannot be earlier than From date.');
            $(this).val('');
        }
    });

    // ── Delete confirm modal ───────────────────────────
     $(document).on('click', '.delete-btn', function () {
    var url = $(this).data('url');
    $('#deleteForm').attr('action', url);
});

    // ── Auto dismiss toasts ────────────────────────────
    setTimeout(function () {
        document.querySelectorAll('.toast-container-custom .alert').forEach(function (el) {
            el.style.transition = 'opacity .5s';
            el.style.opacity    = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);

});
</script>
@endpush