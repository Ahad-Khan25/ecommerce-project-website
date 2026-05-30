<!-- =====================================================================
    resources/views/cart/index.blade.php
=====================================================================  -->
@extends('layouts.app')
@section('title', 'Shopping Cart — SwiftShip')
 
@section('content')
<div class="page-header">
    <div class="container">
        <h1 style="font-size:1.5rem;margin:0"><i class="bi bi-bag me-2" style="color:var(--electric)"></i>Your Cart</h1>
    </div>
</div>
 
<div class="container py-4">
    @if(!$cart || $cart->items->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-bag-x" style="font-size:4rem;color:var(--text-faint)"></i>
            <h3 style="margin-top:1rem;color:var(--text-muted)">Your cart is empty</h3>
            <p style="color:var(--text-faint);font-size:0.9rem">Add some products to get started.</p>
            <a href="{{ route('products.index') }}" class="btn btn-electric px-5 py-2">
                <i class="bi bi-grid me-2"></i>Browse Products
            </a>
        </div>
    @else
        <div class="row g-4">
            {{-- Cart items --}}
            <div class="col-lg-8">
                <div class="card-dark">
                    <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--navy-border);display:flex;justify-content:space-between;align-items:center">
                        <span style="font-weight:600;font-size:0.9rem">{{ $cart->count }} item(s)</span>
                        <form method="POST" action="{{ route('cart.clear') }}">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none;border:none;color:var(--danger);font-size:0.8rem;cursor:pointer">
                                <i class="bi bi-trash me-1"></i>Clear Cart
                            </button>
                        </form>
                    </div>
 
                    @foreach($cart->items as $item)
                    <div style="padding:1.25rem;border-bottom:1px solid var(--navy-border);display:flex;align-items:center;gap:1rem">
                        {{-- Image --}}
                        <div style="width:70px;height:70px;flex-shrink:0;border-radius:8px;overflow:hidden;background:var(--navy-mid);display:flex;align-items:center;justify-content:center">
                            @if($item->product->image)
                                <img src="{{ asset('storage/'.$item->product->image) }}" style="width:100%;height:100%;object-fit:cover">
                            @else
                                <i class="bi bi-cpu" style="color:var(--text-faint);font-size:1.5rem"></i>
                            @endif
                        </div>
 
                        {{-- Info --}}
                        <div class="flex-grow-1">
                            <div style="font-weight:600;font-size:0.9rem;margin-bottom:0.2rem">{{ $item->product->title }}</div>
                            <div style="font-size:0.78rem;color:var(--text-faint)">{{ $item->product->category->name }}</div>
                            <div style="color:var(--electric);font-weight:700;font-family:'Outfit',sans-serif;margin-top:0.25rem">
                                PKR {{ number_format($item->product->sale_price ?? $item->product->price) }}
                            </div>
                        </div>
 
                        {{-- Qty --}}
                        <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex align-items-center gap-1">
                            @csrf @method('PATCH')
                            <div style="display:flex;align-items:center;border:1px solid var(--navy-border);border-radius:6px;overflow:hidden">
                                <button type="button" onclick="adjustQty(this, -1)" style="background:var(--navy-mid);border:none;color:var(--text-muted);padding:0.35rem 0.6rem;cursor:pointer">−</button>
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                    style="width:44px;text-align:center;background:transparent;border:none;color:var(--text-main);font-size:0.88rem;padding:0.35rem 0">
                                <button type="button" onclick="adjustQty(this, 1)" style="background:var(--navy-mid);border:none;color:var(--text-muted);padding:0.35rem 0.6rem;cursor:pointer">+</button>
                            </div>
                            <button type="submit" style="background:none;border:none;padding:0.35rem 0.5rem;cursor:pointer">
                                <i class="bi bi-arrow-clockwise" style="color:var(--text-faint);font-size:0.9rem"></i>
                            </button>
                        </form>
 
                        {{-- Subtotal --}}
                        <div style="min-width:90px;text-align:right">
                            <div style="font-weight:700;font-family:'Outfit',sans-serif;font-size:0.95rem">
                                PKR {{ number_format($item->subtotal) }}
                            </div>
                        </div>
 
                        {{-- Remove --}}
                        <form method="POST" action="{{ route('cart.remove', $item) }}">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none;border:none;color:var(--danger);cursor:pointer;padding:0.35rem">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
 
            {{-- Summary --}}
            <div class="col-lg-4">
                <div class="card-dark p-4">
                    <h5 style="font-size:1rem;margin-bottom:1.25rem;font-weight:700">Order Summary</h5>
                    @php
                        $subtotal = $cart->total;
                        $shipping = $cart->items->sum(fn($i) => $i->product->shipping_cost);
                        $total    = $subtotal + $shipping;
                    @endphp
                    <div style="display:flex;flex-direction:column;gap:0.75rem;margin-bottom:1.25rem">
                        <div class="d-flex justify-content-between">
                            <span style="color:var(--text-muted);font-size:0.88rem">Subtotal</span>
                            <span style="font-weight:500;font-size:0.88rem">PKR {{ number_format($subtotal) }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color:var(--text-muted);font-size:0.88rem">Shipping</span>
                            <span style="font-weight:500;font-size:0.88rem">PKR {{ number_format($shipping) }}</span>
                        </div>
                        <hr class="divider-dark my-1">
                        <div class="d-flex justify-content-between">
                            <span style="font-weight:700">Total</span>
                            <span style="font-weight:800;font-family:'Outfit',sans-serif;font-size:1.1rem;color:var(--electric)">PKR {{ number_format($total) }}</span>
                        </div>
                    </div>
                    <a href="{{ route('checkout') }}" class="btn btn-electric w-100 py-2">
                        <i class="bi bi-lock me-2"></i>Proceed to Checkout
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-electric w-100 py-2 mt-2" style="font-size:0.85rem">
                        <i class="bi bi-arrow-left me-1"></i>Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
 
@push('scripts')
<script>
function adjustQty(btn, delta) {
    const wrap = btn.closest('form');
    const input = wrap.querySelector('input[name="quantity"]');
    const newVal = parseInt(input.value) + delta;
    if (newVal >= 1 && newVal <= parseInt(input.max)) input.value = newVal;
}
</script>
@endpush