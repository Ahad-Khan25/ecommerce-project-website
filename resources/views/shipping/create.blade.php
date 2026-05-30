<!-- =====================================================================
    resources/views/shipping/create.blade.php
=====================================================================  -->
@extends('layouts.app')
@section('title', 'Ship Your Order — SwiftShip')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="section-eyebrow mb-1">Logistics</div>
        <h1 style="font-size:1.5rem;margin:0">
            <i class="bi bi-truck me-2" style="color:var(--electric)"></i>Ship Your Order
        </h1>
    </div>
</div>

<div class="container py-4" style="max-width:700px">

    @if($orders->isEmpty())
        <div class="card-dark p-5 text-center">
            <i class="bi bi-bag-x" style="font-size:3rem;color:var(--text-faint);display:block;margin-bottom:1rem"></i>
            <h4 style="color:var(--text-muted);margin-bottom:0.5rem">No orders available to ship</h4>
            <p style="color:var(--text-faint);font-size:0.88rem;margin-bottom:1.5rem">
                You can only ship products you have purchased from SwiftShip.
                Once your order is confirmed, you can request shipping.
            </p>
            <a href="{{ route('products.index') }}" class="btn btn-electric px-4 py-2">
                <i class="bi bi-grid me-2"></i>Browse Products
            </a>
        </div>
    @else
        <div class="card-dark p-4" style="position:relative;overflow:hidden">
            <div style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--electric),var(--accent))"></div>

            <div class="alert-dark-info p-3 mb-4 rounded-2" style="font-size:0.85rem">
                <i class="bi bi-info-circle me-2"></i>
                Shipping is only available for products purchased on SwiftShip. Select your order below.
            </div>

            @if($errors->any())
                <div class="alert-dark-error p-3 mb-4 rounded-2" style="font-size:0.83rem">
                    @foreach($errors->all() as $err)<div>• {{ $err }}</div>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('shipping.store') }}" id="shippingForm">
                @csrf

                {{-- Order Selection --}}
                <div class="mb-4">
                    <label class="form-label-dark" style="font-size:0.9rem;font-weight:600;color:var(--text-main)">
                        <i class="bi bi-receipt me-2" style="color:var(--electric)"></i>Select Order to Ship *
                    </label>
                    <div class="d-flex flex-column gap-2" id="orderList">
                        @foreach($orders as $order)
                        <label style="cursor:pointer" class="order-option">
                            <input type="radio" name="order_id" value="{{ $order->id }}"
                                   {{ old('order_id') == $order->id ? 'checked' : '' }}
                                   onchange="selectOrder(this)"
                                   style="display:none">
                            <div class="order-card" style="background:var(--navy-mid);border:1.5px solid var(--navy-border);border-radius:10px;padding:1rem;transition:all .2s">
                                <div class="d-flex align-items-start justify-content-between gap-2 flex-wrap">
                                    <div>
                                        <div style="font-family:'Outfit',sans-serif;font-weight:700;color:var(--electric);font-size:0.9rem">
                                            {{ $order->order_number }}
                                        </div>
                                        <div style="font-size:0.78rem;color:var(--text-faint);margin-top:2px">
                                            {{ $order->created_at->format('d M Y') }}
                                            · {{ $order->items->count() }} item(s)
                                        </div>
                                        <div style="margin-top:0.5rem;font-size:0.82rem;color:var(--text-muted)">
                                            @foreach($order->items->take(3) as $item)
                                                <span style="display:inline-block;background:rgba(0,194,255,0.07);border:1px solid rgba(0,194,255,0.12);border-radius:5px;padding:1px 7px;margin:2px 2px 2px 0;font-size:0.75rem">
                                                    {{ Str::limit($item->product_title, 25) }}
                                                </span>
                                            @endforeach
                                            @if($order->items->count() > 3)
                                                <span style="font-size:0.75rem;color:var(--text-faint)">+{{ $order->items->count() - 3 }} more</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div style="text-align:right;flex-shrink:0">
                                        <div style="font-weight:700;font-family:'Outfit',sans-serif;color:var(--text-main)">
                                            PKR {{ number_format($order->total_price) }}
                                        </div>
                                        <span class="status-badge mt-1 d-inline-block
                                            @if($order->order_status==='delivered') badge-success
                                            @elseif($order->order_status==='shipped') badge-electric
                                            @else badge-warning @endif">
                                            {{ ucfirst($order->order_status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <hr class="divider-dark my-4">

                {{-- Recipient --}}
                <div style="font-weight:700;font-size:0.9rem;color:var(--accent);margin-bottom:1rem">
                    <i class="bi bi-person-check me-2"></i>Delivery Details
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-dark">Recipient Name *</label>
                        <input type="text" name="recipient_name" value="{{ old('recipient_name') }}"
                               class="form-control form-control-dark" required
                               placeholder="Who will receive the package?">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-dark">Recipient Phone *</label>
                        <input type="tel" name="recipient_phone" value="{{ old('recipient_phone') }}"
                               class="form-control form-control-dark" required
                               placeholder="+92-300-0000000">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label-dark">Delivery Address *</label>
                        <textarea name="destination_address" rows="2"
                                  class="form-control form-control-dark" required
                                  placeholder="Full street address">{{ old('destination_address') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label-dark">City *</label>
                        <input type="text" name="destination_city" value="{{ old('destination_city') }}"
                               class="form-control form-control-dark" required
                               placeholder="e.g. Karachi">
                    </div>
                </div>

                {{-- Cost preview --}}
                <div id="costPreview" style="display:none;margin-top:1.25rem">
                    <div style="background:rgba(0,194,255,0.06);border:1px solid rgba(0,194,255,0.15);border-radius:8px;padding:1rem;display:flex;justify-content:space-between;align-items:center">
                        <div style="font-size:0.85rem;color:var(--text-muted)">
                            <i class="bi bi-truck me-2" style="color:var(--electric)"></i>Estimated Shipping Cost
                        </div>
                        <div style="font-family:'Outfit',sans-serif;font-weight:800;font-size:1.1rem;color:var(--electric)">
                            PKR 200
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-electric px-5 py-2">
                        <i class="bi bi-truck me-2"></i>Submit Shipping Request
                    </button>
                    <a href="{{ route('shipping.index') }}" class="btn btn-outline-electric px-4 py-2 ms-2">Cancel</a>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function selectOrder(radio) {
    // Reset all cards
    document.querySelectorAll('.order-card').forEach(card => {
        card.style.borderColor = 'var(--navy-border)';
        card.style.background  = 'var(--navy-mid)';
    });
    // Highlight selected
    const selected = radio.closest('.order-option').querySelector('.order-card');
    selected.style.borderColor = 'var(--electric)';
    selected.style.background  = 'rgba(0,194,255,0.05)';
    // Show cost preview
    document.getElementById('costPreview').style.display = 'block';
}

// Restore selected state on page load (after validation error)
document.addEventListener('DOMContentLoaded', () => {
    const checked = document.querySelector('input[name="order_id"]:checked');
    if (checked) selectOrder(checked);
});
</script>
@endpush