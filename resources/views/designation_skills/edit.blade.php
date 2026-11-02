@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Designation Skill</h3>

    <form action="{{ route('designation_skills.update', $skill->id) }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Division</label>
            <select name="division" class="form-select" required>
                @foreach($divisions as $division)
                    <option value="{{ $division }}" {{ $skill->division == $division ? 'selected' : '' }}>
                        {{ $division }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Employee</label>
            <select name="employee_id" class="form-select" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $skill->employee_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Designation</label>
            <input type="text" name="designation" class="form-control" value="{{ $skill->designation }}" required>
        </div>

        <div class="mb-3">
            <label>Knowledge Percentage</label>
            <input type="number" name="knowledge_percentage" class="form-control"
                   value="{{ $skill->knowledge_percentage }}" min="0" max="100" required>
        </div>

        <div class="mb-3">
            <label>Comment</label>
            <textarea name="comment" class="form-control">{{ $skill->comment }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('designation_skills.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
