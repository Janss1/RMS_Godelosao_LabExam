<x-app-layout>
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Rice Menu</h1>
    <a href="{{ route('menus.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Add Rice</a>

    @if(session('success'))
        <p class="text-green-600 mt-2">{{ session('success') }}</p>
    @endif

    <table class="w-full mt-4 border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Category</th>
                <th class="p-2 border">Price/Kilo</th>
                <th class="p-2 border">Stock</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $menu)
            <tr>
                <td class="p-2 border">{{ $menu->name }}</td>
                <td class="p-2 border">{{ $menu->category }}</td>
                <td class="p-2 border">₱{{ $menu->price_per_kilo }}</td>
                <td class="p-2 border">{{ $menu->stock }} kg</td>
                <td class="p-2 border">
                    <a href="{{ route('menus.edit', $menu) }}" class="text-blue-500">Edit</a>
                    <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Delete this?')" class="text-red-500 ml-2">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>