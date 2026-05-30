<!-- =====================================================================
    resources/views/admin/orders/show.blade.php
=====================================================================  -->
@extends('layouts.admin')
@section('title', 'Order ' . $order->order_number)
 
@section('content')
 
<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
    <a href="{{ route('admin.orders.index') }}" style="color:var(--text-muted);font-size:0.85rem">
        <i class="bi bi-arrow-left me-1"></i>Orders
    </a>
    <span style="color:var(--text-faint)">/</span>
    <span style="font-size:0.85rem;color:var(--text-main)">{{ $order->order_number }}</span>
</div>
 
<div class="row g-4">
    <div class="col-lg-8">
 
        <!-- Order items -->
        <div class="card-dark mb-4">
            <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--navy-border)">
                <span style="font-weight:700;font-size:0.9rem"><i class="bi bi-receipt me-2" style="color:var(--electric)"></i>{{ $order->order_number }}</span>
            </div>
            @foreach($order->items as $item)
            <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--navy-border);display:flex;align-items:center;gap:1rem">
                <div style="width:48px;height:48px;border-radius:8px;background:var(--navy-mid);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="bi bi-cpu" style="color:var(--text-faint)"></i>
                </div>
                <div class="flex-grow-1">
                    <div style="font-weight:600;font-size:0.875rem">{{ $item->product_title }}</div>
                    <div style="font-size:0.75rem;color:var(--text-faint)">PKR {{ number_format($item->price) }} × {{ $item->quantity }}</div>
                </div>
                <div style="font-weight:700;font-size:0.875rem">PKR {{ number_format($item->subtotal) }}</div>
            </div>
            @endforeach
            <div style="padding:1rem 1.25rem">
                <div class="d-flex justify-content-between mb-1">
                    <span style="color:var(--text-muted);font-size:0.85rem">Subtotal</span>
                    <span style="font-size:0.85rem">PKR {{ number_format($order->subtotal) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span style="color:var(--text-muted);font-size:0.85rem">Shipping Fee</span>
                    <span style="font-size:0.85rem">PKR {{ number_format($order->shipping_fee) }}</span>
                </div>
                <hr class="divider-dark">
                <div class="d-flex justify-content-between">
                    <span style="font-weight:700">Total</span>
                    <span style="font-weight:800;font-family:'Outfit',sans-serif;font-size:1.1rem;color:var(--electric)">PKR {{ number_format($order->total_price) }}</span>
                </div>
            </div>
        </div>
 
        <!-- Update Status Form -->
        <div class="card-dark p-4">
            <h5 style="font-size:0.95rem;font-weight:700;margin-bottom:1.25rem;color:var(--electric)">
                <i class="bi bi-pencil-square me-2"></i>Update Order Status
            </h5>
            <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
                @csrf @method('PATCH')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-dark">Order Status</label>
                        <select name="order_status" class="form-select form-select-dark">
                            @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                                <option value="{{ $s }}" {{ $order->order_status===$s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-dark">Payment Status</label>
                        <select name="payment_status" class="form-select form-select-dark">
                            @foreach(['pending','paid','failed','refunded'] as $s)
                                <option value="{{ $s }}" {{ $order->payment_status===$s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-electric px-5 py-2">
                            <i class="bi bi-check-circle me-2"></i>Update Status
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
 
    <div class="col-lg-4">
        <!-- Customer -->
        <div class="card-dark p-3 mb-3">
            <div style="font-size:0.75rem;font-weight:600;color:var(--electric);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">Customer</div>
            <div style="font-weight:600;font-size:0.9rem">{{ $order->user->name }}</div>
            <div style="font-size:0.82rem;color:var(--text-muted)">{{ $order->user->email }}</div>
            <div style="font-size:0.82rem;color:var(--text-muted)">{{ $order->user->phone }}</div>
            <a href="{{ route('admin.users.show', $order->user) }}" style="font-size:0.78rem;color:var(--electric);display:block;margin-top:0.5rem">View profile →</a>
        </div>
        <!-- Delivery -->
        <div class="card-dark p-3 mb-3">
            <div style="font-size:0.75rem;font-weight:600;color:var(--accent);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">Delivery Address</div>
            <div style="font-weight:600;font-size:0.88rem">{{ $order->shipping_name }}</div>
            <div style="font-size:0.82rem;color:var(--text-muted)">{{ $order->shipping_phone }}</div>
            <div style="font-size:0.82rem;color:var(--text-muted);margin-top:2px">{{ $order->shipping_address }}</div>
            <div style="font-size:0.82rem;color:var(--electric);font-weight:500;margin-top:2px">{{ $order->shipping_city }}, {{ $order->shipping_country }}</div>
        </div>
        <!-- Meta -->
        <div class="card-dark p-3">
            <div style="font-size:0.75rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">Order Info</div>
            <div class="d-flex justify-content-between mb-1">
                <span style="font-size:0.82rem;color:var(--text-muted)">Placed</span>
                <span style="font-size:0.82rem">{{ $order->created_at->format('d M Y') }}</span>
            </div>
            @if($order->payment)
            <div class="d-flex justify-content-between">
                <span style="font-size:0.82rem;color:var(--text-muted)">Payment Method</span>
                <span style="font-size:0.82rem">{{ str_replace('_',' ', ucwords($order->payment->payment_method)) }}</span>
            </div>
            @endif
        </div>
    </div>
</div>
 
@endsection