<x-app-layout>
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Order Summary</h1>
    <a href="{{ route('orders.create') }}" class="bg-green-500 text-white px-4 py-2 rounded">+ New Order</a>

    @if(session('success'))
        <p class="text-green-600 mt-2">{{ session('success') }}</p>
    @endif

    <table class="w-full mt-4 border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">ID</th>
                <th class="p-2 border">Customer</th>
                <th class="p-2 border">Rice</th>
                <th class="p-2 border">Quantity</th>
                <th class="p-2 border">Total Cost</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td class="p-2 border">{{ $order->id }}</td>
                <td class="p-2 border">{{ $order->user->name }}</td>
                <td class="p-2 border">{{ $order->menu->name }}</td>
                <td class="p-2 border">{{ $order->quantity }} kg</td>
                <td class="p-2 border">₱{{ $order->total_cost }}</td>
                <td class="p-2 border">{{ $order->status }}</td>
                <td class="p-2 border">
                    <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                        @csrf @method('PATCH')
                        <select name="status" class="border p-1 rounded">
                            @foreach(['Pending','Processing','Completed'] as $s)
                                <option value="{{ $s }}" {{ $order->status == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                        <button class="bg-blue-500 text-white px-2 py-1 rounded ml-1">Update</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>