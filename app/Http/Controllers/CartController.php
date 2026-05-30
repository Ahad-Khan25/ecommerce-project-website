<?php
// ============================================================
// app/Http/Controllers/CartController.php
// ============================================================
namespace App\Http\Controllers;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
class CartController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }
 
    private function getOrCreateCart()
    {
        return Cart::firstOrCreate(['user_id' => Auth::id()]);
    }
 
    public function index()
    {
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();
        return view('cart.index', compact('cart'));
    }
 
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1|max:99',
        ]);
 
        $product = Product::findOrFail($request->product_id);
 
        if (!$product->isInStock()) {
            return back()->with('error', 'Sorry, this product is out of stock.');
        }
 
        $cart = $this->getOrCreateCart();
        $item = $cart->items()->where('product_id', $product->id)->first();
 
        if ($item) {
            $newQty = $item->quantity + $request->quantity;
            if ($newQty > $product->stock) {
                return back()->with('error', 'Not enough stock available.');
            }
            $item->update(['quantity' => $newQty]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity'   => $request->quantity,
            ]);
        }
 
        return back()->with('success', '"' . $product->title . '" added to cart!');
    }
 
    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);
        $this->authorize('update', $cartItem);
 
        if ($request->quantity > $cartItem->product->stock) {
            return back()->with('error', 'Not enough stock available.');
        }
 
        $cartItem->update(['quantity' => $request->quantity]);
        return back()->with('success', 'Cart updated.');
    }
 
    public function remove(CartItem $cartItem)
    {
        $this->authorize('delete', $cartItem);
        $cartItem->delete();
        return back()->with('success', 'Item removed from cart.');
    }
 
    public function clear()
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        if ($cart) {
            $cart->items()->delete();
        }
        return back()->with('success', 'Cart cleared.');
    }
}