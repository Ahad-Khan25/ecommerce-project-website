<?php

// ============================================================
// app/Http/Controllers/Admin/OrderAdminController.php
// ============================================================

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
 
class OrderAdminController extends Controller
{
    // public function __construct() { $this->middleware(['auth','admin']); }
 
    public function index(Request $request)
    {
        $query = Order::with('user');
        if ($request->filled('status')) $query->where('order_status', $request->status);
        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%'.$request->search.'%')
                  ->orWhereHas('user', fn($q) => $q->where('name','like','%'.$request->search.'%'));
        }
        $orders = $query->latest()->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }
 
    public function show(Order $order)
    {
        $order->load('user','items.product','payment');
        return view('admin.orders.show', compact('order'));
    }
 
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status'   => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'required|in:pending,paid,failed,refunded',
        ]);
        $order->update([
            'order_status'   => $request->order_status,
            'payment_status' => $request->payment_status,
        ]);
        if ($order->payment) {
            $order->payment->update(['payment_status' => $request->payment_status]);
        }
        return back()->with('success', 'Order status updated.');
    }
}
