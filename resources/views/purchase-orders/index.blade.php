@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Stats Section --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-bg-primary shadow">
                <div class="card-body text-center">
                    <h4>Total POs</h4>
                    <h2>{{ $totalPOs }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success shadow">
                <div class="card-body text-center">
                    <h4>Approved</h4>
                    <h2>{{ $approvedPOs }}</h2>
                    <p class="mb-0">Total Amount: <strong>{{ number_format($approvedPOsList->sum('amount'), 2) }}</strong></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-warning shadow">
                <div class="card-body text-center">
                    <h4>Pending</h4>
                    <h2>{{ $pendingPOs }}</h2>
                    <p class="mb-0">Total Amount: <strong>{{ number_format($pendingPOsList->sum('amount'), 2) }}</strong></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-danger shadow">
                <div class="card-body text-center">
                    <h4>Rejected</h4>
                    <h2>{{ $rejectedPOs }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Approved Purchase Orders --}}
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            Approved Purchase Orders
        </div>
        <div class="card-body">
            @if($approvedPOsList->count() > 0)
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>PO Number</th>
                            <th>Department</th>
                            <th>Project</th>
                            <th>Client</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($approvedPOsList as $po)
                            <tr>
                                <td>{{ $po->po_number }}</td>
                                <td>{{ $po->department }}</td>
                                <td>{{ $po->project_name }}</td>
                                <td>{{ $po->client_name }}</td>
                                <td>{{ number_format($po->amount, 2) }}</td>
                                <td>{{ $po->po_date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No approved POs found.</p>
            @endif
        </div>
    </div>

    {{-- Pending Purchase Orders --}}
    <div class="card mb-4">
        <div class="card-header bg-warning">
            Pending Purchase Orders
        </div>
        <div class="card-body">
            @if($pendingPOsList->count() > 0)
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Department</th>
                            <th>Project</th>
                            <th>Client</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingPOsList as $po)
                            <tr>
                                <td>{{ $po->department }}</td>
                                <td>{{ $po->project_name }}</td>
                                <td>{{ $po->client_name }}</td>
                                <td>{{ number_format($po->amount, 2) }}</td>
                                <td>{{ $po->po_date }}</td>
                                <td>
                                    <a href="{{ route('purchase-orders.approve', $po->id) }}" class="btn btn-sm btn-success">Approve</a>
                                    <a href="{{ route('purchase-orders.showRejectForm', $po->id) }}" class="btn btn-sm btn-danger">Reject</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No pending POs found.</p>
            @endif
        </div>
    </div>

    {{-- Rejected Purchase Orders --}}
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            Rejected Purchase Orders
        </div>
        <div class="card-body">
            @if($rejectedPOsList->count() > 0)
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Department</th>
                            <th>Project</th>
                            <th>Client</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rejectedPOsList as $po)
                            <tr>
                                <td>{{ $po->department }}</td>
                                <td>{{ $po->project_name }}</td>
                                <td>{{ $po->client_name }}</td>
                                <td>{{ number_format($po->amount, 2) }}</td>
                                <td>{{ $po->po_date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No rejected POs found.</p>
            @endif
        </div>
    </div>

</div>
@endsection
