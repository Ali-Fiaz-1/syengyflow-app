@extends('layouts.app')

@section('content')
<div class="container mt-4">
<div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4><i class="fas fa-edit"></i> Edit Target</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('targets.update', $target->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Employee</label>
                    <select name="employee_id" class="form-control" required>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" 
                                {{ $user->id == $target->employee_id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label>Division</label>
                        <input type="text" name="division" class="form-control" 
                               value="{{ $target->division }}" required>
                    </div>
                    <div class="col-md-3">
                        <label>Total Target</label>
                        <input type="number" name="total_target" class="form-control" 
                               value="{{ $target->total_target }}" required>
                    </div>
                    <div class="col-md-3">
                        <label>Obtained Target</label>
                        <input type="number" name="obtain_target" class="form-control" 
                               value="{{ $target->obtain_target }}" required>
                    </div>
                    <div class="col-md-3">
                        <label>Unit</label>
                        <input type="text" name="unit" class="form-control" 
                               value="{{ $target->unit }}">
                    </div>
                </div>

                {{-- ✅ Added Start and End Dates --}}
                <div class="row g-3 mt-3">
                    <div class="col-md-6">
                        <label>Start Date</label>
                        <input type="date" name="start_date" class="form-control"
                               value="{{ $target->start_date }}" required>
                    </div>
                    <div class="col-md-6">
                        <label>End Date</label>
                        <input type="date" name="end_date" class="form-control"
                               value="{{ $target->end_date }}" required>
                    </div>
                </div>

                <div class="mt-3">
                    <label>Comment</label>
                    <textarea name="comment" class="form-control">{{ $target->comment }}</textarea>
                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Update Target
                    </button>
                    <a href="{{ route('targets.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
