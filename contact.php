<?php
$pageTitle = 'Contact Us';
require_once __DIR__ . '/../includes/header.php';
$db = getDB();
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if (!$name || !$email || !$message) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $db->prepare("INSERT INTO contact_messages (name,email,phone,subject,message) VALUES (?,?,?,?,?)")
           ->execute([$name, $email, $phone, $subject, $message]);
        $success = "Thank you, $name! We've received your message and will respond within 24 hours.";
    }
}
?>
<style>
.contact-layout{display:grid;grid-template-columns:1fr 1.5fr;gap:48px;padding:64px 0;align-items:start;}
.contact-info{display:flex;flex-direction:column;gap:24px;}
.contact-block{background:white;border-radius:18px;border:1px solid var(--gray-100);padding:28px;}
.contact-block h3{font-size:1rem;margin-bottom:16px;}
.contact-item{display:flex;align-items:flex-start;gap:14px;padding:10px 0;border-bottom:1px solid var(--gray-100);}
.contact-item:last-child{border-bottom:none;}
.ci-icon{width:40px;height:40px;background:rgba(245,184,0,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;}
.ci-label{font-size:0.78rem;color:var(--text-light);margin-bottom:2px;}
.ci-value{font-size:0.875rem;font-weight:600;color:var(--navy);}
.hours-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;}
.hour-row{display:flex;justify-content:space-between;font-size:0.82rem;padding:6px 0;border-bottom:1px solid var(--gray-100);}
.hour-row:last-child{border-bottom:none;}
.contact-form-card{background:white;border-radius:20px;border:1px solid var(--gray-100);overflow:hidden;}
.contact-form-header{background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);padding:28px 32px;}
.contact-form-header h2{color:white;margin-bottom:4px;}
.contact-form-header p{color:rgba(255,255,255,0.65);font-size:0.875rem;}
.contact-form-body{padding:32px;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.map-placeholder{background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);border-radius:18px;height:200px;display:flex;align-items:center;justify-content:center;font-size:3rem;color:rgba(255,255,255,0.3);}
@media(max-width:1024px){.contact-layout{grid-template-columns:1fr}}
@media(max-width:768px){.form-row{grid-template-columns:1fr}}
</style>

<div class="page-hero">
    <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="<?= SITE_URL ?>">Home</a><span>Contact Us</span></div>
        <h1>Get in Touch</h1>
        <p>Our support team is always here to help you</p>
    </div>
</div>

<div class="container">
    <div class="contact-layout">
        <div class="contact-info">
            <div class="contact-block">
                <h3>Contact Information</h3>
                <div class="contact-item">
                    <div class="ci-icon">📞</div>
                    <div><div class="ci-label">Phone</div><div class="ci-value"><?= SITE_PHONE ?></div></div>
                </div>
                <div class="contact-item">
                    <div class="ci-icon">✉️</div>
                    <div><div class="ci-label">Email</div><div class="ci-value"><?= SITE_EMAIL ?></div></div>
                </div>
                <div class="contact-item">
                    <div class="ci-icon">📍</div>
                    <div><div class="ci-label">Headquarters</div><div class="ci-value">55 Water Street, New York, NY 10041</div></div>
                </div>
                <div class="contact-item">
                    <div class="ci-icon">💬</div>
                    <div><div class="ci-label">Live Chat</div><div class="ci-value">Available 24/7 on our website</div></div>
                </div>
            </div>
            <div class="contact-block">
                <h3>Support Hours</h3>
                <div class="hours-grid">
                    <div class="hour-row"><span>Monday–Friday</span><strong>8AM – 8PM</strong></div>
                    <div class="hour-row"><span>Saturday</span><strong>9AM – 5PM</strong></div>
                    <div class="hour-row"><span>Sunday</span><strong>10AM – 4PM</strong></div>
                    <div class="hour-row"><span>Holidays</span><strong>Limited hours</strong></div>
                </div>
                <div style="margin-top:16px;padding:12px;background:rgba(0,184,148,0.08);border-radius:10px;border:1px solid rgba(0,184,148,0.2);font-size:0.82rem;color:#065f46">
                    <strong>🟢 We're currently open</strong> — Average response time: 4 minutes
                </div>
            </div>
            <div class="contact-block">
                <h3>Quick Help</h3>
                <?php $links = [['Track a shipment','track.php','🔍'],['Get a shipping quote','quote.php','💰'],['Schedule a pickup','schedule-pickup.php','📅'],['Find drop-off location','locations.php','📍'],['Browse FAQs','faq.php','❓']]; foreach ($links as $l): ?>
                <a href="<?= $l[1] ?>" style="display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--gray-100);font-size:0.875rem;color:var(--text-body);transition:var(--transition)" onmouseover="this.style.color='var(--gold-dim)'" onmouseout="this.style.color='var(--text-body)'">
                    <span><?= $l[2] ?></span><?= $l[0] ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="contact-form-card">
            <div class="contact-form-header">
                <h2>Send Us a Message</h2>
                <p>We typically respond within 24 hours</p>
            </div>
            <div class="contact-form-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">✅ <?= sanitize($success) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error">⚠️ <?= sanitize($error) ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-control" placeholder="John Doe" required value="<?= sanitize($_POST['name'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com" required value="<?= sanitize($_POST['email'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control" placeholder="+1 555 0100" value="<?= sanitize($_POST['phone'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Subject</label>
                            <select name="subject" class="form-control">
                                <option value="">Select subject</option>
                                <option value="Tracking Issue">Tracking Issue</option>
                                <option value="Shipping Quote">Shipping Quote</option>
                                <option value="Billing Inquiry">Billing Inquiry</option>
                                <option value="Delivery Problem">Delivery Problem</option>
                                <option value="Business Account">Business Account</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Message *</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Describe your inquiry in detail..." required style="resize:vertical"><?= sanitize($_POST['message'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tracking Number (optional)</label>
                        <input type="text" name="tracking" class="form-control" placeholder="FNX-2024-XXXXXX">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg btn-full">Send Message →</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>