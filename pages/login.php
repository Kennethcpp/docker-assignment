<?php
$pageTitle = 'Sign In';
require_once __DIR__ . '/../includes/header.php';
if (isLoggedIn()) redirect(SITE_URL . '/pages/dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDB();
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $stmt = $db->prepare("SELECT * FROM users WHERE email=? AND is_active=1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['role']      = $user['role'];
        redirect(isAdmin() ? SITE_URL.'/admin/index.php' : SITE_URL.'/pages/dashboard.php');
    } else {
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
.auth-divider { text-align:center;color:var(--gray-300);font-size:0.82rem;margin:20px 0;position:relative; }
.auth-divider::before,.auth-divider::after{content:'';position:absolute;top:50%;width:40%;height:1px;background:var(--gray-100);}
.auth-divider::before{left:0;}.auth-divider::after{right:0;}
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
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="you@example.com" required value="<?= sanitize($_POST['email'] ?? '') ?>">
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
                        <a href="#" style="color:var(--gold-dim);font-weight:600">Forgot password?</a>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full btn-lg">Sign In →</button>
                </form>
                <div class="auth-divider">or sign in with</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    <button class="btn btn-secondary">🌐 Google</button>
                    <button class="btn btn-secondary">📘 Facebook</button>
                </div>
                <div style="background:var(--off-white);border-radius:12px;padding:14px;margin-top:20px;font-size:0.8rem;color:var(--text-light);text-align:center">
                    <strong>Demo credentials:</strong><br>
                    Admin: admin@finups.com / password<br>
                    User: john@example.com / password
                </div>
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