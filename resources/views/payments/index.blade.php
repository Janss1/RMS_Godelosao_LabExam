<x-app-layout>
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Payment History</h1>

    @if(session('success'))
        <p class="text-green-600 mb-2">{{ session('success') }}</p>
    @endif

    <table class="w-full mt-4 border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Order ID</th>
                <th class="p-2 border">Rice</th>
                <th class="p-2 border">Total Cost</th>
                <th class="p-2 border">Amount Given</th>
                <th class="p-2 border">Balance</th>
                <th class="p-2 border">Change</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $payment)
            <tr>
                <td class="p-2 border">#{{ $payment->order->id }}</td>
                <td class="p-2 border">{{ $payment->order->menu->name }}</td>
                <td class="p-2 border">₱{{ $payment->order->total_cost }}</td>
                <td class="p-2 border">₱{{ $payment->amount_given }}</td>
                <td class="p-2 border">₱{{ $payment->balance }}</td>
                <td class="p-2 border">
                    @php $change = $payment->amount_given - $payment->order->total_cost; @endphp
                    ₱{{ $change > 0 ? number_format($change, 2) : '0.00' }}
                </td>
                <td class="p-2 border">
                    <span class="px-2 py-1 rounded text-white text-sm
                        {{ $payment->status == 'Paid' ? 'bg-green-500' : ($payment->status == 'Partial' ? 'bg-yellow-500' : 'bg-red-500') }}">
                        {{ $payment->status }}
                    </span>
                </td>
                <td class="p-2 border">
                    @if($payment->status !== 'Paid')
                        <a href="{{ route('payments.edit', $payment) }}" class="text-blue-500">Process</a>
                    @else
                        <span class="text-gray-400">Done</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>