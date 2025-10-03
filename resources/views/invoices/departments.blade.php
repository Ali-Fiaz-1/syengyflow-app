@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Invoices by Department</h2>

    @if(count($stats) > 0)
        <div class="row">
            @foreach($stats as $d)
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('invoices.projects', $d['code']) }}">
                                    {{ $d['name'] }}
                                </a>
                            </h5>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Total Invoices</span>
                                    <span class="fw-bold">{{ $d['totalInvoices'] }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Approved</span>
                                    <span class="text-success fw-bold">{{ $d['approved'] }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Pending</span>
                                    <span class="text-warning fw-bold">{{ $d['pending'] }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Rejected</span>
                                    <span class="text-danger fw-bold">{{ $d['rejected'] }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Total Amount</span>
                                    <span class="fw-bold">Rs. {{ number_format($d['totalAmount'], 2) }}</span>
                                </li>
                            </ul>
                            <div class="mt-3 text-end">
                                <a href="{{ route('invoices.projects', $d['code']) }}" class="btn btn-primary btn-sm">
                                    View Projects
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">No departments found.</div>
    @endif
</div>
@endsection
