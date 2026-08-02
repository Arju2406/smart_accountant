@extends('layouts.admin_master')

@section('title','Admin List')

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.toast-container-custom {
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 9999;
    min-width: 300px;
}
.toast-custom {
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.12);
    animation: slideInLeft 0.4s ease;
}
@keyframes slideInLeft {
    from { transform: translateX(-120%); opacity: 0; }
    to   { transform: translateX(0);     opacity: 1; }
}
</style>
@endsection

@section('content')

{{-- TOP-LEFT TOAST ALERTS --}}
<div class="toast-container-custom">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show toast-custom d-flex align-items-center" role="alert">
        <i class="ti ti-circle-check fs-5 me-2"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show toast-custom d-flex align-items-center" role="alert">
        <i class="ti ti-alert-circle fs-5 me-2"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fs-3 mb-1">Admin List</h1>
                    <p class="mb-0 text-muted">Manage system administrators</p>
                </div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                    <i class="ti ti-plus me-1"></i> Add Admin
                </button>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="adminTable">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Admin</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($admins as $index => $admin)
                                <tr>
                                    <td>{{ $admins->firstItem() + $index }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($admin->profile_image)
                                                <img src="{{ asset('storage/' . $admin->profile_image) }}"
                                                     class="rounded-circle" width="36" height="36" style="object-fit:cover;">
                                            @else
                                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold"
                                                     style="width:36px;height:36px;font-size:14px;">
                                                    {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                                                </div>
                                            @endif
                                            <span>{{ $admin->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $admin->email }}</td>
                                    <td>{{ $admin->mobile }}</td>
                                    <td>
                                        @if($admin->status === 'ACTIVE')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $admin->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button class="btn btn-sm btn-outline-info" title="View"
                                                data-bs-toggle="modal" data-bs-target="#viewAdminModal{{ $admin->id }}">
                                                <i class="ti ti-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-primary" title="Edit"
                                                data-bs-toggle="modal" data-bs-target="#editAdminModal{{ $admin->id }}">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" title="Delete"
                                                data-bs-toggle="modal" data-bs-target="#deleteAdminModal{{ $admin->id }}">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="ti ti-users-off fs-1 d-block mb-2"></i>No admins found.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        {{ $admins->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== MODALS ===== --}}
@foreach($admins as $admin)

{{-- ✅ VIEW MODAL — Fully inline styled info panel --}}
<div class="modal fade" id="viewAdminModal{{ $admin->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:460px;">
        <div class="modal-content" style="border-radius:12px;overflow:hidden;border:none;box-shadow:0 8px 32px rgba(0,0,0,0.15);">

            {{-- ── Header ── --}}
            <div style="background:#f8f9fa;padding:20px 24px;border-bottom:1px solid #e9ecef;display:flex;align-items:center;gap:14px;">

                {{-- Avatar --}}
                @if($admin->profile_image)
                    <img src="{{ asset('storage/' . $admin->profile_image) }}"
                         style="width:52px;height:52px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                @else
                    <div style="width:52px;height:52px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:20px;color:#1d4ed8;flex-shrink:0;">
                        {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                    </div>
                @endif

                {{-- Name + role --}}
                <div style="flex:1;min-width:0;">
                    <div style="font-size:16px;font-weight:600;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $admin->name }}
                    </div>
                    <div style="font-size:13px;color:#6b7280;margin-top:2px;">System Administrator</div>
                </div>

                {{-- Status badge --}}
                @if($admin->status === 'ACTIVE')
                    <span style="background:#dcfce7;color:#166534;border:1px solid #bbf7d0;font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;flex-shrink:0;">Active</span>
                @else
                    <span style="background:#fee2e2;color:#991b1b;border:1px solid #fecaca;font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;flex-shrink:0;">Inactive</span>
                @endif

                {{-- Close --}}
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="flex-shrink:0;margin-left:4px;"></button>
            </div>

            {{-- ── Info Rows ── --}}
            <div style="padding:8px 24px 16px;">

                {{-- Email --}}
                <div style="display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px solid #f3f4f6;">
                    <div style="width:36px;height:36px;border-radius:8px;background:#eff6ff;border:1px solid #dbeafe;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:2px;">Email Address</div>
                        <div style="font-size:14px;color:#111827;font-weight:500;">{{ $admin->email }}</div>
                    </div>
                </div>

                {{-- Mobile --}}
                <div style="display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px solid #f3f4f6;">
                    <div style="width:36px;height:36px;border-radius:8px;background:#f0fdf4;border:1px solid #bbf7d0;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                            <rect x="5" y="2" width="14" height="20" rx="2" ry="2"/>
                            <line x1="12" y1="18" x2="12.01" y2="18"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:2px;">Mobile Number</div>
                       <div style="font-size:14px;color:#111827;font-weight:500;">
    {{ $admin->country_phonecode ?? '' }} {{ $admin->mobile ?? '—' }}
</div>
                    </div>
                </div>

                {{-- Account Created --}}
                <div style="display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px solid #f3f4f6;">
                    <div style="width:36px;height:36px;border-radius:8px;background:#faf5ff;border:1px solid #e9d5ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9333ea" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:2px;">Account Created</div>
                        <div style="font-size:14px;color:#111827;font-weight:500;">{{ $admin->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                </div>

                {{-- Last Login --}}
                <div style="display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px solid #f3f4f6;">
                    <div style="width:36px;height:36px;border-radius:8px;background:#fff7ed;border:1px solid #fed7aa;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                            <polyline points="10 17 15 12 10 7"/>
                            <line x1="15" y1="12" x2="3" y2="12"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:2px;">Last Login</div>
                        <div style="font-size:14px;color:#111827;font-weight:500;">
                            @if($admin->last_login_date)
                                {{ \Carbon\Carbon::parse($admin->last_login_date)->format('d M Y, h:i A') }}
                            @else
                                <span style="color:#9ca3af;font-weight:400;">Never logged in</span>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            {{-- ── Footer ── --}}
            <div style="padding:12px 24px;border-top:1px solid #e9ecef;display:flex;justify-content:flex-end;gap:8px;background:#fafafa;">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-sm"
                    data-bs-dismiss="modal"
                    data-bs-toggle="modal"
                    data-bs-target="#editAdminModal{{ $admin->id }}">
                    <i class="ti ti-edit me-1"></i>Edit Admin
                </button>
            </div>

        </div>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="editAdminModal{{ $admin->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="ti ti-edit me-2 text-primary"></i>Edit Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('manager.admin_update', $admin->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" value="{{ $admin->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" value="{{ $admin->email }}" required>
                    </div>
                    <div class="mb-3">
    <label class="form-label">Mobile <span class="text-danger">*</span></label>

    <div class="input-group">
        <select name="mobile_country_id" class="form-select" style="max-width: 110px;" required>
            <option value="">Code</option>
            @foreach($countries as $country)
                <option value="{{ $country->id }}"
                    {{ old('mobile_country_id', $admin->mobile_country_id ?? $companyCountryId) == $country->id ? 'selected' : '' }}>
                    {{ $country->phonecode }}
                </option>
            @endforeach
        </select>

        <input type="tel" class="form-control" name="mobile" value="{{ $admin->mobile }}" required>
    </div>
</div>
                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" name="status" required>
                            <option value="ACTIVE"   {{ $admin->status == 'ACTIVE'   ? 'selected' : '' }}>Active</option>
                            <option value="INACTIVE" {{ $admin->status == 'INACTIVE' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i>Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteAdminModal{{ $admin->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger"><i class="ti ti-alert-triangle me-2"></i>Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center pt-0">
                <p class="mb-1">Delete this admin?</p>
                <p class="fw-bold mb-1">{{ $admin->name }}</p>
                <p class="text-muted small">{{ $admin->email }}</p>
                <p class="text-danger small">This action cannot be undone.</p>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('manager.admin_delete', $admin->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="ti ti-trash me-1"></i>Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endforeach

{{-- ADD ADMIN MODAL --}}
<div class="modal fade" id="addAdminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="ti ti-user-plus me-2 text-primary"></i>Add Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" placeholder="Enter username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" placeholder="Enter email" required>
                    </div>
                   <div class="mb-3">
    <label class="form-label">Mobile <span class="text-danger">*</span></label>

    <div class="input-group">
        <select name="mobile_country_id" class="form-select" style="max-width: 110px;" required>
            <option value="">Code</option>
            @foreach($countries as $country)
                <option value="{{ $country->id }}"
                    {{ old('mobile_country_id', $companyCountryId) == $country->id ? 'selected' : '' }}>
                    {{ $country->phonecode }}
                </option>
            @endforeach
        </select>

        <input type="tel" class="form-control" name="mobile" placeholder="Enter mobile" required>
    </div>
</div>
                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary"><i class="ti ti-plus me-1"></i>Save Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {
    $('#adminTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        language: { search: '', searchPlaceholder: 'Search admin...' },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        columnDefs: [{ orderable: false, targets: [0, 6] }]
    });
    setTimeout(function () {
        $('.toast-container-custom .alert').fadeOut('slow');
    }, 4000);
});
</script>
@endsection