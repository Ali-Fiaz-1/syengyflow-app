


<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'syergyflow  Dashboard')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
</head>

@extends('dashboard-sidebar')

@section('title', 'Purchase Orders by Department')

@section('content')

<div class="container mx-auto px-6 py-10">
  <div class="bg-white shadow-lg rounded-2xl overflow-hidden">
    
    <!-- Header -->
    <div class="bg-gray-800 text-white px-6 py-4 flex justify-between items-center">
      <h2 class="text-xl font-semibold">Roles</h2>
      <a href="{{ route('roles.create') }}">
        <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
          Create Role
        </button>
      </a>
    </div>

    <!-- Table Section -->
    <div class="p-6 overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-gray-700 uppercase text-sm">
          <tr>
            <th class="py-3 px-4 text-left border-b">ID</th>
            <th class="py-3 px-4 text-left border-b">Name</th>
            <th class="py-3 px-4 text-left border-b">Actions</th>
          </tr>
        </thead>
        <tbody class="text-gray-800">
          @foreach($roles as $role)
          <tr class="hover:bg-gray-50 border-b">
            <td class="py-3 px-4">{{ $role->id }}</td>
            <td class="py-3 px-4 font-medium">{{ $role->name }}</td>
            <td class="py-3 px-4">
              <div class="flex flex-wrap gap-2">
                <a href="{{ route('roles.edit', $role->id) }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-md text-xs font-medium transition">
                  Edit
                </a>
                <a href="{{ route('roles.show', $role->id) }}" 
                   class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-md text-xs font-medium transition">
                  Show
                </a>
                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Are you sure to delete this role?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" 
                          class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md text-xs font-medium transition">
                    Delete
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

  </div>
</div>


@endsection




