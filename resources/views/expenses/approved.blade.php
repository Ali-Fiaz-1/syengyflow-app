<!-- resources/views/expenses/approved.blade.php -->

@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Expense Approved</h2>
    <p>Expense <strong>{{ $expense->tracking_number }}</strong> has been approved successfully.</p>
    <ul>
        <li>Employee: {{ $expense->employee->name }}</li>
        <li>Amount: {{ $expense->amount }}</li>
        <li>Category: {{ $expense->category }}</li>
        <li>Date: {{ $expense->date }}</li>
    </ul>
    <a href="{{ route('expenses.index') }}" class="btn btn-primary">Back to Expenses</a>
</div>
@endsection
