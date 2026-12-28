<?php
$pageTitle = 'Find Locations';
require_once __DIR__ . '/../includes/header.php';
$locations = [
    ['New York Hub','55 Water Street, New York, NY 10041','Mon-Fri 7AM-9PM, Sat 8AM-6PM, Sun 10AM-4PM','+1 212-555-0100','40.7074','-74.0113'],
    ['Los Angeles Hub','1100 S Flower St, Los Angeles, CA 90015','Mon-Fri 7AM-9PM, Sat 8AM-6PM','+1 213-555-0200','34.0439','-118.2625'],
    ['Chicago Hub','233 S Wacker Dr, Chicago, IL 60606','Mon-Fri 7AM-8PM, Sat 8AM-5PM','+1 312-555-0300','41.8788','-87.6359'],
    ['Miami Hub','1 SE 3rd Ave, Miami, FL 33131','Mon-Fri 7AM-8PM, Sat 9AM-5PM','+1 305-555-0400','25.7690','-80.1897'],
    ['Houston Hub','1600 Smith St, Houston, TX 77002','Mon-Fri 7AM-9PM, Sat 8AM-6PM','+1 713-555-0500','29.7543','-95.3677'],
    ['Seattle Hub','1301 5th Ave, Seattle, WA 98101','Mon-Fri 8AM-8PM, Sat 9AM-5PM','+1 206-555-0600','47.6083','-122.3348'],
];
?>
<style>
.locations-layout{display:grid;grid-template-columns:380px 1fr;gap:32px;padding:64px 0;align-items:start;}
.location-list{display:flex;flex-direction:column;gap:12px;max-height:700px;overflow-y:auto;padding-right:8px;}
.location-card{background:white;border-radius:16px;border:2px solid var(--gray-100);padding:22px;cursor:pointer;transition:var(--transition);}
.location-card.active,.location-card:hover{border-color:var(--gold);box-shadow:0 4px 20px rgba(245,184,0,0.15);}
.lc-name{font-weight:700;font-size:1rem;color:var(--navy);margin-bottom:6px;}
.lc-addr{font-size:0.82rem;color:var(--text-light);margin-bottom:8px;}
.lc-hours{font-size:0.78rem;color:var(--text-light);margin-bottom:6px;}
.lc-phone{font-size:0.82rem;color:var(--gold-dim);font-weight:600;}
.map-panel{background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);border-radius:20px;min-height:500px;display:flex;align-items:center;justify-content:center;position:sticky;top:96px;flex-direction:column;gap:16px;color:rgba(255,255,255,0.4);}
.map-panel .map-icon{font-size:4rem;}
.map-panel p{font-size:0.9rem;text-align:center;padding:0 24px;}
.search-box{display:flex;gap:12px;margin-bottom:24px;}
.search-box input{flex:1;padding:12px 16px;border:2px solid var(--gray-100);border-radius:10px;font-size:0.9rem;font-family:'DM Sans',sans-serif;outline:none;transition:var(--transition);}
.search-box input:focus{border-color:var(--gold);}
@media(max-width:1024px){.locations-layout{grid-template-columns:1fr}.map-panel{display:none}}
</style>
<div class="page-hero"><div class="container page-hero-inner">
    <div class="breadcrumb"><a href="<?= SITE_URL ?>">Home</a><span>Locations</span></div>
    <h1>📍 Find a Location</h1>
    <p>Thousands of drop-off and pickup points across the country</p>
</div></div>
<div class="container">
<div class="locations-layout">
    <div>
        <div class="search-box">
            <input type="text" id="locSearch" placeholder="Search by city or zip code" oninput="filterLocations()">
            <button class="btn btn-primary" onclick="filterLocations()">Search</button>
        </div>
        <div class="location-list" id="locationList">
            <?php foreach ($locations as $i => $loc): ?>
            <div class="location-card <?= $i===0?'active':'' ?>" onclick="selectLocation(this)">
                <div class="lc-name">📦 <?= $loc[0] ?></div>
                <div class="lc-addr">📍 <?= $loc[1] ?></div>
                <div class="lc-hours">🕐 <?= $loc[2] ?></div>
                <div class="lc-phone"><?= $loc[3] ?></div>
                <div style="display:flex;gap:8px;margin-top:12px">
                    <span style="font-size:0.72rem;background:rgba(0,184,148,0.1);color:#065f46;padding:3px 10px;border-radius:100px;font-weight:700">🟢 Open Now</span>
                    <span style="font-size:0.72rem;background:var(--gray-100);color:var(--text-light);padding:3px 10px;border-radius:100px">Drop-off</span>
                    <span style="font-size:0.72rem;background:var(--gray-100);color:var(--text-light);padding:3px 10px;border-radius:100px">Pickup</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="map-panel">
        <div class="map-icon">🗺️</div>
        <p>Interactive map coming soon.<br>Select a location to view details.</p>
        <a href="contact.php" class="btn btn-primary">Find Nearest Location</a>
    </div>
</div>
</div>
<script>
function selectLocation(el){document.querySelectorAll('.location-card').forEach(c=>c.classList.remove('active'));el.classList.add('active');}
function filterLocations(){const q=document.getElementById('locSearch').value.toLowerCase();document.querySelectorAll('.location-card').forEach(c=>{c.style.display=c.textContent.toLowerCase().includes(q)?'':'none';});}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>