@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Stats Section --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-bg-primary shadow">
                <div class="card-body text-center">
                    <h4>Total Expenses</h4>
                    <h2>{{ $totalExpenses }}</h2>
                    <p class="mb-0">Total Amount: <strong>{{ number_format($stats['totalAmount'], 2) }}</strong></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success shadow">
                <div class="card-body text-center">
                    <h4>Approved</h4>
                    <h2>{{ $approvedExpenses }}</h2>
                    <p class="mb-0">Total Amount: <strong>{{ number_format($stats['approvedAmount'], 2) }}</strong></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-warning shadow">
                <div class="card-body text-center">
                    <h4>Pending</h4>
                    <h2>{{ $pendingExpensesCount }}</h2>
                    <p class="mb-0">Total Amount: <strong>{{ number_format($stats['pendingAmount'], 2) }}</strong></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-danger shadow">
                <div class="card-body text-center">
                    <h4>Rejected</h4>
                    <h2>{{ $rejectedExpenses }}</h2>
                    <p class="mb-0">Total Amount: <strong>{{ number_format($stats['rejectedAmount'], 2) }}</strong></p>
                </div>
            </div>
        </div>
    </div>

    {{-- Approved Expenses --}}
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            Approved Expenses
        </div>
        <div class="card-body">
            @if($approvedExpensesList->count() > 0)
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Department</th>
                            <th>Project</th>
                            <th>Client</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($approvedExpensesList as $exp)
                            <tr>
                                <td>{{ $exp->id }}</td>
                                <td>{{ $exp->division_code }}</td>
                                <td>{{ $exp->project_name }}</td>
                                <td>{{ $exp->client_name }}</td>
                                <td>{{ number_format($exp->amount, 2) }}</td>
                                <td>{{ $exp->date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No approved expenses found.</p>
            @endif
        </div>
    </div>

    {{-- Pending Expenses --}}
    <div class="card mb-4">
        <div class="card-header bg-warning">
            Pending Expenses
        </div>
        <div class="card-body">
            @if($pendingExpensesList->count() > 0)
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Department</th>
                            <th>Project</th>
                            <th>Client</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingExpensesList as $exp)
                            <tr>
                                <td>{{ $exp->id }}</td>
                                <td>{{ $exp->division_code }}</td>
                                <td>{{ $exp->project_name }}</td>
                                <td>{{ $exp->client_name }}</td>
                                <td>{{ number_format($exp->amount, 2) }}</td>
                                <td>{{ $exp->date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No pending expenses found.</p>
            @endif
        </div>
    </div>

    {{-- Rejected Expenses --}}
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            Rejected Expenses
        </div>
        <div class="card-body">
            @if($rejectedExpensesList->count() > 0)
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Department</th>
                            <th>Project</th>
                            <th>Client</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rejectedExpensesList as $exp)
                            <tr>
                                <td>{{ $exp->id }}</td>
                                <td>{{ $exp->division_code }}</td>
                                <td>{{ $exp->project_name }}</td>
                                <td>{{ $exp->client_name }}</td>
                                <td>{{ number_format($exp->amount, 2) }}</td>
                                <td>{{ $exp->date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No rejected expenses found.</p>
            @endif
        </div>
    </div>

</div>
@endsection
