@extends('layouts.admin_master')

@section('title', 'Pending Company Approvals')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
.stat-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:16px 18px; }
.stat-label { font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.4px; margin-bottom:6px; }
.stat-value { font-size:26px; font-weight:800; line-height:1; }
.badge-pill { font-size:11px; font-weight:600; padding:2px 9px; border-radius:20px; display:inline-block; }
.badge-pending  { background:#fef9c3; color:#854d0e; }
.pulse-dot { width:8px; height:8px; border-radius:50%; background:#f59e0b; display:inline-block; animation:pulse 1.5s infinite; margin-right:6px; }
@keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(1.3)} }
</style>
@endpush

@section('content')

<div class="toast-container-custom">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center">
        <i class="ti ti-circle-check fs-5 me-2"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center">
        <i class="ti ti-alert-circle fs-5 me-2"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
</div>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 fw-bold mb-1">
                <span class="pulse-dot"></span>Pending Approvals
            </h1>
            <p class="mb-0 text-muted" style="font-size:13px;">Companies awaiting admin approval</p>
        </div>
        <a href="{{ route('admin.companies.list') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-building me-1"></i>All Companies
        </a>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Total Pending</div>
                <div class="stat-value text-warning">{{ $totalPending }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-label">Received Today</div>
                <div class="stat-value text-primary">{{ $totalToday }}</div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0" style="border-radius:14px;overflow:hidden;">
        <div class="card-body p-3">
            @if($companies->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="ti ti-circle-check fs-1 text-success d-block mb-2"></i>
                    <div class="fw-semibold">All caught up! No pending approvals.</div>
                </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="pendingTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Company</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Status</th>
                            <th>Registered</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($companies as $idx => $c)
                        <tr>
                            <td style="font-size:13px;">{{ $idx + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:36px;height:36px;border-radius:9px;background:#f59e0b;color:#fff;font-size:14px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                        {{ strtoupper(substr($c->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="font-size:13px;">{{ $c->name }}</div>
                                        @if($c->contact_name)
                                        <div class="text-muted" style="font-size:11px;">{{ $c->contact_name }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:13px;">{{ $c->email }}</td>
                            <td style="font-size:13px;">{{ $c->mobile ?? '—' }}</td>
                            <td>
                                <span class="badge-pill badge-pending">Pending</span>
                            </td>
                            <td style="font-size:12px;">
                                {{ \Carbon\Carbon::parse($c->created_at)->format('d M Y') }}
                            </td>
                            <td>
                                <a href="{{ route('admin.pending.companies.detail', $c->id) }}"
                                   class="btn btn-sm btn-warning"
                                   style="font-size:11px;padding:3px 12px;color:#fff;">
                                    <i class="ti ti-eye me-1"></i>Review
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#pendingTable').DataTable({
        pageLength: 25,
        language: {
            search: '',
            searchPlaceholder: 'Search company...',
        },
        columnDefs: [{ orderable: false, targets: [0, 6] }],
        drawCallback: function() {
            var start = this.api().page.info().start;
            this.api().column(0, { page: 'current' }).nodes().each(function(cell, i) {
                cell.innerHTML = start + i + 1;
            });
        }
    });

    setTimeout(function() {
        document.querySelectorAll('.alert').forEach(function(el) {
            el.style.transition = 'opacity .5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);
});
</script>
@endpush