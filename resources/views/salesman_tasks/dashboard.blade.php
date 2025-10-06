@extends('layouts.app')
@section('content')
<div class="container">
    <h3>All Tasks Dashboard</h3>

    @foreach($tasks as $task)
        <div class="card mb-3 p-3">
            <h5>{{ $task->title }}</h5>
            <p>{{ $task->description }}</p>
            <p><strong>Duration:</strong> {{ $task->start_date }} → {{ $task->end_date }}</p>

            <h6>Assigned Users Progress:</h6>
            @php
                $totalTasks = count($task->tasks ?? []);
            @endphp

            @foreach($task->assigned_to as $userId)
                @php
                    $user = \App\Models\User::find($userId);
                    $progress = $task->progresses->where('user_id', $userId)->last();
                    $completed = $progress ? count(array_filter($progress->task_completion ?? [])) : 0;
                    $percent = $totalTasks > 0 ? round(($completed / $totalTasks) * 100, 2) : 0;
                @endphp

                <div class="border p-2 mb-2">
                    <strong>User:</strong> {{ $user->name ?? $user->email }} <br>
                    <strong>Progress:</strong> {{ $percent }}%

                    <div class="progress mb-1" style="height:15px;">
                        <div class="progress-bar" role="progressbar" style="width: {{ $percent }}%;">
                            {{ $percent }}%
                        </div>
                    </div>

                    <ul>
                        @foreach(($task->tasks ?? []) as $key => $t)
                            <li>
                                {{ $t }} - 
                                @if($progress && isset($progress->task_completion[$key]) && $progress->task_completion[$key])
                                    <span class="text-success">Done</span>
                                @else
                                    <span class="text-danger">Pending</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>

                    <strong>Comment:</strong> {{ $progress->comment ?? '-' }}
                </div>
            @endforeach
        </div>
    @endforeach
</div>
@endsection
