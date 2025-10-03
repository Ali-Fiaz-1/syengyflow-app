@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Roles') }}</div>

                <div class="card-body">
                  <a href="{{route('roles.create')}}">
                  <button class='btn btn-success mb-5'>create Roles</button>

                  </a>
                 <table class='table table-striped table-bordered'>
<tr>
      <th>id</th>
      <th>name</th>
      <th>Action</th>
      
     
</tr>
@foreach($roles as $roles)
<tr>
    <td>{{ $roles->id }}</td>
    <td>{{ $roles->name }}</td>
   
    <td style='display:flex; gap:3px;'>
        <a href="{{ route('roles.edit', $roles->id) }}" class="btn btn-primary" style="width:100px;">Edit</a>
        <a href="{{ route('roles.show', $roles->id) }}" class="btn primary" style="width:100px; background:green; color:white;">Show</a>
        <form action="{{ route('roles.destroy', $roles->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" style="width:100px;">Delete</button>
        </form>
    </td>
        
</tr>
@endforeach

                 </table>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
