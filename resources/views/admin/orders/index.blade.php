<!-- =====================================================================
    resources/views/admin/orders/index.blade.php
===================================================================== -->
@extends('layouts.admin')
@section('title', 'Orders — Admin SwiftShip')
 
@section('content')
 
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <div class="section-eyebrow mb-1">Commerce</div>
        <h1 style="font-size:1.4rem;margin:0">Orders</h1>
    </div>
    <div style="font-size:0.82rem;color:var(--text-muted)">
        {{ $orders->total() }} total orders
    </div>
</div>
 
{{-- Filters --}}
<div class="card-dark p-3 mb-4">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="d-flex gap-3 flex-wrap align-items-end">
        <div style="flex:1;min-width:180px">
            <label class="form-label-dark mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control form-control-dark" placeholder="Order # or customer name...">
        </div>
        <div style="min-width:160px">
            <label class="form-label-dark mb-1">Status</label>
            <select name="status" class="form-select form-select-dark">
                <option value="">All Statuses</option>
                @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status')===$s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-electric px-4 py-2">Filter</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-electric px-4 py-2">Clear</a>
        </div>
    </form>
</div>
 
<div class="card-dark">
    <div style="overflow-x:auto">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Order Status</th>
                    <th>Payment</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}"
                           style="color:var(--electric);font-weight:700;font-family:'Outfit',sans-serif;font-size:0.85rem">
                            {{ $order->order_number }}
                        </a>
                    </td>
                    <td>
                        <div style="font-size:0.85rem;font-weight:500">{{ $order->user->name }}</div>
                        <div style="font-size:0.73rem;color:var(--text-faint)">{{ $order->user->email }}</div>
                    </td>
                    <td style="color:var(--text-muted);font-size:0.83rem">{{ $order->created_at->format('d M Y') }}</td>
                    <td style="color:var(--text-muted);font-size:0.83rem">{{ $order->items->count() }}</td>
                    <td style="font-weight:700;font-size:0.88rem">PKR {{ number_format($order->total_price) }}</td>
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
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-electric btn-sm px-3" style="font-size:0.75rem">
                            Manage
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;color:var(--text-faint);padding:3rem">No orders found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
        <div style="padding:1rem;border-top:1px solid var(--navy-border);display:flex;justify-content:center">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
 
@endsection