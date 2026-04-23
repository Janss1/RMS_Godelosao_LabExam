<?php
namespace App\Http\Controllers;
use App\Models\{Order, Menu, Payment};
use Illuminate\Http\Request;

class OrderController extends Controller {
    public function index() {
        $orders = Order::with(['menu', 'user', 'payment'])->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create() {
        $menus = Menu::where('stock', '>', 0)->get();
        return view('orders.create', compact('menus'));
    }

    public function store(Request $request) {
        $request->validate([
            'menu_id'  => 'required|exists:menus,id',
            'quantity' => 'required|numeric|min:0.1',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $totalCost = $request->quantity * $menu->price_per_kilo;

        $order = Order::create([
            'user_id'    => auth()->id(),
            'menu_id'    => $request->menu_id,
            'quantity'   => $request->quantity,
            'total_cost' => $totalCost,
            'status'     => 'Pending',
        ]);

        // Create a default unpaid payment record
        Payment::create([
            'order_id'     => $order->id,
            'amount_given' => 0,
            'balance'      => $totalCost,
            'status'       => 'Unpaid',
        ]);

        return redirect()->route('orders.index')->with('success', 'Order created!');
    }

    public function updateStatus(Request $request, Order $order) {
        $request->validate(['status' => 'required|in:Pending,Processing,Completed']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated!');
    }
}