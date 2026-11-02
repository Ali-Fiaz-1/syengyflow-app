{{-- Shared product form. Expects $action, $method ('POST' or 'PUT'), optional $product. --}}
<form action="{{ $action }}" method="POST" class="space-y-6">
  @csrf
  @if ($method !== 'POST')
    @method($method)
  @endif

  <div>
    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Product Name</label>
    <input type="text" id="name" name="name" required maxlength="255"
           value="{{ old('name', $product->name ?? '') }}" placeholder="Enter product name"
           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none @error('name') border-red-500 @enderror">
    @error('name')
      <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
  </div>

  <div class="flex justify-end gap-3">
    <a href="{{ route('products.index') }}"
       class="bg-gray-100 hover:bg-gray-200 text-gray-900 px-4 py-2 rounded-lg text-sm font-medium transition">Cancel</a>
    <button type="submit"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
      {{ $method === 'POST' ? 'Create Product' : 'Save Changes' }}
    </button>
  </div>
</form>
