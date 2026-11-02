@extends('dashboard-sidebar')

@section('title', 'Product Details')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>

<div class="max-w-3xl mx-auto px-6 py-10">
  <div class="bg-white shadow-xl rounded-2xl border border-gray-200">
    <div class="flex justify-between items-center bg-gray-800 text-white px-6 py-4 rounded-t-2xl">
      <h2 class="text-lg font-semibold"><i class="fas fa-box mr-2"></i>Product Details</h2>
      <a href="{{ route('products.index') }}"
         class="bg-gray-100 hover:bg-gray-200 text-gray-900 px-3 py-1.5 rounded-md text-sm font-medium transition">
        <i class="fas fa-arrow-left mr-1"></i> Back
      </a>
    </div>
    <dl class="p-8 grid grid-cols-3 gap-y-4 text-sm">
      <dt class="font-semibold text-gray-600">ID</dt>
      <dd class="col-span-2 text-gray-900">{{ $product->id }}</dd>
      <dt class="font-semibold text-gray-600">Name</dt>
      <dd class="col-span-2 text-gray-900">{{ $product->name }}</dd>
      <dt class="font-semibold text-gray-600">Created</dt>
      <dd class="col-span-2 text-gray-900">{{ optional($product->created_at)->format('d M Y, H:i') }}</dd>
      <dt class="font-semibold text-gray-600">Last updated</dt>
      <dd class="col-span-2 text-gray-900">{{ optional($product->updated_at)->format('d M Y, H:i') }}</dd>
    </dl>
    @can('product-edit')
      <div class="px-8 pb-8">
        <a href="{{ route('products.edit', $product->id) }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">Edit Product</a>
      </div>
    @endcan
  </div>
</div>
@endsection
