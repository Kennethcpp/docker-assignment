<?php
$pageTitle = 'Get a Quote';
require_once __DIR__ . '/../includes/header.php';
$countries = ['USA','UK','Canada','Australia','Germany','France','Italy','Spain','Japan','China','India','Brazil','Nigeria','South Africa','UAE','Singapore','Netherlands','Sweden','Norway','Mexico'];
?>
<style>
.quote-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: start; padding: 64px 0; }
.quote-form-card { background: white; border-radius: 20px; border: 1px solid var(--gray-100); overflow:hidden; }
.quote-form-header { background: linear-gradient(135deg, var(--gold) 0%, #e6a800 100%); padding: 28px 32px; }
.quote-form-header h2 { color: var(--navy); margin-bottom: 4px; }
.quote-form-header p { color: rgba(10,15,46,0.65); font-size:0.9rem; }
.quote-form-body { padding: 32px; }
.form-section-title { font-size:0.8rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:var(--text-light); margin-bottom:14px; padding-bottom:8px; border-bottom:2px solid var(--gray-100); }
.form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; }

/* Results panel */
.quote-results { position: sticky; top: 96px; display:flex; flex-direction:column; gap:20px; }
.quote-result-card { background: white; border-radius: 20px; border: 2px solid var(--gray-100); padding:28px; transition: var(--transition); cursor:pointer; }
.quote-result-card:hover, .quote-result-card.selected { border-color: var(--gold); box-shadow: 0 8px 30px rgba(245,184,0,0.15); }
.qr-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:16px; }
.qr-service { display:flex; align-items:center; gap:12px; }
.qr-icon { width:48px; height:48px; border-radius:12px; background:var(--gray-100); display:flex; align-items:center; justify-content:center; font-size:1.4rem; }
.qr-name { font-family:'Syne',sans-serif; font-weight:700; font-size:1rem; color:var(--navy); }
.qr-days { font-size:0.8rem; color:var(--text-light); }
.qr-price { font-family:'Syne',sans-serif; font-weight:800; font-size:1.5rem; color:var(--navy); }
.qr-price small { font-size:0.75rem; color:var(--text-light); font-family:'DM Sans',sans-serif; font-weight:400; display:block; text-align:right; }
.qr-features { display:flex; flex-wrap:wrap; gap:8px; }
.qr-feature { font-size:0.75rem; background:var(--gray-100); color:var(--text-light); padding:4px 10px; border-radius:100px; }
.qr-select { width:100%; margin-top:14px; }
.qr-best { display:inline-flex; align-items:center; gap:5px; background:var(--gold); color:var(--navy); font-size:0.72rem; font-weight:700; padding:3px 10px; border-radius:100px; margin-left:8px; }
.placeholder-msg { text-align:center; padding:48px 24px; color:var(--text-light); }
.placeholder-msg .ph-icon { font-size:3rem; margin-bottom:16px; }
.placeholder-msg p { font-size:0.9rem; }

@media(max-width:1024px){.quote-layout{grid-template-columns:1fr}.quote-results{position:static}}
@media(max-width:768px){.form-row{grid-template-columns:1fr}}
</style>

<div class="page-hero">
    <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="<?= SITE_URL ?>">Home</a><span>Get a Quote</span></div>
        <h1>💰 Get a Shipping Quote</h1>
        <p>Instant price comparison across all our services</p>
    </div>
</div>

<div class="container">
    <div class="quote-layout">
        <!-- Form -->
        <div class="quote-form-card">
            <div class="quote-form-header">
                <h2>Calculate Your Rate</h2>
                <p>Enter shipment details for instant pricing</p>
            </div>
            <div class="quote-form-body">
                <div style="margin-bottom:24px">
                    <div class="form-section-title">📍 Origin & Destination</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">From Country</label>
                            <select class="form-control" id="from_country">
                                <option value="">Select country</option>
                                <?php foreach ($countries as $c): ?><option value="<?= $c ?>"><?= $c ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">From City</label>
                            <input type="text" class="form-control" id="from_city" placeholder="New York">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">To Country</label>
                            <select class="form-control" id="to_country">
                                <option value="">Select country</option>
                                <?php foreach ($countries as $c): ?><option value="<?= $c ?>"><?= $c ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">To City</label>
                            <input type="text" class="form-control" id="to_city" placeholder="London">
                        </div>
                    </div>
                </div>
                <div style="margin-bottom:24px">
                    <div class="form-section-title">📦 Package Dimensions</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Weight (kg)</label>
                            <input type="number" class="form-control" id="weight" min="0.1" step="0.1" placeholder="2.5">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Length (cm)</label>
                            <input type="number" class="form-control" id="length" min="1" placeholder="30">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Width (cm)</label>
                            <input type="number" class="form-control" id="width" min="1" placeholder="20">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Height (cm)</label>
                            <input type="number" class="form-control" id="height" min="1" placeholder="15">
                        </div>
                    </div>
                </div>
                <button class="btn btn-primary btn-lg btn-full" onclick="calcQuote()">⚡ Calculate Rates</button>
            </div>
        </div>

        <!-- Results -->
        <div class="quote-results" id="quoteResults">
            <div style="background:white;border-radius:20px;border:1px solid var(--gray-100)">
                <div class="placeholder-msg">
                    <div class="ph-icon">💡</div>
                    <h3 style="margin-bottom:8px">Instant Rate Comparison</h3>
                    <p>Fill in your shipment details on the left and click <strong>Calculate Rates</strong> to see all available services and pricing.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const services = [
    {key:'sameday', icon:'⏱️', name:'Same Day', days:'Today', rate:25.00, min:24.99, features:['Pickup in 2hrs','Door-to-door','Priority handling','SMS alerts']},
    {key:'overnight', icon:'🌙', name:'Overnight Express', days:'Next business day', rate:18.00, min:22.00, features:['By 10:30 AM','Signature required','Full tracking','Insurance included'], best:true},
    {key:'express', icon:'⚡', name:'Express', days:'1-2 business days', rate:12.50, min:14.99, features:['Priority queue','Full tracking','Insurance','Email alerts']},
    {key:'standard', icon:'🚚', name:'Standard', days:'3-5 business days', rate:6.50, min:9.99, features:['Full tracking','Basic insurance','Email alerts']},
    {key:'economy', icon:'💚', name:'Economy', days:'5-7 business days', rate:3.50, min:6.99, features:['Basic tracking','Cost effective']},
    {key:'freight', icon:'🏭', name:'Freight', days:'7-14 business days', rate:2.20, min:15.00, features:['Heavy items','Commercial use','Customs support']},
];

function calcQuote() {
    const w = parseFloat(document.getElementById('weight').value) || 1;
    const l = parseFloat(document.getElementById('length').value) || 0;
    const wd = parseFloat(document.getElementById('width').value) || 0;
    const h = parseFloat(document.getElementById('height').value) || 0;
    // Dimensional weight
    const vol = l * wd * h / 5000;
    const billable = Math.max(w, vol) || w;
    const from = document.getElementById('from_country').value || 'USA';
    const to = document.getElementById('to_country').value || 'Destination';

    let html = `<div style="padding:20px 28px;border-bottom:1px solid var(--gray-100);font-size:0.85rem;color:var(--text-light)">
        Showing rates for <strong style="color:var(--navy)">${billable.toFixed(2)} kg</strong> 
        from <strong style="color:var(--navy)">${from}</strong> to <strong style="color:var(--navy)">${to}</strong>
    </div>`;

    services.forEach((s,i) => {
        const cost = Math.max(s.min, billable * s.rate).toFixed(2);
        const bestBadge = s.best ? '<span class="qr-best">⭐ Best Value</span>' : '';
        html += `
        <div class="quote-result-card" onclick="selectService('${s.key}','${s.name}','${cost}')">
            <div class="qr-header">
                <div class="qr-service">
                    <div class="qr-icon">${s.icon}</div>
                    <div>
                        <div class="qr-name">${s.name}${bestBadge}</div>
                        <div class="qr-days">🕐 ${s.days}</div>
                    </div>
                </div>
                <div>
                    <div class="qr-price">$${cost}<small>USD</small></div>
                </div>
            </div>
            <div class="qr-features">
                ${s.features.map(f=>`<span class="qr-feature">✓ ${f}</span>`).join('')}
            </div>
            <a href="ship.php" class="btn btn-primary qr-select btn-sm">Select & Book</a>
        </div>`;
    });

    const container = document.getElementById('quoteResults');
    container.innerHTML = `<div style="background:white;border-radius:20px;border:1px solid var(--gray-100);overflow:hidden">${html}</div>`;
}

function selectService(key, name, cost) {
    document.querySelectorAll('.quote-result-card').forEach(c => c.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>