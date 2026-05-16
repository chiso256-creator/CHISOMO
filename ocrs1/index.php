<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>OCRS – Online Cybercrime Reporting System</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="css/style.css">
<style>
.hero {
    min-height: 92vh;
    display: flex;
    align-items: center;
    background: radial-gradient(ellipse at 30% 60%, rgba(0,212,255,.08) 0%, transparent 55%),
                radial-gradient(ellipse at 80% 20%, rgba(0,153,187,.05) 0%, transparent 45%);
}
.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    background: rgba(0,212,255,.1);
    border: 1px solid rgba(0,212,255,.25);
    border-radius: 20px;
    padding: .35rem 1rem;
    font-size: .78rem;
    color: var(--accent);
    font-weight: 600;
    letter-spacing: .05em;
    text-transform: uppercase;
    margin-bottom: 1.5rem;
}
.hero h1 {
    font-size: clamp(2.2rem, 5vw, 3.8rem);
    font-weight: 700;
    line-height: 1.15;
    margin-bottom: 1.25rem;
}
.hero h1 span { color: var(--accent); }
.hero p { font-size: 1.05rem; color: var(--text-muted); max-width: 520px; line-height: 1.7; margin-bottom: 2rem; }
.hero-actions { display: flex; flex-wrap: wrap; gap: 1rem; }

.feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; }
.feature-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 1.5rem;
    transition: border-color .25s, transform .25s;
}
.feature-card:hover { border-color: var(--accent); transform: translateY(-3px); }
.feature-icon {
    width: 44px; height: 44px;
    background: rgba(0,212,255,.1);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    color: var(--accent);
    margin-bottom: 1rem;
}
.feature-card h5 { font-size: 1rem; margin-bottom: .5rem; }
.feature-card p { font-size: .85rem; color: var(--text-muted); margin: 0; }

.crime-pills { display: flex; flex-wrap: wrap; gap: .6rem; }
.crime-pill {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: .5rem 1rem;
    font-size: .83rem;
    display: flex;
    align-items: center;
    gap: .5rem;
    color: var(--text-muted);
    transition: .2s;
}
.crime-pill:hover { border-color: var(--accent); color: var(--accent); cursor: default; }

.steps-row { counter-reset: step; }
.step-item { display: flex; gap: 1rem; margin-bottom: 1.5rem; }
.step-num {
    width: 36px; height: 36px;
    background: rgba(0,212,255,.1);
    border: 1px solid rgba(0,212,255,.3);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: .85rem;
    font-weight: 700;
    color: var(--accent);
    flex-shrink: 0;
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="ocrs-navbar">
    <a class="ocrs-brand" href="index.php">
        <span class="brand-icon"><i class="bi bi-shield-lock-fill"></i></span>
        <span>OCRS <span class="sub d-none d-sm-inline">Cybercrime Portal</span></span>
    </a>
    <div class="ms-auto d-flex align-items-center gap-2">
        <?php
        require_once 'includes/auth.php';
        if (isLoggedIn()): ?>
            <?php if (isAdmin()): ?>
            <a href="admin/dashboard.php" class="btn-ocrs-outline btn">Admin Panel</a>
            <?php else: ?>
            <a href="dashboard.php" class="btn-ocrs-outline btn">My Reports</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-sm" style="color:var(--text-muted)"><i class="bi bi-box-arrow-right"></i> Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn-ocrs-outline btn">Login</a>
            <a href="register.php" class="btn-ocrs btn">Report a Crime</a>
        <?php endif; ?>
    </div>
</nav>

<!-- Hero -->
<section class="hero px-3 px-md-5">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-up">
                <div class="hero-badge"><i class="bi bi-shield-check"></i> Official Cybercrime Reporting Portal</div>
                <h1>Report <span>Cybercrime.</span><br>Protect Your Community.</h1>
                <p>OCRS is a secure, confidential platform for citizens to report online crimes including phishing, fraud, hacking, identity theft, and more. Your report helps law enforcement act faster.</p>
                <div class="hero-actions">
                    <a href="report.php" class="btn-ocrs btn"><i class="bi bi-plus-circle me-1"></i> File a Report</a>
                    <a href="track.php" class="btn-ocrs-outline btn"><i class="bi bi-search me-1"></i> Track My Report</a>
                </div>
                <p class="mt-3" style="font-size:.8rem; color:var(--muted)"><i class="bi bi-lock me-1"></i> All reports are encrypted and handled confidentially.</p>
            </div>
            <div class="col-lg-5 offset-lg-1 mt-5 mt-lg-0 fade-up fade-up-2">
                <div class="ocrs-card">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="stat-icon cyan"><i class="bi bi-activity"></i></span>
                        <div>
                            <div class="stat-num" id="counter1">0</div>
                            <div class="stat-label">Reports Filed This Year</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="stat-icon green"><i class="bi bi-check-circle"></i></span>
                        <div>
                            <div class="stat-num" id="counter2">0</div>
                            <div class="stat-label">Cases Resolved</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="stat-icon yellow"><i class="bi bi-clock-history"></i></span>
                        <div>
                            <div class="stat-num">24/7</div>
                            <div class="stat-label">System Availability</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-5 px-3 px-md-5">
    <div class="container-fluid">
        <div class="text-center mb-4">
            <h2 class="mb-2">Why Use OCRS?</h2>
            <p style="color:var(--text-muted)">Secure, fast, and effective cybercrime reporting.</p>
        </div>
        <div class="feature-grid">
            <div class="feature-card fade-up">
                <div class="feature-icon"><i class="bi bi-lock"></i></div>
                <h5>Secure & Confidential</h5>
                <p>End-to-end encrypted submissions. Your identity is protected throughout the investigation process.</p>
            </div>
            <div class="feature-card fade-up fade-up-1">
                <div class="feature-icon"><i class="bi bi-search"></i></div>
                <h5>Real-Time Tracking</h5>
                <p>Track your report status at any time using your unique report number.</p>
            </div>
            <div class="feature-card fade-up fade-up-2">
                <div class="feature-icon"><i class="bi bi-lightning"></i></div>
                <h5>Fast Processing</h5>
                <p>Reports are reviewed and prioritized within 24 hours by trained cybercrime officers.</p>
            </div>
            <div class="feature-card fade-up fade-up-3">
                <div class="feature-icon"><i class="bi bi-cloud-upload"></i></div>
                <h5>Evidence Upload</h5>
                <p>Attach screenshots, documents, or other evidence directly to your report for faster resolution.</p>
            </div>
        </div>
    </div>
</section>

<!-- Crime Types -->
<section class="py-5 px-3 px-md-5" style="background:var(--primary-light);">
    <div class="container-fluid">
        <h3 class="mb-1">We Handle All Types of Cybercrime</h3>
        <p class="mb-4" style="color:var(--text-muted); font-size:.9rem;">If it happened online, you can report it here.</p>
        <div class="crime-pills">
            <div class="crime-pill"><i class="bi bi-envelope-exclamation"></i> Phishing</div>
            <div class="crime-pill"><i class="bi bi-credit-card-2-front"></i> Online Fraud</div>
            <div class="crime-pill"><i class="bi bi-person-x"></i> Identity Theft</div>
            <div class="crime-pill"><i class="bi bi-chat-square-dots"></i> Cyberbullying</div>
            <div class="crime-pill"><i class="bi bi-terminal"></i> Hacking / Unauthorized Access</div>
            <div class="crime-pill"><i class="bi bi-lock"></i> Ransomware</div>
            <div class="crime-pill"><i class="bi bi-shield-exclamation"></i> Child Exploitation</div>
            <div class="crime-pill"><i class="bi bi-database-x"></i> Data Breach</div>
            <div class="crime-pill"><i class="bi bi-eye"></i> Cyberstalking</div>
            <div class="crime-pill"><i class="bi bi-question-circle"></i> Other</div>
        </div>
    </div>
</section>

<!-- How it works -->
<section class="py-5 px-3 px-md-5">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-5 mb-4 mb-md-0">
                <h3 class="mb-1">How It Works</h3>
                <p style="color:var(--text-muted); font-size:.9rem;">Three simple steps to file your report.</p>
                <div class="steps-row mt-4">
                    <div class="step-item"><div class="step-num">1</div><div><strong>Create an Account</strong><p style="font-size:.85rem;color:var(--text-muted)">Register with your email to access the reporting portal.</p></div></div>
                    <div class="step-item"><div class="step-num">2</div><div><strong>Fill in Report Details</strong><p style="font-size:.85rem;color:var(--text-muted)">Describe the incident, add evidence, and submit your report securely.</p></div></div>
                    <div class="step-item"><div class="step-num">3</div><div><strong>Track & Get Updates</strong><p style="font-size:.85rem;color:var(--text-muted)">Monitor your report status and receive notifications on progress.</p></div></div>
                </div>
            </div>
            <div class="col-md-6 offset-md-1">
                <div class="ocrs-card">
                    <h5 class="mb-1"><i class="bi bi-search me-2" style="color:var(--accent)"></i>Track Your Report</h5>
                    <p style="font-size:.85rem;color:var(--text-muted);margin-bottom:1.25rem;">Enter your report number to check the current status.</p>
                    <form action="track.php" method="GET">
                        <div class="mb-3 ocrs-form">
                            <label class="form-label">Report Number</label>
                            <input type="text" name="ref" class="form-control mono" placeholder="e.g. OCRS-2024-00001">
                        </div>
                        <button type="submit" class="btn-ocrs btn w-100">Check Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer style="background:var(--primary-light);border-top:1px solid var(--border);padding:2rem 3rem;margin-top:3rem;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <strong>OCRS</strong> – Online Cybercrime Reporting System<br>
            <span style="color:var(--text-muted);font-size:.8rem;">© <?= date('Y') ?> Cybercrime Division. All rights reserved.</span>
        </div>
        <div style="color:var(--text-muted);font-size:.82rem;">
            <a href="report.php" class="me-3">File a Report</a>
            <a href="track.php" class="me-3">Track Report</a>
            <a href="login.php">Login</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Animate counters
function animateCounter(id, target) {
    const el = document.getElementById(id);
    let n = 0;
    const step = Math.ceil(target / 60);
    const timer = setInterval(() => {
        n = Math.min(n + step, target);
        el.textContent = n.toLocaleString();
        if (n >= target) clearInterval(timer);
    }, 20);
}
animateCounter('counter1', 1247);
animateCounter('counter2', 893);
</script>
</body>
</html>
