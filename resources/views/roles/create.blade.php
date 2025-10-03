

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('roles') }}</div>

                <div class="card-body "style='display:flex; justify-content:center;align-items:center; flex-direction:column;'>
                  <a href="{{route('roles.index')}}">
                  <button class='btn btn-success mb-3' style='position:absolute; left:2px;'>Back</button>

                  </a>
                 <form action="{{ route('roles.store') }}" method="POST">
    @csrf
    <label>Name:</label>
    <input type="text" name="name" required><br>

    <label>Permissions:</label><br>
    @foreach ($permissions as $permission)
        <div>
         <input type="checkbox" name="permissions[]" value="{{ $permission->id }}">

            {{ $permission->name }}
        </div>
    @endforeach

    <button type="submit">Submit</button>
</form>



                </div>
            </div>
        </div>
    </div>
</div>
@endsection
