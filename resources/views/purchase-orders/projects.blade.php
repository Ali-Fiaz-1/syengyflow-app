@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Projects in Department: <span class="text-primary">{{ $dept }}</span></h2>

    <a href="{{ route('purchase-orders.departments') }}" class="btn btn-secondary mb-3">← Back to Departments</a>

    @if($projects->count() > 0)
        <ul class="list-group">
            @foreach($projects as $p)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <a href="{{ route('purchase-orders.projectPurchaseOrders', urlencode($p->project_name)) }}">
                        {{ $p->project_name }}
                    </a>
                    <span class="badge bg-success">View POs</span>
                </li>
            @endforeach
        </ul>
    @else
        <div class="alert alert-warning">No projects found for this department.</div>
    @endif
</div>
@endsection
