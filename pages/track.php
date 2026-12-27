<?php
$pageTitle = 'Sign In';
require_once __DIR__ . '/../includes/header.php';
if (isLoggedIn()) redirect(SITE_URL . '/pages/dashboard.php');

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $pass  = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $token = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';

    if (!hash_equals($_SESSION['csrf'], $token)) {
        $error = 'Your session expired. Please try again.';
    } elseif ($email === '' || $pass === '') {
        $error = 'Please enter your email and password.';
    } else {
        $stmt = getDB()->prepare("SELECT * FROM users WHERE email=? AND is_active=1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && $user['password_hash'] && password_verify($pass, $user['password_hash'])) {
            loginUser($user);
            if (!empty($_POST['remember'])) rememberUser($user['id']);
            // Send admins to the admin panel only once it exists
            $hasAdmin = is_file(__DIR__ . '/../admin/index.php');
            redirect(SITE_URL . (isAdmin() && $hasAdmin ? '/admin/index.php' : '/pages/dashboard.php'));
        }
        $error = 'Invalid email or password. Please try again.';
    }
}
?>
<style>
.auth-page { min-height: 80vh; display:flex; align-items:center; padding:64px 0; }
.auth-card { max-width:480px; margin:0 auto; width:100%; background:white; border-radius:24px; box-shadow:var(--shadow-lg); overflow:hidden; }
.auth-card-header { background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%); padding:36px; text-align:center; }
.auth-card-header .logo-mark { margin:0 auto 16px; width:56px;height:56px;background:var(--gold);border-radius:14px;display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:800;font-size:1.4rem;color:var(--navy); }
.auth-card-header h1 { color:white;font-size:1.6rem;margin-bottom:4px; }
.auth-card-header p { color:rgba(255,255,255,0.65);font-size:0.875rem; }
.auth-card-body { padding:36px; }
.auth-footer { text-align:center;padding:0 36px 32px;font-size:0.875rem;color:var(--text-light); }
.auth-footer a{color:var(--gold-dim);font-weight:600;}
.pass-toggle{position:relative;}
.pass-toggle input{padding-right:44px;}
.pass-toggle button{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--gray-300);font-size:1rem;}
</style>

<div class="auth-page">
    <div class="container">
        <div class="auth-card">
            <div class="auth-card-header">
                <div class="logo-mark">FN</div>
                <h1>Welcome Back</h1>
                <p>Sign in to your FINUPS account</p>
            </div>
            <div class="auth-card-body">
                <?php if ($error): ?><div class="alert alert-error">⚠️ <?= sanitize($error) ?></div><?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="you@example.com" required value="<?= sanitize($email) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="pass-toggle">
                            <input type="password" name="password" id="passInput" class="form-control" placeholder="Your password" required>
                            <button type="button" onclick="togglePass()">👁</button>
                        </div>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;font-size:0.85rem">
                        <label style="display:flex;gap:8px;align-items:center;cursor:pointer">
                            <input type="checkbox" name="remember"> Remember me
                        </label>
                        <a href="contact.php" style="color:var(--gold-dim);font-weight:600">Forgot password?</a>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full btn-lg">Sign In →</button>
                </form>
            </div>
            <div class="auth-footer">
                Don't have an account? <a href="register.php">Create one free →</a>
            </div>
        </div>
    </div>
</div>
<script>
function togglePass(){const i=document.getElementById('passInput');i.type=i.type==='password'?'text':'password';}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>