@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">All Departments Summary</h3>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Department</th>
                <th>PO Amount</th>
                <th>Expenses</th>
                <th>Invoices</th>
                <th>Profit / Loss</th>
            </tr>
        </thead>
        <tbody>
            @foreach($deptStats as $dept)
                <tr>
                    <td>{{ $dept['name'] }}</td>
                    <td>{{ number_format($dept['poAmount'], 2) }}</td>
                    <td>{{ number_format($dept['expenseAmount'], 2) }}</td>
                    <td>{{ number_format($dept['invoiceAmount'], 2) }}</td>
                    <td>
                        <strong @if($dept['profitLoss'] < 0) class="text-danger" @else class="text-success" @endif>
                            {{ number_format($dept['profitLoss'], 2) }}
                        </strong>
                    </td>
                </tr>
            @endforeach
            <tr class="table-primary">
                <th>Total</th>
                <th>{{ number_format($totalPO, 2) }}</th>
                <th>{{ number_format($totalExpense, 2) }}</th>
                <th>{{ number_format($totalInvoice, 2) }}</th>
                <th @if($totalProfitLoss < 0) class="text-danger" @else class="text-success" @endif>
                    {{ number_format($totalProfitLoss, 2) }}
                </th>
            </tr>
        </tbody>
    </table>
</div>
@endsection
