<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QPAY | Simple & Secure Payments</title>
    
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
</head>
<body>
    <!-- Navbar -->
    <nav class="nav-top">
        <div class="logo mono" style="font-size: 1.5rem; color: var(--primary);">
            <a href="/" style="text-decoration: none; color: inherit;">[ QPAY ]</a>
        </div>
        <div class="nav-links">
            <a href="#features">// how it works</a>
            <a href="#app">// our app</a>
            <a href="#pricing">// pricing</a>
            @auth
                <a href="{{ route('dashboard') }}" style="color: var(--primary);">// dashboard</a>
            @else
                <a href="{{ route('login') }}">// login</a>
            @endauth
        </div>
        @auth
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="cyber-btn">LOGOUT</button>
            </form>
        @else
            <a href="{{ route('register') }}" class="cyber-btn">GET STARTED</a>
        @endauth
    </nav>

    <!-- Hero -->
    <section class="hero-split">
        <div class="hero-left">
            <div class="mono" style="color: var(--primary); margin-bottom: 1rem;">STATUS: READY</div>
            <h1 class="hero-title">EASY<br>GLOBAL<br>PAYMENTS</h1>
            <p class="hero-desc">Send and receive money anywhere in the world instantly. It's safe, simple, and built for you.</p>
            <div>
                <a href="{{ route('register') }}" class="cyber-btn">OPEN FREE ACCOUNT</a>
            </div>
        </div>
        <div class="hero-right">
            <img src="{{ asset('images/cyber-hero.png') }}" alt="Simple Interface" style="width: 80%; filter: drop-shadow(0 0 30px var(--primary-dim));" class="animate-pulse">
            <div style="position: absolute; bottom: 2rem; right: 2rem;" class="mono">
                <span style="color: var(--text-dim);">LOCATION:</span> GLOBAL
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section id="stats" class="stats-row">
        <div class="stat-box">
            <span class="stat-value">INSTANT</span>
            <span class="stat-label">TRANSFER_SPEED</span>
        </div>
        <div class="stat-box">
            <span class="stat-value">100%</span>
            <span class="stat-label">SAFE_&_SECURE</span>
        </div>
        <div class="stat-box">
            <span class="stat-value">24/7</span>
            <span class="stat-label">CUSTOMER_SUPPORT</span>
        </div>
        <div class="stat-box">
            <span class="stat-value">190+</span>
            <span class="stat-label">COUNTRIES_SERVED</span>
        </div>
    </section>

    <!-- 1. How it Works -->
    <section id="features" class="grid-section">
        <div style="margin-bottom: 6rem;">
            <h2 style="font-size: 3.5rem;">HOW IT WORKS</h2>
            <div class="mono" style="color: var(--text-dim);">START YOUR JOURNEY IN 4 SIMPLE STEPS</div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 8rem;">
            <div class="feature-card" style="border-style: dashed; opacity: 1;">
                <div class="mono" style="color: var(--primary); margin-bottom: 1rem;">01_JOIN</div>
                <h3>SIGN UP</h3>
                <p style="color: var(--text-dim); font-size: 0.9rem;">Download the app and create your account in less than 2 minutes.</p>
            </div>
            <div class="feature-card" style="border-style: dashed; opacity: 1;">
                <div class="mono" style="color: var(--primary); margin-bottom: 1rem;">02_LOAD</div>
                <h3>ADD FUNDS</h3>
                <p style="color: var(--text-dim); font-size: 0.9rem;">Connect your bank account or card to add money easily.</p>
            </div>
            <div class="feature-card" style="border-style: dashed; opacity: 1;">
                <div class="mono" style="color: var(--primary); margin-bottom: 1rem;">03_PAY</div>
                <h3>SEND MONEY</h3>
                <p style="color: var(--text-dim); font-size: 0.9rem;">Send money to anyone globally or pay bills with a tap.</p>
            </div>
            <div class="feature-card" style="border-style: dashed; opacity: 1;">
                <div class="mono" style="color: var(--primary); margin-bottom: 1rem;">04_TRACK</div>
                <h3>MANAGE</h3>
                <p style="color: var(--text-dim); font-size: 0.9rem;">Watch your spending and save more with smart tools.</p>
            </div>
        </div>
    </section>

    <!-- 2. App Showcase -->
    <section id="app" class="hero-split" style="background: var(--bg-surface); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
        <div class="hero-right" style="background: transparent; border-right: 1px solid var(--border);">
            <img src="{{ asset('images/app-mockup.png') }}" alt="App Interface" style="width: 70%; filter: drop-shadow(0 0 50px rgba(0,255,157,0.2));">
        </div>
        <div class="hero-left" style="border-right: none;">
            <div class="mono" style="color: var(--primary); margin-bottom: 1rem;">// MOBILE_ACCESS</div>
            <h2 style="font-size: 3.5rem; margin-bottom: 2rem;">YOUR BANK,<br>IN YOUR POCKET</h2>
            <p style="color: var(--text-dim); margin-bottom: 3rem;">Download the Qpay app for iOS and Android. Experience the fastest way to move money, anywhere you are.</p>
            <div style="display: flex; gap: 1rem;">
                <a href="#" class="cyber-btn" style="padding: 0.75rem 1.5rem;">APP_STORE</a>
                <a href="#" class="cyber-btn" style="padding: 0.75rem 1.5rem;">PLAY_STORE</a>
            </div>
        </div>
    </section>

    <!-- 3. Pricing -->
    <section id="pricing" class="grid-section">
        <div style="text-align: center; margin-bottom: 6rem;">
            <h2 style="font-size: 3.5rem;">SIMPLE PRICING</h2>
            <div class="mono" style="color: var(--text-dim);">CHOOSE THE PLAN THAT FITS YOUR NEEDS</div>
        </div>

        <div class="pricing-flex">
            <div class="plan-card">
                <div class="mono" style="color: var(--primary);">01_BASIC</div>
                <div class="plan-price">$0<span>/mo</span></div>
                <p style="color: var(--text-dim); margin-bottom: 2rem;">Perfect for getting started and sending money to friends.</p>
                <ul class="mono" style="list-style: none; color: var(--text-dim); font-size: 0.8rem; line-height: 2.5; margin-bottom: 2rem;">
                    <li>+ GLOBAL TRANSFERS</li>
                    <li>+ 1 VIRTUAL CARD</li>
                    <li>+ BASIC ANALYTICS</li>
                </ul>
                <a href="{{ route('register') }}" class="cyber-btn" style="width: 100%; justify-content: center;">SELECT_PLAN</a>
            </div>
            <div class="plan-card active">
                <div class="mono" style="color: var(--primary);">02_PRO [RECOMMENDED]</div>
                <div class="plan-price">$19<span>/mo</span></div>
                <p style="color: var(--text-dim); margin-bottom: 2rem;">For power users who want the best exchange rates and more cards.</p>
                <ul class="mono" style="list-style: none; color: var(--text-dim); font-size: 0.8rem; line-height: 2.5; margin-bottom: 2rem;">
                    <li>+ UNLIMITED CARDS</li>
                    <li>+ 0% EXCHANGE FEES</li>
                    <li>+ SMART BUDGETING</li>
                    <li>+ PRIORITY SUPPORT</li>
                </ul>
                <a href="{{ route('register') }}" class="cyber-btn" style="width: 100%; justify-content: center; background: var(--primary); color: black;">SELECT_PLAN</a>
            </div>
            <div class="plan-card">
                <div class="mono" style="color: var(--primary);">03_ELITE</div>
                <div class="plan-price">$49<span>/mo</span></div>
                <p style="color: var(--text-dim); margin-bottom: 2rem;">The ultimate financial tool for global business and high-net-worth.</p>
                <ul class="mono" style="list-style: none; color: var(--text-dim); font-size: 0.8rem; line-height: 2.5; margin-bottom: 2rem;">
                    <li>+ EVERYTHING IN PRO</li>
                    <li>+ METAL PHYSICAL CARD</li>
                    <li>+ CONCIERGE SERVICE</li>
                    <li>+ TRAVEL INSURANCE</li>
                </ul>
                <a href="{{ route('register') }}" class="cyber-btn" style="width: 100%; justify-content: center;">SELECT_PLAN</a>
            </div>
        </div>
    </section>

    <!-- 4. Testimonials -->
    <section class="grid-section" style="background: var(--bg-surface); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
        <h2 style="font-size: 3rem; margin-bottom: 4rem;">TRUSTED BY MILLIONS</h2>
        <div class="test-grid">
            <div class="test-card">
                <div class="mono" style="color: var(--primary); margin-bottom: 1rem;">@ALEX_REED</div>
                <p style="font-size: 1.25rem; line-height: 1.6;">"Qpay completely changed how I send money to my family abroad. It's faster than any bank I've ever used."</p>
            </div>
            <div class="test-card">
                <div class="mono" style="color: var(--primary); margin-bottom: 1rem;">@SARAH_TECH</div>
                <p style="font-size: 1.25rem; line-height: 1.6;">"The virtual card feature is a lifesaver for online shopping. I feel so much safer knowing my real details are hidden."</p>
            </div>
        </div>
    </section>

    <!-- 5. Security & FAQ -->
    <section class="grid-section">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6rem;">
            <div>
                <h2 style="font-size: 3rem; margin-bottom: 2rem;">SAFETY FIRST</h2>
                <p style="color: var(--text-dim); margin-bottom: 4rem;">We use military-grade encryption and 24/7 monitoring to keep your money safe.</p>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div>
                        <i data-lucide="lock" style="color: var(--primary); margin-bottom: 1rem;"></i>
                        <h4 class="mono">ENCRYPTION</h4>
                        <p style="font-size: 0.8rem; color: var(--text-dim);">AES-256 protected data.</p>
                    </div>
                    <div>
                        <i data-lucide="fingerprint" style="color: var(--primary); margin-bottom: 1rem;"></i>
                        <h4 class="mono">BIOMETRIC</h4>
                        <p style="font-size: 0.8rem; color: var(--text-dim);">FaceID & TouchID ready.</p>
                    </div>
                </div>
            </div>
            <div>
                <h2 id="faq" style="font-size: 3rem; margin-bottom: 2rem;">FAQ</h2>
                <div class="faq-wrap">
                    <div class="faq-row" onclick="this.classList.toggle('active')">
                        <h4>HOW FAST IS QPAY? <i data-lucide="chevron-down"></i></h4>
                        <div class="faq-content">Most transfers happen in under 10 seconds. In some cases, it can take up to a few minutes depending on the network.</div>
                    </div>
                    <div class="faq-row" onclick="this.classList.toggle('active')">
                        <h4>ARE THERE HIDDEN FEES? <i data-lucide="chevron-down"></i></h4>
                        <div class="faq-content">No. We show you all fees upfront before you confirm any transfer. Transparency is our priority.</div>
                    </div>
                    <div class="faq-row" onclick="this.classList.toggle('active')">
                        <h4>WHICH COUNTRIES DO YOU SUPPORT? <i data-lucide="chevron-down"></i></h4>
                        <div class="faq-content">We currently support 190+ countries and 50+ fiat currencies globally.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Blog/News -->
    <section class="grid-section" style="border-top: 1px solid var(--border);">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 4rem;">
            <h2 style="font-size: 3rem;">LATEST UPDATES</h2>
            <a href="#" class="mono" style="color: var(--primary); text-decoration: none;">VIEW_ALL_NEWS -></a>
        </div>
        <div class="blog-row">
            <div class="blog-card">
                <div class="blog-img" style="background: url('https://images.unsplash.com/photo-1639762681485-074b7f938ba0?q=80&w=1000&auto=format&fit=crop') center/cover;"></div>
                <div class="blog-info">
                    <div class="mono" style="color: var(--text-dim); font-size: 0.7rem;">MAY 06, 2026</div>
                    <h4 style="margin: 1rem 0;">Introducing Qpay Pro for Power Users</h4>
                    <p style="color: var(--text-dim); font-size: 0.9rem;">Learn how our new Pro tier helps you save more on global transfers.</p>
                </div>
            </div>
            <div class="blog-card">
                <div class="blog-img" style="background: url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=1000&auto=format&fit=crop') center/cover;"></div>
                <div class="blog-info">
                    <div class="mono" style="color: var(--text-dim); font-size: 0.7rem;">MAY 01, 2026</div>
                    <h4 style="margin: 1rem 0;">Security Audit: 100% Score Achieved</h4>
                    <p style="color: var(--text-dim); font-size: 0.9rem;">Our annual security audit results are in. Your safety is our mission.</p>
                </div>
            </div>
            <div class="blog-card">
                <div class="blog-img" style="background: url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=1000&auto=format&fit=crop') center/cover;"></div>
                <div class="blog-info">
                    <div class="mono" style="color: var(--text-dim); font-size: 0.7rem;">APR 28, 2026</div>
                    <h4 style="margin: 1rem 0;">Now Supporting 10 New Currencies</h4>
                    <p style="color: var(--text-dim); font-size: 0.9rem;">Expanding our reach to serve even more users across the globe.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="padding: 100px 4rem; border-top: 1px solid var(--border); background: var(--bg-black);">
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 4rem;">
            <div>
                <div class="logo mono" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 2rem;">QPAY_CO</div>
                <p style="color: var(--text-dim); max-width: 400px;">Making money simple for everyone, everywhere. Fast, safe, and easy to use.</p>
            </div>
            <div>
                <h4 class="mono" style="margin-bottom: 1.5rem;">[ LINKS ]</h4>
                <ul class="mono" style="list-style: none; color: var(--text-dim); line-height: 2; font-size: 0.8rem;">
                    <li>/about_us</li>
                    <li>/how_to_use</li>
                    <li>/safety_center</li>
                    <li>/contact_us</li>
                </ul>
            </div>
            <div>
                <h4 class="mono" style="margin-bottom: 1.5rem;">[ FIND_US ]</h4>
                <ul class="mono" style="list-style: none; color: var(--text-dim); line-height: 2; font-size: 0.8rem;">
                    <li>/twitter</li>
                    <li>/instagram</li>
                    <li>/facebook</li>
                </ul>
            </div>
        </div>
        <div class="mono" style="margin-top: 6rem; color: var(--text-dim); font-size: 0.75rem;">
            &copy; 2026 QPAY COMPANY // SIMPLE PAYMENTS FOR ALL
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            lucide.createIcons();
        });

        gsap.registerPlugin(ScrollTrigger);

        gsap.from(".hero-left > *", {
            x: -50,
            opacity: 0,
            duration: 1,
            stagger: 0.2,
            ease: "power2.out"
        });

        gsap.from(".feature-card, .plan-card, .test-card, .blog-card", {
            scrollTrigger: {
                trigger: ".grid-section, #app",
                start: "top 80%"
            },
            y: 30,
            opacity: 0,
            duration: 0.8,
            stagger: 0.05,
            ease: "power1.out",
            clearProps: "all"
        });
    </script>
</body>
</html>
