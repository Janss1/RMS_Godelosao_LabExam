<x-app-layout>
<div class="p-6 max-w-lg mx-auto">
    <h1 class="text-2xl font-bold mb-4">Process Payment</h1>

    <div class="bg-gray-100 p-4 rounded mb-4">
        <p><strong>Order ID:</strong> #{{ $payment->order->id }}</p>
        <p><strong>Rice:</strong> {{ $payment->order->menu->name }}</p>
        <p><strong>Quantity:</strong> {{ $payment->order->quantity }} kg</p>
        <p class="text-lg font-bold mt-2">Total Cost: ₱{{ $payment->order->total_cost }}</p>
        <p>Current Balance: ₱{{ $payment->balance }}</p>
        <p>Payment Status: {{ $payment->status }}</p>
    </div>

    <form action="{{ route('payments.update', $payment) }}" method="POST">
        @csrf @method('PATCH')
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Amount Given (₱)</label>
            <input type="number" name="amount_given" step="0.01" min="0"
                   value="{{ $payment->amount_given }}"
                   class="w-full border p-2 rounded" required>
            @error('amount_given') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Live change calculator --}}
        <div class="bg-green-50 p-3 rounded mb-4">
            <p class="font-semibold">Change: <span id="change_display" class="text-green-600">₱0.00</span></p>
        </div>

        <button class="bg-green-500 text-white px-6 py-2 rounded">Submit Payment</button>
        <a href="{{ route('payments.index') }}" class="ml-4 text-gray-500">Cancel</a>
    </form>
</div>

<script>
    const amountInput = document.querySelector('input[name="amount_given"]');
    const totalCost = {{ $payment->order->total_cost }};

    amountInput.addEventListener('input', function () {
        const change = parseFloat(this.value || 0) - totalCost;
        document.getElementById('change_display').textContent = '₱' + (change > 0 ? change.toFixed(2) : '0.00');
    });
</script>
</x-app-layout>