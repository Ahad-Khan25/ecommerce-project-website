<!-- =====================================================================
    resources/views/orders/show.blade.php
=====================================================================  -->
@extends('layouts.app')
@section('title', 'Order ' . $order->order_number . ' — SwiftShip')
 
@section('content')
<div class="page-header">
    <div class="container">
        <nav style="font-size:0.8rem;color:var(--text-faint);margin-bottom:0.5rem">
            <a href="{{ route('dashboard') }}" style="color:var(--text-faint)">Dashboard</a>
            <span class="mx-2">/</span>
            <a href="{{ route('orders.history') }}" style="color:var(--text-faint)">Orders</a>
            <span class="mx-2">/</span>
            <span style="color:var(--text-muted)">{{ $order->order_number }}</span>
        </nav>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <h1 style="font-size:1.4rem;margin:0">
                <i class="bi bi-receipt me-2" style="color:var(--electric)"></i>{{ $order->order_number }}
            </h1>
            <span class="status-badge
                @if($order->order_status==='delivered') badge-success
                @elseif($order->order_status==='shipped') badge-electric
                @elseif($order->order_status==='cancelled') badge-danger
                @elseif($order->order_status==='processing') badge-accent
                @else badge-warning @endif">
                {{ ucfirst($order->order_status) }}
            </span>
            <span class="status-badge
                @if($order->payment_status==='paid') badge-success
                @elseif($order->payment_status==='failed') badge-danger
                @else badge-warning @endif">
                Payment: {{ ucfirst($order->payment_status) }}
            </span>
        </div>
    </div>
</div>
 
<div class="container py-4">
    <div class="row g-4">
 
        {{-- ── Order Items ── --}}
        <div class="col-lg-8">
            <div class="card-dark mb-3">
                <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--navy-border)">
                    <span style="font-weight:700;font-size:0.9rem">
                        <i class="bi bi-box-seam me-2" style="color:var(--electric)"></i>Order Items
                    </span>
                </div>
                @foreach($order->items as $item)
                <div style="padding:1.1rem 1.25rem;border-bottom:1px solid var(--navy-border);display:flex;align-items:center;gap:1rem">
                    <div style="width:56px;height:56px;border-radius:8px;background:var(--navy-mid);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        @if($item->product && $item->product->image)
                            <img src="{{ asset('storage/'.$item->product->image) }}" style="width:100%;height:100%;object-fit:cover;border-radius:8px">
                        @else
                            <i class="bi bi-cpu" style="color:var(--text-faint);font-size:1.2rem"></i>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-weight:600;font-size:0.9rem">{{ $item->product_title }}</div>
                        <div style="font-size:0.78rem;color:var(--text-faint);margin-top:1px">
                            PKR {{ number_format($item->price) }} × {{ $item->quantity }}
                        </div>
                    </div>
                    <div style="font-weight:700;font-family:'Outfit',sans-serif;font-size:0.95rem;color:var(--text-main)">
                        PKR {{ number_format($item->subtotal) }}
                    </div>
                </div>
                @endforeach
 
                {{-- Totals --}}
                <div style="padding:1.1rem 1.25rem">
                    <div class="d-flex justify-content-between mb-2">
                        <span style="color:var(--text-muted);font-size:0.88rem">Subtotal</span>
                        <span style="font-size:0.88rem">PKR {{ number_format($order->subtotal) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="color:var(--text-muted);font-size:0.88rem">Shipping Fee</span>
                        <span style="font-size:0.88rem">PKR {{ number_format($order->shipping_fee) }}</span>
                    </div>
                    <hr class="divider-dark">
                    <div class="d-flex justify-content-between align-items-center">
                        <span style="font-weight:700;font-size:0.95rem">Total</span>
                        <span style="font-weight:800;font-family:'Outfit',sans-serif;font-size:1.25rem;color:var(--electric)">
                            PKR {{ number_format($order->total_price) }}
                        </span>
                    </div>
                </div>
            </div>
 
            {{-- Order status timeline --}}
            <div class="card-dark p-4">
                <h5 style="font-size:0.95rem;font-weight:700;margin-bottom:1.25rem;color:var(--electric)">
                    <i class="bi bi-clock-history me-2"></i>Order Progress
                </h5>
                @php
                    $orderSteps = [
                        ['pending',    'bi-clock',         'Order Placed',    'Your order has been received.'],
                        ['processing', 'bi-gear',          'Processing',      'We are preparing your order.'],
                        ['shipped',    'bi-box-seam',      'Shipped',         'Order dispatched to delivery.'],
                        ['delivered',  'bi-check-circle',  'Delivered',       'Order successfully delivered.'],
                    ];
                    $orderStatusOrder = ['pending','processing','shipped','delivered'];
                    $currOrderIdx = array_search($order->order_status, $orderStatusOrder);
                @endphp
                @foreach($orderSteps as $i => [$st, $ic, $lbl, $dsc])
                    @php
                        $idx    = array_search($st, $orderStatusOrder);
                        $done   = $idx < $currOrderIdx;
                        $active = $idx === $currOrderIdx;
                    @endphp
                    <div class="timeline-step">
                        <div class="timeline-dot {{ $active ? 'active' : ($done ? 'done' : 'pending') }}">
                            <i class="bi {{ $ic }}"></i>
                        </div>
                        <div style="padding-top:4px">
                            <div style="font-size:0.88rem;font-weight:{{ $active ? '700' : '500' }};color:{{ $active ? 'var(--text-main)' : ($done ? 'var(--success)' : 'var(--text-faint)') }}">
                                {{ $lbl }}
                            </div>
                            <div style="font-size:0.75rem;color:var(--text-faint);margin-top:2px">{{ $dsc }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
 
        {{-- ── Right: Details ── --}}
        <div class="col-lg-4">
 
            {{-- Delivery Address --}}
            <div class="card-dark p-3 mb-3">
                <div style="font-size:0.78rem;font-weight:600;color:var(--electric);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">
                    <i class="bi bi-geo-alt me-1"></i>Delivery Address
                </div>
                <div style="font-weight:600;font-size:0.9rem">{{ $order->shipping_name }}</div>
                <div style="font-size:0.82rem;color:var(--text-muted);margin-top:3px">{{ $order->shipping_phone }}</div>
                <div style="font-size:0.82rem;color:var(--text-muted);margin-top:3px">{{ $order->shipping_address }}</div>
                <div style="font-size:0.82rem;color:var(--electric);font-weight:500;margin-top:3px">
                    {{ $order->shipping_city }}, {{ $order->shipping_country }}
                </div>
            </div>
 
            {{-- Payment Info --}}
            @if($order->payment)
            <div class="card-dark p-3 mb-3">
                <div style="font-size:0.78rem;font-weight:600;color:var(--warning);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">
                    <i class="bi bi-credit-card me-1"></i>Payment
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span style="font-size:0.82rem;color:var(--text-muted)">Method</span>
                    <span style="font-size:0.82rem;font-weight:500">{{ str_replace('_',' ', ucwords($order->payment->payment_method)) }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="font-size:0.82rem;color:var(--text-muted)">Status</span>
                    <span class="status-badge {{ $order->payment->payment_status==='paid' ? 'badge-success' : 'badge-warning' }}" style="font-size:0.7rem">
                        {{ ucfirst($order->payment->payment_status) }}
                    </span>
                </div>
            </div>
            @endif
 
            {{-- Order Meta --}}
            <div class="card-dark p-3 mb-3">
                <div style="font-size:0.78rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">Order Info</div>
                <div class="d-flex justify-content-between mb-1">
                    <span style="font-size:0.82rem;color:var(--text-muted)">Placed On</span>
                    <span style="font-size:0.82rem">{{ $order->created_at->format('d M Y') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="font-size:0.82rem;color:var(--text-muted)">Items</span>
                    <span style="font-size:0.82rem">{{ $order->items->count() }}</span>
                </div>
                @if($order->notes)
                <div style="margin-top:0.75rem;padding-top:0.75rem;border-top:1px solid var(--navy-border)">
                    <div style="font-size:0.72rem;color:var(--text-faint);margin-bottom:0.2rem">Notes</div>
                    <div style="font-size:0.82rem;color:var(--text-muted)">{{ $order->notes }}</div>
                </div>
                @endif
            </div>
 
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('orders.history') }}" class="btn btn-outline-electric py-2">
                    <i class="bi bi-arrow-left me-2"></i>All Orders
                </a>
                <a href="{{ route('products.index') }}" class="btn py-2" style="background:var(--navy-border);color:var(--text-muted)">
                    <i class="bi bi-grid me-2"></i>Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>
@endsection