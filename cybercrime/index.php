<?php
require_once 'config.php';
$pageTitle = 'Home';

// Stats for homepage
$stats = [];
$r = $conn->query("SELECT COUNT(*) as c FROM complaints");
$stats['total'] = $r ? $r->fetch_assoc()['c'] : 0;
$r = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE status='resolved'");
$stats['resolved'] = $r ? $r->fetch_assoc()['c'] : 0;
$r = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE status='investigating' OR status='under_review'");
$stats['active'] = $r ? $r->fetch_assoc()['c'] : 0;
$r = $conn->query("SELECT COUNT(*) as c FROM users");
$stats['users'] = $r ? $r->fetch_assoc()['c'] : 0;
?>
<?php include 'includes/header.php'; ?>

<div class="page-content">

<!-- ── Hero ──────────────────────────────────── -->
<section class="hero-section">
    <div class="hero-bg-orbs">
        <div class="hero-orb hero-orb-1"></div>
        <div class="hero-orb hero-orb-2"></div>
    </div>
    <div class="container-fluid px-4 px-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-badge">
                    <i class="bi bi-shield-check"></i>
                    Official National Cybercrime Portal
                </div>
                <h1 class="hero-title mb-3">
                    Protect Malawi<br>
                    From <span>Digital Threats</span>
                </h1>
                <p class="hero-subtitle">
                    Report cybercrime, track your complaint status, and submit evidence 
                    securely. Our dedicated cyber unit operates 24/7 to protect citizens.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="report.php" class="btn btn-cyber-primary btn-lg px-4">
                        <i class="bi bi-exclamation-triangle me-2"></i>Report a Crime
                    </a>
                    <a href="track.php" class="btn btn-cyber-outline btn-lg px-4">
                        <i class="bi bi-search me-2"></i>Track Complaint
                    </a>
                </div>

                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-val" data-count="<?php echo $stats['total']; ?>"><?php echo $stats['total']; ?></div>
                        <div class="hero-stat-lbl">Cases Reported</div>
                    </div>
                    <div>
                        <div class="hero-stat-val" data-count="<?php echo $stats['resolved']; ?>"><?php echo $stats['resolved']; ?></div>
                        <div class="hero-stat-lbl">Cases Resolved</div>
                    </div>
                    <div>
                        <div class="hero-stat-val" data-count="<?php echo $stats['active']; ?>"><?php echo $stats['active']; ?></div>
                        <div class="hero-stat-lbl">Active Investigations</div>
                    </div>
                    <div>
                        <div class="hero-stat-val">24/7</div>
                        <div class="hero-stat-lbl">Monitoring</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-visual">
                    <!-- Animated shield visual -->
                    <div style="position:relative;width:100%;max-width:480px;margin:0 auto;">
                        <div style="
                            width:100%;padding-bottom:100%;
                            background:radial-gradient(circle at 50% 40%, rgba(0,212,255,0.08) 0%, transparent 70%);
                            border-radius:50%;
                            position:relative;
                        ">
                            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:20px;">
                                <!-- Central shield -->
                                <div style="
                                    width:160px;height:160px;
                                    background:linear-gradient(135deg,#0d1e35,#152d4a);
                                    border:2px solid rgba(0,212,255,0.3);
                                    border-radius:50%;
                                    display:flex;align-items:center;justify-content:center;
                                    box-shadow:0 0 60px rgba(0,212,255,0.2), inset 0 0 40px rgba(0,212,255,0.05);
                                    position:relative;z-index:2;
                                ">
                                    <i class="bi bi-shield-shaded" style="font-size:5rem;background:linear-gradient(135deg,#00d4ff,#0066cc);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;"></i>
                                </div>
                                <!-- Orbiting elements -->
                                <div style="position:absolute;top:50%;left:50%;width:240px;height:240px;margin:-120px 0 0 -120px;border:1px dashed rgba(0,212,255,0.15);border-radius:50%;animation:orbit 8s linear infinite;">
                                    <div style="position:absolute;top:-14px;left:50%;transform:translateX(-50%);background:#0d1e35;border:1px solid rgba(0,212,255,0.3);border-radius:8px;padding:6px 12px;font-size:11px;color:#00d4ff;white-space:nowrap;font-family:'Rajdhani',sans-serif;font-weight:600;">
                                        <i class="bi bi-lock-fill me-1"></i> SECURE
                                    </div>
                                </div>
                                <div style="position:absolute;top:50%;left:50%;width:320px;height:320px;margin:-160px 0 0 -160px;border:1px dashed rgba(0,212,255,0.08);border-radius:50%;animation:orbit 12s linear infinite reverse;">
                                    <div style="position:absolute;bottom:-14px;left:50%;transform:translateX(-50%);background:#0d1e35;border:1px solid rgba(0,212,170,0.3);border-radius:8px;padding:6px 12px;font-size:11px;color:#00d4aa;white-space:nowrap;font-family:'Rajdhani',sans-serif;font-weight:600;">
                                        <i class="bi bi-eye me-1"></i> MONITORING
                                    </div>
                                </div>
                                <!-- Info cards floating -->
                                <div style="position:absolute;top:18%;right:0;background:#0d1e35;border:1px solid rgba(0,212,255,0.2);border-radius:12px;padding:12px 16px;min-width:140px;">
                                    <div style="font-size:10px;color:#6e8aad;text-transform:uppercase;letter-spacing:1px;">Response Time</div>
                                    <div style="font-family:'Rajdhani',sans-serif;font-size:1.4rem;font-weight:700;color:#00d4ff;">< 2hrs</div>
                                </div>
                                <div style="position:absolute;bottom:18%;left:0;background:#0d1e35;border:1px solid rgba(0,212,170,0.2);border-radius:12px;padding:12px 16px;min-width:140px;">
                                    <div style="font-size:10px;color:#6e8aad;text-transform:uppercase;letter-spacing:1px;">Encrypted</div>
                                    <div style="font-family:'Rajdhani',sans-serif;font-size:1.4rem;font-weight:700;color:#00d4aa;">256-bit SSL</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
@keyframes orbit { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>

<!-- ── Quick Actions ───────────────────────────── -->
<section class="py-5">
    <div class="container-fluid px-4 px-lg-5">
        <div class="row g-4">
            <?php
            $actions = [
                ['icon'=>'bi-exclamation-triangle-fill','color'=>'red','bg'=>'rgba(255,77,109,0.1)','title'=>'Report Cybercrime','desc'=>'File an official complaint with our cybercrime unit quickly and securely.','link'=>'report.php','btn'=>'Report Now','btnClass'=>'btn-cyber-danger'],
                ['icon'=>'bi-search','color'=>'blue','bg'=>'rgba(0,212,255,0.1)','title'=>'Track Complaint','desc'=>'Check real-time status of your filed complaint using your tracking ID.','link'=>'track.php','btn'=>'Track Now','btnClass'=>'btn-cyber-primary'],
                ['icon'=>'bi-upload','color'=>'green','bg'=>'rgba(0,212,170,0.1)','title'=>'Upload Evidence','desc'=>'Submit digital evidence files such as screenshots, recordings, or documents.','link'=>'upload_evidence.php','btn'=>'Upload','btnClass'=>'btn-cyber-outline'],
                ['icon'=>'bi-person-plus-fill','color'=>'orange','bg'=>'rgba(245,166,35,0.1)','title'=>'Create Account','desc'=>'Register to track all your complaints and receive status updates directly.','link'=>'register.php','btn'=>'Register','btnClass'=>'btn-cyber-outline'],
            ];
            foreach($actions as $a): ?>
            <div class="col-lg-3 col-md-6">
                <div class="cyber-card h-100">
                    <div class="card-body d-flex flex-column gap-3">
                        <div style="width:52px;height:52px;border-radius:12px;background:<?php echo $a['bg']; ?>;display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:var(--cs-accent)">
                            <i class="bi <?php echo $a['icon']; ?>" style="color:<?php echo $a['color']=='red'?'#ff4d6d':($a['color']=='green'?'#00d4aa':($a['color']=='orange'?'#f5a623':'#00d4ff')); ?>"></i>
                        </div>
                        <div>
                            <h5 class="text-white fw-bold mb-2" style="font-family:var(--font-heading);font-size:1.1rem;"><?php echo $a['title']; ?></h5>
                            <p class="text-cs-muted small mb-0"><?php echo $a['desc']; ?></p>
                        </div>
                        <div class="mt-auto">
                            <a href="<?php echo $a['link']; ?>" class="btn <?php echo $a['btnClass']; ?> w-100">
                                <?php echo $a['btn']; ?> <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── Crime Types ─────────────────────────────── -->
<section class="py-5" style="background:rgba(13,30,53,0.3)">
    <div class="container-fluid px-4 px-lg-5">
        <div class="text-center mb-5">
            <div class="hero-badge mx-auto mb-3">
                <i class="bi bi-shield-exclamation"></i> Cybercrime Categories
            </div>
            <h2 class="section-title">Types of Cybercrime We Handle</h2>
            <div class="divider-accent mx-auto"></div>
        </div>
        <div class="row g-3">
            <?php
            $crimes = [
                ['bi-credit-card-2-front','#ff4d6d','Online Fraud','Financial scams, fake investments, mobile money fraud'],
                ['bi-person-x','#f5a623','Identity Theft','Impersonation, account takeover, document forgery'],
                ['bi-chat-left-text','#00d4ff','Cyberbullying','Online harassment, threats, hate speech, stalking'],
                ['bi-envelope-open','#00d4aa','Phishing','Fake emails, SMS scams, credential harvesting'],
                ['bi-camera-video','#a855f7','Sextortion','Non-consensual images, sexual blackmail online'],
                ['bi-hdd-network','#f5a623','Hacking','Unauthorized access, data breaches, system intrusion'],
                ['bi-bug','#ff4d6d','Malware','Viruses, ransomware, spyware, keyloggers'],
                ['bi-graph-down','#00d4ff','Cyber Espionage','State-sponsored attacks, corporate espionage'],
            ];
            foreach($crimes as $c): ?>
            <div class="col-lg-3 col-md-4 col-6">
                <a href="report.php" class="text-decoration-none">
                    <div class="crime-card">
                        <div class="crime-icon" style="background:<?php echo $c[1]; ?>18">
                            <i class="bi <?php echo $c[0]; ?>" style="color:<?php echo $c[1]; ?>"></i>
                        </div>
                        <div class="text-white fw-600" style="font-size:14px;font-weight:600;margin-bottom:4px"><?php echo $c[2]; ?></div>
                        <div style="font-size:12px;color:#6e8aad"><?php echo $c[3]; ?></div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── How It Works ───────────────────────────── -->
<section class="py-5">
    <div class="container-fluid px-4 px-lg-5">
        <div class="text-center mb-5">
            <div class="hero-badge mx-auto mb-3">
                <i class="bi bi-diagram-3"></i> Process
            </div>
            <h2 class="section-title">How It Works</h2>
            <div class="divider-accent mx-auto"></div>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            $steps = [
                ['01','bi-person-check','Register & Login','Create your account or report anonymously without registration.'],
                ['02','bi-file-earmark-text','File Complaint','Fill in your complaint details including crime type, description, and evidence.'],
                ['03','bi-shield-check','Get Tracking ID','Receive a unique tracking ID to monitor your case at any time.'],
                ['04','bi-search','Investigation','Our cybercrime officers review and investigate your complaint.'],
                ['05','bi-check2-circle','Resolution','You are notified of the outcome and any legal actions taken.'],
            ];
            foreach($steps as $i=>$s): ?>
            <div class="col-lg-2 col-md-4 col-6">
                <div class="text-center">
                    <div style="position:relative;width:64px;height:64px;margin:0 auto 16px;">
                        <div style="width:64px;height:64px;background:rgba(0,212,255,0.08);border:1px solid rgba(0,212,255,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#00d4ff;">
                            <i class="bi <?php echo $s[1]; ?>"></i>
                        </div>
                        <span style="position:absolute;top:-8px;right:-8px;background:linear-gradient(135deg,#00d4ff,#0066cc);color:white;border-radius:50%;width:22px;height:22px;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;font-family:'Rajdhani',sans-serif;"><?php echo $s[0]; ?></span>
                    </div>
                    <div class="text-white fw-600 mb-1" style="font-family:var(--font-heading);font-size:1rem;"><?php echo $s[2]; ?></div>
                    <div style="font-size:12px;color:#6e8aad;line-height:1.5;"><?php echo $s[3]; ?></div>
                </div>
            </div>
            <?php if($i < count($steps)-1): ?>
            <div class="col-lg-auto col-md-auto d-none d-lg-flex align-items-center">
                <i class="bi bi-chevron-right" style="color:#1a3a5c;font-size:1.5rem;"></i>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── Emergency Banner ───────────────────────── -->
<section class="py-4" style="background:linear-gradient(135deg,rgba(255,45,85,0.1),rgba(255,77,109,0.05));border-top:1px solid rgba(255,77,109,0.2);border-bottom:1px solid rgba(255,77,109,0.2)">
    <div class="container-fluid px-4 px-lg-5">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;background:rgba(255,45,85,0.15);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-exclamation-octagon-fill" style="color:#ff2d55;font-size:1.3rem;"></i>
                </div>
                <div>
                    <div style="font-family:var(--font-heading);font-size:1.1rem;font-weight:700;color:#fff;letter-spacing:1px;">EMERGENCY CYBERCRIME HOTLINE</div>
                    <div style="font-size:13px;color:#6e8aad;">For urgent cybercrime incidents requiring immediate response</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-4">
                <div style="font-family:var(--font-heading);font-size:1.6rem;font-weight:700;color:#ff4d6d;">+265 01 788 888</div>
                <a href="report.php" class="btn btn-cyber-danger px-4">
                    <i class="bi bi-exclamation-triangle me-2"></i>Report Now
                </a>
            </div>
        </div>
    </div>
</section>

</div><!-- page-content -->

<?php include 'includes/footer.php'; ?>
