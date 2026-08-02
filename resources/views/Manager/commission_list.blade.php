@extends('layouts.admin_master')

@section('title','Commission List')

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

.amount-badge {
    background: #f0fdf4;
    color: #166534;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 13px;
    border: 1px solid #bbf7d0;
    display: inline-block;
}

.filter-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,.07);
    border: 1px solid #e9ecef;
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

.dt-button.buttons-pdf   { border-color: #fca5a5 !important; color: #dc2626 !important; }
.dt-button.buttons-excel { border-color: #86efac !important; color: #16a34a !important; }
.dt-button.buttons-print { border-color: #93c5fd !important; color: #2563eb !important; }

.dt-button.buttons-pdf:hover   { background: #fef2f2 !important; }
.dt-button.buttons-excel:hover { background: #f0fdf4 !important; }
.dt-button.buttons-print:hover { background: #eff6ff !important; }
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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">OT/Commission</h1>
        </div>
        <button type="button" class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#addCommissionModal">
            <i class="ti ti-plus me-1"></i>Add Commission
        </button>
    </div>

    <div class="d-flex flex-wrap gap-3 mb-4">
        <div class="summary-pill">
            <div class="pill-icon" style="background:#fef9c3;">
                <i class="ti ti-list-numbers" style="color:#854d0e;"></i>
            </div>
            <div>
                <div class="pill-label">Total Records</div>
                <div class="pill-value">{{ $totalCount }}</div>
            </div>
        </div>

        <div class="summary-pill">
            <div class="pill-icon" style="background:#dcfce7;">
               <i class="ti ti-cash" style="color:#166534;"></i>
            </div>
            <div>
                <div class="pill-label">Total Amount</div>
                <div class="pill-value">{{ $currencySymbol }} {{ number_format($totalAmount, 2) }}</div>
            </div>
        </div>
    </div>

    <div class="filter-card p-3 mb-4">
        <form method="GET" action="{{ route('commission.list') }}">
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
                    <label class="form-label fw-semibold mb-1" style="font-size:12px;">Month</label>
                    <select name="month" class="form-select form-select-sm">
                        <option value="">All Months</option>
                        @foreach($months as $month)
                            <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y') }}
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

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-warning btn-sm text-white px-3 w-100">
                        <i class="ti ti-filter me-1"></i>Filter
                    </button>
                    <a href="{{ route('commission.list') }}" class="btn btn-outline-secondary btn-sm px-3 w-100">
                        <i class="ti ti-refresh me-1"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="commissionTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Driver</th>
                           <th>From Date</th>
                            <th>To Date</th>
                            <th>Amount</th>
                            <th>Notes</th>
                            <th>Added On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($commissions as $idx => $commission)
                            <tr>
                                <td class="text-muted" style="font-size:13px;">{{ $idx + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($commission->profile_image)
                                            <img src="{{ asset('public/uploads/users/' . $commission->profile_image) }}"
                                                 class="rounded-circle"
                                                 width="34"
                                                 height="34"
                                                 style="object-fit:cover;flex-shrink:0;">
                                        @else
                                            <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center text-white fw-bold"
                                                 style="width:34px;height:34px;font-size:13px;flex-shrink:0;">
                                                {{ strtoupper(substr($commission->driver_name ?? 'D', 0, 1)) }}
                                            </div>
                                        @endif

                                        <div>
                                            <div class="fw-semibold" style="font-size:13px;">{{ $commission->driver_name }}</div>
                                            <div class="text-muted" style="font-size:11px;">{{ $commission->driver_mobile ?? '—' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size:13px;">
                                    {{ \Carbon\Carbon::parse($commission->commission_date)->format('d M Y') }}
                                </td>
                                <td style="font-size:13px;">
                                    {{ $commission->end_date ? \Carbon\Carbon::parse($commission->end_date)->format('d M Y') : '—' }}
                                </td>
                                <td>
                                    <span class="amount-badge">{{ $currencySymbol }} {{ number_format($commission->amount, 2) }}</span>
                                </td>
                                <td style="font-size:12px;color:#6b7280;max-width:180px;">
                                    @if($commission->notes)
                                        <span title="{{ $commission->notes }}">
                                            {{ \Illuminate\Support\Str::limit($commission->notes, 40) }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td style="font-size:12px;">
                                    {{ \Carbon\Carbon::parse($commission->created_at)->format('d M Y') }}
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <!-- <button class="btn btn-sm btn-outline-primary"
                                                title="Edit"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editCommissionModal{{ $commission->id }}">
                                            <i class="ti ti-edit"></i>
                                        </button> -->

                                        <button class="btn btn-sm btn-outline-danger"
                                                title="Delete"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteCommissionModal{{ $commission->id }}">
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
<div class="modal fade" id="addCommissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <h5 class="modal-title fw-bold">
                    <i class="ti ti-cash me-2 text-warning"></i>Add Commission
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('commission.store') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding:22px 24px;">

                    @if($errors->hasBag('addCommission') && $errors->getBag('addCommission')->any())
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2 mb-3 py-2" style="font-size:13px;">
                            <i class="ti ti-alert-circle mt-1" style="flex-shrink:0;"></i>
                            <div>
                                @foreach($errors->getBag('addCommission')->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Driver <span class="text-danger">*</span>
                        </label>
                        <select name="driver_id" class="form-select form-select-sm {{ $errors->getBag('addCommission')->has('driver_id') ? 'is-invalid' : '' }}" required>
                            <option value="">— Select Driver —</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }} @if($driver->mobile) ({{ $driver->mobile }}) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold" style="font-size:13px;">
            From Date <span class="text-danger">*</span>
        </label>
        <input type="text"
               name="commission_date"
               class="form-control form-control-sm flatpickr-date {{ $errors->getBag('addCommission')->has('commission_date') ? 'is-invalid' : '' }}"
               placeholder="Select from date"
               value="{{ old('commission_date') }}"
               autocomplete="off"
               required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold" style="font-size:13px;">
            To Date <span class="text-danger">*</span>
        </label>
        <input type="text"
               name="end_date"
               class="form-control form-control-sm flatpickr-date {{ $errors->getBag('addCommission')->has('end_date') ? 'is-invalid' : '' }}"
               placeholder="Select to date"
               value="{{ old('end_date') }}"
               autocomplete="off"
               required>
    </div>
</div>

                    

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Amount  <span class="text-danger">*</span>
                        </label>
                       <div class="input-group input-group-sm">
                        <span class="input-group-text">{{ $currencySymbol }}</span>
                        <input type="number" name="amount" class="form-control" placeholder="0.00" min="0.01" step="0.01" value="{{ old('amount') }}" required>
                    </div>
                    </div>

                    <div class="mb-1">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Notes <span class="text-muted fw-normal">(optional)</span>
                        </label>
                        <textarea name="notes"
                                  rows="3"
                                  class="form-control form-control-sm"
                                  placeholder="Add any remarks..."
                                  maxlength="500"
                                  style="resize:none;">{{ old('notes') }}</textarea>
                    </div>

                </div>

                <div class="modal-footer" style="border-top:1px solid #e9ecef;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-sm px-4 text-white">
                        <i class="ti ti-device-floppy me-1"></i>Save Commission
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT + DELETE MODALS --}}
@foreach($commissions as $commission)

<div class="modal fade" id="editCommissionModal{{ $commission->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <h5 class="modal-title fw-bold">
                    <i class="ti ti-edit me-2 text-warning"></i>Edit Commission
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('commission.update', $commission->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body" style="padding:22px 24px;">

                    @if($errors->hasBag('editCommission_'.$commission->id) && $errors->getBag('editCommission_'.$commission->id)->any())
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2 mb-3 py-2" style="font-size:13px;">
                            <i class="ti ti-alert-circle mt-1" style="flex-shrink:0;"></i>
                            <div>
                                @foreach($errors->getBag('editCommission_'.$commission->id)->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Driver <span class="text-danger">*</span>
                        </label>
                        <select name="driver_id" class="form-select form-select-sm" required>
                            <option value="">— Select Driver —</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" {{ old('driver_id', $commission->driver_id) == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }} @if($driver->mobile) ({{ $driver->mobile }}) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold" style="font-size:13px;">
            From Date <span class="text-danger">*</span>
        </label>
        <input type="text"
               name="commission_date"
               class="form-control form-control-sm flatpickr-date"
               value="{{ old('commission_date', \Carbon\Carbon::parse($commission->commission_date)->format('Y-m-d')) }}"
               autocomplete="off"
               required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold" style="font-size:13px;">
            To Date <span class="text-danger">*</span>
        </label>
        <input type="text"
               name="end_date"
               class="form-control form-control-sm flatpickr-date"
               value="{{ old('end_date', $commission->end_date ? \Carbon\Carbon::parse($commission->end_date)->format('Y-m-d') : '') }}"
               autocomplete="off"
               required>
    </div>
</div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Amount <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-sm">
                           <span class="input-group-text">{{ $currencySymbol }}</span>
                            <input type="number"
                                   name="amount"
                                   class="form-control"
                                   min="0.01"
                                   step="0.01"
                                   value="{{ old('amount', $commission->amount) }}"
                                   required>
                        </div>
                    </div>

                    <div class="mb-1">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Notes <span class="text-muted fw-normal">(optional)</span>
                        </label>
                        <textarea name="notes"
                                  rows="3"
                                  class="form-control form-control-sm"
                                  maxlength="500"
                                  style="resize:none;">{{ old('notes', $commission->notes) }}</textarea>
                    </div>
                </div>

                <div class="modal-footer" style="border-top:1px solid #e9ecef;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-sm px-4 text-white">
                        <i class="ti ti-device-floppy me-1"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteCommissionModal{{ $commission->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);overflow:hidden;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center px-4 pt-2 pb-3">
                <div style="width:56px;height:56px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                    <i class="ti ti-trash" style="font-size:26px;color:#dc2626;"></i>
                </div>

                <h5 class="fw-bold mb-1" style="font-size:15px;">Delete Commission?</h5>
                <p class="text-muted mb-1" style="font-size:13px;">Driver: <strong>{{ $commission->driver_name }}</strong></p>
                <p class="mb-0" style="font-size:13px;">Amount: <strong class="text-success">{{ $currencySymbol }} {{ number_format($commission->amount, 2) }}</strong></p>
                <p class="text-danger small mt-2">This action cannot be undone.</p>
            </div>

            <div class="modal-footer border-0 justify-content-center gap-2 pt-0 pb-4">
                <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">Cancel</button>

                <form action="{{ route('commission.delete', $commission->id) }}" method="POST" class="d-inline">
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

    var table = $('#commissionTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        language: {
            search: '',
            searchPlaceholder: 'Search commission...'
        },
        columnDefs: [
            { orderable: false, targets: [0, 7] },
            { searchable: false, targets: [7] }
        ],
        drawCallback: function () {
            var api = this.api();
            var start = api.page.info().start;

            api.rows({ search: 'applied', page: 'current' }).nodes().each(function (row, i) {
                $('td:eq(0)', row).html(start + i + 1);
            });
        }
    });

    flatpickr('.flatpickr-date', {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd M Y',
        maxDate: 'today',
        allowInput: false
    });

    flatpickr('.filter-date', {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd M Y',
        maxDate: 'today',
        allowInput: false
    });

    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);

    @if($errors->hasBag('addCommission') && $errors->getBag('addCommission')->any())
        $('#addCommissionModal').modal('show');
    @endif

    @foreach($commissions as $commission)
        @if($errors->hasBag('editCommission_'.$commission->id) && $errors->getBag('editCommission_'.$commission->id)->any())
            $('#editCommissionModal{{ $commission->id }}').modal('show');
        @endif
    @endforeach
});
</script>
<script>
$('form').on('submit', function () {

    var $form = $(this);
    var $submitBtn = $form.find('button[type="submit"]');

    // Disable button (prevent double click)
    $submitBtn.prop('disabled', true);
    $submitBtn.html('<i class="ti ti-loader me-1"></i> Processing...');

    // Close modal instantly
    var modal = $form.closest('.modal');
    if (modal.length) {
        var bsModal = bootstrap.Modal.getInstance(modal[0]);
        if (bsModal) {
            bsModal.hide();
        }
    }

});
    </script>
@endpush