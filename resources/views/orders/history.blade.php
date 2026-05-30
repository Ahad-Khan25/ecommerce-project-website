<!-- =====================================================================
    resources/views/orders/history.blade.php
=====================================================================  -->
@extends('layouts.app')
@section('title', 'My Orders — SwiftShip')
 
@section('content')
<div class="page-header">
    <div class="container">
        <div class="section-eyebrow mb-1">Account</div>
        <h1 style="font-size:1.5rem;margin:0"><i class="bi bi-receipt me-2" style="color:var(--electric)"></i>My Orders</h1>
    </div>
</div>
 
<div class="container py-4">
    @if($orders->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-receipt" style="font-size:3.5rem;color:var(--text-faint)"></i>
            <h3 style="margin-top:1rem;color:var(--text-muted)">No orders yet</h3>
            <p style="color:var(--text-faint);font-size:0.9rem">Start shopping and your orders will appear here.</p>
            <a href="{{ route('products.index') }}" class="btn btn-electric px-5 py-2">Browse Products</a>
        </div>
    @else
        <div class="card-dark">
            <div style="overflow-x:auto">
                <table class="table table-dark-custom mb-0">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Order Status</th>
                            <th>Payment</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" style="color:var(--electric);font-weight:600;font-family:'Outfit',sans-serif">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td style="color:var(--text-muted)">{{ $order->created_at->format('d M Y') }}</td>
                            <td style="color:var(--text-muted)">{{ $order->items->count() }} item(s)</td>
                            <td style="font-weight:700;color:var(--text-main)">PKR {{ number_format($order->total_price) }}</td>
                            <td>
                                <span class="status-badge
                                    @if($order->order_status==='delivered') badge-success
                                    @elseif($order->order_status==='shipped') badge-electric
                                    @elseif($order->order_status==='cancelled') badge-danger
                                    @elseif($order->order_status==='processing') badge-accent
                                    @else badge-warning @endif">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </td>
                            <td>
                                <span class="status-badge {{ $order->payment_status==='paid' ? 'badge-success' : ($order->payment_status==='failed' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-electric btn-sm px-3" style="font-size:0.75rem">View</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
 
        @if($orders->hasPages())
            <div class="d-flex justify-content-center mt-4">{{ $orders->links('pagination::bootstrap-5') }}</div>
        @endif
    @endif
</div>
@endsection