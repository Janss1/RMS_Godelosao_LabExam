<x-app-layout>
<div class="p-6 max-w-lg mx-auto">
    <h1 class="text-2xl font-bold mb-4">Create Order</h1>

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Rice Product</label>
            <select name="menu_id" id="menu_select" class="w-full border p-2 rounded" required>
                <option value="">-- Select Rice --</option>
                @foreach($menus as $menu)
                    <option value="{{ $menu->id }}" data-price="{{ $menu->price_per_kilo }}">
                        {{ $menu->name }} - ₱{{ $menu->price_per_kilo }}/kg
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Quantity (kg)</label>
            <input type="number" name="quantity" id="quantity" step="0.1" min="0.1"
                   class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Total Cost:</label>
            <p id="total_display" class="text-xl font-bold text-green-600">₱0.00</p>
        </div>

        <button class="bg-green-500 text-white px-6 py-2 rounded">Place Order</button>
    </form>
</div>

<script>
    // Auto-calculate total cost
    const menuSelect = document.getElementById('menu_select');
    const quantityInput = document.getElementById('quantity');
    const totalDisplay = document.getElementById('total_display');

    function updateTotal() {
        const price = parseFloat(menuSelect.selectedOptions[0]?.dataset.price || 0);
        const qty = parseFloat(quantityInput.value || 0);
        totalDisplay.textContent = '₱' + (price * qty).toFixed(2);
    }

    menuSelect.addEventListener('change', updateTotal);
    quantityInput.addEventListener('input', updateTotal);
</script>
</x-app-layout>