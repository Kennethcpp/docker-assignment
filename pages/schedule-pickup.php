<?php
$pageTitle = 'Schedule Pickup';
require_once __DIR__ . '/../includes/header.php';
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDB();
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $date    = $_POST['pickup_date'] ?? '';
    $time    = $_POST['pickup_time'] ?? '';
    $pkgs    = (int)($_POST['packages'] ?? 1);
    if (!$name || !$email || !$phone || !$address || !$date || !$time) {
        $error = 'Please fill in all required fields.';
    } else {
        $ref = 'PU-' . strtoupper(substr(uniqid(), -6));
        $success = "Pickup scheduled! Reference: <strong>$ref</strong>. A courier will arrive on $date between $time.";
    }
}
$minDate = date('Y-m-d', strtotime('+1 day'));
$maxDate = date('Y-m-d', strtotime('+30 days'));
$countries = ['USA','UK','Canada','Australia','Germany','France','Italy','Spain','Japan','China','India','Brazil','Nigeria','South Africa','UAE'];
?>
<style>
.pickup-layout{display:grid;grid-template-columns:1fr 340px;gap:32px;padding:64px 0;align-items:start;}
.pickup-form-card{background:white;border-radius:20px;border:1px solid var(--gray-100);overflow:hidden;}
.pfh{background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);padding:28px 32px;}
.pfh h2{color:white;margin-bottom:4px;}.pfh p{color:rgba(255,255,255,0.65);font-size:.9rem;}
.pfb{padding:32px;}
.fst{font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--text-light);margin-bottom:14px;padding-bottom:8px;border-bottom:2px solid var(--gray-100);}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.time-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;}
.time-option{display:none;}
.time-label{display:block;padding:10px;border:2px solid var(--gray-100);border-radius:10px;text-align:center;cursor:pointer;font-size:.78rem;font-weight:600;transition:var(--transition);}
.time-option:checked+.time-label{border-color:var(--gold);background:rgba(245,184,0,.06);}
.sidebar-card{background:white;border-radius:20px;border:1px solid var(--gray-100);padding:28px;position:sticky;top:96px;}
.sidebar-card h3{font-size:1rem;margin-bottom:16px;padding-bottom:12px;border-bottom:2px solid var(--gray-100);}
.tip-item{display:flex;align-items:flex-start;gap:10px;padding:10px 0;border-bottom:1px solid var(--gray-100);font-size:.82rem;}
.tip-item:last-child{border-bottom:none;}
.tip-icon{font-size:1rem;flex-shrink:0;}
.tip-text{color:var(--text-light);}
@media(max-width:1024px){.pickup-layout{grid-template-columns:1fr}}
@media(max-width:768px){.form-row{grid-template-columns:1fr}.time-grid{grid-template-columns:repeat(2,1fr)}}
</style>
<div class="page-hero"><div class="container page-hero-inner">
    <div class="breadcrumb"><a href="<?= SITE_URL ?>">Home</a><span>Schedule Pickup</span></div>
    <h1>📅 Schedule a Pickup</h1>
    <p>We'll come to you — book a convenient collection time</p>
</div></div>
<div class="container">
<div class="pickup-layout">
    <div class="pickup-form-card">
        <div class="pfh"><h2>Book a Courier Pickup</h2><p>Fill in your details and we'll send a courier to collect your package</p></div>
        <div class="pfb">
            <?php if ($success): ?><div class="alert alert-success">✅ <?= $success ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-error">⚠️ <?= sanitize($error) ?></div><?php endif; ?>
            <form method="POST">
                <div style="margin-bottom:24px">
                    <div class="fst">👤 Your Details</div>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">Full Name *</label><input type="text" name="name" class="form-control" required placeholder="John Doe" value="<?= sanitize($_POST['name']??'') ?>"></div>
                        <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required placeholder="you@example.com" value="<?= sanitize($_POST['email']??'') ?>"></div>
                    </div>
                    <div class="form-group"><label class="form-label">Phone *</label><input type="tel" name="phone" class="form-control" required placeholder="+1 555 0100" value="<?= sanitize($_POST['phone']??'') ?>"></div>
                </div>
                <div style="margin-bottom:24px">
                    <div class="fst">📍 Pickup Address</div>
                    <div class="form-group"><label class="form-label">Street Address *</label><input type="text" name="address" class="form-control" required placeholder="123 Main Street" value="<?= sanitize($_POST['address']??'') ?>"></div>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">City</label><input type="text" name="city" class="form-control" placeholder="New York" value="<?= sanitize($_POST['city']??'') ?>"></div>
                        <div class="form-group"><label class="form-label">Country</label>
                        <select name="country" class="form-control">
                            <option value="">Select country</option>
                            <?php foreach ($countries as $c): ?><option value="<?= $c ?>" <?= ($_POST['country']??'')===$c?'selected':'' ?>><?= $c ?></option><?php endforeach; ?>
                        </select></div>
                    </div>
                    <div class="form-group"><label class="form-label">Special Instructions</label><textarea name="instructions" class="form-control" rows="2" placeholder="e.g. Gate code, ring doorbell, leave with receptionist"><?= sanitize($_POST['instructions']??'') ?></textarea></div>
                </div>
                <div style="margin-bottom:24px">
                    <div class="fst">📅 Pickup Schedule</div>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">Preferred Date *</label><input type="date" name="pickup_date" class="form-control" required min="<?= $minDate ?>" max="<?= $maxDate ?>" value="<?= sanitize($_POST['pickup_date']??'') ?>"></div>
                        <div class="form-group"><label class="form-label">Number of Packages</label><input type="number" name="packages" class="form-control" min="1" max="100" value="<?= (int)($_POST['packages']??1) ?>"></div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Preferred Time Window *</label>
                        <div class="time-grid">
                            <?php $times=[['08:00-10:00','8–10 AM'],['10:00-12:00','10–12 PM'],['12:00-14:00','12–2 PM'],['14:00-16:00','2–4 PM'],['16:00-18:00','4–6 PM'],['18:00-20:00','6–8 PM']]; foreach($times as $t): ?>
                            <label>
                                <input type="radio" name="pickup_time" value="<?= $t[0] ?>" class="time-option" <?= ($_POST['pickup_time']??'')===$t[0]?'checked':'' ?> required>
                                <span class="time-label"><?= $t[1] ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg btn-full">📅 Schedule Pickup</button>
            </form>
        </div>
    </div>
    <div class="sidebar-card">
        <h3>📌 Pickup Tips</h3>
        <?php $tips=[['📦','Package your items securely before the courier arrives'],['🏷️','Attach the shipping label clearly to your package'],['🕐','Be available 15 min before your window starts'],['⚖️','Have approximate weight handy for the courier'],['📋','Keep your booking reference for tracking'],['🔒','Fragile items? Request careful handling on booking']]; foreach($tips as $t): ?>
        <div class="tip-item"><span class="tip-icon"><?= $t[0] ?></span><span class="tip-text"><?= $t[1] ?></span></div>
        <?php endforeach; ?>
        <div style="margin-top:20px;padding:16px;background:rgba(245,184,0,0.08);border-radius:12px;border:1px solid rgba(245,184,0,0.2)">
            <strong style="font-size:.85rem">Need packing supplies?</strong>
            <p style="font-size:.78rem;color:var(--text-light);margin-top:4px">Our couriers carry boxes, tape, and bubble wrap. Request packing assistance when scheduling.</p>
        </div>
    </div>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>