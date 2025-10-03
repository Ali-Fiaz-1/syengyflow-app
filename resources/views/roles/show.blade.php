

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Roles') }}</div>

                <div class="card-body "style='display:flex;flex-direction:column;gap:3px'>
                  <a href="{{route('roles.index')}}">
                  <button class='btn btn-success mb-' style='position:absolute;margin-bottom:30px; left:2px;'>Back</button>

                  </a>
                      <div class="class" style='margin-top:80px'>
                        <p><strong>Name:</strong>{{ $role->name }} </p>

<div class="CLASS" style='color:black; margin-top:3vw;'>
     @foreach($role->permissions as $permission)
    <div>
        <label>{{ $permission->name }}</label>
    </div>
@endforeach

</div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
