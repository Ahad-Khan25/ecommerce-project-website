=====================================================================
    resources/views/admin/shipping/show.blade.php
===================================================================== 
@extends('layouts.admin')
@section('title', 'Shipment ' . $shipping->tracking_number)
 
@section('content')
 
<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
    <a href="{{ route('admin.shipping.index') }}" style="color:var(--text-muted);font-size:0.85rem">
        <i class="bi bi-arrow-left me-1"></i>Shipments
    </a>
    <span style="color:var(--text-faint)">/</span>
    <span style="font-size:0.85rem;color:var(--accent);font-family:'Outfit',sans-serif;font-weight:700">{{ $shipping->tracking_number }}</span>
</div>
 
<div class="row g-4">
 
    {{-- ── Left: Update form ── --}}
    <div class="col-lg-7">
 
        {{-- Package + Route summary --}}
        <div class="card-dark p-4 mb-4">
            <div style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--accent),rgba(255,107,43,0));border-radius:12px 12px 0 0"></div>
 
            <div class="row g-3">
                <div class="col-md-6">
                    <div style="font-size:0.72rem;color:var(--text-faint);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.5rem">
                        <i class="bi bi-person me-1" style="color:var(--electric)"></i>Sender
                    </div>
                    <div style="font-weight:600;font-size:0.9rem">{{ $shipping->sender_name }}</div>
                    <div style="font-size:0.82rem;color:var(--text-muted)">{{ $shipping->sender_phone }}</div>
                    <div style="font-size:0.82rem;color:var(--text-muted)">{{ $shipping->pickup_address }}</div>
                    <div style="font-size:0.82rem;color:var(--electric);font-weight:500;margin-top:2px">
                        <i class="bi bi-geo-alt me-1"></i>{{ $shipping->pickup_city }}
                    </div>
                </div>
                <div class="col-md-6">
                    <div style="font-size:0.72rem;color:var(--text-faint);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.5rem">
                        <i class="bi bi-person-check me-1" style="color:var(--accent)"></i>Recipient
                    </div>
                    <div style="font-weight:600;font-size:0.9rem">{{ $shipping->recipient_name }}</div>
                    <div style="font-size:0.82rem;color:var(--text-muted)">{{ $shipping->recipient_phone }}</div>
                    <div style="font-size:0.82rem;color:var(--text-muted)">{{ $shipping->destination_address }}</div>
                    <div style="font-size:0.82rem;color:var(--accent);font-weight:500;margin-top:2px">
                        <i class="bi bi-geo-alt me-1"></i>{{ $shipping->destination_city }}
                    </div>
                </div>
                <div class="col-12">
                    <hr class="divider-dark">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div style="font-size:0.72rem;color:var(--text-faint);margin-bottom:3px">Package Description</div>
                            <div style="font-size:0.88rem;font-weight:500">{{ $shipping->package_description }}</div>
                        </div>
                        @if($shipping->package_weight)
                        <div class="col-md-3">
                            <div style="font-size:0.72rem;color:var(--text-faint);margin-bottom:3px">Weight</div>
                            <div style="font-size:0.88rem;font-weight:500">{{ $shipping->package_weight }} kg</div>
                        </div>
                        @endif
                        <div class="col-md-3">
                            <div style="font-size:0.72rem;color:var(--text-faint);margin-bottom:3px">Shipping Cost</div>
                            <div style="font-size:0.95rem;font-weight:700;color:var(--electric)">PKR {{ number_format($shipping->shipping_cost) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
 
        {{-- Update status form --}}
        <div class="card-dark p-4">
            <h5 style="font-size:0.95rem;font-weight:700;margin-bottom:1.25rem;color:var(--accent)">
                <i class="bi bi-arrow-repeat me-2"></i>Update Shipment Status
            </h5>
            <form method="POST" action="{{ route('admin.shipping.updateStatus', $shipping) }}">
                @csrf @method('PATCH')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-dark">Shipment Status</label>
                        <select name="shipment_status" class="form-select form-select-dark">
                            @foreach(['pending','confirmed','processing','shipped','in_transit','delivered','cancelled'] as $s)
                                <option value="{{ $s }}" {{ $shipping->shipment_status===$s ? 'selected' : '' }}>
                                    {{ str_replace('_',' ', ucfirst($s)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-dark">Estimated Delivery</label>
                        <input type="date" name="estimated_delivery"
                               value="{{ $shipping->estimated_delivery?->format('Y-m-d') }}"
                               class="form-control form-control-dark">
                    </div>
                    <div class="col-12">
                        <label class="form-label-dark">Status Notes (shown to customer)</label>
                        <textarea name="status_notes" rows="3" class="form-control form-control-dark"
                                  placeholder="e.g. Package is at Lahore hub, expected delivery tomorrow">{{ $shipping->status_notes }}</textarea>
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
 
    {{-- ── Right: Meta ── --}}
    <div class="col-lg-5">
 
        {{-- Status card --}}
        <div class="card-dark p-3 mb-3">
            <div style="font-size:0.72rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">Current Status</div>
            <div style="font-size:1.5rem;font-weight:800;font-family:'Outfit',sans-serif">
                <span class="status-badge
                    @if($shipping->shipment_status==='delivered') badge-success
                    @elseif($shipping->shipment_status==='in_transit') badge-electric
                    @elseif($shipping->shipment_status==='cancelled') badge-danger
                    @elseif($shipping->shipment_status==='shipped') badge-purple
                    @else badge-warning @endif" style="font-size:0.85rem;padding:0.4em 1em">
                    {{ str_replace('_',' ', ucwords($shipping->shipment_status)) }}
                </span>
            </div>
            <div style="margin-top:0.75rem;font-size:0.78rem;color:var(--text-faint)">
                Submitted {{ $shipping->created_at->format('d M Y, h:i A') }}
            </div>
            @if($shipping->estimated_delivery)
            <div style="margin-top:0.3rem;font-size:0.78rem;color:var(--warning)">
                <i class="bi bi-calendar me-1"></i>Est. delivery: {{ $shipping->estimated_delivery->format('d M Y') }}
            </div>
            @endif
        </div>
 
        {{-- Customer --}}
        <div class="card-dark p-3 mb-3">
            <div style="font-size:0.72rem;font-weight:600;color:var(--electric);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">Submitted By</div>
            <div style="font-weight:600;font-size:0.9rem">{{ $shipping->user->name }}</div>
            <div style="font-size:0.82rem;color:var(--text-muted)">{{ $shipping->user->email }}</div>
            <div style="font-size:0.82rem;color:var(--text-muted)">{{ $shipping->user->phone }}</div>
            <a href="{{ route('admin.users.show', $shipping->user) }}" style="font-size:0.78rem;color:var(--electric);display:block;margin-top:0.5rem">View profile →</a>
        </div>
 
        {{-- Tracking link --}}
        <div class="card-dark p-3">
            <div style="font-size:0.72rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.75rem">Tracking</div>
            <div style="font-family:'Outfit',sans-serif;font-weight:800;font-size:1.15rem;color:var(--accent)">{{ $shipping->tracking_number }}</div>
            <a href="{{ route('shipping.track', ['tracking_number'=>$shipping->tracking_number]) }}"
               target="_blank" class="btn btn-outline-electric w-100 py-2 mt-2" style="font-size:0.82rem">
                <i class="bi bi-box-arrow-up-right me-2"></i>Open Public Tracking
            </a>
        </div>
 
    </div>
</div>
 
@endsection