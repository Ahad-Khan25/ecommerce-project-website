<?php
 
// ============================================================
// app/Http/Controllers/ShippingController.php
// ============================================================

namespace App\Http\Controllers;

use App\Models\ShippingRequest;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShippingController extends Controller
{
    public function index()
    {
        $shipments = ShippingRequest::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('shipping.index', compact('shipments'));
    }

    public function create()
    {
        // Only show delivered orders that haven't been shipped yet
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->where('order_status', 'delivered')
            ->whereDoesntHave('shippingRequest')
            ->get();

        // If no delivered orders, show all paid orders
        if ($orders->isEmpty()) {
            $orders = Order::with('items.product')
                ->where('user_id', Auth::id())
                ->whereIn('order_status', ['processing', 'delivered'])
                ->get();
        }

        return view('shipping.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'            => 'required|exists:orders,id',
            'recipient_name'      => 'required|string|max:255',
            'recipient_phone'     => 'required|string|max:20',
            'destination_address' => 'required|string',
            'destination_city'    => 'required|string|max:100',
        ]);

        // Make sure the order belongs to this user
        $order = Order::where('id', $request->order_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $user = Auth::user();

        $shippingCost = $this->calculateShippingCost(
            $user->city ?? 'Peshawar',
            $request->destination_city
        );

        $shipment = ShippingRequest::create([
            'user_id'             => Auth::id(),
            'order_id'            => $order->id,
            'tracking_number'     => ShippingRequest::generateTrackingNumber(),
            'sender_name'         => $user->name,
            'sender_phone'        => $user->phone ?? '',
            'pickup_address'      => $user->address ?? '',
            'pickup_city'         => $user->city ?? 'Peshawar',
            'recipient_name'      => $request->recipient_name,
            'recipient_phone'     => $request->recipient_phone,
            'destination_address' => $request->destination_address,
            'destination_city'    => $request->destination_city,
            'package_description' => $order->items->map(fn($i) => $i->product_title)->join(', '),
            'declared_value'      => $order->total_price,
            'shipping_cost'       => $shippingCost,
            'shipment_status'     => 'pending',
        ]);

        return redirect()->route('shipping.show', $shipment)
            ->with('success', 'Shipping request submitted! Tracking: ' . $shipment->tracking_number);
    }

    public function show(ShippingRequest $shipping)
    {
        abort_unless($shipping->user_id === Auth::id() || Auth::user()->isAdmin(), 403);
        return view('shipping.show', compact('shipping'));
    }

    public function track(Request $request)
    {
        $shipment = null;
        if ($request->filled('tracking_number')) {
            $shipment = ShippingRequest::where('tracking_number', $request->tracking_number)->first();
        }
        return view('shipping.track', compact('shipment'));
    }

    private function calculateShippingCost(string $from, string $to): float
    {
        $base = 200;
        if (strtolower($from) === strtolower($to)) {
            $base = 100;
        }
        return $base;
    }
}