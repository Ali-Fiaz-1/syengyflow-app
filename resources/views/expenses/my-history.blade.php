@extends('layouts.app')

@section('content')
<div class="container py-4">

<div class="mb-3">
    <a href="{{ route('expenses.exportExcel', [
        'department' => $department ?? 'all',
        'project' => $project ?? 'all',
        'start_date' => request('start_date'),
        'end_date' => request('end_date')
    ]) }}" class="btn btn-success">
        <i class="fas fa-file-excel me-1"></i> Download Excel
    </a>
</div>

    {{-- Page Title --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-file-invoice-dollar text-primary me-2"></i>
            My Expense History
        </h2>
    </div>

    {{-- Summary Cards --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-start border-primary border-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Initial Balance</h6>
                        <h4 class="mb-0">{{ number_format($employee->initial_balance, 2) }}</h4>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="fas fa-wallet text-primary fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-start border-success border-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Funds Added</h6>
                        <h4 class="mb-0">{{ number_format($totalFundsAdded, 2) }}</h4>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="fas fa-money-bill-trend-up text-success fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-start border-danger border-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Spent</h6>
                        <h4 class="mb-0">{{ number_format($totalExpenseUsed, 2) }}</h4>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded">
                        <i class="fas fa-hand-holding-dollar text-danger fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-start border-info border-4 h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Remaining Balance</h6>
                        <h4 class="mb-0">{{ number_format($remainingBalance, 2) }}</h4>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded">
                        <i class="fas fa-piggy-bank text-info fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Date Filter Form --}}
    <form method="GET" class="mb-3 d-flex align-items-center gap-2">
        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
        <button type="submit" class="btn btn-primary">Filter</button>

        @if($department && $project)
            <a href="{{ route('expenses.exportExcel', [
                'department' => $department,
                'project' => $project,
                'start_date' => request('start_date'),
                'end_date' => request('end_date')
            ]) }}" class="btn btn-success">
                <i class="fas fa-file-excel me-1"></i> Download Excel
            </a>
        @endif
    </form>

    {{-- Expenses Table --}}
    @foreach($expenses as $category => $items)
        <h3 class="mt-4">{{ str_replace('_', ' ', $category) }}</h3>
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Tracking #</th>
                        <th>Date</th>
                        <th>Employee</th>
                        <th>Project</th>
                        <th>Client</th>
                        <th>PO #</th>
                        <th>Category</th>
                        <th>Subcategory</th>
                        <th>Nested Subcategory</th>
                        <th>Amount</th>
                        <th>Bill Status</th>
                        <th>Payment Mode</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $exp)
                        <tr>
                            <td>{{ $exp->tracking_number ?? 'N/A' }}</td>
                            <td>{{ $exp->date ?? '-' }}</td>
                            <td>{{ $exp->employee->name ?? 'N/A' }}</td>
                            <td>{{ $exp->project_name ?? '-' }}</td>
                            <td>{{ $exp->client_name ?? '-' }}</td>
                            <td>{{ $exp->po_number ?? '-' }}</td>
                            <td>{{ $exp->expense_category ?? '-' }}</td>
                            <td>{{ $exp->expense_subcategory ?? '-' }}</td>
                            <td>{{ $exp->expense_nested_subcategory ?? '-' }}</td>
                            <td>{{ number_format($exp->amount ?? 0, 2) }}</td>
                            <td>{{ $exp->bill_status ?? '-' }}</td>
                            <td>{{ $exp->mode_of_payment ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    {{-- Totals Summary --}}
    <h3>Summary</h3>
    <ul>
        <li>Office: {{ number_format($totals['office'] ?? 0, 2) }}</li>
        <li>Project: {{ number_format($totals['project'] ?? 0, 2) }}</li>
        <li>Personal: {{ number_format($totals['personal'] ?? 0, 2) }}</li>
        <li><strong>Total: {{ number_format($totals['overall'] ?? 0, 2) }}</strong></li>
    </ul>

</div>
@endsection
