@extends('layouts.admin_master')

@section('title','Driver Jobs')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>
@keyframes slideInLeft {
    from { transform: translateX(-120%); opacity: 0; }
    to   { transform: translateX(0); opacity: 1; }
}

.toast-container-custom {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    min-width: 300px;
}

.toast-custom {
    animation: slideInLeft .4s ease;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,.12);
}

.summary-pill {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    border-radius: 10px;
    padding: 14px 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,.07);
    border: 1px solid #e9ecef;
    min-width: 160px;
}

.summary-pill .pill-icon {
    width: 40px;
    height: 40px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.summary-pill .pill-label {
    font-size: 11px;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: .5px;
}

.summary-pill .pill-value {
    font-size: 19px;
    font-weight: 700;
    color: #111827;
    line-height: 1;
}

.filter-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,.07);
    border: 1px solid #e9ecef;
}

.badge-assign {
    background: #eff6ff;
    color: #1d4ed8;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 13px;
    border: 1px solid #bfdbfe;
    display: inline-block;
}

.badge-completed {
    background: #f0fdf4;
    color: #15803d;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 13px;
    border: 1px solid #86efac;
    display: inline-block;
}

.badge-pending {
    background: #fef9c3;
    color: #854d0e;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 13px;
    border: 1px solid #fde68a;
    display: inline-block;
}

.dt-buttons {
    display: inline-flex;
    gap: 6px;
    flex-wrap: wrap;
}

.dt-button {
    font-size: 12px !important;
    padding: 5px 14px !important;
    border-radius: 7px !important;
    font-weight: 500 !important;
    border: 1px solid #dee2e6 !important;
    background: #fff !important;
    color: #374151 !important;
    cursor: pointer;
    display: inline-flex !important;
    align-items: center;
    gap: 5px;
    box-shadow: none !important;
}

.dt-button:hover {
    background: #f3f4f6 !important;
    border-color: #adb5bd !important;
}
</style>
@endpush

@section('content')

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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">Driver Jobs</h1>
        </div>
        <button type="button" class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#addJobModal">
            <i class="ti ti-plus me-1"></i>Assign Job
        </button>
    </div>

    {{-- Summary Pills --}}
    <div class="d-flex flex-wrap gap-3 mb-4">

        <div class="summary-pill">
            <div class="pill-icon" style="background:#fef9c3;">
                <i class="ti ti-list-numbers" style="color:#854d0e;"></i>
            </div>
            <div>
                <div class="pill-label">Total Records</div>
                <div class="pill-value">{{ $totalJobs }}</div>
            </div>
        </div>

        <div class="summary-pill">
            <div class="pill-icon" style="background:#eff6ff;">
                <i class="ti ti-briefcase" style="color:#1d4ed8;"></i>
            </div>
            <div>
                <div class="pill-label">Jobs Assigned</div>
                <div class="pill-value">{{ number_format($totalAssigned) }}</div>
            </div>
        </div>

        <div class="summary-pill">
            <div class="pill-icon" style="background:#f0fdf4;">
                <i class="ti ti-circle-check" style="color:#15803d;"></i>
            </div>
            <div>
                <div class="pill-label">Jobs Completed</div>
                <div class="pill-value">{{ number_format($totalCompleted) }}</div>
            </div>
        </div>

        <div class="summary-pill">
            <div class="pill-icon" style="background:#fff7ed;">
                <i class="ti ti-clock" style="color:#9a3412;"></i>
            </div>
            <div>
                <div class="pill-label">Pending</div>
                <div class="pill-value">{{ number_format(max(0, $totalAssigned - $totalCompleted)) }}</div>
            </div>
        </div>

    </div>

    {{-- Filter --}}
    <div class="filter-card p-3 mb-4">
        <form method="GET" action="{{ route('driver_jobs.list') }}">
            <div class="row g-3 align-items-end">

                <div class="col-12 col-sm-6 col-md-2">
                    <label class="form-label fw-semibold mb-1" style="font-size:12px;">Driver</label>
                    <select name="driver_id" class="form-select form-select-sm">
                        <option value="">All Drivers</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}" {{ request('driver_id') == $driver->id ? 'selected' : '' }}>
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-md-2">
                    <label class="form-label fw-semibold mb-1" style="font-size:12px;">From Date</label>
                    <input type="text" name="from_date" class="form-control form-control-sm filter-date"
                           placeholder="From date" value="{{ request('from_date') }}" autocomplete="off">
                </div>

                <div class="col-12 col-sm-6 col-md-2">
                    <label class="form-label fw-semibold mb-1" style="font-size:12px;">To Date</label>
                    <input type="text" name="to_date" class="form-control form-control-sm filter-date"
                           placeholder="To date" value="{{ request('to_date') }}" autocomplete="off">
                </div>

                <div class="col-12 col-sm-6 col-md-2">
                    <label class="form-label fw-semibold mb-1" style="font-size:12px;">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Status</option>
                        <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-warning btn-sm text-white px-3 w-100">
                        <i class="ti ti-filter me-1"></i>Filter
                    </button>
                    <a href="{{ route('driver_jobs.list') }}" class="btn btn-outline-secondary btn-sm px-3 w-100">
                        <i class="ti ti-refresh me-1"></i>Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="jobsTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Driver</th>
                            <th>From Date</th>
                            <th>To Date</th>
                            <th>Jobs Assigned</th>
                            <th>Jobs Completed</th>
                            <th>Status</th>
                            <th>Added On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobs as $idx => $job)
                            <tr>
                                <td class="text-muted" style="font-size:13px;">{{ $idx + 1 }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($job->profile_image)
                                            <img src="{{ asset('public/uploads/users/' . $job->profile_image) }}"
                                                 class="rounded-circle"
                                                 width="34" height="34"
                                                 style="object-fit:cover;flex-shrink:0;">
                                        @else
                                            <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center text-white fw-bold"
                                                 style="width:34px;height:34px;font-size:13px;flex-shrink:0;">
                                                {{ strtoupper(substr($job->driver_name ?? 'D', 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold" style="font-size:13px;">{{ $job->driver_name }}</div>
                                            <div class="text-muted" style="font-size:11px;">{{ $job->driver_mobile ?? '—' }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td style="font-size:13px;">
                                    {{ \Carbon\Carbon::parse($job->from_date)->format('d M Y') }}
                                </td>

                                <td style="font-size:13px;">
                                    {{ $job->to_date ? \Carbon\Carbon::parse($job->to_date)->format('d M Y') : '—' }}
                                </td>

                                <td>
                                    <span class="badge-assign">{{ number_format($job->job_assign) }}</span>
                                </td>

                                <td>
                                    <span class="badge-completed">{{ number_format($job->job_completed ?? 0) }}</span>
                                </td>

                                <td>
                                    @php
                                        $assigned  = (int) $job->job_assign;
                                        $completed = (int) ($job->job_completed ?? 0);
                                        $pending   = max(0, $assigned - $completed);
                                    @endphp

                                    @if($pending === 0)
                                        <span class="badge bg-success-subtle text-success fw-semibold" style="font-size:11px;">
                                            <i class="ti ti-circle-check me-1"></i>Completed
                                        </span>
                                    @else
                                        <span class="badge-pending" style="font-size:11px;">
                                            {{ $pending }} Pending
                                        </span>
                                    @endif
                                </td>

                                <td style="font-size:12px;">
                                    {{ \Carbon\Carbon::parse($job->created_at)->format('d M Y') }}
                                </td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-sm btn-outline-danger"
                                                title="Delete"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteJobModal{{ $job->id }}">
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
<div class="modal fade" id="addJobModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <h5 class="modal-title fw-bold">
                    <i class="ti ti-briefcase me-2 text-warning"></i>Assign Driver Job
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('driver_jobs.store') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding:22px 24px;">

                    @if($errors->hasBag('addJob') && $errors->getBag('addJob')->any())
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2 mb-3 py-2" style="font-size:13px;">
                            <i class="ti ti-alert-circle mt-1" style="flex-shrink:0;"></i>
                            <div>
                                @foreach($errors->getBag('addJob')->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Driver --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Driver <span class="text-danger">*</span>
                        </label>
                        <select name="driver_id"
                                class="form-select form-select-sm {{ $errors->getBag('addJob')->has('driver_id') ? 'is-invalid' : '' }}"
                                required>
                            <option value="">— Select Driver —</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }} @if($driver->mobile)({{ $driver->mobile }})@endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Date range --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                From Date <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="from_date"
                                   id="modal_from_date"
                                   class="form-control form-control-sm flatpickr-date {{ $errors->getBag('addJob')->has('from_date') ? 'is-invalid' : '' }}"
                                   placeholder="Select from date"
                                   value="{{ old('from_date') }}"
                                   autocomplete="off"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" style="font-size:13px;">
                                To Date <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="to_date"
                                   id="modal_to_date"
                                   class="form-control form-control-sm flatpickr-date {{ $errors->getBag('addJob')->has('to_date') ? 'is-invalid' : '' }}"
                                   placeholder="Select to date"
                                   value="{{ old('to_date') }}"
                                   autocomplete="off"
                                   required>
                        </div>
                    </div>

                    {{-- Jobs Assigned --}}
                    <div class="mb-1">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Jobs Assigned <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               name="job_assign"
                               class="form-control form-control-sm {{ $errors->getBag('addJob')->has('job_assign') ? 'is-invalid' : '' }}"
                               placeholder="Enter number of jobs"
                               min="1"
                               step="1"
                               value="{{ old('job_assign') }}"
                               required>
                        <div class="form-text" style="font-size:11px;">Total jobs assigned to the driver for this period.</div>
                    </div>

                </div>

                <div class="modal-footer" style="border-top:1px solid #e9ecef;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-sm px-4 text-white">
                        <i class="ti ti-device-floppy me-1"></i>Save Job
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- DELETE MODALS --}}
@foreach($jobs as $job)
<div class="modal fade" id="deleteJobModal{{ $job->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);overflow:hidden;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center px-4 pt-2 pb-3">
                <div style="width:56px;height:56px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                    <i class="ti ti-trash" style="font-size:26px;color:#dc2626;"></i>
                </div>
                <h5 class="fw-bold mb-1" style="font-size:15px;">Delete Job Record?</h5>
                <p class="text-muted mb-1" style="font-size:13px;">Driver: <strong>{{ $job->driver_name }}</strong></p>
                <p class="mb-1" style="font-size:13px;">
                    Assigned: <strong class="text-primary">{{ number_format($job->job_assign) }}</strong> &nbsp;|&nbsp;
                    Completed: <strong class="text-success">{{ number_format($job->job_completed ?? 0) }}</strong>
                </p>
                <p class="text-danger small mt-2">This action cannot be undone.</p>
            </div>

            <div class="modal-footer border-0 justify-content-center gap-2 pt-0 pb-4">
                <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('driver_jobs.delete', $job->id) }}" method="POST" class="d-inline">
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
@endforeach

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
$(document).ready(function () {

    $('#jobsTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        language: {
            search: '',
            searchPlaceholder: 'Search jobs...'
        },
        columnDefs: [
            { orderable: false, targets: [0, 8] },
            { searchable: false, targets: [8] }
        ],
        drawCallback: function () {
            var api = this.api();
            var start = api.page.info().start;
            api.rows({ search: 'applied', page: 'current' }).nodes().each(function (row, i) {
                $('td:eq(0)', row).html(start + i + 1);
            });
        }
    });

    // Flatpickr for modal date fields
    var fromPicker = flatpickr('#modal_from_date', {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd M Y',
        allowInput: false,
        onChange: function (selectedDates) {
            // Set min date on to_date picker
            toPicker.set('minDate', selectedDates[0] || null);
        }
    });

    var toPicker = flatpickr('#modal_to_date', {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd M Y',
        allowInput: false,
    });

    // Flatpickr for filter fields
    flatpickr('.filter-date', {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd M Y',
        maxDate: 'today',
        allowInput: false
    });

    // Auto-dismiss toasts
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

    // Re-open modal on validation error
    @if($errors->hasBag('addJob') && $errors->getBag('addJob')->any())
        $('#addJobModal').modal('show');
    @endif

});

// Disable submit button after click to prevent double submit
$('form').on('submit', function () {
    var $form = $(this);
    var $submitBtn = $form.find('button[type="submit"]');

    $submitBtn.prop('disabled', true);
    $submitBtn.html('<i class="ti ti-loader me-1"></i> Processing...');

    var modal = $form.closest('.modal');
    if (modal.length) {
        var bsModal = bootstrap.Modal.getInstance(modal[0]);
        if (bsModal) { bsModal.hide(); }
    }
});
</script>
@endpush