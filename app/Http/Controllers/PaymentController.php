<?php
namespace App\Http\Controllers;
use App\Models\{Payment, Order};
use Illuminate\Http\Request;

class PaymentController extends Controller {
    public function index() {
        $payments = Payment::with('order.menu')->latest()->get();
        return view('payments.index', compact('payments'));
    }

    public function edit(Payment $payment) {
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment) {
        $request->validate([
            'amount_given' => 'required|numeric|min:0',
        ]);

        $totalCost    = $payment->order->total_cost;
        $amountGiven  = $request->amount_given;
        $balance      = $totalCost - $amountGiven;

        if ($amountGiven <= 0) {
            $status = 'Unpaid';
        } elseif ($amountGiven < $totalCost) {
            $status = 'Partial';
        } else {
            $status  = 'Paid';
            $balance = 0;
        }

        $payment->update([
            'amount_given' => $amountGiven,
            'balance'      => max($balance, 0),
            'status'       => $status,
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment updated!');
    }
}