@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Invoice Action</h2>

    <p><strong>Employee:</strong> {{ $invoice->employee_name }}</p>
    <p><strong>Project:</strong> {{ $invoice->project_name }}</p>
    <p><strong>Client:</strong> {{ $invoice->client_name ?? 'N/A' }}</p>
    <p><strong>Amount:</strong> {{ number_format($invoice->amount, 2) }}</p>
    <p><strong>Payment Mode:</strong> {{ $invoice->mode_of_payment }}</p>

    <div class="d-flex gap-3 mt-3">
        <!-- Approve Form -->
        <form action="{{ route('invoices.approve', $invoice->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success">Approve Invoice</button>
        </form>

        <!-- Reject Form -->
        <form action="{{ route('invoices.reject', $invoice->id) }}" method="POST">
            @csrf
            <input type="text" name="reason" placeholder="Rejection Reason" required>
            <button type="submit" class="btn btn-danger">Reject Invoice</button>
        </form>
    </div>
</div>
@endsection
