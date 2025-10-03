@extends('layouts.app')
@section('content')

<div class="card">
    <h2>Expenses - Department: {{ $department }}</h2>
    <a class="btn" href="{{ route('expenses.index') }}">Back to All Expenses</a>

    <table class="mt">
        <thead>
            <tr>
                <th>Employee</th>
                <th>Project</th>
                <th>Client</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Bill Status</th>
                <th>Mode of Payment</th>
            </tr>
        </thead>
        <tbody>
        @forelse($expenses as $expense)
    <tr>
        <td>{{ $expense->employee->name }}</td>
        <td>{{ $expense->project_name }}</td>
        <td>{{ $expense->client_name ?? 'N/A' }}</td>
        <td>{{ number_format($expense->amount,2) }}</td>
        <td>{{ $expense->date }}</td>
        <td>{{ $expense->bill_status }}</td>
        <td>{{ $expense->mode_of_payment }}</td>
    </tr>
@empty
    <tr><td colspan="7">No expenses in this department.</td></tr>
@endforelse
        </tbody>
    </table>
</div>

@endsection
