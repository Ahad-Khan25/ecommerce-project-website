<!-- =====================================================================
    resources/views/dashboard/index.blade.php
=====================================================================  -->
@extends('layouts.app')
@section('title', 'Dashboard — SwiftShip')
 
@section('content')
<div class="container-fluid" style="padding:0">
    <div class="row g-0">
 
        {{-- ── Sidebar ── --}}
        <div class="col-lg-2 d-none d-lg-block">
            <div class="sidebar">
                <div class="sidebar-label">Main</div>
                <a href="{{ route('dashboard') }}"  class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>Overview
                </a>
                <a href="{{ route('orders.history') }}" class="sidebar-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>My Orders
                </a>
                <a href="{{ route('shipping.index') }}" class="sidebar-link {{ request()->routeIs('shipping.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i>My Shipments
                </a>
                <a href="{{ route('cart.index') }}" class="sidebar-link {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                    <i class="bi bi-bag"></i>Cart
                </a>
                <div class="sidebar-label">Account</div>
                <a href="{{ route('dashboard.profile') }}" class="sidebar-link {{ request()->routeIs('dashboard.profile') ? 'active' : '' }}">
                    <i class="bi bi-person"></i>Profile
                </a>
                <div class="sidebar-label">Actions</div>
                <a href="{{ route('products.index') }}" class="sidebar-link">
                    <i class="bi bi-grid"></i>Shop
                </a>
                <a href="{{ route('shipping.create') }}" class="sidebar-link">
                    <i class="bi bi-plus-circle"></i>Ship Package
                </a>
            </div>
        </div>
 
        {{-- ── Main Content ── --}}
        <div class="col-lg-10 p-4">
 
            {{-- Header --}}
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
                <div>
                    <div class="section-eyebrow mb-1">Welcome back</div>
                    <h1 style="font-size:1.5rem;margin:0">{{ $user->name }}</h1>
                </div>
                <a href="{{ route('shipping.create') }}" class="btn btn-electric px-4 py-2">
                    <i class="bi bi-plus-circle me-2"></i>Ship Package
                </a>
            </div>
 
            {{-- Stats row --}}
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon electric"><i class="bi bi-receipt"></i></div>
                            <div>
                                <div class="stat-value">{{ $totalOrders }}</div>
                                <div class="stat-label">Total Orders</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card warning">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon warning"><i class="bi bi-hourglass-split"></i></div>
                            <div>
                                <div class="stat-value">{{ $pendingOrders }}</div>
                                <div class="stat-label">Pending Orders</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card accent">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon accent"><i class="bi bi-truck"></i></div>
                            <div>
                                <div class="stat-value">{{ $totalShipments }}</div>
                                <div class="stat-label">Total Shipments</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card success">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon success"><i class="bi bi-person-check"></i></div>
                            <div>
                                <div class="stat-value">Active</div>
                                <div class="stat-label">Account Status</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
 
            <div class="row g-4">
                {{-- Recent Orders --}}
                <div class="col-lg-6">
                    <div class="card-dark" style="height:100%">
                        <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--navy-border);display:flex;justify-content:space-between;align-items:center">
                            <span style="font-weight:700;font-size:0.9rem">Recent Orders</span>
                            <a href="{{ route('orders.history') }}" style="font-size:0.78rem;color:var(--electric)">View all</a>
                        </div>
                        @if($recentOrders->isEmpty())
                            <div style="padding:2rem;text-align:center;color:var(--text-faint);font-size:0.85rem">
                                <i class="bi bi-receipt" style="font-size:2rem;display:block;margin-bottom:0.5rem"></i>
                                No orders yet
                            </div>
                        @else
                            @foreach($recentOrders as $order)
                            <div style="padding:0.9rem 1.25rem;border-bottom:1px solid var(--navy-border);display:flex;align-items:center;justify-content:space-between;gap:0.75rem">
                                <div>
                                    <a href="{{ route('orders.show', $order) }}" style="font-size:0.85rem;font-weight:600;color:var(--text-main)">
                                        {{ $order->order_number }}
                                    </a>
                                    <div style="font-size:0.75rem;color:var(--text-faint)">{{ $order->created_at->format('d M Y') }}</div>
                                </div>
                                <div class="text-end">
                                    <span class="status-badge badge-{{ $order->order_status === 'delivered' ? 'success' : ($order->order_status === 'cancelled' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($order->order_status) }}
                                    </span>
                                    <div style="font-size:0.8rem;font-weight:600;margin-top:2px;color:var(--electric)">PKR {{ number_format($order->total_price) }}</div>
                                </div>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
 
                {{-- Recent Shipments --}}
                <div class="col-lg-6">
                    <div class="card-dark" style="height:100%">
                        <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--navy-border);display:flex;justify-content:space-between;align-items:center">
                            <span style="font-weight:700;font-size:0.9rem">Recent Shipments</span>
                            <a href="{{ route('shipping.index') }}" style="font-size:0.78rem;color:var(--electric)">View all</a>
                        </div>
                        @if($recentShipments->isEmpty())
                            <div style="padding:2rem;text-align:center;color:var(--text-faint);font-size:0.85rem">
                                <i class="bi bi-truck" style="font-size:2rem;display:block;margin-bottom:0.5rem"></i>
                                No shipments yet.
                                <a href="{{ route('shipping.create') }}" style="color:var(--electric);display:block;margin-top:0.4rem">Create one →</a>
                            </div>
                        @else
                            @foreach($recentShipments as $shipment)
                            <div style="padding:0.9rem 1.25rem;border-bottom:1px solid var(--navy-border);display:flex;align-items:center;justify-content:space-between;gap:0.75rem">
                                <div>
                                    <a href="{{ route('shipping.show', $shipment) }}" style="font-size:0.85rem;font-weight:600;color:var(--text-main)">
                                        {{ $shipment->tracking_number }}
                                    </a>
                                    <div style="font-size:0.75rem;color:var(--text-faint)">
                                        {{ $shipment->pickup_city }} → {{ $shipment->destination_city }}
                                    </div>
                                </div>
                                <span class="status-badge badge-{{ $shipment->shipment_status === 'delivered' ? 'success' : ($shipment->shipment_status === 'in_transit' ? 'electric' : 'warning') }}">
                                    {{ str_replace('_',' ', ucfirst($shipment->shipment_status)) }}
                                </span>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
 
        </div>
    </div>
</div>
@endsection