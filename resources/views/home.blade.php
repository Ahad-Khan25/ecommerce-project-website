@extends('layouts.app')
@section('title', 'SwiftShip — Electronics Store & Shipping Services')

@push('styles')
<style>
    /* Hero */
    .hero {
        background: var(--navy-mid);
        position: relative;
        overflow: hidden;
        padding: 5rem 0 4rem;
        border-bottom: 1px solid var(--navy-border);
    }

    .hero::before {
        content: '';
        position: absolute;
        top: -200px; right: -200px;
        width: 700px; height: 700px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(0,194,255,0.07) 0%, transparent 65%);
        pointer-events: none;
    }

    .hero::after {
        content: '';
        position: absolute;
        bottom: -150px; left: -150px;
        width: 500px; height: 500px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255,107,43,0.04) 0%, transparent 65%);
        pointer-events: none;
    }

    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(0,194,255,0.08);
        border: 1px solid rgba(0,194,255,0.2);
        border-radius: 100px;
        padding: 0.35rem 1rem;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--electric);
        letter-spacing: 0.5px;
        margin-bottom: 1.5rem;
    }

    .hero-title {
        font-size: clamp(2.2rem, 5vw, 3.8rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -1px;
        margin-bottom: 1.25rem;
    }

    .hero-title .highlight {
        color: var(--electric);
        position: relative;
    }

    .hero-subtitle {
        color: var(--text-muted);
        font-size: 1.05rem;
        line-height: 1.7;
        max-width: 480px;
        margin-bottom: 2.2rem;
    }

    .hero-device {
        background: var(--navy-card);
        border: 1px solid var(--navy-border);
        border-radius: 20px;
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }

    .hero-device::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--electric), rgba(0,194,255,0.2));
    }

    .hero-device-icon {
        font-size: 4rem;
        color: var(--electric);
        opacity: 0.8;
        display: block;
        text-align: center;
        margin-bottom: 1rem;
    }

    .stat-strip {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        background: rgba(0,194,255,0.06);
        border: 1px solid rgba(0,194,255,0.15);
        border-radius: 10px;
        padding: 0.75rem 1rem;
    }

    /* Service cards */
    .service-card {
        background: var(--navy-card);
        border: 1px solid var(--navy-border);
        border-radius: var(--card-radius);
        padding: 1.75rem;
        transition: all var(--transition);
        height: 100%;
    }

    .service-card:hover {
        border-color: rgba(0,194,255,0.25);
        transform: translateY(-3px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.4);
    }

    .service-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.2rem;
    }

    /* Why us items */
    .why-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem;
        background: var(--navy-card);
        border: 1px solid var(--navy-border);
        border-radius: var(--card-radius);
        transition: border-color var(--transition);
    }

    .why-item:hover { border-color: rgba(0,194,255,0.2); }

    /* Testimonials */
    .testimonial-card {
        background: var(--navy-card);
        border: 1px solid var(--navy-border);
        border-radius: var(--card-radius);
        padding: 1.5rem;
        height: 100%;
    }

    .stars { color: #FFB800; font-size: 0.85rem; }

    /* Track widget */
    .track-widget {
        background: var(--navy-card);
        border: 1px solid var(--navy-border);
        border-radius: var(--card-radius);
        padding: 2.5rem;
        position: relative;
        overflow: hidden;
    }

    .track-widget::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--accent), rgba(255,107,43,0.2));
    }
</style>
@endpush

@section('content')

{{-- ─── HERO ─── --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-eyebrow">
                    <i class="bi bi-patch-check-fill"></i>
                    Trusted Electronics & Shipping Platform
                </div>
                <h1 class="hero-title">
                    Premium <span class="highlight">Electronics</span><br>
                    Fast & Reliable<br>
                    Shipping
                </h1>
                <p class="hero-subtitle">
                    Browse top-quality gadgets, make secure purchases, and ship packages anywhere in Pakistan — all in one place.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('products.index') }}" class="btn btn-electric px-4 py-2">
                        <i class="bi bi-grid me-2"></i>Shop Now
                    </a>
                    <a href="{{ route('shipping.create') }}" class="btn btn-outline-electric px-4 py-2">
                        <i class="bi bi-truck me-2"></i>Ship a Package
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-4 mt-4">
                    <div>
                        <div style="font-family:'Outfit',sans-serif;font-weight:800;font-size:1.6rem;color:var(--electric)">5,000+</div>
                        <div style="color:var(--text-muted);font-size:0.8rem">Happy Customers</div>
                    </div>
                    <div style="width:1px;background:var(--navy-border)"></div>
                    <div>
                        <div style="font-family:'Outfit',sans-serif;font-weight:800;font-size:1.6rem;color:var(--text-main)">200+</div>
                        <div style="color:var(--text-muted);font-size:0.8rem">Products Listed</div>
                    </div>
                    <div style="width:1px;background:var(--navy-border)"></div>
                    <div>
                        <div style="font-family:'Outfit',sans-serif;font-weight:800;font-size:1.6rem;color:var(--accent)">99%</div>
                        <div style="color:var(--text-muted);font-size:0.8rem">On-Time Delivery</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-device">
                    <i class="bi bi-cpu hero-device-icon"></i>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <div class="stat-strip">
                                <i class="bi bi-headphones" style="color:var(--electric);font-size:1.1rem"></i>
                                <div>
                                    <div style="font-size:0.7rem;color:var(--text-muted)">Top Category</div>
                                    <div style="font-size:0.82rem;font-weight:600">Audio Devices</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-strip">
                                <i class="bi bi-smartwatch" style="color:var(--accent);font-size:1.1rem"></i>
                                <div>
                                    <div style="font-size:0.7rem;color:var(--text-muted)">Trending</div>
                                    <div style="font-size:0.82rem;font-weight:600">Smart Watches</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="stat-strip">
                        <i class="bi bi-shield-check" style="color:var(--success);font-size:1.1rem"></i>
                        <div>
                            <div style="font-size:0.75rem;color:var(--text-muted)">Secure Payments · Fast Delivery · Genuine Products</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ─── SERVICES ─── --}}
<section style="padding:4rem 0;background:var(--navy)">
    <div class="container">
        <div class="text-center mb-4">
            <div class="section-eyebrow mb-2">What We Offer</div>
            <h2 class="section-title h2">Everything You Need, In One Platform</h2>
        </div>
        <div class="row g-3">
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon" style="background:rgba(0,194,255,0.1)">
                        <i class="bi bi-laptop" style="color:var(--electric)"></i>
                    </div>
                    <h5 style="font-size:0.95rem;margin-bottom:0.5rem">Electronics Store</h5>
                    <p style="color:var(--text-muted);font-size:0.83rem;margin:0;line-height:1.6">Browse 200+ genuine electronics — headphones, smartwatches, speakers and more.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon" style="background:rgba(255,107,43,0.1)">
                        <i class="bi bi-truck" style="color:var(--accent)"></i>
                    </div>
                    <h5 style="font-size:0.95rem;margin-bottom:0.5rem">Parcel Shipping</h5>
                    <p style="color:var(--text-muted);font-size:0.83rem;margin:0;line-height:1.6">Ship packages door-to-door across Pakistan. Same-day pickup in major cities.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon" style="background:rgba(0,212,138,0.1)">
                        <i class="bi bi-geo-alt" style="color:var(--success)"></i>
                    </div>
                    <h5 style="font-size:0.95rem;margin-bottom:0.5rem">Live Tracking</h5>
                    <p style="color:var(--text-muted);font-size:0.83rem;margin:0;line-height:1.6">Track your orders and shipments in real-time with our unique tracking IDs.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon" style="background:rgba(255,184,0,0.1)">
                        <i class="bi bi-credit-card" style="color:var(--warning)"></i>
                    </div>
                    <h5 style="font-size:0.95rem;margin-bottom:0.5rem">Secure Payments</h5>
                    <p style="color:var(--text-muted);font-size:0.83rem;margin:0;line-height:1.6">Pay securely via EasyPaisa, JazzCash, bank transfer, or cash on delivery.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ─── FEATURED PRODUCTS ─── --}}
<section style="padding:4rem 0;background:var(--navy-mid);border-top:1px solid var(--navy-border);border-bottom:1px solid var(--navy-border)">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
            <div>
                <div class="section-eyebrow mb-1">Top Picks</div>
                <h2 class="section-title h2 mb-0">Featured Products</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-electric px-4 py-2">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-3">
            @foreach($featuredProducts as $product)
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="product-card">
                    {{-- Image --}}
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->title }}" class="product-card-img">
                    @else
                        <div class="product-card-img-placeholder">
                            <i class="bi bi-cpu"></i>
                        </div>
                    @endif

                    <div class="p-3">
                        {{-- Category + badge --}}
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span style="font-size:0.72rem;color:var(--text-faint);text-transform:uppercase;letter-spacing:0.5px">
                                {{ $product->category->name }}
                            </span>
                            @if($product->discount_percentage > 0)
                                <span class="discount-tag">-{{ $product->discount_percentage }}%</span>
                            @endif
                        </div>

                        <h6 style="font-size:0.9rem;font-weight:600;margin-bottom:0.5rem;line-height:1.4">
                            <a href="{{ route('products.show', $product) }}" style="color:var(--text-main)">
                                {{ $product->title }}
                            </a>
                        </h6>

                        @if($product->short_description)
                            <p style="font-size:0.78rem;color:var(--text-muted);margin-bottom:0.75rem;line-height:1.5">
                                {{ Str::limit($product->short_description, 60) }}
                            </p>
                        @endif

                        {{-- Price --}}
                        <div class="d-flex align-items-center gap-2 mb-3">
                            @if($product->sale_price)
                                <span class="product-price-sale">PKR {{ number_format($product->sale_price) }}</span>
                                <span class="product-price-original">{{ number_format($product->price) }}</span>
                            @else
                                <span class="product-price-regular">PKR {{ number_format($product->price) }}</span>
                            @endif
                        </div>

                        {{-- Stock + CTA --}}
                        <div class="d-flex align-items-center justify-content-between">
                            <span style="font-size:0.75rem;color:{{ $product->isInStock() ? 'var(--success)' : 'var(--danger)' }}">
                                <i class="bi bi-circle-fill me-1" style="font-size:0.45rem;vertical-align:middle"></i>
                                {{ $product->isInStock() ? 'In Stock' : 'Out of Stock' }}
                            </span>
                            <a href="{{ route('products.show', $product) }}" class="btn btn-electric btn-sm px-3 py-1" style="font-size:0.8rem">
                                View
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ─── TRACK WIDGET + WHY US ─── --}}
<section style="padding:4rem 0">
    <div class="container">
        <div class="row g-4 align-items-start">
            {{-- Track widget --}}
            <div class="col-lg-5">
                <div class="track-widget">
                    <div class="section-eyebrow mb-2">Real-Time Tracking</div>
                    <h3 style="font-size:1.4rem;margin-bottom:0.5rem">Track Your Shipment</h3>
                    <p style="color:var(--text-muted);font-size:0.85rem;margin-bottom:1.5rem">Enter your tracking number to get live status updates on your package.</p>
                    <form method="GET" action="{{ route('shipping.track') }}">
                        <div class="d-flex gap-2">
                            <input type="text" name="tracking_number" class="form-control form-control-dark flex-grow-1"
                                placeholder="e.g. SWF-A1B2C3D4" required>
                            <button type="submit" class="btn btn-accent px-4">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                    <div class="mt-3 d-flex gap-2 flex-wrap">
                        <span style="font-size:0.75rem;color:var(--text-faint)">Status examples:</span>
                        <span class="status-badge badge-warning">Pending</span>
                        <span class="status-badge badge-electric">In Transit</span>
                        <span class="status-badge badge-success">Delivered</span>
                    </div>
                </div>
            </div>

            {{-- Why us --}}
            <div class="col-lg-7">
                <div class="section-eyebrow mb-2">Why Choose Us</div>
                <h2 class="section-title h3 mb-4">Built for Speed, Designed for Trust</h2>
                <div class="d-flex flex-column gap-3">
                    @foreach([
                        ['bi-shield-lock','Security First','All transactions are encrypted. Your data and payments are fully protected.','rgba(0,194,255,0.1)','var(--electric)'],
                        ['bi-lightning-charge','Speedy Delivery','Same-day dispatch for orders placed before 2 PM. Express shipping available.','rgba(255,107,43,0.1)','var(--accent)'],
                        ['bi-headset','24/7 Support','Our support team is always available via WhatsApp, email, or phone.','rgba(0,212,138,0.1)','var(--success)'],
                        ['bi-box-seam','Genuine Products','Every product is verified for authenticity. No counterfeits, guaranteed.','rgba(255,184,0,0.1)','var(--warning)'],
                    ] as [$icon, $title, $desc, $bg, $color])
                    <div class="why-item">
                        <div style="width:44px;height:44px;border-radius:10px;background:{{ $bg }};display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0">
                            <i class="bi {{ $icon }}" style="color:{{ $color }}"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:0.9rem;margin-bottom:0.2rem">{{ $title }}</div>
                            <div style="color:var(--text-muted);font-size:0.82rem;line-height:1.5">{{ $desc }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ─── TESTIMONIALS ─── --}}
<section style="padding:4rem 0;background:var(--navy-mid);border-top:1px solid var(--navy-border)">
    <div class="container">
        <div class="text-center mb-4">
            <div class="section-eyebrow mb-2">Customer Reviews</div>
            <h2 class="section-title h2">What Our Customers Say</h2>
        </div>
        <div class="row g-3">
            @foreach([
                ['Ahmad Raza','Peshawar','Got my headphones in 2 days! Packaging was excellent and the product is exactly as described. SwiftShip is my go-to store now.','bi-headphones'],
                ['Sara Khan','Lahore','Shipped a package to Karachi — tracking was spot on and it arrived safely within 3 days. Very professional service.','bi-truck'],
                ['Bilal Ahmed','Islamabad','The smart watch I ordered looks amazing and performs great. Loved the easy checkout and quick delivery!','bi-smartwatch'],
            ] as [$name, $city, $review, $icon])
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="stars mb-2">★★★★★</div>
                    <p style="color:var(--text-muted);font-size:0.85rem;line-height:1.7;margin-bottom:1rem">"{{ $review }}"</p>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:36px;height:36px;border-radius:50%;background:rgba(0,194,255,0.12);display:flex;align-items:center;justify-content:center;font-size:0.8rem;color:var(--electric)">
                            {{ strtoupper(substr($name,0,1)) }}
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:0.85rem">{{ $name }}</div>
                            <div style="font-size:0.75rem;color:var(--text-faint)">{{ $city }}</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ─── CTA BANNER ─── --}}
<section style="padding:4rem 0">
    <div class="container">
        <div style="background:var(--navy-card);border:1px solid var(--navy-border);border-radius:16px;padding:3rem;text-align:center;position:relative;overflow:hidden">
            <div style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--electric),var(--accent))"></div>
            <i class="bi bi-rocket-takeoff" style="font-size:2.5rem;color:var(--electric);display:block;margin-bottom:1rem"></i>
            <h2 style="font-family:'Outfit',sans-serif;font-weight:800;font-size:1.8rem;margin-bottom:0.75rem">
                Ready to Get Started?
            </h2>
            <p style="color:var(--text-muted);max-width:440px;margin:0 auto 2rem;font-size:0.9rem">
                Create your free account today and start shopping or ship your first package within minutes.
            </p>
            @guest
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('register') }}" class="btn btn-electric px-5 py-2">
                        Create Free Account
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-electric px-5 py-2">
                        Browse Products
                    </a>
                </div>
            @else
                <a href="{{ route('products.index') }}" class="btn btn-electric px-5 py-2">
                    <i class="bi bi-grid me-2"></i>Browse Products
                </a>
            @endguest
        </div>
    </div>
</section>

@endsection