@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Expense Rejected</h2>
    <p>The expense has been rejected and the employee has been notified.</p>
    <a href="{{ route('expenses.index') }}" class="btn btn-primary mt-4">Back to Expenses</a>
</div>
@endsection
