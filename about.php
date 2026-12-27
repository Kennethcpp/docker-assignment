<?php
$pageTitle = 'About FINUPS';
require_once __DIR__ . '/../includes/header.php';
?>
<style>
.about-hero-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;margin-top:48px;}
.about-stat{background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);border-radius:16px;padding:24px;text-align:center;}
.about-stat .num{font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;color:var(--gold);}
.about-stat .label{font-size:0.82rem;color:rgba(255,255,255,0.6);margin-top:4px;}
.about-mission-grid{display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;}
.about-mission-img{background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);border-radius:24px;height:400px;display:flex;align-items:center;justify-content:center;font-size:6rem;color:rgba(245,184,0,0.3);}
.about-team-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;}
.team-card{background:white;border-radius:18px;border:1px solid var(--gray-100);padding:28px;text-align:center;transition:var(--transition);}
.team-card:hover{box-shadow:var(--shadow-md);transform:translateY(-4px);}
.team-avatar{width:80px;height:80px;border-radius:50%;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:800;font-size:1.6rem;color:white;}
.team-card .team-name{font-weight:700;font-size:1rem;color:var(--navy);margin-bottom:4px;}
.team-card .team-role{font-size:0.78rem;color:var(--text-light);}
.timeline-about{position:relative;padding-left:32px;}
.timeline-about::before{content:'';position:absolute;left:10px;top:0;bottom:0;width:2px;background:var(--gray-100);}
.ta-item{position:relative;margin-bottom:32px;}
.ta-dot{position:absolute;left:-28px;top:4px;width:20px;height:20px;background:var(--gold);border-radius:50%;border:3px solid white;box-shadow:0 0 0 2px var(--gold);}
.ta-year{font-family:'Syne',sans-serif;font-weight:800;font-size:0.85rem;color:var(--gold-dim);margin-bottom:4px;}
.ta-title{font-weight:700;font-size:0.95rem;color:var(--navy);margin-bottom:4px;}
.ta-desc{font-size:0.875rem;color:var(--text-light);}
.awards-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
.award-card{background:white;border-radius:16px;border:1px solid var(--gray-100);padding:24px;display:flex;align-items:flex-start;gap:16px;transition:var(--transition);}
.award-card:hover{box-shadow:var(--shadow-sm);border-color:var(--gold);}
.award-icon{font-size:2rem;flex-shrink:0;}
.award-title{font-weight:700;font-size:0.9rem;color:var(--navy);margin-bottom:4px;}
.award-body{font-size:0.8rem;color:var(--text-light);}
@media(max-width:1024px){.about-mission-grid{grid-template-columns:1fr}.about-hero-stats{grid-template-columns:1fr 1fr}.about-team-grid{grid-template-columns:1fr 1fr}.awards-grid{grid-template-columns:1fr 1fr}}
@media(max-width:768px){.about-hero-stats{grid-template-columns:1fr 1fr}.awards-grid{grid-template-columns:1fr}}
@media(max-width:480px){.about-hero-stats{grid-template-columns:1fr}.about-team-grid{grid-template-columns:1fr}}
</style>

<div class="page-hero" style="background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);padding:80px 0;">
    <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="<?= SITE_URL ?>">Home</a><span>About Us</span></div>
        <h1 style="font-size:clamp(2rem,4vw,3rem)">About FINUPS</h1>
        <p style="max-width:600px;font-size:1.05rem">We're on a mission to make global shipping simple, fast, and accessible for everyone — from individual senders to global enterprises.</p>
        <div class="about-hero-stats">
            <div class="about-stat"><div class="num">2009</div><div class="label">Founded</div></div>
            <div class="about-stat"><div class="num">220+</div><div class="label">Countries</div></div>
            <div class="about-stat"><div class="num">10M+</div><div class="label">Customers</div></div>
            <div class="about-stat"><div class="num">50K+</div><div class="label">Team Members</div></div>
        </div>
    </div>
</div>

<!-- Mission -->
<section class="section">
    <div class="container">
        <div class="about-mission-grid">
            <div>
                <div class="section-tag">Our Mission</div>
                <h2 style="font-size:clamp(1.6rem,3vw,2.4rem);margin-bottom:20px">Connecting the World One Package at a Time</h2>
                <p style="color:var(--text-light);line-height:1.8;margin-bottom:16px;font-size:1rem">Founded in 2009, FINUPS has grown from a small regional courier company into a global logistics powerhouse. We believe that distance should never be a barrier to commerce, communication, or connection.</p>
                <p style="color:var(--text-light);line-height:1.8;margin-bottom:24px;font-size:1rem">Our cutting-edge technology, combined with a vast physical network of hubs, warehouses, and delivery fleets, ensures that your shipments arrive safely, on time, every time.</p>
                <div style="display:flex;gap:12px;flex-wrap:wrap">
                    <a href="services.php" class="btn btn-primary">Our Services</a>
                    <a href="contact.php" class="btn btn-secondary">Get in Touch</a>
                </div>
            </div>
            <div class="about-mission-img">🌍</div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="section" style="background:var(--off-white)">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Our Values</div>
            <h2>What Drives Us</h2>
        </div>
        <div class="grid-4">
            <?php
            $values = [
                ['🎯','Precision','Every package treated with the same care and precision as the last.'],
                ['🤝','Trust','Building lasting relationships through transparency and reliability.'],
                ['⚡','Speed','We don\'t just deliver — we deliver fast, without compromising safety.'],
                ['🌱','Sustainability','Committed to carbon-neutral operations and green logistics.'],
            ];
            foreach ($values as $v):
            ?>
            <div style="background:white;border-radius:18px;padding:28px;border:1px solid var(--gray-100);text-align:center">
                <div style="font-size:2.5rem;margin-bottom:14px"><?= $v[0] ?></div>
                <h3 style="margin-bottom:8px"><?= $v[1] ?></h3>
                <p style="font-size:0.875rem;color:var(--text-light)"><?= $v[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- History -->
<section class="section">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:start">
            <div>
                <div class="section-tag">Our Story</div>
                <h2 style="margin-bottom:32px">15 Years of Delivering Excellence</h2>
                <div class="timeline-about">
                    <?php
                    $milestones = [
                        ['2009','FINUPS Founded','Started as a same-day courier service in New York City with a fleet of 12 vehicles.'],
                        ['2011','National Expansion','Expanded service to 50 US cities and launched our first digital tracking platform.'],
                        ['2014','International Launch','Began international shipping to 30 countries across Europe and Asia.'],
                        ['2017','100 Countries','Reached the milestone of delivering to over 100 countries worldwide.'],
                        ['2020','Digital Transformation','Launched AI-powered tracking and contactless delivery solutions.'],
                        ['2023','220+ Countries','Now delivering to 220+ countries with 99.8% on-time delivery rate.'],
                        ['2024','Carbon Neutral Pledge','Committed to full carbon-neutral operations by end of 2025.'],
                    ];
                    foreach ($milestones as $m):
                    ?>
                    <div class="ta-item">
                        <div class="ta-dot"></div>
                        <div class="ta-year"><?= $m[0] ?></div>
                        <div class="ta-title"><?= $m[1] ?></div>
                        <div class="ta-desc"><?= $m[2] ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div>
                <div class="section-tag">Recognition</div>
                <h2 style="margin-bottom:32px">Awards & Certifications</h2>
                <div style="display:flex;flex-direction:column;gap:16px">
                    <?php
                    $awards = [
                        ['🏆','Best Logistics Company 2023','World Logistics Awards — voted best global logistics provider'],
                        ['⭐','5-Star Customer Service','Consecutive years of top-rated customer satisfaction'],
                        ['🌿','Green Logistics Award','Industry-leading sustainability practices recognized'],
                        ['💡','Innovation in Tech 2022','AI-powered tracking system recognized globally'],
                        ['🛡️','ISO 9001 Certified','International quality management certification'],
                        ['📦','Best E-Commerce Partner','Preferred shipping partner for top online retailers'],
                    ];
                    foreach ($awards as $a):
                    ?>
                    <div class="award-card">
                        <div class="award-icon"><?= $a[0] ?></div>
                        <div><div class="award-title"><?= $a[1] ?></div><div class="award-body"><?= $a[2] ?></div></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team -->
<section class="section" style="background:var(--off-white)">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Leadership</div>
            <h2>Meet Our Team</h2>
            <p>The people driving FINUPS forward every single day.</p>
        </div>
        <div class="about-team-grid">
            <?php
            $team = [
                ['Marcus Reid','CEO & Founder','#1a2459'],
                ['Sarah Chen','Chief Operations Officer','#0d7377'],
                ['James O\'Brien','Chief Technology Officer','#6b21a8'],
                ['Aisha Okafor','VP Global Logistics','#b45309'],
            ];
            foreach ($team as $t):
            ?>
            <div class="team-card">
                <div class="team-avatar" style="background:<?= $t[2] ?>"><?= strtoupper(substr($t[0],0,1).substr(strrchr($t[0],' '),1,1)) ?></div>
                <div class="team-name"><?= $t[0] ?></div>
                <div class="team-role"><?= $t[1] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section-sm">
    <div class="container">
        <div style="background:linear-gradient(135deg,var(--navy) 0%,var(--navy-light) 100%);border-radius:24px;padding:56px;text-align:center">
            <h2 style="color:white;font-size:clamp(1.5rem,3vw,2.2rem);margin-bottom:12px">Ready to Ship with FINUPS?</h2>
            <p style="color:rgba(255,255,255,0.65);margin-bottom:32px;font-size:1rem">Join 10 million customers who trust FINUPS for their shipping needs.</p>
            <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
                <a href="register.php" class="btn btn-primary btn-lg">Create Free Account</a>
                <a href="contact.php" class="btn btn-lg" style="background:rgba(255,255,255,0.1);color:white;border-color:rgba(255,255,255,0.2)">Talk to Sales</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>