<!-- =====================================================================
    resources/views/admin/products/index.blade.php
=====================================================================  -->
@extends('layouts.admin')
@section('title', 'Products — Admin SwiftShip')
 
@section('content')
 
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <div class="section-eyebrow mb-1">Catalogue</div>
        <h1 style="font-size:1.4rem;margin:0">Products</h1>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-electric px-4 py-2">
        <i class="bi bi-plus-circle me-2"></i>Add Product
    </a>
</div>
 
{{-- Filters --}}
<div class="card-dark p-3 mb-4">
    <form method="GET" action="{{ route('admin.products.index') }}" class="d-flex gap-3 flex-wrap align-items-end">
        <div style="flex:1;min-width:180px">
            <label class="form-label-dark mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-dark" placeholder="Product name...">
        </div>
        <div style="min-width:160px">
            <label class="form-label-dark mb-1">Category</label>
            <select name="category" class="form-select form-select-dark">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category')==$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-electric px-4 py-2">Filter</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-electric px-4 py-2">Clear</a>
        </div>
    </form>
</div>
 
{{-- Table --}}
<div class="card-dark">
    <div style="overflow-x:auto">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr>
                    <th style="width:56px">Image</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th style="width:120px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <div style="width:44px;height:44px;border-radius:8px;overflow:hidden;background:var(--navy-mid);display:flex;align-items:center;justify-content:center">
                            @if($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}" style="width:100%;height:100%;object-fit:cover">
                            @else
                                <i class="bi bi-cpu" style="color:var(--text-faint);font-size:1rem"></i>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:600;font-size:0.875rem">{{ Str::limit($product->title, 40) }}</div>
                        <div style="font-size:0.73rem;color:var(--text-faint)">ID #{{ $product->id }}</div>
                    </td>
                    <td style="color:var(--text-muted)">{{ $product->category->name }}</td>
                    <td>
                        @if($product->sale_price)
                            <div style="font-weight:700;color:var(--electric);font-size:0.875rem">PKR {{ number_format($product->sale_price) }}</div>
                            <div style="font-size:0.73rem;color:var(--text-faint);text-decoration:line-through">{{ number_format($product->price) }}</div>
                        @else
                            <div style="font-weight:700;font-size:0.875rem">PKR {{ number_format($product->price) }}</div>
                        @endif
                    </td>
                    <td>
                        <span style="font-weight:600;color:{{ $product->stock > 10 ? 'var(--success)' : ($product->stock > 0 ? 'var(--warning)' : 'var(--danger)') }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td>
                        <span class="status-badge {{ $product->is_active ? 'badge-success' : 'badge-muted' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        @if($product->is_featured)
                            <i class="bi bi-star-fill" style="color:var(--warning)"></i>
                        @else
                            <i class="bi bi-star" style="color:var(--text-faint)"></i>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="btn btn-outline-electric btn-sm px-2 py-1" style="font-size:0.75rem" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                  onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger-soft btn-sm px-2 py-1" style="font-size:0.75rem" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;color:var(--text-faint);padding:3rem">
                        <i class="bi bi-box-seam" style="font-size:2rem;display:block;margin-bottom:0.5rem"></i>
                        No products found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div style="padding:1rem;border-top:1px solid var(--navy-border);display:flex;justify-content:center">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
 
@endsection