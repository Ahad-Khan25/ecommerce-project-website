<!-- =====================================================================
    resources/views/admin/products/create.blade.php
    AND  resources/views/admin/products/edit.blade.php
=====================================================================  -->
@extends('layouts.admin')
@section('title', isset($product) ? 'Edit Product' : 'Add Product')
 
@section('content')
 
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.products.index') }}" style="color:var(--text-muted);font-size:0.85rem">
        <i class="bi bi-arrow-left me-1"></i>Products
    </a>
    <span style="color:var(--text-faint)">/</span>
    <span style="font-size:0.85rem;color:var(--text-main)">{{ isset($product) ? 'Edit: '.$product->title : 'Add New Product' }}</span>
</div>
 
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-dark p-4">
            @if($errors->any())
                <div class="alert-dark-error p-3 mb-4 rounded-2" style="font-size:0.83rem">
                    @foreach($errors->all() as $err)<div>• {{ $err }}</div>@endforeach
                </div>
            @endif
 
            <form method="POST"
                  action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}"
                  enctype="multipart/form-data">
                @csrf
                @if(isset($product)) @method('PUT') @endif
 
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label-dark">Product Title *</label>
                        <input type="text" name="title"
                               value="{{ old('title', $product->title ?? '') }}"
                               class="form-control form-control-dark" required
                               placeholder="e.g. Wireless Noise-Cancelling Headphones">
                    </div>
 
                    <div class="col-md-6">
                        <label class="form-label-dark">Category *</label>
                        <select name="category_id" class="form-select form-select-dark" required>
                            <option value="">Select category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
 
                    <div class="col-md-3">
                        <label class="form-label-dark">Price (PKR) *</label>
                        <input type="number" name="price" step="0.01"
                               value="{{ old('price', $product->price ?? '') }}"
                               class="form-control form-control-dark" required placeholder="0.00">
                    </div>
 
                    <div class="col-md-3">
                        <label class="form-label-dark">Sale Price (PKR)</label>
                        <input type="number" name="sale_price" step="0.01"
                               value="{{ old('sale_price', $product->sale_price ?? '') }}"
                               class="form-control form-control-dark" placeholder="Optional">
                    </div>
 
                    <div class="col-md-4">
                        <label class="form-label-dark">Stock Quantity *</label>
                        <input type="number" name="stock"
                               value="{{ old('stock', $product->stock ?? 0) }}"
                               class="form-control form-control-dark" required min="0">
                    </div>
 
                    <div class="col-md-4">
                        <label class="form-label-dark">Shipping Cost (PKR)</label>
                        <input type="number" name="shipping_cost" step="0.01"
                               value="{{ old('shipping_cost', $product->shipping_cost ?? 0) }}"
                               class="form-control form-control-dark">
                    </div>
 
                    <div class="col-md-4">
                        <label class="form-label-dark">Weight</label>
                        <input type="text" name="weight"
                               value="{{ old('weight', $product->weight ?? '') }}"
                               class="form-control form-control-dark" placeholder="e.g. 350g">
                    </div>
 
                    <div class="col-12">
                        <label class="form-label-dark">Short Description</label>
                        <input type="text" name="short_description"
                               value="{{ old('short_description', $product->short_description ?? '') }}"
                               class="form-control form-control-dark"
                               placeholder="Brief tagline shown on product cards">
                    </div>
 
                    <div class="col-12">
                        <label class="form-label-dark">Full Description *</label>
                        <textarea name="description" rows="5"
                                  class="form-control form-control-dark" required
                                  placeholder="Full product description...">{{ old('description', $product->description ?? '') }}</textarea>
                    </div>
 
                    <div class="col-md-6">
                        <label class="form-label-dark">Product Image</label>
                        <input type="file" name="image" class="form-control form-control-dark"
                               accept="image/jpeg,image/png,image/webp">
                        @isset($product)
                            @if($product->image)
                                <div style="margin-top:0.5rem;display:flex;align-items:center;gap:0.5rem">
                                    <img src="{{ asset('storage/'.$product->image) }}"
                                         style="width:48px;height:48px;object-fit:cover;border-radius:6px">
                                    <span style="font-size:0.75rem;color:var(--text-faint)">Current image</span>
                                </div>
                            @endif
                        @endisset
                    </div>
 
                    <div class="col-md-3 d-flex flex-column justify-content-end">
                        <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;margin-bottom:0.75rem">
                            <input type="checkbox" name="is_featured" value="1"
                                   {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}
                                   style="accent-color:var(--electric)">
                            <span style="font-size:0.85rem;color:var(--text-muted)">Featured product</span>
                        </label>
                        <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer">
                            <input type="checkbox" name="is_active" value="1"
                                   {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}
                                   style="accent-color:var(--electric)">
                            <span style="font-size:0.85rem;color:var(--text-muted)">Active (visible)</span>
                        </label>
                    </div>
 
                    <div class="col-12 d-flex gap-3 pt-2">
                        <button type="submit" class="btn btn-electric px-5 py-2">
                            <i class="bi bi-check-circle me-2"></i>
                            {{ isset($product) ? 'Update Product' : 'Create Product' }}
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-electric px-4 py-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
 
    <div class="col-lg-4">
        <div class="card-dark p-4">
            <h5 style="font-size:0.9rem;font-weight:700;margin-bottom:1rem;color:var(--electric)">
                <i class="bi bi-info-circle me-2"></i>Tips
            </h5>
            <ul style="color:var(--text-muted);font-size:0.82rem;padding-left:1.1rem;line-height:2">
                <li>Use high-quality images (min 600×600px)</li>
                <li>Sale price must be lower than regular price</li>
                <li>Set stock to 0 to mark as out of stock</li>
                <li>Featured products appear on homepage</li>
                <li>Inactive products are hidden from customers</li>
            </ul>
        </div>
    </div>
</div>
 
@endsection