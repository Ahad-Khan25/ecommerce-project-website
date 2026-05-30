<!-- =====================================================================
    resources/views/shipping/track.blade.php
=====================================================================  -->
@extends('layouts.app')
@section('title', 'Track Shipment — SwiftShip')
 
@section('content')
<div class="page-header">
    <div class="container">
        <div class="section-eyebrow mb-1">Live Tracking</div>
        <h1 style="font-size:1.5rem;margin:0"><i class="bi bi-geo-alt me-2" style="color:var(--electric)"></i>Track Your Shipment</h1>
    </div>
</div>
 
<div class="container py-4" style="max-width:680px">
 
    {{-- Search box --}}
    <div class="card-dark p-4 mb-4" style="position:relative;overflow:hidden">
        <div style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--electric),var(--accent))"></div>
        <h5 style="font-size:0.95rem;font-weight:700;margin-bottom:1rem">Enter Tracking Number</h5>
        <form method="GET" action="{{ route('shipping.track') }}">
            <div class="d-flex gap-2">
                <input type="text" name="tracking_number"
                    value="{{ request('tracking_number') }}"
                    class="form-control form-control-dark flex-grow-1"
                    placeholder="e.g. SWF-A1B2C3D4"
                    required autofocus>
                <button type="submit" class="btn btn-electric px-4">
                    <i class="bi bi-search me-1"></i>Track
                </button>
            </div>
        </form>
    </div>
 
    @if(request('tracking_number') && !$shipment)
        <div class="alert-dark-error p-4 rounded-2 text-center">
            <i class="bi bi-exclamation-circle" style="font-size:2rem;display:block;margin-bottom:0.75rem"></i>
            <div style="font-weight:600;margin-bottom:0.3rem">Tracking number not found</div>
            <div style="font-size:0.85rem">Please check the number and try again.</div>
        </div>
    @endif
 
    @if($shipment)
        <div class="card-dark p-4">
            {{-- Header --}}
            <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
                <div>
                    <div style="font-size:0.75rem;color:var(--text-faint);margin-bottom:0.2rem">Tracking Number</div>
                    <div style="font-family:'Outfit',sans-serif;font-weight:800;font-size:1.2rem;color:var(--electric)">{{ $shipment->tracking_number }}</div>
                </div>
                <span class="status-badge
                    @if($shipment->shipment_status==='delivered') badge-success
                    @elseif($shipment->shipment_status==='in_transit') badge-electric
                    @elseif($shipment->shipment_status==='cancelled') badge-danger
                    @elseif($shipment->shipment_status==='shipped') badge-purple
                    @else badge-warning @endif">
                    {{ str_replace('_',' ', ucwords($shipment->shipment_status)) }}
                </span>
            </div>
 
            {{-- Route --}}
            <div style="background:var(--navy-mid);border-radius:8px;padding:1rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:1rem">
                <div style="text-align:center;flex:1">
                    <div style="font-size:0.72rem;color:var(--text-faint)">FROM</div>
                    <div style="font-weight:700;font-size:0.95rem;color:var(--electric)">{{ $shipment->pickup_city }}</div>
                </div>
                <div style="flex:2;text-align:center">
                    <div style="height:2px;background:linear-gradient(90deg,var(--electric),var(--accent));border-radius:2px;position:relative">
                        <i class="bi bi-truck" style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);background:var(--navy-mid);padding:0 4px;color:var(--text-muted);font-size:0.9rem"></i>
                    </div>
                </div>
                <div style="text-align:center;flex:1">
                    <div style="font-size:0.72rem;color:var(--text-faint)">TO</div>
                    <div style="font-weight:700;font-size:0.95rem;color:var(--accent)">{{ $shipment->destination_city }}</div>
                </div>
            </div>
 
            {{-- Timeline --}}
            @php
                $steps = [
                    ['pending','bi-clock','Request Submitted'],
                    ['confirmed','bi-patch-check','Confirmed'],
                    ['processing','bi-gear','Processing'],
                    ['shipped','bi-box-seam','Shipped'],
                    ['in_transit','bi-truck','In Transit'],
                    ['delivered','bi-check-circle','Delivered'],
                ];
                $statusOrder = ['pending','confirmed','processing','shipped','in_transit','delivered'];
                $currentIdx  = array_search($shipment->shipment_status, $statusOrder);
            @endphp
            @foreach($steps as $i => [$status, $icon, $label])
                @php
                    $idx    = array_search($status, $statusOrder);
                    $done   = $idx < $currentIdx;
                    $active = $idx === $currentIdx;
                @endphp
                <div class="timeline-step">
                    <div class="timeline-dot {{ $active ? 'active' : ($done ? 'done' : 'pending') }}">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    <div style="padding-top:6px">
                        <div style="font-size:0.88rem;font-weight:{{ $active ? '700' : '500' }};color:{{ $active ? 'var(--text-main)' : ($done ? 'var(--success)' : 'var(--text-faint)') }}">
                            {{ $label }}
                        </div>
                    </div>
                </div>
            @endforeach
 
            @if($shipment->status_notes)
                <div class="alert-dark-info p-3 rounded-2 mt-2" style="font-size:0.83rem">
                    <i class="bi bi-info-circle me-2"></i>{{ $shipment->status_notes }}
                </div>
            @endif
 
            <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid var(--navy-border);font-size:0.78rem;color:var(--text-faint)">
                Submitted {{ $shipment->created_at->format('d M Y') }}
                @if($shipment->estimated_delivery)
                    · Estimated delivery: <span style="color:var(--warning)">{{ $shipment->estimated_delivery->format('d M Y') }}</span>
                @endif
            </div>
        </div>
    @endif
 
</div>
@endsection