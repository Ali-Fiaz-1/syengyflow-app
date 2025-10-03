@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Purchase Orders for Project: {{ $decodedProject }}</h3>

    @if($purchaseOrders->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>PO Number</th>
                    <th>PO Date</th>
                    <th>Vendor</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchaseOrders as $po)
                    <tr>
                        <td>{{ $po->po_number }}</td>
                        <td>{{ $po->po_date }}</td>
                        <td>{{ $po->vendor }}</td>
                        <td>{{ number_format($po->amount, 2) }}</td>
                        <td>{{ ucfirst($po->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            <strong>Total PO Amount: {{ number_format($totalAmount, 2) }}</strong>
        </div>
    @else
        <p>No purchase orders found for this project.</p>
    @endif

    <div class="mt-3">
        <a href="{{ route('purchase-orders.projectsByDepartment', $purchaseOrders->first()->department ?? '') }}" class="btn btn-secondary">
            ← Back to Projects
        </a>
    </div>
</div>
@endsection
