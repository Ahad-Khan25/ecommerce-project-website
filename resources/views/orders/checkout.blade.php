<!-- =====================================================================
    resources/views/orders/checkout.blade.php
=====================================================================  -->

@extends('layouts.app')
@section('title', 'Checkout — SwiftShip')
@section('content')
<div class="page-header">
    <div class="container">
        <h1 style="font-size:1.5rem;margin:0"><i class="bi bi-bag-check me-2" style="color:var(--electric)"></i>Checkout</h1>
    </div>
</div>
<div class="container py-4">
    <div class="row g-4">
        <!-- Form -->
        <div class="col-lg-7">
            <form method="POST" action="{{ route('orders.store') }}" id="checkoutForm">
                @csrf
                <!-- Shipping Info -->
                <div class="card-dark p-4 mb-4">
                    <h5 style="font-size:1rem;margin-bottom:1.25rem;font-weight:700;color:var(--electric)">
                        <i class="bi bi-geo-alt me-2"></i>Delivery Address
                    </h5>
                    @if($errors->any())
                        <div class="alert-dark-error p-3 mb-3 rounded-2" style="font-size:0.83rem">
                            @foreach($errors->all() as $err)<div>• {{ $err }}</div>@endforeach
                        </div>
                    @endif
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-dark">Full Name *</label>
                            <input type="text" name="shipping_name" value="{{ old('shipping_name', auth()->user()->name) }}"
                                class="form-control form-control-dark" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-dark">Phone *</label>
                            <input type="tel" name="shipping_phone" value="{{ old('shipping_phone', auth()->user()->phone) }}"
                                class="form-control form-control-dark" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label-dark">Address *</label>
                            <textarea name="shipping_address" rows="2" class="form-control form-control-dark" required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-dark">City *</label>
                            <input type="text" name="shipping_city" value="{{ old('shipping_city', auth()->user()->city) }}"
                                class="form-control form-control-dark" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-dark">Country</label>
                            <input type="text" name="shipping_country" value="{{ old('shipping_country','Pakistan') }}"
                                class="form-control form-control-dark">
                        </div>
                        <div class="col-12">
                            <label class="form-label-dark">Order Notes (optional)</label>
                            <textarea name="notes" rows="2" class="form-control form-control-dark" placeholder="Any special instructions..."></textarea>
                        </div>
                    </div>
                </div>
 
                <!-- Payment Method -->
                <div class="card-dark p-4">
                    <h5 style="font-size:1rem;margin-bottom:1.25rem;font-weight:700;color:var(--electric)">
                        <i class="bi bi-credit-card me-2"></i>Payment Method
                    </h5>
                    @foreach([
                        ['cash_on_delivery','Cash on Delivery','bi-cash-stack','Pay when you receive','var(--success)'],
                        ['easypaisa','EasyPaisa','bi-phone','Mobile wallet payment','var(--electric)'],
                        ['jazzcash','JazzCash','bi-phone-fill','Mobile wallet payment','var(--warning)'],
                        ['bank_transfer','Bank Transfer','bi-bank','Direct bank transfer','var(--text-muted)'],
                    ] as [$val, $label, $icon, $desc, $color])
                    <label style="display:flex;align-items:center;gap:1rem;background:var(--navy-mid);border:1px solid var(--navy-border);border-radius:8px;padding:1rem;margin-bottom:0.65rem;cursor:pointer;transition:border-color .2s" class="payment-option">
                        <input type="radio" name="payment_method" value="{{ $val }}" {{ $val==='cash_on_delivery'?'checked':'' }} style="accent-color:var(--electric);flex-shrink:0">
                        <i class="bi {{ $icon }}" style="font-size:1.3rem;color:{{ $color }};flex-shrink:0"></i>
                        <div>
                            <div style="font-weight:600;font-size:0.88rem">{{ $label }}</div>
                            <div style="font-size:0.75rem;color:var(--text-faint)">{{ $desc }}</div>
                        </div>
                    </label>
                    @endforeach
 
                    <button type="submit" class="btn btn-electric w-100 py-2 mt-3">
                        <i class="bi bi-check-circle me-2"></i>Place Order
                    </button>
                </div>
            </form>
        </div>
 
        <!-- Order Summary -->
        <div class="col-lg-5">
            <div class="card-dark p-4" style="position:sticky;top:80px">
                <h5 style="font-size:1rem;margin-bottom:1rem;font-weight:700">Order Summary</h5>
                @foreach($cart->items as $item)
                <div style="display:flex;align-items:center;gap:0.75rem;padding:0.6rem 0;border-bottom:1px solid var(--navy-border)">
                    <div style="width:40px;height:40px;border-radius:6px;background:var(--navy-mid);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="bi bi-cpu" style="color:var(--text-faint);font-size:0.9rem"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-size:0.82rem;font-weight:500">{{ Str::limit($item->product->title,30) }}</div>
                        <div style="font-size:0.72rem;color:var(--text-faint)">Qty: {{ $item->quantity }}</div>
                    </div>
                    <div style="font-size:0.85rem;font-weight:600">PKR {{ number_format($item->subtotal) }}</div>
                </div>
                @endforeach
                @php
                    $sub  = $cart->total;
                    $ship = $cart->items->sum(fn($i) => $i->product->shipping_cost);
                @endphp
                <div style="margin-top:1rem;display:flex;flex-direction:column;gap:0.6rem">
                    <div class="d-flex justify-content-between"><span style="color:var(--text-muted);font-size:0.85rem">Subtotal</span><span style="font-size:0.85rem">PKR {{ number_format($sub) }}</span></div>
                    <div class="d-flex justify-content-between"><span style="color:var(--text-muted);font-size:0.85rem">Shipping</span><span style="font-size:0.85rem">PKR {{ number_format($ship) }}</span></div>
                    <hr class="divider-dark my-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <span style="font-weight:700">Total</span>
                        <span style="font-weight:800;font-family:'Outfit',sans-serif;font-size:1.2rem;color:var(--electric)">PKR {{ number_format($sub+$ship) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection