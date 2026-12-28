<?php
$pageTitle = 'Track Shipment';
require_once __DIR__ . '/../includes/header.php';

$number = is_string($_GET['tracking'] ?? null) ? strtoupper(trim($_GET['tracking'])) : '';
$shipment = null;
$events = [];
if ($number !== '') {
    $stmt = getDB()->prepare("SELECT * FROM shipments WHERE tracking_number=?");
    $stmt->execute([$number]);
    $shipment = $stmt->fetch();
    if ($shipment) {
        $stmt = getDB()->prepare("SELECT * FROM shipment_events WHERE shipment_id=? ORDER BY event_time DESC, id DESC");
        $stmt->execute([$shipment['id']]);
        $events = $stmt->fetchAll();
    }
}
?>
<section class="page-hero"><div class="container page-hero-inner">
    <h1>Track Shipment</h1><p>Enter your tracking number</p>
</div></section>
<div class="container section-sm" style="max-width:720px">
    <form method="get">
        <div class="form-group"><input class="form-control" name="tracking" placeholder="FNX-2026-XXXXXX" value="<?= sanitize($number) ?>" required></div>
        <button class="btn btn-primary">Track</button>
    </form>
    <?php if ($number !== '' && !$shipment): ?>
        <div class="alert alert-error" style="margin-top:20px">No shipment found with that number.</div>
    <?php elseif ($shipment): ?>
        <div class="card" style="padding:24px;margin-top:24px">
            <h3><?= sanitize($shipment['tracking_number']) ?></h3>
            <p>Status: <strong style="color:<?= getStatusColor($shipment['status']) ?>"><?= sanitize(getStatusLabel($shipment['status'])) ?></strong></p>
            <p><?= sanitize($shipment['sender_city']) ?> → <?= sanitize($shipment['receiver_city']) ?></p>
            <p>Estimated delivery: <?= formatDate($shipment['estimated_delivery']) ?></p>
            <hr style="margin:16px 0">
            <?php foreach ($events as $e): ?>
                <p><strong><?= sanitize(getStatusLabel($e['status'])) ?></strong> – <?= sanitize($e['location'] ?? '') ?>,
                <?= formatDateTime($e['event_time']) ?><br><?= sanitize($e['note'] ?? '') ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
