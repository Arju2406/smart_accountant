@extends('layouts.admin_master')

@section('title', 'Expenses')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 fw-bold mb-1">Expenses</h1>
            <p class="mb-0 text-muted" style="font-size:13px;">Manage company expenses</p>
        </div>

        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
            + Add Expense
        </button>
    </div>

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

    {{-- 🔍 FILTER --}}
    <form method="GET" class="card mb-3 p-3 shadow-sm border-0">
        <div class="row g-2">
            <div class="col-md-2">
                <label>Company</label>
                <select name="company_id" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach($companies as $c)
                        <option value="{{ $c->id }}" {{ request('company_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label>Category</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label>From Date</label>
                <input type="date" name="from_date" class="form-select form-select-sm" value="{{ request('from_date') }}">
            </div>

            <div class="col-md-3">
                <label>To Date</label>
                <input type="date" name="to_date" class="form-select form-select-sm" value="{{ request('to_date') }}">
            </div>

            

            <div class="col-md-2 d-flex align-items-end gap-1">
                <button class="btn btn-primary w-100 btn-sm">Filter</button>
                <a href="{{ route('admin.expense.list') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>

        </div>
    </form>

    {{-- Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-3">
            <table class="table table-hover" id="expenseTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Company</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Notes</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $i => $e)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $e->company_name }}</td>
                        <td>{{ $e->category_name }}</td>
                        <td class="text-danger fw-bold">{{ number_format($e->amount,2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($e->expense_date)->format('d M Y') }}</td>
                        <td>{{ $e->notes ?? '-' }}</td>

                        <td>
                            <div class="d-flex gap-1">

                                {{-- Edit --}}
                                <button class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#edit{{ $e->id }}">
                                    <i class="ti ti-edit"></i>
                                </button>

                                {{-- Delete --}}
                                <form action="{{ route('admin.expense.delete', $e->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete this expense?')">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                    {{-- EDIT MODAL --}}
                    <div class="modal fade" id="edit{{ $e->id }}">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('admin.expense.update', $e->id) }}">
                                @csrf @method('PUT')

                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5>Edit Expense</h5>
                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">

                                        <select name="company_id" class="form-control mb-2">
                                            @foreach($companies as $c)
                                            <option value="{{ $c->id }}" {{ $e->company_id==$c->id?'selected':'' }}>
                                                {{ $c->name }}
                                            </option>
                                            @endforeach
                                        </select>

                                        <select name="category_id" class="form-control mb-2">
                                            @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ $e->category_id==$cat->id?'selected':'' }}>
                                                {{ $cat->name }}
                                            </option>
                                            @endforeach
                                        </select>

                                        <input type="number" step="0.01" name="amount"
                                            value="{{ $e->amount }}" class="form-control mb-2">

                                        <textarea name="notes" class="form-control">{{ $e->notes }}</textarea>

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

{{-- ADD MODAL --}}
<div class="modal fade" id="addExpenseModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.expense.store') }}">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5>Add Expense</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <select name="company_id" class="form-control mb-2" required>
                        <option value="">Select Company</option>
                        @foreach($companies as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>

                    <select name="category_id" class="form-control mb-2" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>

                    <input type="number" step="0.01" name="amount" class="form-control mb-2" placeholder="Amount" required>

                    <textarea name="notes" class="form-control" placeholder="Notes"></textarea>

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
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {

    // DataTable
    $('#expenseTable').DataTable({
        pageLength: 10
    });

    // ✅ Auto hide toast after 3 seconds
    setTimeout(function() {
        $('.toast-container-custom .alert').fadeOut(500, function() {
            $(this).remove();
        });
    }, 3000);

});
</script>
@endpush