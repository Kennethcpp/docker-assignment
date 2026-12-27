<?php
$pageTitle = 'My Dashboard';
require_once __DIR__ . '/../includes/header.php';
if (!isLoggedIn()) redirect(SITE_URL . '/pages/login.php');

$db = getDB();
$userId = $_SESSION['user_id'];
$user = $db->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$userId]);
$user = $user->fetch();

$shipments = $db->prepare("SELECT * FROM shipments WHERE sender_id=? ORDER BY created_at DESC LIMIT 20");
$shipments->execute([$userId]);
$shipments = $shipments->fetchAll();

$stats = $db->prepare("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status='delivered' THEN 1 ELSE 0 END) as delivered,
    SUM(CASE WHEN status IN ('in_transit','picked_up','out_for_delivery') THEN 1 ELSE 0 END) as active,
    SUM(shipping_cost) as spent
    FROM shipments WHERE sender_id=?");
$stats->execute([$userId]);
$stats = $stats->fetch();
?>
<style>
.dash-layout{display:grid;grid-template-columns:260px 1fr;gap:32px;padding:40px 0;}
/* Sidebar */
.dash-sidebar{display:flex;flex-direction:column;gap:12px;}
.dash-user-card{background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);border-radius:18px;padding:28px;text-align:center;}
.dash-avatar{width:72px;height:72px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:800;font-size:1.5rem;color:var(--navy);margin:0 auto 14px;}
.dash-user-card .name{color:white;font-weight:700;font-size:1rem;margin-bottom:4px;}
.dash-user-card .acct{color:var(--gold);font-size:0.78rem;font-weight:600;}
.dash-nav{background:white;border-radius:18px;border:1px solid var(--gray-100);overflow:hidden;}
.dash-nav a{display:flex;align-items:center;gap:10px;padding:13px 18px;font-size:0.875rem;font-weight:500;color:var(--text-body);border-bottom:1px solid var(--gray-100);transition:var(--transition);}
.dash-nav a:last-child{border-bottom:none;}
.dash-nav a:hover,.dash-nav a.active{background:var(--off-white);color:var(--navy);padding-left:22px;}
.dash-nav a .nav-icon{font-size:1.1rem;width:20px;text-align:center;}
/* Main */
.dash-main{display:flex;flex-direction:column;gap:24px;}
.stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;}
.stat-card{background:white;border-radius:16px;padding:22px;border:1px solid var(--gray-100);}
.stat-card .stat-icon{font-size:1.5rem;margin-bottom:10px;}
.stat-card .stat-num{font-family:'Syne',sans-serif;font-weight:800;font-size:1.6rem;color:var(--navy);}
.stat-card .stat-label{font-size:0.78rem;color:var(--text-light);margin-top:2px;}
/* Table */
.dash-card{background:white;border-radius:18px;border:1px solid var(--gray-100);overflow:hidden;}
.dash-card-header{display:flex;justify-content:space-between;align-items:center;padding:20px 24px;border-bottom:1px solid var(--gray-100);}
.dash-card-header h3{font-size:1rem;}
.ship-table{width:100%;border-collapse:collapse;}
.ship-table th{background:var(--off-white);padding:12px 16px;text-align:left;font-size:0.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-light);}
.ship-table td{padding:14px 16px;border-bottom:1px solid var(--gray-100);font-size:0.875rem;}
.ship-table tr:last-child td{border-bottom:none;}
.ship-table tr:hover td{background:var(--off-white);}
.status-pill{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:100px;font-size:0.72rem;font-weight:700;color:white;}
@media(max-width:1024px){.dash-layout{grid-template-columns:1fr}.dash-sidebar{display:none}.stats-row{grid-template-columns:1fr 1fr}}
@media(max-width:480px){.stats-row{grid-template-columns:1fr}}
</style>

<div style="background:var(--off-white);border-bottom:1px solid var(--gray-100);padding:20px 0;">
    <div class="container" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
        <div>
            <h1 style="font-size:1.4rem;margin-bottom:2px">Welcome back, <?= sanitize(explode(' ', $user['full_name'])[0]) ?>! 👋</h1>
            <p style="font-size:0.875rem;color:var(--text-light)">Here's your shipping overview</p>
        </div>
        <a href="ship.php" class="btn btn-primary">📦 New Shipment</a>
    </div>
</div>

<div class="container">
    <div class="dash-layout">
        <!-- Sidebar -->
        <div class="dash-sidebar">
            <div class="dash-user-card">
                <div class="dash-avatar"><?= strtoupper(substr($user['full_name'], 0, 2)) ?></div>
                <div class="name"><?= sanitize($user['full_name']) ?></div>
                <div class="acct">Account: <?= sanitize($user['account_number']) ?></div>
            </div>
            <div class="dash-nav">
                <a href="dashboard.php" class="active"><span class="nav-icon">📊</span>Dashboard</a>
                <a href="ship.php"><span class="nav-icon">📦</span>Ship Package</a>
                <a href="track.php"><span class="nav-icon">🔍</span>Track Shipment</a>
                <a href="quote.php"><span class="nav-icon">💰</span>Get Quote</a>
                <a href="pages/schedule-pickup.php"><span class="nav-icon">📅</span>Schedule Pickup</a>
                <a href="profile.php"><span class="nav-icon">👤</span>My Profile</a>
                <a href="logout.php"><span class="nav-icon">🚪</span>Sign Out</a>
            </div>
        </div>

        <!-- Main -->
        <div class="dash-main">
            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div class="stat-num"><?= $stats['total'] ?></div>
                    <div class="stat-label">Total Shipments</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-num"><?= $stats['delivered'] ?></div>
                    <div class="stat-label">Delivered</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🚚</div>
                    <div class="stat-num"><?= $stats['active'] ?></div>
                    <div class="stat-label">In Transit</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">💳</div>
                    <div class="stat-num">$<?= number_format($stats['spent'] ?? 0, 2) ?></div>
                    <div class="stat-label">Total Spent</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px">
                <?php
                $actions = [
                    ['ship.php','📦','Ship Now','Book a new shipment'],
                    ['track.php','🔍','Track','Track any package'],
                    ['quote.php','💰','Quote','Get instant rates'],
                    ['schedule-pickup.php','📅','Pickup','Schedule collection'],
                ];
                foreach ($actions as $a):
                ?>
                <a href="<?= $a[0] ?>" style="background:white;border:1px solid var(--gray-100);border-radius:14px;padding:18px;display:flex;flex-direction:column;align-items:center;gap:8px;text-align:center;transition:var(--transition);text-decoration:none;" onmouseover="this.style.borderColor='var(--gold)'" onmouseout="this.style.borderColor='var(--gray-100)'">
                    <span style="font-size:1.5rem"><?= $a[1] ?></span>
                    <strong style="font-size:0.82rem;color:var(--navy)"><?= $a[2] ?></strong>
                    <span style="font-size:0.75rem;color:var(--text-light)"><?= $a[3] ?></span>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- Shipments Table -->
            <div class="dash-card">
                <div class="dash-card-header">
                    <h3>Recent Shipments</h3>
                    <a href="ship.php" class="btn btn-primary btn-sm">+ New</a>
                </div>
                <?php if ($shipments): ?>
                <div style="overflow-x:auto">
                <table class="ship-table">
                    <thead>
                        <tr>
                            <th>Tracking #</th>
                            <th>Recipient</th>
                            <th>Destination</th>
                            <th>Service</th>
                            <th>Cost</th>
                            <th>Est. Delivery</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($shipments as $s): ?>
                        <tr>
                            <td><a href="track.php?tracking=<?= urlencode($s['tracking_number']) ?>" style="color:var(--gold-dim);font-weight:700;font-family:'Syne',sans-serif;font-size:0.82rem"><?= sanitize($s['tracking_number']) ?></a></td>
                            <td><?= sanitize($s['receiver_name']) ?></td>
                            <td><?= sanitize($s['receiver_city']) ?>, <?= sanitize($s['receiver_country']) ?></td>
                            <td><?= ucfirst($s['service_type']) ?></td>
                            <td>$<?= number_format($s['shipping_cost'], 2) ?></td>
                            <td><?= formatDate($s['estimated_delivery']) ?></td>
                            <td>
                                <span class="status-pill" style="background:<?= getStatusColor($s['status']) ?>">
                                    <?= getStatusLabel($s['status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <?php else: ?>
                <div style="padding:48px;text-align:center;color:var(--text-light)">
                    <div style="font-size:3rem;margin-bottom:16px">📦</div>
                    <h3 style="margin-bottom:8px">No shipments yet</h3>
                    <p style="margin-bottom:20px">Start shipping today and your history will appear here.</p>
                    <a href="ship.php" class="btn btn-primary">Ship Your First Package</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>