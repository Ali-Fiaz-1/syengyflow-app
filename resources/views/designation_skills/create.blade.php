@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Assign Knowledge of Skill</h3>
    @include('ai-form-helper', ['formType' => 'skill'])

    <form action="{{ route('designation_skills.store') }}" method="POST">
        @csrf
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="font-weight-bold">Select Division *</label>
                <select name="division" class="form-control" required>
                    <option value="">Select Division</option>
                    @foreach($divisions as $division)
                        <option value="{{ $division }}">{{ $division }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="font-weight-bold">Select Employee *</label>
                <select name="employee_id" class="form-control" required>
                    <option value="">Select Employee</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="font-weight-bold">Designation *</label>
                <input type="text" name="designation" class="form-control" placeholder="e.g., Sales Executive" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Knowledge Percentage *</label>
                <input type="number" name="knowledge_percentage" class="form-control" placeholder="e.g., 85" required>
            </div>
            <div class="col-md-6">
                <label>Comment</label>
                <textarea name="comment" class="form-control" rows="2" placeholder="Optional remarks..."></textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Save Record</button>
    </form>
</div>
@endsection
