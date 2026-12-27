<?php
$pageTitle = 'Create Account';
require_once __DIR__ . '/../includes/header.php';
if (isLoggedIn()) redirect(SITE_URL . '/pages/dashboard.php');

$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDB();
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if (!$name || !$email || !$pass) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($pass) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($pass !== $pass2) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $db->prepare("SELECT id FROM users WHERE email=?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $accNum = generateAccountNumber();
            $stmt = $db->prepare("INSERT INTO users (full_name, email, phone, password_hash, account_number) VALUES (?,?,?,?,?)");
            $stmt->execute([$name, $email, $phone, $hash, $accNum]);
            $id = $db->lastInsertId();
            $_SESSION['user_id']   = $id;
            $_SESSION['user_name'] = $name;
            $_SESSION['role']      = 'customer';
            redirect(SITE_URL . '/pages/dashboard.php');
        }
    }
}
?>
<style>
.auth-page{min-height:80vh;display:flex;align-items:center;padding:64px 0;}
.auth-card{max-width:520px;margin:0 auto;width:100%;background:white;border-radius:24px;box-shadow:var(--shadow-lg);overflow:hidden;}
.auth-card-header{background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);padding:36px;text-align:center;}
.auth-card-header .logo-mark{margin:0 auto 16px;width:56px;height:56px;background:var(--gold);border-radius:14px;display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:800;font-size:1.4rem;color:var(--navy);}
.auth-card-header h1{color:white;font-size:1.6rem;margin-bottom:4px;}
.auth-card-header p{color:rgba(255,255,255,0.65);font-size:0.875rem;}
.auth-card-body{padding:36px;}
.auth-footer{text-align:center;padding:0 36px 32px;font-size:0.875rem;color:var(--text-light);}
.auth-footer a{color:var(--gold-dim);font-weight:600;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.perks{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:24px;}
.perk{display:flex;align-items:center;gap:8px;font-size:0.8rem;color:var(--text-light);}
.perk-icon{font-size:1rem;}
@media(max-width:480px){.form-row{grid-template-columns:1fr}.perks{grid-template-columns:1fr}}
</style>

<div class="auth-page">
    <div class="container">
        <div class="auth-card">
            <div class="auth-card-header">
                <div class="logo-mark">FN</div>
                <h1>Create Your Account</h1>
                <p>Join millions of FINUPS customers worldwide</p>
            </div>
            <div class="auth-card-body">
                <div class="perks">
                    <div class="perk"><span class="perk-icon">⚡</span>Faster checkout</div>
                    <div class="perk"><span class="perk-icon">📡</span>Live tracking</div>
                    <div class="perk"><span class="perk-icon">💰</span>Saved addresses</div>
                    <div class="perk"><span class="perk-icon">📦</span>Ship history</div>
                </div>
                <?php if ($error): ?><div class="alert alert-error">⚠️ <?= sanitize($error) ?></div><?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" class="form-control" placeholder="John Doe" required value="<?= sanitize($_POST['full_name'] ?? '') ?>">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com" required value="<?= sanitize($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control" placeholder="+1 555 0100" value="<?= sanitize($_POST['phone'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Password *</label>
                            <input type="password" name="password" class="form-control" placeholder="Min 8 characters" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Confirm Password *</label>
                            <input type="password" name="password2" class="form-control" placeholder="Repeat password" required>
                        </div>
                    </div>
                    <div style="font-size:0.8rem;color:var(--text-light);margin-bottom:20px">
                        By creating an account, you agree to our <a href="terms.php" style="color:var(--gold-dim)">Terms of Service</a> and <a href="privacy.php" style="color:var(--gold-dim)">Privacy Policy</a>.
                    </div>
                    <button type="submit" class="btn btn-primary btn-full btn-lg">Create Free Account →</button>
                </form>
            </div>
            <div class="auth-footer">Already have an account? <a href="login.php">Sign in →</a></div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>