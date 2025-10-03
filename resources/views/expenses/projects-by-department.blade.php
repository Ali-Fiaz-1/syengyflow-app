@extends('layouts.app')
@section('content')

<div class="card">
    <h2>Projects - Department: {{ $department }}</h2>
    <a class="btn" href="{{ route('expenses.index') }}">Back</a>

    <table class="mt">
        <thead>
            <tr>
                <th>Project</th>
                <th>Total Expense</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projects as $project)
                <tr>
                    <td>{{ $project->project_name }}</td>
                    <td>{{ number_format($project->total_amount, 2) }}</td>
                    <td>
                        <a class="btn-sec btn" 
                           href="{{ route('expenses.byProject', [$department, $project->project_name]) }}">
                           View Expenses
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">No projects found for this department.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
