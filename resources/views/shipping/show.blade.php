<!-- =====================================================================
    resources/views/shipping/show.blade.php
=====================================================================  -->
@extends('layouts.app')
@section('title', 'Shipment ' . $shipping->tracking_number . ' — SwiftShip')
 
@section('content')
<div class="page-header">
    <div class="container">
        <nav style="font-size:0.8rem;color:var(--text-faint);margin-bottom:0.5rem">
            <a href="{{ route('dashboard') }}" style="color:var(--text-faint)">Dashboard</a>
            <span class="mx-2">/</span>
            <a href="{{ route('shipping.index') }}" style="color:var(--text-faint)">Shipments</a>
            <span class="mx-2">/</span>
            <span style="color:var(--text-muted)">{{ $shipping->tracking_number }}</span>
        </nav>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <h1 style="font-size:1.4rem;margin:0"><i class="bi bi-truck me-2" style="color:var(--electric)"></i>{{ $shipping->tracking_number }}</h1>
            <span class="status-badge
                @if($shipping->shipment_status === 'delivered') badge-success
                @elseif($shipping->shipment_status === 'in_transit') badge-electric
                @elseif($shipping->shipment_status === 'cancelled') badge-danger
                @elseif($shipping->shipment_status === 'shipped') badge-purple
                @else badge-warning @endif">
                {{ str_replace('_',' ', ucwords($shipping->shipment_status)) }}
            </span>
        </div>
    </div>
</div>
 
<div class="container py-4">
    <div class="row g-4">
 
        {{-- ── Left: Timeline ── --}}
        <div class="col-lg-4">
            <div class="card-dark p-4">
                <h5 style="font-size:0.95rem;font-weight:700;margin-bottom:1.5rem;color:var(--electric)">
                    <i class="bi bi-geo-alt me-2"></i>Shipment Timeline
                </h5>
                @php
                    $steps = [
                        ['pending',    'bi-clock',           'Request Submitted',  'Your shipping request has been received.'],
                        ['confirmed',  'bi-patch-check',     'Confirmed',          'Shipment confirmed by our team.'],
                        ['processing', 'bi-gear',            'Processing',         'Package is being prepared for pickup.'],
                        ['shipped',    'bi-box-seam',        'Shipped',            'Package has been picked up.'],
                        ['in_transit', 'bi-truck',           'In Transit',         'Package is on its way to the destination.'],
                        ['delivered',  'bi-check-circle',    'Delivered',          'Package successfully delivered.'],
                    ];
                    $statusOrder = ['pending','confirmed','processing','shipped','in_transit','delivered'];
                    $currentIdx  = array_search($shipping->shipment_status, $statusOrder);
                @endphp
                @foreach($steps as $i => [$status, $icon, $label, $desc])
                    @php
                        $idx  = array_search($status, $statusOrder);
                        $done = $idx < $currentIdx;
                        $active = $idx === $currentIdx;
                    @endphp
                    <div class="timeline-step">
                        <div class="timeline-dot {{ $active ? 'active' : ($done ? 'done' : 'pending') }}">
                            <i class="bi {{ $icon }}"></i>
                        </div>
                        <div style="padding-top:4px">
                            <div style="font-size:0.88rem;font-weight:{{ $active ? '700' : '500' }};color:{{ $active ? 'var(--text-main)' : ($done ? 'var(--success)' : 'var(--text-faint)') }}">
                                {{ $label }}
                            </div>
                            <div style="font-size:0.75rem;color:var(--text-faint);margin-top:2px;line-height:1.4">{{ $desc }}</div>
                        </div>
                    </div>
                @endforeach
 
                @if($shipping->status_notes)
                    <div style="background:rgba(0,194,255,0.06);border:1px solid rgba(0,194,255,0.15);border-radius:8px;padding:0.85rem;margin-top:0.5rem">
                        <div style="font-size:0.75rem;font-weight:600;color:var(--electric);margin-bottom:0.35rem">
                            <i class="bi bi-info-circle me-1"></i>Status Note
                        </div>
                        <div style="font-size:0.82rem;color:var(--text-muted)">{{ $shipping->status_notes }}</div>
                    </div>
                @endif
            </div>
        </div>
 
        {{-- ── Right: Details ── --}}
        <div class="col-lg-8">
            <div class="row g-3">
 
                {{-- Sender --}}
                <div class="col-md-6">
                    <div class="card-dark p-3">
                        <div style="font-size:0.78rem;font-weight:600;color:var(--electric);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">
                            <i class="bi bi-person me-1"></i>Sender
                        </div>
                        <div style="font-weight:600;font-size:0.9rem">{{ $shipping->sender_name }}</div>
                        <div style="font-size:0.82rem;color:var(--text-muted);margin-top:0.2rem">{{ $shipping->sender_phone }}</div>
                        <div style="font-size:0.82rem;color:var(--text-muted);margin-top:0.2rem">{{ $shipping->pickup_address }}</div>
                        <div style="font-size:0.82rem;color:var(--electric);margin-top:0.2rem;font-weight:500">
                            <i class="bi bi-geo-alt me-1"></i>{{ $shipping->pickup_city }}
                        </div>
                    </div>
                </div>
 
                {{-- Recipient --}}
                <div class="col-md-6">
                    <div class="card-dark p-3">
                        <div style="font-size:0.78rem;font-weight:600;color:var(--accent);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">
                            <i class="bi bi-person-check me-1"></i>Recipient
                        </div>
                        <div style="font-weight:600;font-size:0.9rem">{{ $shipping->recipient_name }}</div>
                        <div style="font-size:0.82rem;color:var(--text-muted);margin-top:0.2rem">{{ $shipping->recipient_phone }}</div>
                        <div style="font-size:0.82rem;color:var(--text-muted);margin-top:0.2rem">{{ $shipping->destination_address }}</div>
                        <div style="font-size:0.82rem;color:var(--accent);margin-top:0.2rem;font-weight:500">
                            <i class="bi bi-geo-alt me-1"></i>{{ $shipping->destination_city }}
                        </div>
                    </div>
                </div>
 
                {{-- Package Info --}}
                <div class="col-12">
                    <div class="card-dark p-3">
                        <div style="font-size:0.78rem;font-weight:600;color:var(--warning);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">
                            <i class="bi bi-box-seam me-1"></i>Package Details
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div style="font-size:0.75rem;color:var(--text-faint)">Description</div>
                                <div style="font-size:0.88rem;font-weight:500;margin-top:2px">{{ $shipping->package_description }}</div>
                            </div>
                            @if($shipping->package_weight)
                            <div class="col-md-3">
                                <div style="font-size:0.75rem;color:var(--text-faint)">Weight</div>
                                <div style="font-size:0.88rem;font-weight:500;margin-top:2px">{{ $shipping->package_weight }} kg</div>
                            </div>
                            @endif
                            @if($shipping->package_dimensions)
                            <div class="col-md-3">
                                <div style="font-size:0.75rem;color:var(--text-faint)">Dimensions</div>
                                <div style="font-size:0.88rem;font-weight:500;margin-top:2px">{{ $shipping->package_dimensions }}</div>
                            </div>
                            @endif
                            @if($shipping->declared_value)
                            <div class="col-md-3">
                                <div style="font-size:0.75rem;color:var(--text-faint)">Declared Value</div>
                                <div style="font-size:0.88rem;font-weight:500;margin-top:2px">PKR {{ number_format($shipping->declared_value) }}</div>
                            </div>
                            @endif
                            <div class="col-md-3">
                                <div style="font-size:0.75rem;color:var(--text-faint)">Shipping Cost</div>
                                <div style="font-size:0.95rem;font-weight:700;color:var(--electric);margin-top:2px">PKR {{ number_format($shipping->shipping_cost) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
 
                {{-- Dates --}}
                <div class="col-12">
                    <div class="card-dark p-3">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div style="font-size:0.75rem;color:var(--text-faint)">Submitted On</div>
                                <div style="font-size:0.88rem;font-weight:500;margin-top:2px">{{ $shipping->created_at->format('d M Y, h:i A') }}</div>
                            </div>
                            @if($shipping->estimated_delivery)
                            <div class="col-md-4">
                                <div style="font-size:0.75rem;color:var(--text-faint)">Estimated Delivery</div>
                                <div style="font-size:0.88rem;font-weight:500;margin-top:2px;color:var(--warning)">{{ $shipping->estimated_delivery->format('d M Y') }}</div>
                            </div>
                            @endif
                            <div class="col-md-4">
                                <div style="font-size:0.75rem;color:var(--text-faint)">Tracking Number</div>
                                <div style="font-size:0.88rem;font-weight:700;margin-top:2px;font-family:'Outfit',sans-serif;color:var(--electric)">{{ $shipping->tracking_number }}</div>
                            </div>
                        </div>
                    </div>
                </div>
 
                <div class="col-12 d-flex gap-2 flex-wrap">
                    <a href="{{ route('shipping.track', ['tracking_number' => $shipping->tracking_number]) }}" class="btn btn-outline-electric px-4 py-2">
                        <i class="bi bi-search me-2"></i>Track Publicly
                    </a>
                    <a href="{{ route('shipping.index') }}" class="btn py-2 px-4" style="background:var(--navy-border);color:var(--text-muted)">
                        <i class="bi bi-arrow-left me-2"></i>Back to Shipments
                    </a>
                </div>
 
            </div>
        </div>
    </div>
</div>
@endsection