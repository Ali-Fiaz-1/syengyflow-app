

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Roles') }}</div>

                <div class="card-body "style='display:flex; justify-content:center;align-items:center; flex-direction:column;'>
                  <a href="{{route('roles.index')}}">
                  <button class='btn btn-success mb-3' style='position:absolute; left:2px;'>Back</button>

                  </a>
                  <form action="{{route('roles.update',$role->id)}}" style=' border:1px solid black; border-radius:10px; width:300px; padding:3vw; color:white;' method='POST'>
                    @csrf 
                    @method('PUT')
            <h1 style='checkbox-center; color:black;'>Create Form</h1>
<label for="name">Name:</label> <br>
      <input type="text" name="name" id="" placeholder='Enter Name' style='width:full margin-top:1vw; padding:.2vw;' value="{{$role->name}}">
    
    

<button class='btn btn-success' style='background:green; color:white; margin-top:10px; padding:.6vw 2vw;' >submit</button>     

<div class="CLASS" style='color:black; margin-top:3vw;'>
     @foreach($permissions as $permission)
    <div>
        <label>{{ $permission->name }}</label>
        <input type="checkbox" name="permissions[]" 
               value="{{ $permission->id }}" 
               {{ $role->permissions->contains($permission) ? 'checked' : '' }}>
    </div>
@endforeach

</div>
</form>


                </div>
            </div>
        </div>
    </div>
</div>
@endsection
