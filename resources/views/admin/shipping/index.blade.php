<!-- =====================================================================
    resources/views/admin/shipping/index.blade.php
=====================================================================  -->
@extends('layouts.admin')
@section('title', 'Shipments — Admin SwiftShip')
 
@section('content')
 
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <div class="section-eyebrow mb-1">Logistics</div>
        <h1 style="font-size:1.4rem;margin:0">Shipments</h1>
    </div>
    <div style="font-size:0.82rem;color:var(--text-muted)">{{ $shipments->total() }} total shipments</div>
</div>
 
<div class="card-dark p-3 mb-4">
    <form method="GET" action="{{ route('admin.shipping.index') }}" class="d-flex gap-3 flex-wrap align-items-end">
        <div style="flex:1;min-width:180px">
            <label class="form-label-dark mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control form-control-dark" placeholder="Tracking # or recipient...">
        </div>
        <div style="min-width:160px">
            <label class="form-label-dark mb-1">Status</label>
            <select name="status" class="form-select form-select-dark">
                <option value="">All Statuses</option>
                @foreach(['pending','confirmed','processing','shipped','in_transit','delivered','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status')===$s ? 'selected' : '' }}>{{ str_replace('_',' ', ucfirst($s)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-electric px-4 py-2">Filter</button>
            <a href="{{ route('admin.shipping.index') }}" class="btn btn-outline-electric px-4 py-2">Clear</a>
        </div>
    </form>
</div>
 
<div class="card-dark">
    <div style="overflow-x:auto">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr>
                    <th>Tracking #</th>
                    <th>Customer</th>
                    <th>From → To</th>
                    <th>Package</th>
                    <th>Cost</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($shipments as $shipment)
                <tr>
                    <td>
                        <a href="{{ route('admin.shipping.show', $shipment) }}"
                           style="color:var(--accent);font-weight:700;font-family:'Outfit',sans-serif;font-size:0.85rem">
                            {{ $shipment->tracking_number }}
                        </a>
                    </td>
                    <td>
                        <div style="font-size:0.85rem;font-weight:500">{{ $shipment->user->name }}</div>
                        <div style="font-size:0.73rem;color:var(--text-faint)">{{ $shipment->sender_name }}</div>
                    </td>
                    <td style="font-size:0.83rem;color:var(--text-muted)">
                        <span style="color:var(--electric)">{{ $shipment->pickup_city }}</span>
                        <span style="color:var(--text-faint)"> → </span>
                        <span style="color:var(--accent)">{{ $shipment->destination_city }}</span>
                    </td>
                    <td style="font-size:0.82rem;color:var(--text-muted);max-width:140px">
                        {{ Str::limit($shipment->package_description, 30) }}
                    </td>
                    <td style="font-weight:600;font-size:0.85rem">PKR {{ number_format($shipment->shipping_cost) }}</td>
                    <td style="color:var(--text-muted);font-size:0.83rem">{{ $shipment->created_at->format('d M Y') }}</td>
                    <td>
                        <span class="status-badge
                            @if($shipment->shipment_status==='delivered') badge-success
                            @elseif($shipment->shipment_status==='in_transit') badge-electric
                            @elseif($shipment->shipment_status==='cancelled') badge-danger
                            @elseif($shipment->shipment_status==='shipped') badge-purple
                            @elseif($shipment->shipment_status==='confirmed') badge-accent
                            @else badge-warning @endif">
                            {{ str_replace('_',' ', ucwords($shipment->shipment_status)) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.shipping.show', $shipment) }}"
                           class="btn btn-sm px-3" style="background:rgba(255,107,43,0.1);border:1px solid rgba(255,107,43,0.2);color:var(--accent);font-size:0.75rem">
                            Manage
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;color:var(--text-faint);padding:3rem">No shipments found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($shipments->hasPages())
        <div style="padding:1rem;border-top:1px solid var(--navy-border);display:flex;justify-content:center">
            {{ $shipments->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection