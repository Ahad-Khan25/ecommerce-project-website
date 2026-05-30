<!-- =====================================================================
    resources/views/products/show.blade.php
=====================================================================  -->
@extends('layouts.app')
@section('title', $product->title . ' — SwiftShip')
 
@section('content')
<div class="container py-4">
 
    <!-- Breadcrumb -->
    <nav style="font-size:0.8rem;color:var(--text-faint);margin-bottom:1.5rem">
        <a href="{{ route('home') }}" style="color:var(--text-faint)">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('products.index') }}" style="color:var(--text-faint)">Products</a>
        <span class="mx-2">/</span>
        <span style="color:var(--text-muted)">{{ $product->title }}</span>
    </nav>
 
    <div class="row g-4">
        <!-- Image -->
        <div class="col-lg-5">
            <div class="card-dark" style="overflow:hidden;border-radius:var(--card-radius)">
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->title }}"
                        style="width:100%;height:380px;object-fit:cover">
                @else
                    <div style="height:380px;display:flex;align-items:center;justify-content:center;background:var(--navy-mid);font-size:5rem;color:var(--text-faint)">
                        <i class="bi bi-cpu"></i>
                    </div>
                @endif
            </div>
        </div>
 
        <!-- Details -->
        <div class="col-lg-7">
            <span style="font-size:0.75rem;color:var(--electric);text-transform:uppercase;letter-spacing:1px">
                {{ $product->category->name }}
            </span>
            <h1 style="font-size:1.6rem;margin:0.5rem 0 1rem">{{ $product->title }}</h1>
 
            <!-- Price -->
            <div class="d-flex align-items-center gap-3 mb-1">
                @if($product->sale_price)
                    <span style="font-family:'Outfit',sans-serif;font-weight:800;font-size:2rem;color:var(--electric)">
                        PKR {{ number_format($product->sale_price) }}
                    </span>
                    <span style="font-size:1rem;color:var(--text-faint);text-decoration:line-through">
                        {{ number_format($product->price) }}
                    </span>
                    <span class="discount-tag">-{{ $product->discount_percentage }}% OFF</span>
                @else
                    <span style="font-family:'Outfit',sans-serif;font-weight:800;font-size:2rem;color:var(--text-main)">
                        PKR {{ number_format($product->price) }}
                    </span>
                @endif
            </div>
 
            <!-- Stock status -->
            <div class="mb-3">
                @if($product->isInStock())
                    <span style="color:var(--success);font-size:0.85rem;font-weight:500">
                        <i class="bi bi-check-circle-fill me-1"></i>In Stock ({{ $product->stock }} available)
                    </span>
                @else
                    <span style="color:var(--danger);font-size:0.85rem;font-weight:500">
                        <i class="bi bi-x-circle-fill me-1"></i>Out of Stock
                    </span>
                @endif
            </div>
 
            <!-- Description -->
            <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.8;margin-bottom:1.5rem">
                {{ $product->description }}
            </p>
 
            <!-- Details grid -->
            <div class="row g-2 mb-4">
                @if($product->weight)
                <div class="col-6">
                    <div style="background:var(--navy-mid);border:1px solid var(--navy-border);border-radius:8px;padding:0.75rem">
                        <div style="font-size:0.7rem;color:var(--text-faint);text-transform:uppercase;letter-spacing:0.5px">Weight</div>
                        <div style="font-size:0.88rem;font-weight:500;margin-top:2px">{{ $product->weight }}</div>
                    </div>
                </div>
                @endif
                <div class="col-6">
                    <div style="background:var(--navy-mid);border:1px solid var(--navy-border);border-radius:8px;padding:0.75rem">
                        <div style="font-size:0.7rem;color:var(--text-faint);text-transform:uppercase;letter-spacing:0.5px">Shipping</div>
                        <div style="font-size:0.88rem;font-weight:500;margin-top:2px">PKR {{ number_format($product->shipping_cost) }}</div>
                    </div>
                </div>
            </div>
 
            <!-- Add to cart -->
            @if($product->isInStock())
                @auth
                    <form method="POST" action="{{ route('cart.add') }}" class="d-flex gap-3 align-items-center">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div style="display:flex;align-items:center;gap:0;border:1px solid var(--navy-border);border-radius:var(--btn-radius);overflow:hidden">
                            <button type="button" onclick="changeQty(-1)" style="background:var(--navy-mid);border:none;color:var(--text-muted);padding:0.5rem 0.85rem;cursor:pointer">−</button>
                            <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $product->stock }}"
                                style="width:50px;background:var(--navy-card);border:none;text-align:center;color:var(--text-main);font-weight:600;padding:0.5rem 0">
                            <button type="button" onclick="changeQty(1)" style="background:var(--navy-mid);border:none;color:var(--text-muted);padding:0.5rem 0.85rem;cursor:pointer">+</button>
                        </div>
                        <button type="submit" class="btn btn-electric px-4 py-2 flex-grow-1">
                            <i class="bi bi-bag-plus me-2"></i>Add to Cart
                        </button>
                    </form>
                @else
                    <div class="d-flex gap-3">
                        <a href="{{ route('login') }}" class="btn btn-electric flex-grow-1 py-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In to Buy
                        </a>
                    </div>
                @endauth
            @else
                <button class="btn py-2 w-100" style="background:var(--navy-border);color:var(--text-faint);cursor:not-allowed" disabled>
                    Out of Stock
                </button>
            @endif
        </div>
    </div>
 
    <!-- Related products -->
    @if($related->isNotEmpty())
    <div class="mt-5">
        <h3 style="font-size:1.2rem;margin-bottom:1.5rem">Related Products</h3>
        <div class="row g-3">
            @foreach($related as $rel)
            <div class="col-lg-3 col-md-6">
                <div class="product-card">
                    @if($rel->image)
                        <img src="{{ asset('storage/'.$rel->image) }}" alt="{{ $rel->title }}" class="product-card-img">
                    @else
                        <div class="product-card-img-placeholder"><i class="bi bi-cpu"></i></div>
                    @endif
                    <div class="p-3">
                        <h6 style="font-size:0.85rem;font-weight:600;margin-bottom:0.5rem">{{ $rel->title }}</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="product-price-regular" style="font-size:0.95rem">PKR {{ number_format($rel->sale_price ?? $rel->price) }}</span>
                            <a href="{{ route('products.show', $rel) }}" class="btn btn-electric btn-sm px-3" style="font-size:0.75rem">View</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
 
</div>
@endsection
 
@push('scripts')
<script>
function changeQty(delta) {
    const input = document.getElementById('qty');
    const newVal = parseInt(input.value) + delta;
    if (newVal >= 1 && newVal <= parseInt(input.max)) {
        input.value = newVal;
    }
}
</script>
@endpush