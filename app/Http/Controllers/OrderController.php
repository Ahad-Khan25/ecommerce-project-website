<?php
// ============================================================
// app/Http/Controllers/OrderController.php
// ============================================================
namespace App\Http\Controllers;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
 
class OrderController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }
 
    public function checkout()
    {
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();
 
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }
 
        return view('orders.checkout', compact('cart'));
    }
 
    public function store(Request $request)
    {
        $request->validate([
            'shipping_name'    => 'required|string|max:255',
            'shipping_phone'   => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'shipping_city'    => 'required|string|max:100',
            'payment_method'   => 'required|in:cash_on_delivery,bank_transfer,easypaisa,jazzcash',
        ]);
 
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();
 
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }
 
        DB::transaction(function () use ($request, $cart, &$order) {
            $subtotal    = $cart->items->sum(fn($i) => $i->quantity * ($i->product->sale_price ?? $i->product->price));
            $shippingFee = $cart->items->sum(fn($i) => $i->product->shipping_cost);
            $total       = $subtotal + $shippingFee;
 
            $order = Order::create([
                'user_id'          => Auth::id(),
                'order_number'     => Order::generateOrderNumber(),
                'subtotal'         => $subtotal,
                'shipping_fee'     => $shippingFee,
                'total_price'      => $total,
                'shipping_name'    => $request->shipping_name,
                'shipping_phone'   => $request->shipping_phone,
                'shipping_address' => $request->shipping_address,
                'shipping_city'    => $request->shipping_city,
                'shipping_country' => $request->shipping_country ?? 'Pakistan',
                'notes'            => $request->notes,
                'payment_status'   => 'pending',
                'order_status'     => 'pending',
            ]);
 
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $item->product_id,
                    'quantity'      => $item->quantity,
                    'price'         => $item->product->sale_price ?? $item->product->price,
                    'product_title' => $item->product->title,
                ]);
                // Reduce stock
                $item->product->decrement('stock', $item->quantity);
            }
 
            Payment::create([
                'user_id'        => Auth::id(),
                'order_id'       => $order->id,
                'amount'         => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
            ]);
 
            $cart->items()->delete();
        });
 
        return redirect()->route('orders.show', $order)
            ->with('success', 'Order placed successfully! Your order number is ' . $order->order_number);
    }
 
    public function show(Order $order)
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()->isAdmin(), 403);
        $order->load('items.product', 'payment');
        return view('orders.show', compact('order'));
    }
 
    public function history()
    {
        $orders = Order::with('items', 'payment')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('orders.history', compact('orders'));
    }
}