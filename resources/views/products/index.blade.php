@extends('dashboard-sidebar')

@section('title', 'Products')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>

<div class="container mx-auto px-6 py-10">
  @if (session('success'))
    <div class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3">{{ session('success') }}</div>
  @endif

  <div class="bg-white shadow-lg rounded-2xl overflow-hidden">
    <div class="bg-gray-800 text-white px-6 py-4 flex justify-between items-center">
      <h2 class="text-xl font-semibold"><i class="fas fa-box mr-2"></i>Products</h2>
      @can('product-create')
        <a href="{{ route('products.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
          <i class="fas fa-plus mr-1"></i> Create Product
        </a>
      @endcan
    </div>

    <div class="p-6 overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-gray-700 uppercase text-sm">
          <tr>
            <th class="py-3 px-4 text-left border-b">ID</th>
            <th class="py-3 px-4 text-left border-b">Name</th>
            <th class="py-3 px-4 text-left border-b">Created</th>
            <th class="py-3 px-4 text-left border-b">Actions</th>
          </tr>
        </thead>
        <tbody class="text-gray-800">
          @forelse ($product as $item)
            <tr class="hover:bg-gray-50 border-b">
              <td class="py-3 px-4">{{ $item->id }}</td>
              <td class="py-3 px-4 font-medium">{{ $item->name }}</td>
              <td class="py-3 px-4 text-sm text-gray-500">{{ optional($item->created_at)->format('d M Y') }}</td>
              <td class="py-3 px-4">
                <div class="flex flex-wrap gap-2">
                  <a href="{{ route('products.show', $item->id) }}"
                     class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-md text-xs font-medium transition">Show</a>
                  @can('product-edit')
                    <a href="{{ route('products.edit', $item->id) }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-md text-xs font-medium transition">Edit</a>
                  @endcan
                  @can('product-delete')
                    <form action="{{ route('products.destroy', $item->id) }}" method="POST"
                          onsubmit="return confirm('Delete this product?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit"
                              class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md text-xs font-medium transition">Delete</button>
                    </form>
                  @endcan
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="py-8 text-center text-gray-500">No products yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
