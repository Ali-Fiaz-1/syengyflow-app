<!-- resources/views/purchase-orders/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-file-purchase-order me-2"></i>Create Purchase Order</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('purchase-orders.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-3">
                            <!-- Department Selection -->
                            <div class="col-md-6">
                                <label class="form-label">Department / Division <span class="text-danger">*</span></label>
                                <select class="form-select" name="department" required>
                                    <option value="">Select Department</option>
                                    @foreach($departments as $key => $value)
                                        <option value="{{ $key }}" {{ old('department') == $key ? 'selected' : '' }}>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- PO Number (Auto-generated) -->
                            <div class="col-md-6">
                                <label class="form-label">PO Number</label>
                                <input type="text" class="form-control bg-light" value="Auto-generated" readonly>
                                <small class="text-muted">Format: YYYY-MM-DD-001</small>
                            </div>

                            <!-- Project Name -->
                            <div class="col-md-6">
                                <label class="form-label">Project Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="project_name" value="{{ old('project_name') }}" required>
                                @error('project_name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Client Name -->
                            <div class="col-md-6">
                                <label class="form-label">Client Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="client_name" value="{{ old('client_name') }}" required>
                                @error('client_name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Dates -->
                            <div class="col-md-6">
                                <label class="form-label">PO Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="po_date" value="{{ old('po_date', date('Y-m-d')) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Expected Delivery Date</label>
                                <input type="date" class="form-control" name="expected_delivery_date" value="{{ old('expected_delivery_date') }}">
                            </div>

                            <!-- Amount -->
                            <div class="col-md-6">
                                <label class="form-label">Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">PKR</span>
                                    <input type="number" step="0.01" class="form-control" name="amount" value="{{ old('amount') }}" required>
                                </div>
                            </div>
<div class="col-md-6">
    <label class="form-label">Your Email <span class="text-danger">*</span></label>
    <input type="email" class="form-control" name="user_email" value="{{ old('user_email') }}" required>
    @error('user_email')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>
                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
                            </div>

                            <!-- Notes -->
                            <div class="col-12">
                                <label class="form-label">Notes</label>
                                <textarea class="form-control" name="notes" rows="2">{{ old('notes') }}</textarea>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Create Purchase Order
                                </button>
                                <a href="{{ route('purchase-orders.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-list me-2"></i>View All POs
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection