<?php
session_start();
require_once __DIR__ . '/config.php';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' | ' : '' ?>FINUPS – Express Delivery, Courier & Shipping Services</title>
    <meta name="description" content="FINUPS delivers your packages worldwide with speed, security, and reliability. Track shipments, get quotes, and schedule pickups.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <style>
    :root {
        --navy: #0a0f2e;
        --navy-mid: #111847;
        --navy-light: #1a2459;
        --gold: #f5b800;
        --gold-light: #ffd54f;
        --gold-dim: #c9940a;
        --white: #ffffff;
        --off-white: #f8f9fc;
        --gray-100: #eef0f7;
        --gray-300: #c8cce0;
        --gray-500: #7a82a8;
        --gray-700: #3d4570;
        --text-body: #2c3360;
        --text-light: #6b74a0;
        --accent-blue: #2979ff;
        --accent-teal: #00c2a8;
        --danger: #e53e3e;
        --success: #00b894;
        --shadow-sm: 0 2px 8px rgba(10,15,46,0.08);
        --shadow-md: 0 8px 32px rgba(10,15,46,0.14);
        --shadow-lg: 0 24px 64px rgba(10,15,46,0.18);
        --radius: 12px;
        --radius-lg: 20px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html { scroll-behavior: smooth; }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--off-white);
        color: var(--text-body);
        line-height: 1.65;
        -webkit-font-smoothing: antialiased;
    }

    h1,h2,h3,h4,h5,h6 {
        font-family: 'Syne', sans-serif;
        font-weight: 700;
        color: var(--navy);
        line-height: 1.2;
    }

    a { color: inherit; text-decoration: none; }
    img { max-width: 100%; display: block; }

    /* ====== TOPBAR ====== */
    .topbar {
        background: var(--navy);
        color: var(--gray-300);
        font-size: 0.78rem;
        padding: 8px 0;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .topbar-inner {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }
    .topbar a { color: var(--gray-300); transition: var(--transition); }
    .topbar a:hover { color: var(--gold); }
    .topbar-right { display: flex; gap: 20px; align-items: center; }

    /* ====== NAVBAR ====== */
    .navbar {
        background: var(--white);
        box-shadow: 0 2px 20px rgba(10,15,46,0.08);
        position: sticky;
        top: 0;
        z-index: 1000;
        transition: var(--transition);
    }
    .navbar.scrolled {
        box-shadow: 0 4px 30px rgba(10,15,46,0.15);
    }
    .nav-inner {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        align-items: center;
        height: 72px;
        gap: 32px;
    }
    .logo {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }
    .logo-mark {
        width: 42px;
        height: 42px;
        background: var(--gold);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Syne', sans-serif;
        font-weight: 800;
        font-size: 1.1rem;
        color: var(--navy);
        letter-spacing: -1px;
    }
    .logo-text {
        font-family: 'Syne', sans-serif;
        font-weight: 800;
        font-size: 1.5rem;
        color: var(--navy);
        letter-spacing: -0.5px;
    }
    .logo-text span { color: var(--gold); }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 4px;
        flex: 1;
        list-style: none;
    }
    .nav-links > li { position: relative; }
    .nav-links > li > a {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 8px 14px;
        font-size: 0.9rem;
        font-weight: 500;
        color: var(--text-body);
        border-radius: 8px;
        transition: var(--transition);
        white-space: nowrap;
    }
    .nav-links > li > a:hover,
    .nav-links > li > a.active {
        background: var(--gray-100);
        color: var(--navy);
    }
    .nav-links > li > a svg { width: 14px; height: 14px; transition: var(--transition); }
    .nav-links > li:hover > a svg { transform: rotate(180deg); }

    /* Dropdown */
    .dropdown {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        background: var(--white);
        border-radius: var(--radius);
        box-shadow: var(--shadow-lg);
        min-width: 220px;
        padding: 8px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-8px);
        transition: var(--transition);
        border: 1px solid var(--gray-100);
        z-index: 100;
    }
    .nav-links > li:hover .dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    .dropdown a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-body);
        border-radius: 8px;
        transition: var(--transition);
    }
    .dropdown a:hover { background: var(--gray-100); color: var(--navy); }
    .dropdown a .dd-icon {
        width: 32px;
        height: 32px;
        background: var(--gray-100);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .nav-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    /* ====== BUTTONS ====== */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 22px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        border-radius: 10px;
        border: 2px solid transparent;
        cursor: pointer;
        transition: var(--transition);
        white-space: nowrap;
        text-decoration: none;
    }
    .btn-primary {
        background: var(--gold);
        color: var(--navy);
        border-color: var(--gold);
    }
    .btn-primary:hover {
        background: var(--gold-dim);
        border-color: var(--gold-dim);
        transform: translateY(-1px);
        box-shadow: 0 8px 24px rgba(245,184,0,0.35);
    }
    .btn-secondary {
        background: transparent;
        color: var(--navy);
        border-color: var(--gray-300);
    }
    .btn-secondary:hover {
        background: var(--gray-100);
        border-color: var(--navy);
    }
    .btn-dark {
        background: var(--navy);
        color: var(--white);
        border-color: var(--navy);
    }
    .btn-dark:hover {
        background: var(--navy-light);
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }
    .btn-lg { padding: 14px 32px; font-size: 1rem; border-radius: 12px; }
    .btn-sm { padding: 7px 16px; font-size: 0.82rem; }
    .btn-full { width: 100%; justify-content: center; }

    /* ====== MOBILE NAV ====== */
    .mobile-toggle {
        display: none;
        background: none;
        border: none;
        cursor: pointer;
        padding: 6px;
        color: var(--navy);
    }
    .mobile-nav {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: var(--navy);
        z-index: 2000;
        flex-direction: column;
        padding: 24px;
        overflow-y: auto;
    }
    .mobile-nav.open { display: flex; }
    .mobile-nav-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
    }
    .mobile-nav-links { list-style: none; }
    .mobile-nav-links li { border-bottom: 1px solid rgba(255,255,255,0.08); }
    .mobile-nav-links a {
        display: block;
        padding: 16px 0;
        color: var(--white);
        font-size: 1.1rem;
        font-weight: 500;
        font-family: 'Syne', sans-serif;
    }

    /* ====== FOOTER ====== */
    .footer {
        background: var(--navy);
        color: var(--gray-300);
        padding: 64px 0 0;
        margin-top: 80px;
    }
    .footer-grid {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 24px;
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr;
        gap: 48px;
    }
    .footer-brand p {
        font-size: 0.9rem;
        line-height: 1.7;
        color: var(--gray-500);
        margin: 16px 0 24px;
    }
    .footer-social {
        display: flex;
        gap: 10px;
    }
    .footer-social a {
        width: 38px;
        height: 38px;
        background: rgba(255,255,255,0.07);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gray-300);
        transition: var(--transition);
        font-size: 1rem;
    }
    .footer-social a:hover {
        background: var(--gold);
        color: var(--navy);
        transform: translateY(-2px);
    }
    .footer-col h4 {
        font-family: 'Syne', sans-serif;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--white);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 20px;
    }
    .footer-col ul { list-style: none; }
    .footer-col ul li { margin-bottom: 10px; }
    .footer-col ul li a {
        color: var(--gray-500);
        font-size: 0.88rem;
        transition: var(--transition);
    }
    .footer-col ul li a:hover { color: var(--gold); padding-left: 4px; }
    .footer-bottom {
        max-width: 1280px;
        margin: 48px auto 0;
        padding: 20px 24px;
        border-top: 1px solid rgba(255,255,255,0.07);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.82rem;
        color: var(--gray-500);
        gap: 16px;
        flex-wrap: wrap;
    }
    .footer-bottom-links { display: flex; gap: 20px; }
    .footer-bottom-links a { color: var(--gray-500); transition: var(--transition); }
    .footer-bottom-links a:hover { color: var(--gold); }

    /* ====== CONTAINER ====== */
    .container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .section { padding: 80px 0; }
    .section-sm { padding: 48px 0; }

    /* ====== SECTION HEADER ====== */
    .section-header { text-align: center; margin-bottom: 56px; }
    .section-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(245,184,0,0.12);
        color: var(--gold-dim);
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        padding: 6px 14px;
        border-radius: 100px;
        margin-bottom: 14px;
        border: 1px solid rgba(245,184,0,0.2);
    }
    .section-header h2 {
        font-size: clamp(1.75rem, 3vw, 2.5rem);
        margin-bottom: 14px;
    }
    .section-header p {
        font-size: 1.05rem;
        color: var(--text-light);
        max-width: 580px;
        margin: 0 auto;
    }

    /* ====== CARDS ====== */
    .card {
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-100);
        overflow: hidden;
        transition: var(--transition);
    }
    .card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-4px);
    }

    /* ====== FORMS ====== */
    .form-group { margin-bottom: 20px; }
    .form-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-body);
        margin-bottom: 6px;
    }
    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid var(--gray-100);
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.9rem;
        color: var(--text-body);
        background: var(--white);
        transition: var(--transition);
        outline: none;
    }
    .form-control:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 4px rgba(245,184,0,0.12);
    }
    select.form-control { cursor: pointer; }

    /* ====== ALERTS ====== */
    .alert {
        padding: 14px 18px;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 500;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .alert-info { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
    .alert-warning { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }

    /* ====== BADGE ====== */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 100px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

    /* ====== PAGE HERO ====== */
    .page-hero {
        background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
        color: var(--white);
        padding: 64px 0;
        position: relative;
        overflow: hidden;
    }
    .page-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(245,184,0,0.12) 0%, transparent 70%);
        border-radius: 50%;
    }
    .page-hero-inner { position: relative; z-index: 1; }
    .page-hero h1 { color: var(--white); font-size: clamp(1.75rem, 3.5vw, 2.75rem); margin-bottom: 10px; }
    .page-hero p { color: rgba(255,255,255,0.7); font-size: 1rem; }
    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem;
        color: rgba(255,255,255,0.5);
        margin-bottom: 16px;
    }
    .breadcrumb a { color: var(--gold); }
    .breadcrumb span::before { content: '/'; margin-right: 8px; }

    /* ====== GRID HELPERS ====== */
    .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
    .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }

    /* ====== RESPONSIVE ====== */
    @media (max-width: 1024px) {
        .footer-grid { grid-template-columns: 1fr 1fr; }
        .grid-4 { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .nav-links, .nav-actions .btn-secondary { display: none; }
        .mobile-toggle { display: flex; }
        .footer-grid { grid-template-columns: 1fr 1fr; gap: 32px; }
        .grid-2, .grid-3 { grid-template-columns: 1fr; }
        .topbar-left { display: none; }
        .section { padding: 56px 0; }
    }
    @media (max-width: 480px) {
        .footer-grid { grid-template-columns: 1fr; }
        .grid-4 { grid-template-columns: 1fr; }
        .footer-bottom { flex-direction: column; text-align: center; }
    }
    </style>
</head>
<body>

<!-- Top Bar -->
<div class="topbar">
    <div class="topbar-inner">
        <div class="topbar-left">
            <span>📦 Track your shipment in real-time &nbsp;|&nbsp; 🌍 Delivering to 220+ countries</span>
        </div>
        <div class="topbar-right">
            <a href="tel:<?= SITE_PHONE ?>">📞 <?= SITE_PHONE ?></a>
            <?php if (isLoggedIn()): ?>
                <a href="<?= SITE_URL ?>/pages/dashboard.php">My Account</a>
                <a href="<?= SITE_URL ?>/pages/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?= SITE_URL ?>/pages/login.php">Sign In</a>
                <a href="<?= SITE_URL ?>/pages/register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar" id="mainNav">
    <div class="nav-inner">
        <a href="<?= SITE_URL ?>/index.php" class="logo">
            <div class="logo-mark">FN</div>
            <div class="logo-text">FIN<span>UPS</span></div>
        </a>

        <ul class="nav-links">
            <li>
                <a href="<?= SITE_URL ?>/pages/track.php" class="<?= $currentPage === 'track' ? 'active' : '' ?>">Track Shipment</a>
            </li>
            <li>
                <a href="#">
                    Shipping
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                </a>
                <div class="dropdown">
                    <a href="<?= SITE_URL ?>/pages/ship.php"><span class="dd-icon">🚀</span>Ship a Package</a>
                    <a href="<?= SITE_URL ?>/pages/quote.php"><span class="dd-icon">💰</span>Get a Quote</a>
                    <a href="<?= SITE_URL ?>/pages/schedule-pickup.php"><span class="dd-icon">📅</span>Schedule Pickup</a>
                    <a href="<?= SITE_URL ?>/pages/services.php"><span class="dd-icon">📋</span>All Services</a>
                </div>
            </li>
            <li>
                <a href="#">
                    Services
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                </a>
                <div class="dropdown">
                    <a href="<?= SITE_URL ?>/pages/services.php#express"><span class="dd-icon">⚡</span>Express Delivery</a>
                    <a href="<?= SITE_URL ?>/pages/services.php#freight"><span class="dd-icon">🏭</span>Freight Solutions</a>
                    <a href="<?= SITE_URL ?>/pages/services.php#international"><span class="dd-icon">🌍</span>International</a>
                    <a href="<?= SITE_URL ?>/pages/services.php#business"><span class="dd-icon">💼</span>Business Solutions</a>
                </div>
            </li>
            <li>
                <a href="<?= SITE_URL ?>/pages/locations.php" class="<?= $currentPage === 'locations' ? 'active' : '' ?>">Locations</a>
            </li>
            <li>
                <a href="<?= SITE_URL ?>/pages/about.php" class="<?= $currentPage === 'about' ? 'active' : '' ?>">About</a>
            </li>
            <li>
                <a href="<?= SITE_URL ?>/pages/contact.php" class="<?= $currentPage === 'contact' ? 'active' : '' ?>">Contact</a>
            </li>
        </ul>

        <div class="nav-actions">
            <a href="<?= SITE_URL ?>/pages/quote.php" class="btn btn-secondary btn-sm">Get Quote</a>
            <a href="<?= SITE_URL ?>/pages/ship.php" class="btn btn-primary btn-sm">Ship Now</a>
            <button class="mobile-toggle" id="mobileToggle" aria-label="Menu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
        </div>
    </div>
</nav>

<!-- Mobile Nav -->
<div class="mobile-nav" id="mobileNav">
    <div class="mobile-nav-header">
        <div class="logo">
            <div class="logo-mark" style="background:var(--gold)">FN</div>
            <div class="logo-text" style="color:white">FIN<span style="color:var(--gold)">UPS</span></div>
        </div>
        <button id="mobileClose" style="background:none;border:none;cursor:pointer;color:white;font-size:1.5rem">✕</button>
    </div>
    <ul class="mobile-nav-links">
        <li><a href="<?= SITE_URL ?>/index.php">Home</a></li>
        <li><a href="<?= SITE_URL ?>/pages/track.php">Track Shipment</a></li>
        <li><a href="<?= SITE_URL ?>/pages/ship.php">Ship a Package</a></li>
        <li><a href="<?= SITE_URL ?>/pages/quote.php">Get a Quote</a></li>
        <li><a href="<?= SITE_URL ?>/pages/services.php">Services</a></li>
        <li><a href="<?= SITE_URL ?>/pages/schedule-pickup.php">Schedule Pickup</a></li>
        <li><a href="<?= SITE_URL ?>/pages/locations.php">Locations</a></li>
        <li><a href="<?= SITE_URL ?>/pages/about.php">About Us</a></li>
        <li><a href="<?= SITE_URL ?>/pages/contact.php">Contact</a></li>
        <?php if (isLoggedIn()): ?>
        <li><a href="<?= SITE_URL ?>/pages/dashboard.php">My Dashboard</a></li>
        <li><a href="<?= SITE_URL ?>/pages/logout.php">Logout</a></li>
        <?php else: ?>
        <li><a href="<?= SITE_URL ?>/pages/login.php">Sign In</a></li>
        <li><a href="<?= SITE_URL ?>/pages/register.php">Register</a></li>
        <?php endif; ?>
    </ul>
    <div style="margin-top:32px;display:flex;gap:12px;">
        <a href="<?= SITE_URL ?>/pages/ship.php" class="btn btn-primary btn-full">Ship Now</a>
    </div>
</div>

<script>
const nav = document.getElementById('mainNav');
window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 20);
});
document.getElementById('mobileToggle').addEventListener('click', () => {
    document.getElementById('mobileNav').classList.add('open');
});
document.getElementById('mobileClose').addEventListener('click', () => {
    document.getElementById('mobileNav').classList.remove('open');
});
</script>