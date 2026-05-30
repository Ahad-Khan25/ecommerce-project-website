<!-- =====================================================================
    resources/views/products/index.blade.php
=====================================================================  -->
@extends('layouts.app')
@section('title', 'Products — SwiftShip')
 
@section('content')
 
{{-- Page header --}}
<div class="page-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <div class="section-eyebrow mb-1">Catalog</div>
                <h1 style="font-size:1.6rem;margin:0">All Products</h1>
            </div>
            <div style="color:var(--text-muted);font-size:0.85rem">
                <i class="bi bi-grid me-1"></i>{{ $products->total() }} products found
            </div>
        </div>
    </div>
</div>
 
<div class="container py-4">
    <div class="row g-4">
 
        {{-- ── SIDEBAR FILTERS ── --}}
        <div class="col-lg-3">
            <div class="card-dark p-3">
                <form method="GET" action="{{ route('products.index') }}">
                    <div style="font-family:'Outfit',sans-serif;font-weight:600;font-size:0.9rem;margin-bottom:1rem;color:var(--text-main)">
                        <i class="bi bi-sliders me-2" style="color:var(--electric)"></i>Filters
                    </div>
 
                    {{-- Search --}}
                    <div class="mb-3">
                        <label class="form-label-dark">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control form-control-dark" placeholder="Search products...">
                    </div>
 
                    {{-- Category --}}
                    <div class="mb-3">
                        <label class="form-label-dark">Category</label>
                        <select name="category" class="form-select form-select-dark">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category')===$cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
 
                    {{-- Price range --}}
                    <div class="mb-3">
                        <label class="form-label-dark">Price Range (PKR)</label>
                        <div class="d-flex gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}"
                                class="form-control form-control-dark" placeholder="Min" min="0">
                            <input type="number" name="max_price" value="{{ request('max_price') }}"
                                class="form-control form-control-dark" placeholder="Max" min="0">
                        </div>
                    </div>
 
                    {{-- Sort --}}
                    <div class="mb-4">
                        <label class="form-label-dark">Sort By</label>
                        <select name="sort" class="form-select form-select-dark">
                            <option value="">Default</option>
                            <option value="newest"     {{ request('sort')==='newest'    ? 'selected' : '' }}>Newest First</option>
                            <option value="price_asc"  {{ request('sort')==='price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort')==='price_desc'? 'selected' : '' }}>Price: High to Low</option>
                            <option value="featured"   {{ request('sort')==='featured'  ? 'selected' : '' }}>Featured</option>
                        </select>
                    </div>
 
                    <button type="submit" class="btn btn-electric w-100 py-2 mb-2">Apply Filters</button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-electric w-100 py-2">Clear</a>
                </form>
            </div>
        </div>
 
        {{-- ── PRODUCTS GRID ── --}}
        <div class="col-lg-9">
            @if($products->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-search" style="font-size:3rem;color:var(--text-faint)"></i>
                    <h3 style="margin-top:1rem;color:var(--text-muted)">No products found</h3>
                    <p style="color:var(--text-faint);font-size:0.9rem">Try adjusting your filters.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-electric px-4">Clear Filters</a>
                </div>
            @else
                <div class="row g-3">
                    @foreach($products as $product)
                    <div class="col-xl-4 col-md-6">
                        <div class="product-card">
                            @if($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->title }}" class="product-card-img">
                            @else
                                <div class="product-card-img-placeholder"><i class="bi bi-cpu"></i></div>
                            @endif
                            <div class="p-3">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span style="font-size:0.7rem;color:var(--text-faint);text-transform:uppercase;letter-spacing:0.5px">{{ $product->category->name }}</span>
                                    @if($product->discount_percentage > 0)
                                        <span class="discount-tag">-{{ $product->discount_percentage }}%</span>
                                    @elseif($product->is_featured)
                                        <span class="status-badge badge-electric" style="font-size:0.65rem">Featured</span>
                                    @endif
                                </div>
                                <h6 style="font-size:0.88rem;font-weight:600;margin-bottom:0.75rem;line-height:1.4">
                                    <a href="{{ route('products.show', $product) }}" style="color:var(--text-main)">{{ $product->title }}</a>
                                </h6>
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    @if($product->sale_price)
                                        <span class="product-price-sale">PKR {{ number_format($product->sale_price) }}</span>
                                        <span class="product-price-original">{{ number_format($product->price) }}</span>
                                    @else
                                        <span class="product-price-regular">PKR {{ number_format($product->price) }}</span>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span style="font-size:0.75rem;color:{{ $product->isInStock() ? 'var(--success)' : 'var(--danger)' }}">
                                        <i class="bi bi-circle-fill me-1" style="font-size:0.45rem;vertical-align:middle"></i>
                                        {{ $product->isInStock() ? 'In Stock' : 'Out of Stock' }}
                                    </span>
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-electric btn-sm px-3" style="font-size:0.78rem">View</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
 
                {{-- Pagination --}}
                @if($products->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $products->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection