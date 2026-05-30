<!-- =====================================================================
    resources/views/admin/users/show.blade.php
=====================================================================  -->
@extends('layouts.admin')
@section('title', $user->name . ' — Admin SwiftShip')
 
@section('content')
 
<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
    <a href="{{ route('admin.users.index') }}" style="color:var(--text-muted);font-size:0.85rem">
        <i class="bi bi-arrow-left me-1"></i>Customers
    </a>
    <span style="color:var(--text-faint)">/</span>
    <span style="font-size:0.85rem;color:var(--text-main)">{{ $user->name }}</span>
</div>
 
<div class="row g-4">
 
    {{-- ── Profile ── --}}
    <div class="col-lg-4">
 
        <div class="card-dark p-4 mb-3 text-center">
            <div style="width:72px;height:72px;border-radius:50%;background:rgba(0,194,255,0.12);border:2px solid rgba(0,194,255,0.25);display:flex;align-items:center;justify-content:center;font-size:1.6rem;color:var(--electric);font-family:'Outfit',sans-serif;font-weight:800;margin:0 auto 1rem">
                {{ strtoupper(substr($user->name,0,1)) }}
            </div>
            <h5 style="font-size:1.05rem;margin-bottom:0.25rem">{{ $user->name }}</h5>
            <div style="font-size:0.82rem;color:var(--text-muted)">{{ $user->email }}</div>
            <div style="margin-top:0.75rem">
                <span class="status-badge {{ $user->role==='admin' ? 'badge-accent' : 'badge-electric' }}">
                    {{ ucfirst($user->role) }}
                </span>
            </div>
            <div style="margin-top:0.75rem;font-size:0.78rem;color:var(--text-faint)">
                Member since {{ $user->created_at->format('d M Y') }}
            </div>
        </div>
 
        <div class="card-dark p-3 mb-3">
            <div style="font-size:0.72rem;font-weight:600;color:var(--electric);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">Contact Info</div>
            <div class="d-flex flex-column gap-2">
                <div style="font-size:0.83rem">
                    <span style="color:var(--text-faint)"><i class="bi bi-telephone me-1"></i></span>
                    <span style="color:var(--text-muted)">{{ $user->phone ?? 'Not provided' }}</span>
                </div>
                <div style="font-size:0.83rem">
                    <span style="color:var(--text-faint)"><i class="bi bi-geo-alt me-1"></i></span>
                    <span style="color:var(--text-muted)">{{ $user->address ? $user->address . ', ' . $user->city : 'Not provided' }}</span>
                </div>
                <div style="font-size:0.83rem">
                    <span style="color:var(--text-faint)"><i class="bi bi-globe me-1"></i></span>
                    <span style="color:var(--text-muted)">{{ $user->country }}</span>
                </div>
            </div>
        </div>
 
        {{-- Stats --}}
        <div class="card-dark p-3 mb-3">
            <div style="font-size:0.72rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">Activity</div>
            <div class="d-flex justify-content-between mb-2">
                <span style="font-size:0.83rem;color:var(--text-muted)">Total Orders</span>
                <span style="font-weight:700;font-size:0.9rem">{{ $stats['total_orders'] }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span style="font-size:0.83rem;color:var(--text-muted)">Total Spent</span>
                <span style="font-weight:700;font-size:0.9rem;color:var(--electric)">PKR {{ number_format($stats['total_spent']) }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span style="font-size:0.83rem;color:var(--text-muted)">Shipments</span>
                <span style="font-weight:700;font-size:0.9rem">{{ $stats['total_shipments'] }}</span>
            </div>
        </div>
 
        {{-- Role update --}}
        @if($user->id !== auth()->id())
        <div class="card-dark p-3">
            <div style="font-size:0.72rem;font-weight:600;color:var(--warning);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">
                <i class="bi bi-shield me-1"></i>Change Role
            </div>
            <form method="POST" action="{{ route('admin.users.updateRole', $user) }}">
                @csrf @method('PATCH')
                <div class="d-flex gap-2">
                    <select name="role" class="form-select form-select-dark flex-grow-1">
                        <option value="customer" {{ $user->role==='customer' ? 'selected' : '' }}>Customer</option>
                        <option value="admin"    {{ $user->role==='admin'    ? 'selected' : '' }}>Admin</option>
                    </select>
                    <button type="submit" class="btn btn-electric px-3">Update</button>
                </div>
            </form>
        </div>
        @endif
 
    </div>
 
    {{-- ── Orders + Shipments ── --}}
    <div class="col-lg-8">
 
        {{-- Recent Orders --}}
        <div class="card-dark mb-4">
            <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--navy-border)">
                <span style="font-weight:700;font-size:0.9rem"><i class="bi bi-receipt me-2" style="color:var(--electric)"></i>Orders ({{ $user->orders->count() }})</span>
            </div>
            @if($user->orders->isEmpty())
                <div style="padding:2rem;text-align:center;color:var(--text-faint);font-size:0.85rem">No orders yet.</div>
            @else
                <div style="overflow-x:auto">
                    <table class="table table-dark-custom mb-0">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->orders->take(5) as $order)
                            <tr>
                                <td style="font-family:'Outfit',sans-serif;font-weight:700;color:var(--electric);font-size:0.83rem">{{ $order->order_number }}</td>
                                <td style="color:var(--text-muted);font-size:0.83rem">{{ $order->created_at->format('d M Y') }}</td>
                                <td style="font-weight:600;font-size:0.85rem">PKR {{ number_format($order->total_price) }}</td>
                                <td>
                                    <span class="status-badge
                                        @if($order->order_status==='delivered') badge-success
                                        @elseif($order->order_status==='cancelled') badge-danger
                                        @else badge-warning @endif">
                                        {{ ucfirst($order->order_status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-electric btn-sm px-3" style="font-size:0.73rem">View</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
 
        {{-- Recent Shipments --}}
        <div class="card-dark">
            <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--navy-border)">
                <span style="font-weight:700;font-size:0.9rem"><i class="bi bi-truck me-2" style="color:var(--accent)"></i>Shipments ({{ $user->shippingRequests->count() }})</span>
            </div>
            @if($user->shippingRequests->isEmpty())
                <div style="padding:2rem;text-align:center;color:var(--text-faint);font-size:0.85rem">No shipments yet.</div>
            @else
                <div style="overflow-x:auto">
                    <table class="table table-dark-custom mb-0">
                        <thead>
                            <tr>
                                <th>Tracking #</th>
                                <th>Route</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->shippingRequests->take(5) as $shipment)
                            <tr>
                                <td style="font-family:'Outfit',sans-serif;font-weight:700;color:var(--accent);font-size:0.83rem">{{ $shipment->tracking_number }}</td>
                                <td style="font-size:0.83rem;color:var(--text-muted)">{{ $shipment->pickup_city }} → {{ $shipment->destination_city }}</td>
                                <td style="color:var(--text-muted);font-size:0.83rem">{{ $shipment->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="status-badge
                                        @if($shipment->shipment_status==='delivered') badge-success
                                        @elseif($shipment->shipment_status==='cancelled') badge-danger
                                        @elseif($shipment->shipment_status==='in_transit') badge-electric
                                        @else badge-warning @endif">
                                        {{ str_replace('_',' ', ucwords($shipment->shipment_status)) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.shipping.show', $shipment) }}" class="btn btn-sm px-3" style="background:rgba(255,107,43,0.1);border:1px solid rgba(255,107,43,0.2);color:var(--accent);font-size:0.73rem">View</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
 
    </div>
</div>
 
@endsection