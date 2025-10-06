@extends('layouts.app')
@section('content')
<div class="container">
    <h3>All Users</h3>

    <ul class="list-group">
        @foreach($users as $user)
            <li class="list-group-item">
                <a href="{{ route('salesman-tasks.user', $user->id) }}">
                    {{ $user->name ?? $user->email }}
                </a>
            </li>
        @endforeach
    </ul>
</div>
@endsection
