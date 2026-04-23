<x-app-layout>
<div class="p-6 max-w-lg mx-auto">
    <h1 class="text-2xl font-bold mb-4">Edit Rice Product</h1>

    <form action="{{ route('menus.update', $menu) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Name</label>
            <input type="text" name="name" value="{{ $menu->name }}" class="w-full border p-2 rounded" required>
            @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Category</label>
            <input type="text" name="category" value="{{ $menu->category }}" class="w-full border p-2 rounded" required>
            @error('category') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Price per Kilo (₱)</label>
            <input type="number" name="price_per_kilo" value="{{ $menu->price_per_kilo }}" step="0.01" min="0" class="w-full border p-2 rounded" required>
            @error('price_per_kilo') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Stock (kg)</label>
            <input type="number" name="stock" value="{{ $menu->stock }}" min="0" class="w-full border p-2 rounded" required>
            @error('stock') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>
        <button class="bg-yellow-500 text-white px-6 py-2 rounded">Update Product</button>
        <a href="{{ route('menus.index') }}" class="ml-4 text-gray-500">Cancel</a>
    </form>
</div>
</x-app-layout>