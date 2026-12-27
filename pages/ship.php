<?php
ob_start(); // header.php prints HTML, so buffer it to keep redirects working
$pageTitle = 'Ship a Package';
require_once __DIR__ . '/../includes/header.php';

$db     = getDB();
$userId = isLoggedIn() ? (int)$_SESSION['user_id'] : null;

$countries = ['USA','UK','Canada','Australia','Germany','France','Italy','Spain','Japan','China','India','Brazil','Nigeria','South Africa','UAE','Singapore','Netherlands','Sweden','Norway','Mexico'];
$payMethods = ['cash_on_pickup' => 'Cash on pickup', 'bank_transfer' => 'Bank transfer'];

$services = [];
foreach ($db->query("SELECT * FROM services WHERE is_active=1 ORDER BY price_per_kg DESC") as $row) {
    $services[$row['slug']] = $row;
}

// ---------- Logged-in user and saved addresses ----------
$user = null;
$addresses = [];
if ($userId) {
    $stmt = $db->prepare("SELECT full_name, email, phone FROM users WHERE id=?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch() ?: null;

    $stmt = $db->prepare("SELECT * FROM addresses WHERE user_id=? ORDER BY is_default DESC, id DESC");
    $stmt->execute([$userId]);
    $addresses = $stmt->fetchAll();
}

// ---------- Form values ----------
$fields = [
    'sender_name','sender_email','sender_phone','sender_address','sender_city','sender_country',
    'receiver_name','receiver_email','receiver_phone','receiver_address','receiver_city','receiver_country',
    'service_type','weight_kg','length_cm','width_cm','height_cm','description','declared_value',
    'promo_code','payment_method'
];
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$v = [];
foreach ($fields as $f) {
    $raw = $isPost ? ($_POST[$f] ?? '') : '';
    $v[$f] = is_string($raw) ? trim($raw) : '';
}

if (!$isPost) {
    if ($user) {
        $v['sender_name']  = $user['full_name'];
        $v['sender_email'] = $user['email'];
        $v['sender_phone'] = (string)$user['phone'];
    }
    if ($addresses && $addresses[0]['is_default']) {
        $v['sender_address'] = $addresses[0]['address'];
        $v['sender_city']    = $addresses[0]['city'];
        $v['sender_country'] = $addresses[0]['country'];
    }
    foreach (['service' => 'service_type', 'weight' => 'weight_kg'] as $param => $field) {
        if (isset($_GET[$param]) && is_string($_GET[$param])) $v[$field] = $_GET[$param];
    }
    $v['payment_method'] = 'cash_on_pickup';
}

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));

// Adds business days (skips Saturday and Sunday)
function addBusinessDays(int $days): string {
    $date = new DateTime('today');
    while ($days > 0) {
        $date->modify('+1 day');
        if ((int)$date->format('N') < 6) $days--;
    }
    return $date->format('Y-m-d');
}

// ---------- Handle booking ----------
$errors = [];
if ($isPost) {
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
        $errors[] = 'Your session expired or this form was already submitted. Check your dashboard before trying again.';
    }

    $required = [
        'sender_name' => 'Sender name', 'sender_email' => 'Sender email', 'sender_phone' => 'Sender phone',
        'sender_address' => 'Sender address', 'sender_city' => 'Sender city', 'sender_country' => 'Sender country',
        'receiver_name' => 'Receiver name', 'receiver_phone' => 'Receiver phone',
        'receiver_address' => 'Receiver address', 'receiver_city' => 'Receiver city', 'receiver_country' => 'Receiver country',
        'service_type' => 'Service', 'weight_kg' => 'Weight',
    ];
    foreach ($required as $f => $label) {
        if ($v[$f] === '') $errors[] = "$label is required.";
    }

    $limits = [
        'sender_name' => 120, 'sender_email' => 190, 'sender_phone' => 30, 'sender_address' => 255, 'sender_city' => 100,
        'receiver_name' => 120, 'receiver_email' => 190, 'receiver_phone' => 30, 'receiver_address' => 255, 'receiver_city' => 100,
        'description' => 255, 'promo_code' => 30,
    ];
    foreach ($limits as $f => $max) {
        if (mb_strlen($v[$f]) > $max) $errors[] = ucfirst(str_replace('_', ' ', $f)) . " is too long (max $max characters).";
    }

    foreach (['sender_email' => 'Sender', 'receiver_email' => 'Receiver'] as $f => $label) {
        if ($v[$f] !== '' && !filter_var($v[$f], FILTER_VALIDATE_EMAIL)) $errors[] = "$label email is not valid.";
    }
    foreach (['sender_country', 'receiver_country'] as $f) {
        if ($v[$f] !== '' && !in_array($v[$f], $countries, true)) $errors[] = 'Please select a country from the list.';
    }

    // Numbers: weight is required, the rest are optional
    $numberRules = [
        'weight_kg' => [0.1, 100000], 'length_cm' => [1, 1000], 'width_cm' => [1, 1000],
        'height_cm' => [1, 1000], 'declared_value' => [0, 1000000],
    ];
    $n = [];
    foreach ($numberRules as $f => [$min, $max]) {
        $n[$f] = null;
        if ($v[$f] === '') continue;
        $num = filter_var($v[$f], FILTER_VALIDATE_FLOAT);
        if ($num === false || $num < $min || $num > $max) {
            $errors[] = ucfirst(str_replace('_', ' ', $f)) . " must be between $min and $max.";
        } else {
            $n[$f] = round($num, 2);
        }
    }

    $service = $services[$v['service_type']] ?? null;
    if ($v['service_type'] !== '' && !$service) $errors[] = 'The selected service is not available.';
    if (!isset($payMethods[$v['payment_method']])) $errors[] = 'Please choose a payment method.';

    if (!$errors && $service['max_weight_kg'] !== null && $n['weight_kg'] > (float)$service['max_weight_kg']) {
        $errors[] = $service['name'] . ' accepts up to ' . (float)$service['max_weight_kg'] . ' kg. Choose another service.';
    }

    if (!$errors) {
        try {
            $db->beginTransaction();

            // Price is always calculated here, never taken from the browser
            $volumetric = ($n['length_cm'] && $n['width_cm'] && $n['height_cm'])
                ? $n['length_cm'] * $n['width_cm'] * $n['height_cm'] / 5000 : 0;
            $billable = max($n['weight_kg'], $volumetric);
            $subtotal = round(max((float)$service['min_charge'], $billable * (float)$service['price_per_kg']), 2);

            $discount = 0.0;
            $promoId  = null;
            if ($v['promo_code'] !== '') {
                $stmt = $db->prepare(
                    "SELECT p.* FROM promo_codes p
                     WHERE p.code=? AND p.is_active=1
                       AND (p.starts_at IS NULL OR p.starts_at <= NOW())
                       AND (p.expires_at IS NULL OR p.expires_at >= NOW())
                       AND (NOT EXISTS (SELECT 1 FROM promo_code_services x WHERE x.promo_code_id=p.id)
                            OR EXISTS (SELECT 1 FROM promo_code_services x WHERE x.promo_code_id=p.id AND x.service_id=?))");
                $stmt->execute([$v['promo_code'], $service['id']]);
                $promo = $stmt->fetch();

                if (!$promo) {
                    $errors[] = 'That promo code is invalid, expired, or does not apply to this service.';
                } elseif ($promo['first_shipment_only']) {
                    if (!$userId) {
                        $errors[] = 'Please sign in to use this promo code.';
                    } else {
                        // Lock the user row so two requests cannot both claim the discount
                        $db->prepare("SELECT id FROM users WHERE id=? FOR UPDATE")->execute([$userId]);
                        $stmt = $db->prepare("SELECT id FROM shipments WHERE sender_id=? AND status<>'cancelled' LIMIT 1 FOR UPDATE");
                        $stmt->execute([$userId]);
                        if ($stmt->fetch()) $errors[] = 'That promo code is for your first shipment only.';
                    }
                }
                if (!$errors) {
                    $promoId  = $promo['id'];
                    $discount = round($subtotal * (float)$promo['discount_percent'] / 100, 2);
                }
            }

            if ($errors) {
                $db->rollBack();
            } else {
                $total = round($subtotal - $discount, 2);
                $eta   = addBusinessDays((int)$service['delivery_days_max']);

                $data = [
                    'sender_id'          => $userId,
                    'sender_name'        => $v['sender_name'],
                    'sender_email'       => $v['sender_email'],
                    'sender_phone'       => $v['sender_phone'],
                    'sender_address'     => $v['sender_address'],
                    'sender_city'        => $v['sender_city'],
                    'sender_country'     => $v['sender_country'],
                    'receiver_name'      => $v['receiver_name'],
                    'receiver_email'     => $v['receiver_email'] ?: null,
                    'receiver_phone'     => $v['receiver_phone'],
                    'receiver_address'   => $v['receiver_address'],
                    'receiver_city'      => $v['receiver_city'],
                    'receiver_country'   => $v['receiver_country'],
                    'service_type'       => $service['slug'],
                    'weight_kg'          => $n['weight_kg'],
                    'length_cm'          => $n['length_cm'],
                    'width_cm'           => $n['width_cm'],
                    'height_cm'          => $n['height_cm'],
                    'description'        => $v['description'] ?: null,
                    'declared_value'     => $n['declared_value'],
                    'promo_code_id'      => $promoId,
                    'discount_amount'    => $discount,
                    'shipping_cost'      => $total,
                    'estimated_delivery' => $eta,
                ];

                // Retry in the unlikely event of a duplicate tracking number
                for ($attempt = 1; ; $attempt++) {
                    $data['tracking_number'] = generateTrackingNumber();
                    $columns = implode(',', array_keys($data));
                    $marks   = implode(',', array_fill(0, count($data), '?'));
                    try {
                        $db->prepare("INSERT INTO shipments ($columns) VALUES ($marks)")->execute(array_values($data));
                        break;
                    } catch (PDOException $e) {
                        if (($e->errorInfo[1] ?? 0) !== 1062 || $attempt >= 3) throw $e;
                    }
                }
                $shipmentId = (int)$db->lastInsertId();

                $db->prepare("INSERT INTO shipment_events (shipment_id, status, location, note) VALUES (?, 'pending', ?, 'Shipment booked')")
                   ->execute([$shipmentId, $v['sender_city']]);
                $db->prepare("INSERT INTO payments (shipment_id, amount, method) VALUES (?,?,?)")
                   ->execute([$shipmentId, $total, $v['payment_method']]);

                if ($userId && !empty($_POST['save_address'])) {
                    $stmt = $db->prepare("SELECT id FROM addresses WHERE user_id=? AND address=? AND city=? AND country=?");
                    $stmt->execute([$userId, $v['sender_address'], $v['sender_city'], $v['sender_country']]);
                    if (!$stmt->fetch()) {
                        $db->prepare("INSERT INTO addresses (user_id, contact_name, phone, address, city, country, is_default) VALUES (?,?,?,?,?,?,?)")
                           ->execute([$userId, $v['sender_name'], $v['sender_phone'], $v['sender_address'], $v['sender_city'], $v['sender_country'], $addresses ? 0 : 1]);
                    }
                }

                $db->commit();

                unset($_SESSION['csrf']);
                $_SESSION['booked'][] = $data['tracking_number'];
                ob_end_clean();
                header('Location: ship.php?booked=' . urlencode($data['tracking_number']));
                exit;
            }
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('FINUPS booking failed: ' . $e->getMessage());
            $errors[] = 'We could not book your shipment. Please try again.';
        }
    }
}

// ---------- Confirmation (only for bookings made in this session) ----------
$booking = null;
if (isset($_GET['booked']) && is_string($_GET['booked']) && in_array($_GET['booked'], $_SESSION['booked'] ?? [], true)) {
    $stmt = $db->prepare(
        "SELECT s.*, sv.name AS service_name, p.method
         FROM shipments s
         JOIN services sv ON sv.slug = s.service_type
         JOIN payments p ON p.shipment_id = s.id
         WHERE s.tracking_number=?");
    $stmt->execute([$_GET['booked']]);
    $booking = $stmt->fetch() ?: null;
}

// Small helpers to keep the form markup short
function input(string $name, string $label, array $v, string $type = 'text', bool $required = false, string $extra = ''): void {
    echo '<div class="form-group"><label class="form-label" for="' . $name . '">' . $label . ($required ? ' *' : '') . '</label>'
       . '<input class="form-control" type="' . $type . '" id="' . $name . '" name="' . $name . '" value="' . sanitize($v[$name]) . '" '
       . ($required ? 'required ' : '') . $extra . '></div>';
}
function countrySelect(string $name, array $countries, array $v): void {
    echo '<div class="form-group"><label class="form-label" for="' . $name . '">Country *</label>'
       . '<select class="form-control" id="' . $name . '" name="' . $name . '" required><option value="">Select country</option>';
    foreach ($countries as $c) {
        echo '<option value="' . $c . '"' . ($v[$name] === $c ? ' selected' : '') . '>' . $c . '</option>';
    }
    echo '</select></div>';
}
?>
<style>
.ship-layout{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:32px;padding:64px 0;align-items:start;}
.ship-card,.ship-summary{background:white;border:1px solid var(--gray-100);border-radius:20px;}
.ship-card{padding:32px;}
.ship-summary{padding:28px;position:sticky;top:96px;}
.ship-section{margin-bottom:28px;}
.ship-section-title{font-size:.8rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--text-light);margin-bottom:14px;padding-bottom:8px;border-bottom:2px solid var(--gray-100);}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.form-row-3{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;}
.sum-row{display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid var(--gray-100);font-size:.875rem;}
.sum-total{font-size:1.5rem;font-weight:800;color:var(--navy);}
.done-card{max-width:620px;margin:64px auto;background:white;border:1px solid var(--gray-100);border-radius:20px;padding:36px;}
.done-number{font-size:1.6rem;font-weight:800;color:var(--navy);margin:8px 0 20px;word-break:break-all;}
@media(max-width:1024px){.ship-layout{grid-template-columns:1fr}.ship-summary{position:static}}
@media(max-width:768px){.form-row,.form-row-3{grid-template-columns:1fr}.ship-card{padding:20px}}
</style>

<div class="page-hero"><div class="container page-hero-inner">
    <div class="breadcrumb"><a href="<?= SITE_URL ?>">Home</a><span>Ship a Package</span></div>
    <h1>📦 Ship a Package</h1>
    <p>Book your shipment in a few minutes</p>
</div></div>

<div class="container">
<?php if ($booking): ?>
    <div class="done-card">
        <div class="alert alert-success">✅ Your shipment has been booked.</div>
        <div class="form-label">Tracking number</div>
        <div class="done-number"><?= sanitize($booking['tracking_number']) ?></div>
        <?php
        $rows = [
            'Service'            => $booking['service_name'],
            'To'                 => $booking['receiver_name'] . ', ' . $booking['receiver_city'] . ', ' . $booking['receiver_country'],
            'Estimated delivery' => formatDate($booking['estimated_delivery']),
            'Discount'           => '$' . number_format($booking['discount_amount'], 2),
            'Amount due'         => '$' . number_format($booking['shipping_cost'], 2),
            'Payment'            => $payMethods[$booking['method']] ?? $booking['method'],
        ];
        foreach ($rows as $label => $value): ?>
            <div class="sum-row"><span><?= $label ?></span><strong><?= sanitize($value) ?></strong></div>
        <?php endforeach; ?>
        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:24px">
            <a href="track.php?tracking=<?= urlencode($booking['tracking_number']) ?>" class="btn btn-primary">Track shipment</a>
            <a href="ship.php" class="btn btn-secondary">Ship another</a>
            <?php if ($userId): ?><a href="dashboard.php" class="btn btn-secondary">Go to dashboard</a><?php endif; ?>
        </div>
    </div>
<?php elseif (!$services): ?>
    <div class="done-card"><div class="alert alert-warning">No shipping services are available right now.</div></div>
<?php else: ?>
    <form method="POST" action="ship.php" class="ship-layout" id="shipForm">
        <div class="ship-card">
            <?php if ($errors): ?>
                <div class="alert alert-error"><div><?php foreach ($errors as $e): ?>⚠️ <?= sanitize($e) ?><br><?php endforeach; ?></div></div>
            <?php endif; ?>
            <?php if (!$userId): ?>
                <div class="alert alert-info">Have an account? <a href="login.php">Sign in</a> to save your history and use promo codes.</div>
            <?php endif; ?>
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

            <div class="ship-section">
                <div class="ship-section-title">👤 Sender</div>
                <?php if ($addresses): ?>
                <div class="form-group">
                    <label class="form-label" for="savedAddress">Saved addresses</label>
                    <select class="form-control" id="savedAddress">
                        <option value="">Choose a saved address</option>
                        <?php foreach ($addresses as $a): ?>
                        <option data-address="<?= sanitize($a['address']) ?>" data-city="<?= sanitize($a['city']) ?>" data-country="<?= sanitize($a['country']) ?>">
                            <?= sanitize($a['address'] . ', ' . $a['city']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="form-row">
                    <?php input('sender_name', 'Full name', $v, 'text', true, 'maxlength="120"'); ?>
                    <?php input('sender_email', 'Email', $v, 'email', true, 'maxlength="190"'); ?>
                </div>
                <?php input('sender_phone', 'Phone', $v, 'tel', true, 'maxlength="30"'); ?>
                <?php input('sender_address', 'Street address', $v, 'text', true, 'maxlength="255"'); ?>
                <div class="form-row">
                    <?php input('sender_city', 'City', $v, 'text', true, 'maxlength="100"'); ?>
                    <?php countrySelect('sender_country', $countries, $v); ?>
                </div>
                <?php if ($userId): ?>
                <label style="font-size:.85rem;display:flex;gap:8px;align-items:center">
                    <input type="checkbox" name="save_address" value="1" <?= !empty($_POST['save_address']) ? 'checked' : '' ?>> Save this address
                </label>
                <?php endif; ?>
            </div>

            <div class="ship-section">
                <div class="ship-section-title">📍 Receiver</div>
                <div class="form-row">
                    <?php input('receiver_name', 'Full name', $v, 'text', true, 'maxlength="120"'); ?>
                    <?php input('receiver_phone', 'Phone', $v, 'tel', true, 'maxlength="30"'); ?>
                </div>
                <?php input('receiver_email', 'Email', $v, 'email', false, 'maxlength="190"'); ?>
                <?php input('receiver_address', 'Street address', $v, 'text', true, 'maxlength="255"'); ?>
                <div class="form-row">
                    <?php input('receiver_city', 'City', $v, 'text', true, 'maxlength="100"'); ?>
                    <?php countrySelect('receiver_country', $countries, $v); ?>
                </div>
            </div>

            <div class="ship-section">
                <div class="ship-section-title">📦 Package</div>
                <div class="form-group">
                    <label class="form-label" for="service_type">Service *</label>
                    <select class="form-control" id="service_type" name="service_type" required>
                        <option value="">Select service</option>
                        <?php foreach ($services as $slug => $s): ?>
                        <option value="<?= sanitize($slug) ?>"
                                data-rate="<?= $s['price_per_kg'] ?>" data-min="<?= $s['min_charge'] ?>" data-max="<?= $s['max_weight_kg'] ?>"
                                <?= $v['service_type'] === $slug ? 'selected' : '' ?>>
                            <?= sanitize($s['name']) ?> ($<?= number_format($s['price_per_kg'], 2) ?>/kg)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php input('weight_kg', 'Weight (kg)', $v, 'number', true, 'min="0.1" step="0.01"'); ?>
                <div class="form-row-3">
                    <?php input('length_cm', 'Length (cm)', $v, 'number', false, 'min="1" max="1000" step="0.01"'); ?>
                    <?php input('width_cm', 'Width (cm)', $v, 'number', false, 'min="1" max="1000" step="0.01"'); ?>
                    <?php input('height_cm', 'Height (cm)', $v, 'number', false, 'min="1" max="1000" step="0.01"'); ?>
                </div>
                <?php input('description', 'Contents', $v, 'text', false, 'maxlength="255" placeholder="e.g. Documents, clothing"'); ?>
                <?php input('declared_value', 'Declared value (USD)', $v, 'number', false, 'min="0" max="1000000" step="0.01"'); ?>
            </div>

            <div class="ship-section">
                <div class="ship-section-title">💳 Payment</div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="payment_method">Payment method *</label>
                        <select class="form-control" id="payment_method" name="payment_method" required>
                            <?php foreach ($payMethods as $key => $label): ?>
                            <option value="<?= $key ?>" <?= $v['payment_method'] === $key ? 'selected' : '' ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php input('promo_code', 'Promo code', $v, 'text', false, 'maxlength="30"'); ?>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-full">Book Shipment →</button>
        </div>

        <aside class="ship-summary">
            <h3 style="margin-bottom:12px">Estimate</h3>
            <div class="sum-row"><span>Billable weight</span><strong id="sumWeight">–</strong></div>
            <div class="sum-row"><span>Price before discount</span><span class="sum-total" id="sumPrice">–</span></div>
            <p id="sumNote" style="font-size:.8rem;color:var(--text-light);margin-top:12px">Choose a service and enter the weight.</p>
        </aside>
    </form>

    <script>
    (function () {
        const $ = id => document.getElementById(id);
        const num = id => parseFloat($(id).value) || 0;

        function estimate() {
            const opt = $('service_type').selectedOptions[0];
            const weight = num('weight_kg');
            const billable = Math.max(weight, num('length_cm') * num('width_cm') * num('height_cm') / 5000);
            const ready = opt.value && weight > 0;
            const max = parseFloat(opt.dataset.max) || 0;

            $('sumWeight').textContent = weight > 0 ? billable.toFixed(2) + ' kg' : '–';
            $('sumPrice').textContent = ready ? '$' + Math.max(+opt.dataset.min, billable * opt.dataset.rate).toFixed(2) : '–';
            $('sumNote').textContent = !ready ? 'Choose a service and enter the weight.'
                : (max && weight > max) ? 'This service accepts up to ' + max + ' kg.'
                : 'Any promo discount is applied when you book.';
        }

        ['service_type','weight_kg','length_cm','width_cm','height_cm']
            .forEach(id => $(id).addEventListener('input', estimate));

        const saved = $('savedAddress');
        if (saved) saved.addEventListener('change', () => {
            const d = saved.selectedOptions[0].dataset;
            if (!d.address) return;
            $('sender_address').value = d.address;
            $('sender_city').value = d.city;
            $('sender_country').value = d.country;
        });

        estimate();
    })();
    </script>
<?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>