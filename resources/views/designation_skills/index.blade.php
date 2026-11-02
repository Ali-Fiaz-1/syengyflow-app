@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>All Designation Skills</h3>

    {{-- Filter Form --}}
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="employee_id" class="form-select">
                <option value="">All Employees</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('employee_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <input type="month" name="month" class="form-control" value="{{ request('month') }}">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1">Filter</button>
            
        </div>
    </form>

    {{-- Summary by Month --}}
    @foreach($monthlySummary as $month => $summary)
        @php $monthName = \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y'); @endphp
        <div class="alert alert-info">
            <strong>{{ $monthName }}</strong> — Avg Knowledge: {{ $summary['average'] }}% ({{ $summary['count'] }} records)
        </div>

        <table class="table table-bordered mb-4">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>Employee</th>
                    <th>Division</th>
                    <th>Designation</th>
                    <th>Knowledge %</th>
                    <th>Comment</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($skills->filter(fn($s) => $s->created_at->format('Y-m') == $month) as $skill)
                    <tr>
                        <td>{{ $skill->created_at->format('d M Y') }}</td>
                        <td>{{ $skill->employee_name }}</td>
                        <td>{{ $skill->division }}</td>
                        <td>{{ $skill->designation }}</td>
                        <td>{{ number_format($skill->knowledge_percentage, 2) }}%</td>
                        <td>{{ $skill->comment }}</td>
                         <td>
                    <a href="{{ route('designation_skills.edit', $skill->id) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>

                    <form action="{{ route('designation_skills.destroy', $skill->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this record?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" type="submit">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </td>
                    </tr>
                    
                @endforeach
            </tbody>
        </table>
    @endforeach

    @if($skills->isEmpty())
        <div class="alert alert-warning">No records found.</div>
    @endif
</div>
@endsection
