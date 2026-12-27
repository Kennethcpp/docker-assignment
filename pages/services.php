<?php
$pageTitle = 'Our Services';
require_once __DIR__ . '/../includes/header.php';
$db = getDB();
$services = $db->query("SELECT * FROM services WHERE is_active=1 ORDER BY price_per_kg DESC")->fetchAll();
?>
<style>
.services-hero { background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%); }
.svc-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; }
.svc-card {
    background: white;
    border-radius: 20px;
    border: 2px solid var(--gray-100);
    overflow: hidden;
    transition: var(--transition);
}
.svc-card:hover { box-shadow: var(--shadow-md); transform: translateY(-5px); border-color: var(--gold); }
.svc-card-top {
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
    padding: 32px 28px;
    position: relative;
    overflow: hidden;
}
.svc-card-top::after { content:''; position:absolute; top:-30%;right:-10%;width:140px;height:140px;background:rgba(245,184,0,0.12);border-radius:50%; }
.svc-card-icon { font-size: 2.5rem; margin-bottom: 12px; position:relative;z-index:1; }
.svc-card-top h3 { color: white; font-size: 1.2rem; margin-bottom: 4px; position:relative;z-index:1; }
.svc-card-top .delivery { color: var(--gold); font-size: 0.82rem; font-weight: 600; position:relative;z-index:1; }
.svc-card-body { padding: 24px 28px; }
.svc-card-body p { font-size: 0.875rem; color: var(--text-light); line-height: 1.65; margin-bottom: 20px; }
.svc-price { display: flex; align-items: baseline; gap: 4px; margin-bottom: 20px; }
.svc-price .from { font-size: 0.78rem; color: var(--text-light); }
.svc-price .amount { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.5rem; color: var(--navy); }
.svc-price .per { font-size: 0.78rem; color: var(--text-light); }
.svc-features { list-style:none; margin-bottom:24px; }
.svc-features li { font-size: 0.85rem; color: var(--text-body); padding: 5px 0; display:flex; align-items:center; gap:8px; }
.svc-features li::before { content:'✓'; color:var(--success); font-weight:700; flex-shrink:0; }

/* Comparison table */
.compare-table { width:100%; border-collapse:collapse; background:white; border-radius:20px; overflow:hidden; box-shadow:var(--shadow-sm); }
.compare-table th { background: var(--navy); color:white; padding:16px 20px; text-align:left; font-family:'Syne',sans-serif; font-size:0.85rem; }
.compare-table td { padding:14px 20px; border-bottom:1px solid var(--gray-100); font-size:0.875rem; }
.compare-table tr:last-child td { border-bottom:none; }
.compare-table tr:hover td { background:var(--off-white); }
.compare-table .check { color:var(--success); font-weight:700; }
.compare-table .cross { color:var(--gray-300); }

/* Business section */
.business-strip { background: var(--navy); border-radius: 24px; padding: 56px; display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center; }
.business-strip h2 { color: white; font-size: clamp(1.5rem,3vw,2.2rem); margin-bottom: 16px; }
.business-strip p { color: rgba(255,255,255,0.65); font-size:0.95rem; line-height:1.7; margin-bottom: 24px; }
.business-perks { display:flex; flex-direction:column; gap:12px; }
.business-perk { display:flex; align-items:flex-start; gap:12px; }
.bp-icon { width:36px; height:36px; background:rgba(245,184,0,0.15); border:1px solid rgba(245,184,0,0.3); border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0; }
.bp-text .bp-title { font-weight:700; color:white; font-size:0.9rem; margin-bottom:2px; }
.bp-text .bp-desc { font-size:0.82rem; color:rgba(255,255,255,0.55); }

@media(max-width:1024px){ .svc-grid{grid-template-columns:repeat(2,1fr)} .business-strip{grid-template-columns:1fr} }
@media(max-width:768px){ .svc-grid{grid-template-columns:1fr} }
</style>

<div class="page-hero services-hero">
    <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="<?= SITE_URL ?>">Home</a><span>Services</span></div>
        <h1>Shipping Services</h1>
        <p>Choose the perfect delivery option for your needs and budget</p>
    </div>
</div>

<!-- Services Grid -->
<section class="section" id="express">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">All Services</div>
            <h2>Find Your Perfect Shipping Solution</h2>
            <p>From urgent overnight delivery to budget-friendly economy shipping, we have it all.</p>
        </div>
        <div class="svc-grid">
            <?php
            $icons = ['express'=>'⚡','standard'=>'🚚','overnight'=>'🌙','economy'=>'💚','freight'=>'🏭','sameday'=>'⏱️'];
            foreach ($services as $svc):
                $icon = $icons[$svc['slug']] ?? '📦';
                $delivDays = $svc['delivery_days_min'] == $svc['delivery_days_max']
                    ? ($svc['delivery_days_min'] == 0 ? 'Same day' : $svc['delivery_days_min'].' day')
                    : $svc['delivery_days_min'].'-'.$svc['delivery_days_max'].' days';
            ?>
            <div class="svc-card" id="<?= $svc['slug'] ?>">
                <div class="svc-card-top">
                    <div class="svc-card-icon"><?= $icon ?></div>
                    <h3><?= sanitize($svc['name']) ?></h3>
                    <div class="delivery">🕐 <?= $delivDays ?></div>
                </div>
                <div class="svc-card-body">
                    <p><?= sanitize($svc['description']) ?></p>
                    <div class="svc-price">
                        <span class="from">From</span>
                        <span class="amount">$<?= number_format($svc['price_per_kg'], 2) ?></span>
                        <span class="per">/kg</span>
                    </div>
                    <ul class="svc-features">
                        <li>Real-time package tracking</li>
                        <li>Door-to-door delivery</li>
                        <li>Insurance coverage</li>
                        <li>Email & SMS notifications</li>
                        <?php if ($svc['price_per_kg'] >= 10): ?>
                        <li>Priority handling</li>
                        <li>Dedicated support</li>
                        <?php endif; ?>
                    </ul>
                    <a href="ship.php" class="btn btn-primary btn-full">Book Now</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Comparison Table -->
<section class="section-sm" style="background:var(--off-white)" id="international">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Service Comparison</div>
            <h2>Compare All Services</h2>
            <p>Find exactly what you need with our full feature comparison.</p>
        </div>
        <div style="overflow-x:auto">
        <table class="compare-table">
            <thead>
                <tr>
                    <th>Feature</th>
                    <th>⚡ Express</th>
                    <th>🌙 Overnight</th>
                    <th>🚚 Standard</th>
                    <th>💚 Economy</th>
                    <th>🏭 Freight</th>
                </tr>
            </thead>
            <tbody>
                <tr><td><strong>Delivery Time</strong></td><td>1-2 days</td><td>Next day</td><td>3-5 days</td><td>5-7 days</td><td>7-14 days</td></tr>
                <tr><td><strong>Price/kg (from)</strong></td><td>$12.50</td><td>$18.00</td><td>$6.50</td><td>$3.50</td><td>$2.20</td></tr>
                <tr><td><strong>Real-time Tracking</strong></td><td class="check">✓</td><td class="check">✓</td><td class="check">✓</td><td class="check">✓</td><td class="check">✓</td></tr>
                <tr><td><strong>SMS Notifications</strong></td><td class="check">✓</td><td class="check">✓</td><td class="check">✓</td><td class="cross">—</td><td class="cross">—</td></tr>
                <tr><td><strong>Priority Handling</strong></td><td class="check">✓</td><td class="check">✓</td><td class="cross">—</td><td class="cross">—</td><td class="cross">—</td></tr>
                <tr><td><strong>Insurance</strong></td><td class="check">✓</td><td class="check">✓</td><td class="check">✓</td><td class="check">Basic</td><td class="check">✓</td></tr>
                <tr><td><strong>Signature Required</strong></td><td class="check">Optional</td><td class="check">✓</td><td class="check">Optional</td><td class="cross">—</td><td class="check">✓</td></tr>
                <tr><td><strong>International</strong></td><td class="check">✓</td><td class="check">✓</td><td class="check">✓</td><td class="check">✓</td><td class="check">✓</td></tr>
                <tr><td><strong>Max Weight</strong></td><td>70 kg</td><td>30 kg</td><td>70 kg</td><td>50 kg</td><td>Unlimited</td></tr>
                <tr><td><strong>Dedicated Support</strong></td><td class="check">✓</td><td class="check">✓</td><td class="cross">—</td><td class="cross">—</td><td class="check">✓</td></tr>
            </tbody>
        </table>
        </div>
    </div>
</section>

<!-- Business Section -->
<section class="section" id="business">
    <div class="container">
        <div class="business-strip">
            <div>
                <div class="section-tag" style="background:rgba(245,184,0,0.15);border-color:rgba(245,184,0,0.3);">For Businesses</div>
                <h2>FINUPS Business Solutions</h2>
                <p>High-volume shipping with dedicated account management, negotiated rates, and enterprise-grade tools for your entire logistics operation.</p>
                <div style="display:flex;gap:12px;flex-wrap:wrap">
                    <a href="contact.php" class="btn btn-primary btn-lg">Get Business Rates</a>
                    <a href="contact.php" class="btn btn-lg" style="background:rgba(255,255,255,0.1);color:white;border-color:rgba(255,255,255,0.2)">Talk to Sales</a>
                </div>
            </div>
            <div class="business-perks">
                <div class="business-perk"><div class="bp-icon">💰</div><div class="bp-text"><div class="bp-title">Volume Discounts</div><div class="bp-desc">Save up to 40% with negotiated rates for high-volume shippers</div></div></div>
                <div class="business-perk"><div class="bp-icon">👤</div><div class="bp-text"><div class="bp-title">Dedicated Account Manager</div><div class="bp-desc">Personal point of contact for all your shipping needs</div></div></div>
                <div class="business-perk"><div class="bp-icon">📊</div><div class="bp-text"><div class="bp-title">Analytics Dashboard</div><div class="bp-desc">Detailed reporting and insights across all your shipments</div></div></div>
                <div class="business-perk"><div class="bp-icon">🔗</div><div class="bp-text"><div class="bp-title">API Integration</div><div class="bp-desc">Seamlessly connect FINUPS with your existing systems</div></div></div>
                <div class="business-perk"><div class="bp-icon">🏢</div><div class="bp-text"><div class="bp-title">Multi-location Support</div><div class="bp-desc">Manage shipping from all your offices and warehouses</div></div></div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>