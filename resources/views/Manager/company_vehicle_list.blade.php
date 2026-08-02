@extends('layouts.admin_master')

@section('title', 'Company Vehicles')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

@endpush

@section('content')

{{-- TOAST --}}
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
            <h1 class="fs-3 mb-1">Company Vehicles</h1>
            <p class="mb-0 text-muted">Manage your company-owned fleet</p>
        </div>
        <button class="btn btn-primary btn-sm"
            data-bs-toggle="modal" data-bs-target="#addVehicleModal">
            <i class="ti ti-plus me-1"></i>Add Vehicle
        </button>
    </div>

    {{-- Stats --}}
    @php
        $total      = $vehicles->count();
        $assigned   = $vehicles->whereNotNull('assigned_user')->count();
        $unassigned = $total - $assigned;
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-6 col-sm-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-2">
                        <i class="ti ti-truck fs-5 text-primary"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px">Total Vehicles</div>
                        <div class="fs-4 fw-bold">{{ $total }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-2">
                        <i class="ti ti-user-check fs-5 text-success"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px">Assigned</div>
                        <div class="fs-4 fw-bold text-success">{{ $assigned }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-2">
                        <i class="ti ti-user-off fs-5 text-warning"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:11px">Unassigned</div>
                        <div class="fs-4 fw-bold text-warning">{{ $unassigned }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="vehicleTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Brand</th>
                            <th>Type</th>
                            <th>Number</th>
                            <th>Insurance</th>
                            <th>RC Book</th>
                            <th>Assigned Driver</th>
                            <th>Added On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicles as $idx => $v)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td class="fw-semibold" style="font-size:13px">{{ $v->brand }}</td>
                            <td style="font-size:13px">{{ $v->vehicle_type_name }}</td>
                            <td>
                                <span class="fw-bold"
                                    style="font-size:13px;letter-spacing:.5px;">
                                    {{ $v->vehicle_number }}
                                </span>
                            </td>
                            <td>
                                @if($v->insurance)
                                    <a href="{{ asset('public/uploads/company_vehicles/'.$v->insurance) }}"
                                       target="_blank" class="btn btn-xs btn-outline-secondary"
                                       style="font-size:11px;padding:2px 8px;border-radius:6px;">
                                        <i class="ti ti-eye me-1"></i>View
                                    </a>
                                @else
                                    <span class="text-muted" style="font-size:12px">—</span>
                                @endif
                            </td>
                            <td>
                                @if($v->vehicle_book)
                                    <a href="{{ asset('public/uploads/company_vehicles/'.$v->vehicle_book) }}"
                                       target="_blank" class="btn btn-xs btn-outline-secondary"
                                       style="font-size:11px;padding:2px 8px;border-radius:6px;">
                                        <i class="ti ti-eye me-1"></i>View
                                    </a>
                                @else
                                    <span class="text-muted" style="font-size:12px">—</span>
                                @endif
                            </td>
                            <td>
                                @if($v->assigned_driver_name)
                                    <div class="fw-semibold" style="font-size:13px">
                                        {{ $v->assigned_driver_name }}
                                    </div>
                                    <div class="text-muted" style="font-size:11px">
                                        {{ $v->assigned_driver_mobile }}
                                    </div>
                                @else
                                    <span class="badge bg-warning-subtle text-warning
                                        border border-warning-subtle"
                                        style="font-size:11px;">
                                        Unassigned
                                    </span>
                                @endif
                            </td>
                            <td style="font-size:12px;white-space:nowrap">
                                {{ \Carbon\Carbon::parse($v->created_at)->format('d M Y') }}
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-outline-info" title="View"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewModal{{ $v->id }}">
                                        <i class="ti ti-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary" title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal{{ $v->id }}">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal{{ $v->id }}">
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

{{-- ═══════════════ ADD MODAL ═══════════════ --}}
<div class="modal fade" id="addVehicleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <h5 class="modal-title fw-bold">
                    <i class="ti ti-plus me-2 text-primary"></i>Add Company Vehicle
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('manager.company_vehicle_store') }}" method="POST"
                  enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="padding:22px 24px;">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                Vehicle Type <span class="text-danger">*</span>
                            </label>
                            <select name="vehicle_type_id" class="form-select form-select-sm" required>
                                <option value="">— Select Type —</option>
                                @foreach($vehicleTypes as $vt)
                                    <option value="{{ $vt->id }}">{{ $vt->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                Brand <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="brand"
                                class="form-control form-control-sm"
                                placeholder="Vehicle brand name" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                Vehicle Number <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="vehicle_number"
                                class="form-control form-control-sm"
                                placeholder="vehicle number" required
                                style="text-transform:uppercase;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                Insurance Start Date
                            </label>
                            <input type="date" name="insurance_start_date"
                                class="form-control form-control-sm insurance-start-date"
                                value="{{ old('insurance_start_date') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                Insurance End Date
                            </label>
                            <input type="date" name="insurance_end_date"
                                class="form-control form-control-sm insurance-end-date"
                                value="{{ old('insurance_end_date') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                COD Date
                            </label>
                            <input type="date" name="cod_date"
                                class="form-control form-control-sm"
                                value="{{ old('cod_date') }}">
                        </div>

                       

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                Insurance Document
                            </label>
                            <input type="file" name="insurance"
                                class="form-control form-control-sm"
                                accept=".jpg,.jpeg,.png,.pdf">
                            <div class="text-muted" style="font-size:11px;margin-top:3px">
                                JPG, PNG or PDF
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                Vehicle Book (RC)
                            </label>
                            <input type="file" name="vehicle_book"
                                class="form-control form-control-sm"
                                accept=".jpg,.jpeg,.png,.pdf">
                            <div class="text-muted" style="font-size:11px;margin-top:3px">
                                JPG, PNG or PDF
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #e9ecef;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="ti ti-device-floppy me-1"></i>Save Vehicle
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ═══════════════ PER-VEHICLE MODALS ═══════════════ --}}
@foreach($vehicles as $v)

{{-- VIEW --}}
<div class="modal fade" id="viewModal{{ $v->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:460px;">
        <div class="modal-content" style="border-radius:12px;overflow:hidden;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">

            <div style="background:#f8f9fa;padding:20px 24px;border-bottom:1px solid #e9ecef;display:flex;align-items:center;gap:14px;">
                <div style="width:52px;height:52px;border-radius:10px;background:#eff6ff;border:1px solid #dbeafe;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="ti ti-truck" style="font-size:24px;color:#3b82f6;"></i>
                </div>
                <div style="flex:1;">
                    <div style="font-size:16px;font-weight:600;color:#111827;">{{ $v->brand }}</div>
                    <div style="font-size:13px;color:#6b7280;">{{ $v->vehicle_type_name }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    style="flex-shrink:0;"></button>
            </div>

            <div style="padding:8px 24px 16px;">

                <div style="display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid #f3f4f6;">
                    <div style="width:34px;height:34px;border-radius:8px;background:#f0fdf4;border:1px solid #bbf7d0;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <path d="M3 9h18M9 21V9"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px;margin-bottom:2px;">Number Plate</div>
                        <div style="font-size:15px;color:#111827;font-weight:700;letter-spacing:1px;">{{ $v->vehicle_number }}</div>
                    </div>
                </div>
                <div style="display:flex;gap:16px;padding:12px 0;border-bottom:1px solid #f3f4f6;flex-wrap:wrap;">
                    <div style="flex:1;min-width:140px;">
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px;margin-bottom:2px;">Insurance Start</div>
                        <div style="font-size:13px;color:#111827;font-weight:500;">
                            {{ $v->insurance_start_date ? \Carbon\Carbon::parse($v->insurance_start_date)->format('d M Y') : '—' }}
                        </div>
                    </div>

                    <div style="flex:1;min-width:140px;">
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px;margin-bottom:2px;">Insurance End</div>
                        <div style="font-size:13px;color:#111827;font-weight:500;">
                            {{ $v->insurance_end_date ? \Carbon\Carbon::parse($v->insurance_end_date)->format('d M Y') : '—' }}
                        </div>
                    </div>

                    <div style="flex:1;min-width:140px;">
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px;margin-bottom:2px;">COD Date</div>
                        <div style="font-size:13px;color:#111827;font-weight:500;">
                            {{ $v->cod_date ? \Carbon\Carbon::parse($v->cod_date)->format('d M Y') : '—' }}
                        </div>
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid #f3f4f6;">
                    <div style="width:34px;height:34px;border-radius:8px;background:#faf5ff;border:1px solid #e9d5ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9333ea" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px;margin-bottom:2px;">Assigned Driver</div>
                        @if($v->assigned_driver_name)
                            <div style="font-size:14px;color:#111827;font-weight:500;">{{ $v->assigned_driver_name }}</div>
                            <div style="font-size:12px;color:#6b7280;">{{ $v->assigned_driver_mobile }}</div>
                        @else
                            <div style="font-size:13px;color:#d97706;font-weight:500;">Unassigned</div>
                        @endif
                    </div>
                </div>

                <div style="display:flex;gap:16px;padding:12px 0;border-bottom:1px solid #f3f4f6;">
                    <div style="flex:1;">
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px;margin-bottom:6px;">Insurance</div>
                        @if($v->insurance)
                            <a href="{{ asset('public/uploads/company_vehicles/'.$v->insurance) }}"
                               target="_blank" class="btn btn-sm btn-outline-secondary" style="font-size:12px;">
                                <i class="ti ti-eye me-1"></i>View Doc
                            </a>
                        @else
                            <span style="font-size:13px;color:#9ca3af;">Not uploaded</span>
                        @endif
                    </div>
                    <div style="flex:1;">
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px;margin-bottom:6px;">RC Book</div>
                        @if($v->vehicle_book)
                            <a href="{{ asset('public/uploads/company_vehicles/'.$v->vehicle_book) }}"
                               target="_blank" class="btn btn-sm btn-outline-secondary" style="font-size:12px;">
                                <i class="ti ti-eye me-1"></i>View Doc
                            </a>
                        @else
                            <span style="font-size:13px;color:#9ca3af;">Not uploaded</span>
                        @endif
                    </div>
                </div>

                <div style="padding:12px 0;">
                    <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px;margin-bottom:2px;">Added On</div>
                    <div style="font-size:13px;color:#111827;font-weight:500;">
                        {{ \Carbon\Carbon::parse($v->created_at)->format('d M Y, h:i A') }}
                    </div>
                </div>

            </div>

            <div style="padding:12px 24px;border-top:1px solid #e9ecef;display:flex;justify-content:flex-end;gap:8px;background:#fafafa;">
                <button type="button" class="btn btn-secondary btn-sm"
                    data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-sm"
                    data-bs-dismiss="modal"
                    data-bs-toggle="modal"
                    data-bs-target="#editModal{{ $v->id }}">
                    <i class="ti ti-edit me-1"></i>Edit
                </button>
            </div>

        </div>
    </div>
</div>

{{-- EDIT --}}
<div class="modal fade" id="editModal{{ $v->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div class="modal-header" style="background:#f8f9fa;border-bottom:1px solid #e9ecef;">
                <h5 class="modal-title fw-bold">
                    <i class="ti ti-edit me-2 text-primary"></i>Edit — {{ $v->vehicle_number }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('manager.company_vehicle_update', $v->id) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-body" style="padding:22px 24px;">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                Vehicle Type <span class="text-danger">*</span>
                            </label>
                            <select name="vehicle_type_id" class="form-select form-select-sm" required>
                                @foreach($vehicleTypes as $vt)
                                    <option value="{{ $vt->id }}"
                                        {{ $v->vehicle_type_id == $vt->id ? 'selected' : '' }}>
                                        {{ $vt->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                Brand <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="brand"
                                class="form-control form-control-sm"
                                value="{{ $v->brand }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                Vehicle Number <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="vehicle_number"
                                class="form-control form-control-sm"
                                value="{{ $v->vehicle_number }}" required
                                style="text-transform:uppercase;">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                Assign Driver
                            </label>
                            <select name="assigned_user" class="form-select form-select-sm">
                                <option value="">— Unassigned —</option>
                                @foreach($drivers as $d)
                                    <option value="{{ $d->id }}"
                                        {{ $v->assigned_user == $d->id ? 'selected' : '' }}>
                                        {{ $d->name }} — {{ $d->mobile }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:13px">
                            Insurance Start Date
                        </label>
                        <input type="date" name="insurance_start_date"
                            class="form-control form-control-sm insurance-start-date"
                            value="{{ $v->insurance_start_date ? \Carbon\Carbon::parse($v->insurance_start_date)->format('Y-m-d') : '' }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:13px">
                            Insurance End Date
                        </label>
                        <input type="date" name="insurance_end_date"
                            class="form-control form-control-sm insurance-end-date"
                            value="{{ $v->insurance_end_date ? \Carbon\Carbon::parse($v->insurance_end_date)->format('Y-m-d') : '' }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="font-size:13px">
                            COD Date
                        </label>
                        <input type="date" name="cod_date"
                            class="form-control form-control-sm"
                            value="{{ $v->cod_date ? \Carbon\Carbon::parse($v->cod_date)->format('Y-m-d') : '' }}">
                    </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                Insurance Document
                                <span class="text-muted fw-normal">(leave blank to keep)</span>
                            </label>
                            @if($v->insurance)
                            <div class="mb-1">
                                <a href="{{ asset('public/uploads/company_vehicles/'.$v->insurance) }}"
                                   target="_blank" style="font-size:12px;color:#3b82f6;">
                                    <i class="ti ti-paperclip me-1"></i>Image preview
                                </a>
                            </div>
                            @endif
                            <input type="file" name="insurance"
                                class="form-control form-control-sm"
                                accept=".jpg,.jpeg,.png,.pdf">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">
                                Vehicle Book (RC)
                                <span class="text-muted fw-normal">(leave blank to keep)</span>
                            </label>
                            @if($v->vehicle_book)
                            <div class="mb-1">
                                <a href="{{ asset('public/uploads/company_vehicles/'.$v->vehicle_book) }}"
                                   target="_blank" style="font-size:12px;color:#3b82f6;">
                                    <i class="ti ti-paperclip me-1"></i>Image preview
                                </a>
                            </div>
                            @endif
                            <input type="file" name="vehicle_book"
                                class="form-control form-control-sm"
                                accept=".jpg,.jpeg,.png,.pdf">
                        </div>

                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #e9ecef;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="ti ti-device-floppy me-1"></i>Update Vehicle
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- DELETE --}}
<div class="modal fade" id="deleteModal{{ $v->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:12px;border:none;box-shadow:0 8px 32px rgba(0,0,0,.15);overflow:hidden;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center px-4 pt-2 pb-3">
                <div style="width:58px;height:58px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="ti ti-trash" style="font-size:26px;color:#dc2626;"></i>
                </div>
                <h5 class="fw-bold mb-2">Delete Vehicle?</h5>
                <p class="text-muted mb-1" style="font-size:13px;">
                    You are about to permanently delete
                </p>
                <p class="fw-bold mb-1" style="font-size:14px;">{{ $v->brand }}</p>
                <p style="font-size:13px;color:#dc2626;font-weight:700;letter-spacing:.5px;">
                    {{ $v->vehicle_number }}
                </p>
                <p class="text-danger small mb-0">This action cannot be undone.</p>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2 pt-0 pb-4">
                <button type="button" class="btn btn-outline-secondary btn-sm px-4"
                    data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('manager.company_vehicle_delete', $v->id) }}"
                      method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm px-4">
                        <i class="ti ti-trash me-1"></i>Yes, Delete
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
<script>
$(document).ready(function () {
    $('#vehicleTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        language: { search: '', searchPlaceholder: 'Search vehicle, driver...' },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        columnDefs: [{ orderable: false, targets: [0, 4, 5, 8] }],
        order: [[7, 'desc']]
    });
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    setTimeout(function () {
        let toasts = document.querySelectorAll('.toast-custom');
        toasts.forEach(function (toast) {
            let alert = bootstrap.Alert.getOrCreateInstance(toast);
            alert.close();
        });
    }, 5000); // 5 seconds
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    function bindDateValidation(form) {
        if (!form) return;

        const startInput = form.querySelector('.insurance-start-date');
        const endInput   = form.querySelector('.insurance-end-date');

        if (!startInput || !endInput) return;

        function validateDates() {
            const startDate = startInput.value;
            const endDate   = endInput.value;

            startInput.setCustomValidity('');
            endInput.setCustomValidity('');

            if (endDate && !startDate) {
                startInput.setCustomValidity('Please select insurance start date.');
            }

            if (startDate && endDate && endDate < startDate) {
                endInput.setCustomValidity('Insurance end date must be greater than or equal to start date.');
            }
        }

        startInput.addEventListener('change', validateDates);
        endInput.addEventListener('change', validateDates);

        form.addEventListener('submit', function (e) {
            validateDates();

            if (!form.checkValidity()) {
                e.preventDefault();
                form.reportValidity();
            }
        });
    }

    const addForm = document.querySelector('#addVehicleModal form');
    bindDateValidation(addForm);

    document.querySelectorAll('[id^="editModal"] form').forEach(function(form) {
        bindDateValidation(form);
    });
});
</script>
@endpush