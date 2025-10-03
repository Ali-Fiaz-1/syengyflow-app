@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-danger text-white">
            Reject Purchase Order - {{ $po->po_number }}
        </div>
        <div class="card-body">
            <form action="{{ route('purchase-orders.reject', $po->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Reason for Rejection</label>
                    <textarea name="reason" class="form-control" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-danger">Reject PO</button>
                <a href="{{ route('purchase-orders.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
