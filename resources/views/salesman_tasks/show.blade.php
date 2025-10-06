@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Task Details: {{ $task->name }}</h2>
    <p><strong>Description:</strong> {{ $task->description }}</p>
    <p><strong>Assigned To:</strong> 
        @foreach($task->assigned_to as $userId)
            {{ \App\Models\User::find($userId)->name ?? 'N/A' }}@if(!$loop->last), @endif
        @endforeach
    </p>
    <h4>Progress</h4>
    <ul>
        @foreach($task->progresses as $progress)
            <li>{{ $progress->user->name ?? 'N/A' }} - {{ $progress->percentage }}%</li>
        @endforeach
    </ul>
</div>
@endsection
