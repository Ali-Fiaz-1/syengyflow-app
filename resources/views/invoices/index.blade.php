@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Stats Section --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-bg-primary shadow">
                <div class="card-body text-center">
                    <h4>Total Invoices</h4>
                    <h2>{{ $totalInvoices }}</h2>
                    <p class="mb-0">Total Amount: <strong>{{ number_format($stats[0]['totalAmount'], 2) }}</strong></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success shadow">
                <div class="card-body text-center">
                    <h4>Approved</h4>
                    <h2>{{ $approvedInvoices }}</h2>
                    <p class="mb-0">Total Amount: <strong>{{ number_format($approvedInvoicesList->sum('amount'), 2) }}</strong></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-warning shadow">
                <div class="card-body text-center">
                    <h4>Pending</h4>
                    <h2>{{ $pendingInvoices }}</h2>
                    <p class="mb-0">Total Amount: <strong>{{ number_format($pendingInvoicesList->sum('amount'), 2) }}</strong></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-danger shadow">
                <div class="card-body text-center">
                    <h4>Rejected</h4>
                    <h2>{{ $rejectedInvoices }}</h2>
                    <p class="mb-0">Total Amount: <strong>{{ number_format($rejectedInvoicesList->sum('amount'), 2) }}</strong></p>
                </div>
            </div>
        </div>
    </div>

    {{-- Approved Invoices --}}
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            Approved Invoices
        </div>
        <div class="card-body">
            @if($approvedInvoicesList->count() > 0)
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
                        @foreach($approvedInvoicesList as $inv)
                            <tr>
                                <td>{{ $inv->id }}</td>
                                <td>{{ $inv->division_code }}</td>
                                <td>{{ $inv->project_name }}</td>
                                <td>{{ $inv->client_name }}</td>
                                <td>{{ number_format($inv->amount, 2) }}</td>
                                <td>{{ $inv->date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No approved invoices found.</p>
            @endif
        </div>
    </div>

    {{-- Pending Invoices --}}
    <div class="card mb-4">
        <div class="card-header bg-warning">
            Pending Invoices
        </div>
        <div class="card-body">
            @if($pendingInvoicesList->count() > 0)
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Department</th>
                            <th>Project</th>
                            <th>Client</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingInvoicesList as $inv)
                            <tr>
                                <td>{{ $inv->id }}</td>
                                <td>{{ $inv->division_code }}</td>
                                <td>{{ $inv->project_name }}</td>
                                <td>{{ $inv->client_name }}</td>
                                <td>{{ number_format($inv->amount, 2) }}</td>
                                <td>{{ $inv->date }}</td>
                                <td>
                                    <a href="{{ route('invoices.approve', $inv->id) }}" class="btn btn-sm btn-success">Approve</a>
                                    <a href="{{ route('invoices.showRejectForm', $inv->id) }}" class="btn btn-sm btn-danger">Reject</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No pending invoices found.</p>
            @endif
        </div>
    </div>

    {{-- Rejected Invoices --}}
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            Rejected Invoices
        </div>
        <div class="card-body">
            @if($rejectedInvoicesList->count() > 0)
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
                        @foreach($rejectedInvoicesList as $inv)
                            <tr>
                                <td>{{ $inv->id }}</td>
                                <td>{{ $inv->division_code }}</td>
                                <td>{{ $inv->project_name }}</td>
                                <td>{{ $inv->client_name }}</td>
                                <td>{{ number_format($inv->amount, 2) }}</td>
                                <td>{{ $inv->date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No rejected invoices found.</p>
            @endif
        </div>
    </div>

</div>
@endsection
