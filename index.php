<?php
$pageTitle = 'Express Delivery, Courier & Shipping Services';
require_once __DIR__ . '/includes/header.php';
?>

<style>
/* ====== HERO ====== */
.hero {
    background: linear-gradient(135deg, var(--navy) 0%, #0d1540 60%, #1a2459 100%);
    min-height: 640px;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding: 80px 0;
}
.hero::before {
    content: '';
    position: absolute;
    top: -30%;
    right: -5%;
    width: 700px;
    height: 700px;
    background: radial-gradient(circle, rgba(245,184,0,0.10) 0%, transparent 65%);
    border-radius: 50%;
}
.hero::after {
    content: '';
    position: absolute;
    bottom: -20%;
    left: -10%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(41,121,255,0.08) 0%, transparent 65%);
    border-radius: 50%;
}
.hero-inner {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 64px;
    align-items: center;
    position: relative;
    z-index: 1;
}
.hero-content {}
.hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(245,184,0,0.15);
    border: 1px solid rgba(245,184,0,0.3);
    color: var(--gold);
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 7px 16px;
    border-radius: 100px;
    margin-bottom: 24px;
    animation: fadeInUp 0.6s ease both;
}
.hero h1 {
    color: var(--white);
    font-size: clamp(2.2rem, 4.5vw, 3.6rem);
    line-height: 1.1;
    margin-bottom: 20px;
    animation: fadeInUp 0.7s ease 0.1s both;
}
.hero h1 span { color: var(--gold); }
.hero p {
    color: rgba(255,255,255,0.72);
    font-size: 1.1rem;
    line-height: 1.7;
    max-width: 500px;
    margin-bottom: 36px;
    animation: fadeInUp 0.7s ease 0.2s both;
}
.hero-cta {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    animation: fadeInUp 0.7s ease 0.3s both;
}
.hero-stats {
    display: flex;
    gap: 32px;
    margin-top: 48px;
    padding-top: 32px;
    border-top: 1px solid rgba(255,255,255,0.1);
    animation: fadeInUp 0.7s ease 0.4s both;
}
.hero-stat {}
.hero-stat .num {
    font-family: 'Syne', sans-serif;
    font-size: 1.75rem;
    font-weight: 800;
    color: var(--gold);
    line-height: 1;
}
.hero-stat .label {
    font-size: 0.8rem;
    color: rgba(255,255,255,0.5);
    margin-top: 4px;
}

/* Track box in hero */
.hero-track-card {
    background: var(--white);
    border-radius: 20px;
    padding: 36px;
    box-shadow: 0 32px 80px rgba(0,0,0,0.35);
    animation: fadeInRight 0.8s ease 0.2s both;
}
.hero-track-card h3 {
    font-size: 1.2rem;
    margin-bottom: 6px;
}
.hero-track-card p {
    font-size: 0.875rem;
    color: var(--text-light);
    margin-bottom: 24px;
}
.track-input-group {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.track-input-wrap {
    position: relative;
}
.track-input-wrap input {
    width: 100%;
    padding: 14px 18px;
    border: 2px solid var(--gray-100);
    border-radius: 12px;
    font-size: 0.95rem;
    font-family: 'DM Sans', sans-serif;
    outline: none;
    transition: var(--transition);
}
.track-input-wrap input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 4px rgba(245,184,0,0.1);
}
.quick-track-links {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 16px;
}
.quick-link {
    font-size: 0.78rem;
    color: var(--text-light);
    background: var(--gray-100);
    padding: 5px 12px;
    border-radius: 100px;
    cursor: pointer;
    transition: var(--transition);
}
.quick-link:hover { background: var(--gold); color: var(--navy); }
.hero-track-divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 20px 0;
    color: var(--gray-300);
    font-size: 0.82rem;
}
.hero-track-divider::before,
.hero-track-divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--gray-100);
}
.quick-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}
.quick-action-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 14px;
    border: 2px solid var(--gray-100);
    border-radius: 10px;
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--text-body);
    background: var(--white);
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
}
.quick-action-btn:hover { border-color: var(--gold); background: rgba(245,184,0,0.05); }
.quick-action-btn .qa-icon { font-size: 1.1rem; }

/* ====== SERVICES STRIP ====== */
.services-strip {
    background: var(--white);
    padding: 48px 0;
    border-bottom: 1px solid var(--gray-100);
}
.services-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 16px;
}
.service-chip {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    padding: 20px 12px;
    border-radius: 14px;
    border: 2px solid var(--gray-100);
    cursor: pointer;
    transition: var(--transition);
    text-align: center;
    text-decoration: none;
}
.service-chip:hover {
    border-color: var(--gold);
    background: rgba(245,184,0,0.04);
    transform: translateY(-3px);
    box-shadow: var(--shadow-sm);
}
.service-chip .chip-icon {
    width: 48px;
    height: 48px;
    background: var(--gray-100);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    transition: var(--transition);
}
.service-chip:hover .chip-icon { background: var(--gold); }
.service-chip .chip-label {
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--text-body);
    line-height: 1.3;
}

/* ====== WHY CHOOSE ====== */
.features-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
}
.feature-card {
    background: var(--white);
    border-radius: 18px;
    padding: 32px 24px;
    border: 1px solid var(--gray-100);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}
.feature-card::before {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 3px;
    background: var(--gold);
    transform: scaleX(0);
    transition: var(--transition);
}
.feature-card:hover { box-shadow: var(--shadow-md); transform: translateY(-4px); }
.feature-card:hover::before { transform: scaleX(1); }
.feature-icon {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-light) 100%);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 20px;
    box-shadow: 0 8px 20px rgba(245,184,0,0.3);
}
.feature-card h3 { font-size: 1.05rem; margin-bottom: 10px; }
.feature-card p { font-size: 0.875rem; color: var(--text-light); line-height: 1.6; }

/* ====== HOW IT WORKS ====== */
.how-section { background: var(--navy); }
.how-section .section-tag { background: rgba(245,184,0,0.15); }
.how-section .section-header h2 { color: var(--white); }
.how-section .section-header p { color: rgba(255,255,255,0.6); }
.steps-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 32px;
    position: relative;
}
.steps-grid::before {
    content: '';
    position: absolute;
    top: 36px;
    left: 10%;
    right: 10%;
    height: 2px;
    background: linear-gradient(90deg, var(--gold) 0%, rgba(245,184,0,0.2) 100%);
    z-index: 0;
}
.step-card {
    text-align: center;
    position: relative;
    z-index: 1;
}
.step-num {
    width: 72px;
    height: 72px;
    background: var(--gold);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Syne', sans-serif;
    font-size: 1.4rem;
    font-weight: 800;
    color: var(--navy);
    margin: 0 auto 20px;
    border: 4px solid var(--navy);
    box-shadow: 0 0 0 4px rgba(245,184,0,0.3);
}
.step-card h3 { color: var(--white); font-size: 1rem; margin-bottom: 8px; }
.step-card p { color: rgba(255,255,255,0.55); font-size: 0.85rem; }

/* ====== PROMO BANNER ====== */
.promo-banner {
    background: linear-gradient(135deg, var(--gold) 0%, #e6a800 100%);
    border-radius: 24px;
    padding: 56px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 32px;
    position: relative;
    overflow: hidden;
}
.promo-banner::before {
    content: '🚀';
    position: absolute;
    right: 200px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 120px;
    opacity: 0.12;
}
.promo-content h2 { color: var(--navy); font-size: clamp(1.5rem, 3vw, 2rem); margin-bottom: 8px; }
.promo-content p { color: rgba(10,15,46,0.7); font-size: 1rem; }
.promo-actions { display: flex; gap: 12px; flex-shrink: 0; }

/* ====== TESTIMONIALS ====== */
.testimonial-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
.testimonial-card {
    background: var(--white);
    border-radius: 18px;
    padding: 28px;
    border: 1px solid var(--gray-100);
    transition: var(--transition);
}
.testimonial-card:hover { box-shadow: var(--shadow-md); transform: translateY(-4px); }
.stars { color: var(--gold); font-size: 1rem; margin-bottom: 14px; letter-spacing: 2px; }
.testimonial-card p { font-size: 0.9rem; color: var(--text-light); line-height: 1.7; margin-bottom: 20px; font-style: italic; }
.testimonial-author { display: flex; align-items: center; gap: 12px; }
.author-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold) 0%, var(--accent-teal) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: 1rem;
    color: var(--white);
}
.author-info .name { font-weight: 700; font-size: 0.9rem; color: var(--navy); }
.author-info .role { font-size: 0.78rem; color: var(--text-light); }

/* ====== NEWS ====== */
.news-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
.news-card {
    background: var(--white);
    border-radius: 18px;
    overflow: hidden;
    border: 1px solid var(--gray-100);
    transition: var(--transition);
}
.news-card:hover { box-shadow: var(--shadow-md); transform: translateY(-4px); }
.news-img {
    height: 180px;
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
}
.news-body { padding: 22px; }
.news-tag {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--gold-dim);
    background: rgba(245,184,0,0.1);
    padding: 4px 10px;
    border-radius: 100px;
    margin-bottom: 10px;
}
.news-body h3 { font-size: 1rem; margin-bottom: 8px; line-height: 1.4; }
.news-body p { font-size: 0.85rem; color: var(--text-light); }
.news-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; font-size: 0.8rem; color: var(--text-light); }
.news-footer a { color: var(--gold-dim); font-weight: 600; }

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(24px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInRight {
    from { opacity: 0; transform: translateX(32px); }
    to { opacity: 1; transform: translateX(0); }
}

@media (max-width: 1024px) {
    .hero-inner { grid-template-columns: 1fr; gap: 40px; }
    .hero-track-card { max-width: 480px; }
    .services-grid { grid-template-columns: repeat(3, 1fr); }
    .features-grid, .steps-grid { grid-template-columns: repeat(2, 1fr); }
    .steps-grid::before { display: none; }
    .testimonial-grid, .news-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 768px) {
    .hero { padding: 56px 0; }
    .hero-stats { gap: 20px; }
    .services-grid { grid-template-columns: repeat(3, 1fr); }
    .features-grid { grid-template-columns: 1fr; }
    .steps-grid { grid-template-columns: 1fr 1fr; }
    .promo-banner { flex-direction: column; padding: 36px 28px; text-align: center; }
    .promo-banner::before { display: none; }
    .testimonial-grid, .news-grid { grid-template-columns: 1fr; }
}
@media (max-width: 480px) {
    .services-grid { grid-template-columns: repeat(2, 1fr); }
    .steps-grid { grid-template-columns: 1fr; }
    .hero-cta { flex-direction: column; }
    .quick-actions { grid-template-columns: 1fr; }
}
</style>

<!-- HERO -->
<section class="hero">
    <div class="hero-inner">
        <div class="hero-content">
            <div class="hero-eyebrow">⚡ Trusted by 10M+ customers worldwide</div>
            <h1>Ship Smarter.<br>Deliver <span>Faster.</span><br>Track Better.</h1>
            <p>FINUPS connects you to 220+ countries with express, freight, and courier services — all backed by real-time tracking and guaranteed delivery.</p>
            <div class="hero-cta">
                <a href="pages/ship.php" class="btn btn-primary btn-lg">🚀 Ship a Package</a>
                <a href="pages/quote.php" class="btn btn-lg" style="background:rgba(255,255,255,0.1);color:white;border-color:rgba(255,255,255,0.2)">💰 Get a Quote</a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="num">220+</div>
                    <div class="label">Countries Served</div>
                </div>
                <div class="hero-stat">
                    <div class="num">10M+</div>
                    <div class="label">Happy Customers</div>
                </div>
                <div class="hero-stat">
                    <div class="num">99.8%</div>
                    <div class="label">On-Time Delivery</div>
                </div>
                <div class="hero-stat">
                    <div class="num">24/7</div>
                    <div class="label">Live Support</div>
                </div>
            </div>
        </div>

        <div>
            <div class="hero-track-card">
                <h3>Track Your Shipment</h3>
                <p>Enter your tracking number for instant updates</p>
                <form action="pages/track.php" method="GET">
                    <div class="track-input-group">
                        <div class="track-input-wrap">
                            <input type="text" name="tracking" placeholder="e.g. FNX-2024-001234" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-full">🔍 Track Shipment</button>
                    </div>
                </form>
                <div class="quick-track-links">
                    <span style="font-size:0.78rem;color:var(--text-light)">Try:</span>
                    <span class="quick-link" onclick="document.querySelector('[name=tracking]').value='FNX-2024-001234'">FNX-2024-001234</span>
                    <span class="quick-link" onclick="document.querySelector('[name=tracking]').value='FNX-2024-009999'">FNX-2024-009999</span>
                </div>
                <div class="hero-track-divider">or quick actions</div>
                <div class="quick-actions">
                    <a href="pages/ship.php" class="quick-action-btn">
                        <span class="qa-icon">📦</span> Ship Package
                    </a>
                    <a href="pages/schedule-pickup.php" class="quick-action-btn">
                        <span class="qa-icon">📅</span> Schedule Pickup
                    </a>
                    <a href="pages/quote.php" class="quick-action-btn">
                        <span class="qa-icon">💰</span> Get Quote
                    </a>
                    <a href="pages/locations.php" class="quick-action-btn">
                        <span class="qa-icon">📍</span> Find Location
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES STRIP -->
<section class="services-strip">
    <div class="container">
        <div class="services-grid">
            <a href="pages/services.php#express" class="service-chip">
                <div class="chip-icon">⚡</div>
                <div class="chip-label">Express Delivery</div>
            </a>
            <a href="pages/services.php#overnight" class="service-chip">
                <div class="chip-icon">🌙</div>
                <div class="chip-label">Overnight</div>
            </a>
            <a href="pages/services.php#international" class="service-chip">
                <div class="chip-icon">🌍</div>
                <div class="chip-label">International</div>
            </a>
            <a href="pages/services.php#freight" class="service-chip">
                <div class="chip-icon">🏭</div>
                <div class="chip-label">Freight</div>
            </a>
            <a href="pages/services.php#business" class="service-chip">
                <div class="chip-icon">💼</div>
                <div class="chip-label">Business</div>
            </a>
            <a href="pages/services.php#economy" class="service-chip">
                <div class="chip-icon">💚</div>
                <div class="chip-label">Economy</div>
            </a>
        </div>
    </div>
</section>

<!-- WHY FINUPS -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Why FINUPS?</div>
            <h2>Shipping You Can Count On</h2>
            <p>From small parcels to large freight, we deliver with precision, speed, and full transparency.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Lightning Fast</h3>
                <p>Express delivery options from same-day to 2-day. We never compromise on speed.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📡</div>
                <h3>Live Tracking</h3>
                <p>Real-time GPS tracking at every step of the journey — from pickup to doorstep.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🛡️</div>
                <h3>Fully Insured</h3>
                <p>Every shipment is covered with comprehensive insurance for complete peace of mind.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🌍</div>
                <h3>Global Reach</h3>
                <p>Deliver to 220+ countries and territories with our worldwide logistics network.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>Best Rates</h3>
                <p>Transparent, competitive pricing with no hidden fees. Instant quotes anytime.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🤝</div>
                <h3>24/7 Support</h3>
                <p>Our dedicated support team is always ready to help you, day or night.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3>Smart Alerts</h3>
                <p>SMS and email notifications keep you and your recipients always in the loop.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">♻️</div>
                <h3>Eco-Friendly</h3>
                <p>Carbon-neutral shipping options to reduce your environmental footprint.</p>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="section how-section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Simple Process</div>
            <h2>Ship in 4 Easy Steps</h2>
            <p>From packaging to delivery, we've made the entire process seamless.</p>
        </div>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-num">1</div>
                <h3>Book Online</h3>
                <p>Enter shipment details, choose your service, and book in minutes.</p>
            </div>
            <div class="step-card">
                <div class="step-num">2</div>
                <h3>We Pick Up</h3>
                <p>Schedule a convenient pickup time and we'll collect from your door.</p>
            </div>
            <div class="step-card">
                <div class="step-num">3</div>
                <h3>We Ship</h3>
                <p>Your package moves through our global network with full tracking.</p>
            </div>
            <div class="step-card">
                <div class="step-num">4</div>
                <h3>Delivered</h3>
                <p>Safe, on-time delivery with confirmation and signature proof.</p>
            </div>
        </div>
        <div style="text-align:center;margin-top:48px">
            <a href="pages/ship.php" class="btn btn-primary btn-lg">Start Shipping Today →</a>
        </div>
    </div>
</section>

<!-- PROMO BANNER -->
<section class="section-sm">
    <div class="container">
        <div class="promo-banner">
            <div class="promo-content">
                <h2>New Customer? Get 20% Off Your First Shipment</h2>
                <p>Use code <strong>FINUPS20</strong> at checkout. Valid for express & standard services.</p>
            </div>
            <div class="promo-actions">
                <a href="pages/register.php" class="btn btn-dark btn-lg">Create Free Account</a>
                <a href="pages/ship.php" class="btn btn-lg" style="background:rgba(10,15,46,0.15);color:var(--navy);border-color:rgba(10,15,46,0.2)">Ship Now</a>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="section" style="background:var(--off-white)">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Customer Stories</div>
            <h2>Trusted by Millions</h2>
            <p>Here's what our customers say about their FINUPS experience.</p>
        </div>
        <div class="testimonial-grid">
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p>"FINUPS delivered my urgent documents to London overnight. The real-time tracking was flawless. Absolutely fantastic service!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">MR</div>
                    <div class="author-info">
                        <div class="name">Michael Roberts</div>
                        <div class="role">Business Owner, New York</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p>"We ship hundreds of packages monthly and FINUPS is our go-to. Competitive rates, reliable pickup, and zero headaches."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">SL</div>
                    <div class="author-info">
                        <div class="name">Sarah Lin</div>
                        <div class="role">E-commerce Seller, Los Angeles</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p>"International freight shipping made easy. FINUPS handled all customs paperwork and delivered on schedule. Highly recommend!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">DK</div>
                    <div class="author-info">
                        <div class="name">David Kim</div>
                        <div class="role">Import/Export Manager, Chicago</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NEWS -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Latest News</div>
            <h2>FINUPS Updates</h2>
            <p>Stay informed with our latest news, service updates, and shipping tips.</p>
        </div>
        <div class="news-grid">
            <div class="news-card">
                <div class="news-img">🌐</div>
                <div class="news-body">
                    <span class="news-tag">Expansion</span>
                    <h3>FINUPS Launches Service to 15 New Countries</h3>
                    <p>We've expanded our global network to include 15 new destinations across Asia and Africa.</p>
                    <div class="news-footer">
                        <span>March 20, 2024</span>
                        <a href="#">Read More →</a>
                    </div>
                </div>
            </div>
            <div class="news-card">
                <div class="news-img">📱</div>
                <div class="news-body">
                    <span class="news-tag">Technology</span>
                    <h3>Introducing AI-Powered Real-Time Tracking</h3>
                    <p>Our new AI system predicts delivery times with 99.5% accuracy and proactively alerts you of any delays.</p>
                    <div class="news-footer">
                        <span>March 10, 2024</span>
                        <a href="#">Read More →</a>
                    </div>
                </div>
            </div>
            <div class="news-card">
                <div class="news-img">♻️</div>
                <div class="news-body">
                    <span class="news-tag">Sustainability</span>
                    <h3>FINUPS Goes Carbon Neutral by 2025</h3>
                    <p>We've committed to a fully carbon-neutral shipping operation by end of 2025 through EV fleet expansion.</p>
                    <div class="news-footer">
                        <span>February 28, 2024</span>
                        <a href="#">Read More →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>