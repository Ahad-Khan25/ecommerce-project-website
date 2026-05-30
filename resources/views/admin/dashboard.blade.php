<!-- =====================================================================
    resources/views/admin/dashboard.blade.php
=====================================================================  -->
@extends('layouts.admin')
@section('title', 'Admin Dashboard — SwiftShip')

@section('content')

{{-- ── Page Header ── --}}
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <div class="section-eyebrow mb-1">Control Panel</div>
        <h1 style="font-size:1.5rem;margin:0">Admin Dashboard</h1>
    </div>
    <div style="font-size:0.82rem;color:var(--text-muted)">
        <i class="bi bi-calendar3 me-1"></i>{{ now()->format('l, d M Y') }}
    </div>
</div>

{{-- ── Stats Row ── --}}
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon electric"><i class="bi bi-people"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
                    <div class="stat-label">Total Customers</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card accent">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon accent"><i class="bi bi-bag"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['total_orders']) }}</div>
                    <div class="stat-label">Total Orders</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card success">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon success"><i class="bi bi-currency-dollar"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['total_revenue'] / 1000, 0) }}K</div>
                    <div class="stat-label">Total Revenue (PKR)</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card warning">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon warning"><i class="bi bi-truck"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['total_shipments']) }}</div>
                    <div class="stat-label">Total Shipments</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Secondary Stats ── --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card-dark p-3 d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;border-radius:8px;background:rgba(255,184,0,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="bi bi-hourglass-split" style="color:var(--warning)"></i>
            </div>
            <div>
                <div style="font-family:'Outfit',sans-serif;font-weight:700;font-size:1.2rem">{{ $stats['pending_orders'] }}</div>
                <div style="font-size:0.75rem;color:var(--text-muted)">Pending Orders</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-dark p-3 d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;border-radius:8px;background:rgba(255,107,43,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="bi bi-truck" style="color:var(--accent)"></i>
            </div>
            <div>
                <div style="font-family:'Outfit',sans-serif;font-weight:700;font-size:1.2rem">{{ $stats['pending_shipments'] }}</div>
                <div style="font-size:0.75rem;color:var(--text-muted)">Pending Shipments</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-dark p-3 d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;border-radius:8px;background:rgba(0,212,138,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="bi bi-box-seam" style="color:var(--success)"></i>
            </div>
            <div>
                <div style="font-family:'Outfit',sans-serif;font-weight:700;font-size:1.2rem">{{ $stats['total_products'] }}</div>
                <div style="font-size:0.75rem;color:var(--text-muted)">Active Products</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-dark p-3 d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;border-radius:8px;background:rgba(0,194,255,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="bi bi-graph-up" style="color:var(--electric)"></i>
            </div>
            <div>
                <div style="font-family:'Outfit',sans-serif;font-weight:700;font-size:1.2rem">{{ number_format($stats['monthly_revenue'] / 1000, 0) }}K</div>
                <div style="font-size:0.75rem;color:var(--text-muted)">This Month (PKR)</div>
            </div>
        </div>
    </div>
</div>

{{-- ── Chart + Quick Actions ── --}}
<div class="row g-4 mb-4">
    {{-- Revenue Chart --}}
    <div class="col-lg-8">
        <div class="card-dark p-4" style="height:100%">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 style="font-size:0.95rem;font-weight:700;margin:0">
                    <i class="bi bi-bar-chart me-2" style="color:var(--electric)"></i>Monthly Revenue ({{ now()->year }})
                </h5>
                <span style="font-size:0.75rem;color:var(--text-faint)">PKR</span>
            </div>
            <canvas id="revenueChart" style="max-height:260px"></canvas>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="col-lg-4">
        <div class="card-dark p-4" style="height:100%">
            <h5 style="font-size:0.95rem;font-weight:700;margin-bottom:1.25rem">
                <i class="bi bi-lightning me-2" style="color:var(--electric)"></i>Quick Actions
            </h5>
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('admin.products.create') }}" class="btn btn-electric py-2 text-start d-flex align-items-center gap-2">
                    <i class="bi bi-plus-circle"></i>Add New Product
                </a>
                <a href="{{ route('admin.orders.index', ['status'=>'pending']) }}" class="btn py-2 text-start d-flex align-items-center gap-2"
                    style="background:rgba(255,184,0,0.08);border:1px solid rgba(255,184,0,0.2);color:var(--warning)">
                    <i class="bi bi-hourglass-split"></i>View Pending Orders
                    @if($stats['pending_orders'] > 0)
                        <span style="margin-left:auto;background:var(--warning);color:var(--navy);border-radius:10px;padding:0.1em 0.5em;font-size:0.72rem;font-weight:700">{{ $stats['pending_orders'] }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.shipping.index', ['status'=>'pending']) }}" class="btn py-2 text-start d-flex align-items-center gap-2"
                    style="background:rgba(255,107,43,0.08);border:1px solid rgba(255,107,43,0.2);color:var(--accent)">
                    <i class="bi bi-truck"></i>Pending Shipments
                    @if($stats['pending_shipments'] > 0)
                        <span style="margin-left:auto;background:var(--accent);color:#fff;border-radius:10px;padding:0.1em 0.5em;font-size:0.72rem;font-weight:700">{{ $stats['pending_shipments'] }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn py-2 text-start d-flex align-items-center gap-2"
                    style="background:rgba(0,194,255,0.06);border:1px solid rgba(0,194,255,0.15);color:var(--electric)">
                    <i class="bi bi-people"></i>Manage Users
                </a>
                <a href="{{ route('admin.products.index') }}" class="btn py-2 text-start d-flex align-items-center gap-2"
                    style="background:rgba(0,212,138,0.06);border:1px solid rgba(0,212,138,0.15);color:var(--success)">
                    <i class="bi bi-grid"></i>All Products
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ── Recent Orders Table ── --}}
<div class="card-dark mb-4">
    <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--navy-border);display:flex;align-items:center;justify-content:space-between">
        <span style="font-weight:700;font-size:0.9rem">
            <i class="bi bi-receipt me-2" style="color:var(--electric)"></i>Recent Orders
        </span>
        <a href="{{ route('admin.orders.index') }}" style="font-size:0.8rem;color:var(--electric)">View all →</a>
    </div>
    <div style="overflow-x:auto">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}"
                           style="color:var(--electric);font-weight:600;font-family:'Outfit',sans-serif;font-size:0.85rem">
                            {{ $order->order_number }}
                        </a>
                    </td>
                    <td>
                        <div style="font-size:0.85rem;font-weight:500">{{ $order->user->name }}</div>
                        <div style="font-size:0.75rem;color:var(--text-faint)">{{ $order->user->email }}</div>
                    </td>
                    <td style="color:var(--text-muted);font-size:0.83rem">{{ $order->created_at->format('d M Y') }}</td>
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
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-electric btn-sm px-3" style="font-size:0.75rem">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;color:var(--text-faint);padding:2rem">No orders yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ── Recent Shipments Table ── --}}
<div class="card-dark">
    <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--navy-border);display:flex;align-items:center;justify-content:space-between">
        <span style="font-weight:700;font-size:0.9rem">
            <i class="bi bi-truck me-2" style="color:var(--accent)"></i>Recent Shipments
        </span>
        <a href="{{ route('admin.shipping.index') }}" style="font-size:0.8rem;color:var(--electric)">View all →</a>
    </div>
    <div style="overflow-x:auto">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr>
                    <th>Tracking #</th>
                    <th>Customer</th>
                    <th>Route</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentShipments as $shipment)
                <tr>
                    <td>
                        <a href="{{ route('admin.shipping.show', $shipment) }}"
                           style="color:var(--accent);font-weight:600;font-family:'Outfit',sans-serif;font-size:0.85rem">
                            {{ $shipment->tracking_number }}
                        </a>
                    </td>
                    <td>
                        <div style="font-size:0.85rem;font-weight:500">{{ $shipment->user->name }}</div>
                    </td>
                    <td style="font-size:0.83rem;color:var(--text-muted)">
                        {{ $shipment->pickup_city }} → {{ $shipment->destination_city }}
                    </td>
                    <td style="color:var(--text-muted);font-size:0.83rem">{{ $shipment->created_at->format('d M Y') }}</td>
                    <td>
                        <span class="status-badge
                            @if($shipment->shipment_status==='delivered') badge-success
                            @elseif($shipment->shipment_status==='in_transit') badge-electric
                            @elseif($shipment->shipment_status==='cancelled') badge-danger
                            @elseif($shipment->shipment_status==='shipped') badge-purple
                            @else badge-warning @endif">
                            {{ str_replace('_',' ', ucwords($shipment->shipment_status)) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.shipping.show', $shipment) }}" class="btn btn-sm px-3"
                           style="background:rgba(255,107,43,0.1);border:1px solid rgba(255,107,43,0.2);color:var(--accent);font-size:0.75rem">
                            View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:var(--text-faint);padding:2rem">No shipments yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function() {
    const monthlyData = @json($monthlyOrders);

    const monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const labels   = monthlyData.map(d => monthNames[d.month - 1]);
    const revenue  = monthlyData.map(d => parseFloat(d.revenue));
    const orders   = monthlyData.map(d => parseInt(d.count));

    const ctx = document.getElementById('revenueChart').getContext('2d');

    const gradient = ctx.createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(0,194,255,0.25)');
    gradient.addColorStop(1, 'rgba(0,194,255,0)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Revenue (PKR)',
                    data: revenue,
                    backgroundColor: 'rgba(0,194,255,0.18)',
                    borderColor: '#00C2FF',
                    borderWidth: 2,
                    borderRadius: 6,
                    borderSkipped: false,
                    yAxisID: 'y',
                },
                {
                    label: 'Orders',
                    data: orders,
                    type: 'line',
                    borderColor: '#FF6B2B',
                    backgroundColor: 'rgba(255,107,43,0.1)',
                    borderWidth: 2,
                    pointBackgroundColor: '#FF6B2B',
                    pointRadius: 4,
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    labels: {
                        color: '#8A95A3',
                        font: { family: 'Inter', size: 11 },
                        boxWidth: 12,
                        boxHeight: 12,
                    }
                },
                tooltip: {
                    backgroundColor: '#111827',
                    borderColor: '#1E2A3A',
                    borderWidth: 1,
                    titleColor: '#E8EAED',
                    bodyColor: '#8A95A3',
                    padding: 10,
                }
            },
            scales: {
                x: {
                    grid: { color: 'rgba(255,255,255,0.04)' },
                    ticks: { color: '#8A95A3', font: { size: 11 } }
                },
                y: {
                    position: 'left',
                    grid: { color: 'rgba(255,255,255,0.04)' },
                    ticks: {
                        color: '#8A95A3',
                        font: { size: 11 },
                        callback: v => 'PKR ' + (v >= 1000 ? (v/1000).toFixed(0)+'K' : v)
                    }
                },
                y1: {
                    position: 'right',
                    grid: { drawOnChartArea: false },
                    ticks: { color: '#FF6B2B', font: { size: 11 } }
                }
            }
        }
    });
})();
</script>
@endpush