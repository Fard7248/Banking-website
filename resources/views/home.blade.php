@extends('layouts.app')

@section('content')

    @php
        $sliders = \App\Models\Slider::where('status', true)->orderBy('order')->get();
    @endphp

    {{-- DYNAMIC HERO SLIDER --}}
    <section class="hero-slider-wrapper">
        <div class="swiper hero-swiper">
            <div class="swiper-wrapper">
                @foreach($sliders as $slider)
                <div class="swiper-slide hero-slide" style="background-image: url('{{ $slider->image }}');">
                    <div class="hero-overlay-box animate-up">
                        <h1 class="hero-title" style="color: white; text-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);">
                            {!! nl2br($slider->title) !!}
                        </h1>
                        @if($slider->description)
                        <p class="hero-description" style="color: rgba(255,255,255,0.9); font-size: 18px; margin-bottom: 30px; max-width: 600px;">
                            {{ $slider->description }}
                        </p>
                        @endif
                        @if($slider->button_text)
                        <div class="hero-cta">
                            <a href="{{ $slider->button_url ?? '#' }}" class="btn-hero-cta">{{ $slider->button_text }}</a>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            <!-- Pagination -->
            <div class="swiper-pagination"></div>
            <!-- Navigation -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>

        <div class="switch-guarantee animate-up">
            <span>CURRENT ACCOUNT</span>
            <div style="display: flex; align-items: center; gap: 8px;">
                <span>SWITCH</span>
                <i class="fas fa-arrow-up" style="color:#008a96;"></i>
            </div>
            <span>GUARANTEE</span>
        </div>
    </section>

    {{-- COLORFUL ICON GRID (RBS Style) --}}
    <section class="quick-tabs">
        <div class="tabs-grid">
            <a href="#" class="tab-item animate-up" style="animation-delay:0.1s;">
                <div class="tab-icon">
                    <img src="https://img.icons8.com/plasticine/100/home.png" alt="Mortgage">
                </div>
                <span class="tab-text">Select the right mortgage</span>
            </a>
            <a href="#" class="tab-item animate-up" style="animation-delay:0.2s;">
                <div class="tab-icon">
                    <img src="{{ asset('images/icons/loan.png') }}" alt="Loan">
                </div>
                <span class="tab-text">Get a personal loan</span>
            </a>
            <a href="#" class="tab-item animate-up" style="animation-delay:0.3s;">
                <div class="tab-icon">
                    <img src="{{ asset('images/icons/savings.png') }}" alt="Savings">
                </div>
                <span class="tab-text">See our savings accounts</span>
            </a>
            <a href="#" class="tab-item animate-up" style="animation-delay:0.4s;">
                <div class="tab-icon">
                    <img src="{{ asset('images/icons/banking.png') }}" alt="Banking">
                </div>
                <span class="tab-text">Banking with Bharat Bank</span>
            </a>
            <a href="#help" class="tab-item animate-up" style="animation-delay:0.5s;">
                <div class="tab-icon">
                    <img src="{{ asset('images/icons/support.png') }}" alt="Support">
                </div>
                <span class="tab-text">Visit Support Centre</span>
            </a>
            <a href="{{ route('login') }}" class="tab-item animate-up" style="animation-delay:0.6s;">
                <div class="tab-icon">
                    <img src="https://img.icons8.com/plasticine/100/iphone-x.png" alt="Digital Banking">
                </div>
                <span class="tab-text">Login to Digital Banking</span>
            </a>
        </div>
    </section>

{{-- ===== SERVICES SECTION (PRICING) ===== --}}
@section('styles')
<style>
    .pricing-section {
        padding: 80px 0;
        background: linear-gradient(to bottom, #f0f7ff 0%, #ffffff 100%);
        overflow: hidden;
    }
    .services-swiper {
        padding-top: 50px;
        padding-bottom: 60px;
    }
    .pricing-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 30px 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.04);
        position: relative;
        border: 2px solid transparent; /* Prepare for border color */
        border-color: #e2e8f0;
        display: flex;
        flex-direction: column;
        transition: all 0.3s ease;
        height: 100%;
    }
    .pricing-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 45px rgba(0,0,0,0.1);
    }
    
    /* Unique hover borders per card */
    .pricing-card.card-nsdl:hover { border-color: #3b82f6; } /* Blue */
    .pricing-card.card-aeps:hover { border-color: #f97316; } /* Orange */
    .pricing-card.card-dth:hover { border-color: #10b981; }  /* Green */
    .pricing-card.card-pan:hover { border-color: #eab308; }  /* Yellow */
    .pricing-card.card-fino:hover { border-color: #ec4899; } /* Pink */
    .pricing-card.card-jio:hover { border-color: #ef4444; }  /* Red */

    .pricing-title {
        font-size: 24px;
        font-weight: 800;
        color: #002B49;
        margin-bottom: 24px;
        text-align: center;
    }
    .pricing-features {
        list-style: none;
        margin: 0;
        padding: 0;
        flex-grow: 1;
    }
    .feature-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px dotted #cbd5e1;
        font-size: 14px;
        color: #334155;
        font-weight: 500;
    }
    .feature-item:last-child {
        border-bottom: none;
        margin-bottom: 25px;
        padding-bottom: 0;
    }
    .feature-icon {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .icon-check { background: #10b981; color: white; font-size: 11px; }
    .icon-cross { background: #ef4444; color: white; font-size: 11px; }
    .icon-black { color: #0f172a; font-size: 15px; } 
    .info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #3b82f6;
        color: white;
        font-size: 11px;
        font-weight: bold;
        font-style: italic;
        margin-left: auto;
        cursor: pointer;
    }
    .btn-pricing {
        width: 100%;
        padding: 14px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        text-align: center;
        color: white;
        background: #10b981;
        text-decoration: none;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
        margin-top: auto;
    }
    .btn-pricing:hover {
        background: #059669;
        color: white;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
    }
    .btn-pricing i {
        font-size: 16px;
    }
    
    /* Swiper Navigation Customization */
    .services-swiper .swiper-pagination-bullet {
        background: #002B49;
        opacity: 0.2;
    }
    .services-swiper .swiper-pagination-bullet-active {
        opacity: 1;
        background: #009999;
    }
</style>
@endsection

<section id="services" class="pricing-section">
    <div class="container">
        <div class="section-header" style="margin-bottom: 20px;">
            <div class="section-badge">OUR SERVICES</div>
            <h2 class="section-title">Comprehensive Banking Services</h2>
            <p class="section-subtitle">Premium solutions tailored for every financial need</p>
        </div>
        
        <div class="swiper services-swiper">
            <div class="swiper-wrapper">
                {{-- Card 1 --}}
                <div class="swiper-slide height-auto">
                    <div class="pricing-card card-nsdl">
                        <h3 class="pricing-title">NSDL Account Opening</h3>
                        
                        <ul class="pricing-features">
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Instant Account Opening
                                <div class="info-icon">i</div>
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Zero Balance Account
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Virtual Debit Card
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-black" style="font-size:16px;"><i class="fas fa-phone-alt"></i></div>
                                Call support
                            </li>
                        </ul>
                        
                        <a href="{{ route('register') }}" class="btn-pricing">
                           Get Started
                        </a>
                    </div>
                </div>

                {{-- Card 2 --}}
                <div class="swiper-slide height-auto">
                    <div class="pricing-card card-aeps">
                        <h3 class="pricing-title">AEPS Service</h3>
                        
                        <ul class="pricing-features">
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Cash Withdrawal
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Balance Enquiry & Mini Statement
                                <div class="info-icon">i</div>
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Aadhaar Pay
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-black" style="font-size:20px;"><i class="fas fa-infinity"></i></div>
                                Highest Commission
                                <div class="info-icon">i</div>
                            </li>
                        </ul>
                        
                        <a href="{{ route('register') }}" class="btn-pricing">
                           Choose popular
                        </a>
                    </div>
                </div>

                {{-- Card 3 --}}
                <div class="swiper-slide height-auto">
                    <div class="pricing-card card-dth">
                        <h3 class="pricing-title">DTH / Recharge Service</h3>
                        
                        <ul class="pricing-features">
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Mobile Prepaid & Postpaid
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                All DTH Operators
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Instant Settlement
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-black" style="font-size:16px;"><i class="far fa-clock"></i></div>
                                24/7 Availability
                            </li>
                        </ul>
                        
                        <a href="{{ route('register') }}" class="btn-pricing">
                           Activate Now
                        </a>
                    </div>
                </div>

                {{-- Card 4 --}}
                <div class="swiper-slide height-auto">
                    <div class="pricing-card card-pan">
                        <h3 class="pricing-title">Pancard Services</h3>
                        
                        <ul class="pricing-features">
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                New PAN Application
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                PAN Correction
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Instant e-PAN
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-black" style="font-size:16px;"><i class="fas fa-file-signature"></i></div>
                                Paperless Process
                            </li>
                        </ul>
                        
                        <a href="{{ route('register') }}" class="btn-pricing">
                           Apply Now
                        </a>
                    </div>
                </div>

                {{-- Card 5 --}}
                <div class="swiper-slide height-auto">
                    <div class="pricing-card card-fino">
                        <h3 class="pricing-title">Fino Account Opening</h3>
                        
                        <ul class="pricing-features">
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Merchant Onboarding
                                <div class="info-icon">i</div>
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Savings & Current Account
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Instant Kit Issuance
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-black" style="font-size:16px;"><i class="fas fa-shield-alt"></i></div>
                                Secure Banking
                            </li>
                        </ul>
                        
                        <a href="{{ route('register') }}" class="btn-pricing">
                           Become CSP
                        </a>
                    </div>
                </div>

                {{-- Card 6 --}}
                <div class="swiper-slide height-auto">
                    <div class="pricing-card card-jio">
                        <h3 class="pricing-title">Jio Account Opening</h3>
                        
                        <ul class="pricing-features">
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Jio Payments Bank
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Zero Balance Requirement
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-check"><i class="fas fa-check"></i></div>
                                Paperless KYC
                                <div class="info-icon">i</div>
                            </li>
                            <li class="feature-item">
                                <div class="feature-icon icon-black" style="font-size:16px;"><i class="fas fa-mobile-alt"></i></div>
                                Manage via UPI/App
                            </li>
                        </ul>
                        
                        <a href="{{ route('register') }}" class="btn-pricing">
                           Open Jio Account
                        </a>
                    </div>
                </div>

            </div>
            <!-- Pagination -->
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

{{-- ===== WHY CHOOSE US ===== --}}
<section id="about" class="why-section">
    <div class="container">
        <div class="why-inner">
            <div class="why-content">
                <div class="section-badge">WHY CHOOSE US</div>
                <h2>National Level Fintech Platform</h2>
                <p>Trusted by retailers and distributors across India for reliable, fast, and secure transactions every day.</p>
                <div class="why-list">
                    <div class="why-item animate-up">
                        <div class="why-icon-wrap">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                        </div>
                        <div>
                            <h4>Safe & Secure</h4>
                            <p>Encrypted data and multi-factor authentication for every user and every transaction.</p>
                        </div>
                    </div>
                    <div class="why-item animate-up" style="animation-delay:0.1s;">
                        <div class="why-icon-wrap" style="background:var(--accent);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
                        </div>
                        <div>
                            <h4>Growth Driven</h4>
                            <p>Highest commission structures in the industry for retailers and distributors.</p>
                        </div>
                    </div>
                    <div class="why-item animate-up" style="animation-delay:0.2s;">
                        <div class="why-icon-wrap" style="background:#8b5cf6;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                        </div>
                        <div>
                            <h4>Dedicated Support</h4>
                            <p>24/7 priority support for all technical and business queries via chat, call & email.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="stats-card animate-up" style="animation-delay:0.2s;">
                <div class="stat-big">1M+</div>
                <div class="stat-label">Trusted Users Across India</div>
                <div class="stat-row">
                    <div class="stat-mini">
                        <h4>500+</h4>
                        <p>Cities Covered</p>
                    </div>
                    <div class="stat-mini">
                        <h4>₹10B+</h4>
                        <p>Transactions Processed</p>
                    </div>
                    <div class="stat-mini">
                        <h4>99.9%</h4>
                        <p>Uptime SLA</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== HELP / CONTACT SECTION ===== --}}
<section id="help" style="padding:80px 0;background:white;">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1.1fr;gap:60px;align-items:center;">

            {{-- Left Info --}}
            <div>
                <div class="section-badge">HELP & SUPPORT</div>
                <h2 class="section-title" style="margin-top:10px;">How can we help you?</h2>
                <p style="color:#64748b;font-size:15px;line-height:1.75;margin-bottom:36px;">
                    Fill out the form and our team will get back to you within 24 hours. For urgent issues, call our helpline directly.
                </p>

                <div style="display:flex;flex-direction:column;gap:20px;">
                    <div style="display:flex;gap:16px;align-items:flex-start;">
                        <div style="width:44px;height:44px;border-radius:12px;background:#002B49;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:white;font-size:18px;">📞</div>
                        <div>
                            <h4 style="font-weight:700;color:#002B49;margin-bottom:3px;">Helpline</h4>
                            <p style="font-size:14px;color:#64748b;margin:0;">+91 99999 99999 (Mon–Sat, 9AM–6PM)</p>
                        </div>
                    </div>
                    <div style="display:flex;gap:16px;align-items:flex-start;">
                        <div style="width:44px;height:44px;border-radius:12px;background:#009999;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:white;font-size:18px;">✉️</div>
                        <div>
                            <h4 style="font-weight:700;color:#002B49;margin-bottom:3px;">Email Support</h4>
                            <p style="font-size:14px;color:#64748b;margin:0;">support@bharatbanking.com</p>
                        </div>
                    </div>
                    <div style="display:flex;gap:16px;align-items:flex-start;">
                        <div style="width:44px;height:44px;border-radius:12px;background:#8b5cf6;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:white;font-size:18px;">🕐</div>
                        <div>
                            <h4 style="font-weight:700;color:#002B49;margin-bottom:3px;">Response Time</h4>
                            <p style="font-size:14px;color:#64748b;margin:0;">Within 24 hours on business days</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Form --}}
            <div style="background:white;border-radius:24px;padding:40px;box-shadow:0 20px 60px -10px rgba(0,0,0,0.1);border:1px solid #e8edf2;">

                {{-- Success message --}}
                @if(session('inquiry_success'))
                <div style="background:#f0fdf4;border:1px solid #86efac;border-radius:14px;padding:20px 22px;margin-bottom:28px;display:flex;align-items:flex-start;gap:14px;">
                    <div style="font-size:24px;flex-shrink:0;">✅</div>
                    <div>
                        <div style="font-weight:700;color:#166534;font-size:15px;margin-bottom:4px;">Message Sent!</div>
                        <div style="font-size:13px;color:#166534;">{{ session('inquiry_success') }}</div>
                    </div>
                </div>
                @endif

                {{-- Error messages --}}
                @if($errors->any())
                <div style="background:#fef2f2;border:1px solid #fca5a5;border-radius:14px;padding:16px 20px;margin-bottom:24px;">
                    <div style="font-weight:700;color:#dc2626;font-size:14px;margin-bottom:8px;">Please fix the following:</div>
                    @foreach($errors->all() as $err)
                    <div style="font-size:13px;color:#dc2626;">• {{ $err }}</div>
                    @endforeach
                </div>
                @endif

                <h3 style="font-size:18px;font-weight:800;color:#002B49;margin-bottom:24px;">Send us a message</h3>

                <form action="{{ route('home.inquiry.store') }}" method="POST" id="helpForm">
                    @csrf
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                        <div>
                            <label style="font-size:12px;font-weight:700;color:#64748b;display:block;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px;">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Raj Kumar"
                                style="width:100%;padding:12px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;color:#002B49;outline:none;font-family:inherit;transition:border-color 0.2s;"
                                onfocus="this.style.borderColor='#009999'" onblur="this.style.borderColor='#e2e8f0'">
                        </div>
                        <div>
                            <label style="font-size:12px;font-weight:700;color:#64748b;display:block;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px;">Phone</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+91 99999 99999"
                                style="width:100%;padding:12px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;color:#002B49;outline:none;font-family:inherit;transition:border-color 0.2s;"
                                onfocus="this.style.borderColor='#009999'" onblur="this.style.borderColor='#e2e8f0'">
                        </div>
                    </div>
                    <div style="margin-bottom:16px;">
                        <label style="font-size:12px;font-weight:700;color:#64748b;display:block;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px;">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="raj@example.com"
                            style="width:100%;padding:12px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;color:#002B49;outline:none;font-family:inherit;transition:border-color 0.2s;"
                            onfocus="this.style.borderColor='#009999'" onblur="this.style.borderColor='#e2e8f0'">
                    </div>
                    <div style="margin-bottom:16px;">
                        <label style="font-size:12px;font-weight:700;color:#64748b;display:block;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px;">Subject *</label>
                        <select name="subject" required
                            style="width:100%;padding:12px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;color:#002B49;background:white;outline:none;font-family:inherit;transition:border-color 0.2s;"
                            onfocus="this.style.borderColor='#009999'" onblur="this.style.borderColor='#e2e8f0'">
                            <option value="">Select a topic...</option>
                            <option value="Account Registration" {{ old('subject')==='Account Registration' ? 'selected':'' }}>Account Registration</option>
                            <option value="AEPS Services" {{ old('subject')==='AEPS Services' ? 'selected':'' }}>AEPS Services</option>
                            <option value="Money Transfer Issue" {{ old('subject')==='Money Transfer Issue' ? 'selected':'' }}>Money Transfer Issue</option>
                            <option value="Wallet & Payments" {{ old('subject')==='Wallet & Payments' ? 'selected':'' }}>Wallet & Payments</option>
                            <option value="Bill Payments" {{ old('subject')==='Bill Payments' ? 'selected':'' }}>Bill Payments</option>
                            <option value="KYC & Verification" {{ old('subject')==='KYC & Verification' ? 'selected':'' }}>KYC & Verification</option>
                            <option value="Technical Issue" {{ old('subject')==='Technical Issue' ? 'selected':'' }}>Technical Issue</option>
                            <option value="Partnership Enquiry" {{ old('subject')==='Partnership Enquiry' ? 'selected':'' }}>Partnership / Franchise Enquiry</option>
                            <option value="Other" {{ old('subject')==='Other' ? 'selected':'' }}>Other</option>
                        </select>
                    </div>
                    <div style="margin-bottom:22px;">
                        <label style="font-size:12px;font-weight:700;color:#64748b;display:block;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px;">Your Message *</label>
                        <textarea name="message" required rows="4" placeholder="Describe your issue or question in detail..."
                            style="width:100%;padding:12px 14px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:14px;color:#002B49;outline:none;font-family:inherit;resize:vertical;line-height:1.6;transition:border-color 0.2s;"
                            onfocus="this.style.borderColor='#009999'" onblur="this.style.borderColor='#e2e8f0'">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" id="submitBtn" style="width:100%;background:linear-gradient(135deg,#002B49,#009999);color:white;padding:14px;border:none;border-radius:12px;font-weight:700;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all 0.2s;"
                        onmouseover="this.style.filter='brightness(1.08)'" onmouseout="this.style.filter='none'">
                        <span>Send Message</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
    const heroSwiper = new Swiper('.hero-swiper', {
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.hero-swiper .swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        effect: 'fade',
        fadeEffect: {
            crossFade: true
        },
    });

    const servicesSwiper = new Swiper('.services-swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.services-swiper .swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 25,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 30,
            }
        }
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Auto scroll to #help on success
    @if(session('inquiry_success'))
    document.getElementById('help')?.scrollIntoView({ behavior: 'smooth' });
    @endif
</script>
@endsection
