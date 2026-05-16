<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>File a Report – OCRS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$error = $success = '';
$reportNumber = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId      = $_SESSION['user_id'];
    $fullName    = sanitize($_POST['full_name'] ?? '');
    $email       = sanitize($_POST['email'] ?? '');
    $phone       = sanitize($_POST['phone'] ?? '');
    $crimeType   = sanitize($_POST['crime_type'] ?? '');
    $incidentDate= sanitize($_POST['incident_date'] ?? '');
    $incidentTime= sanitize($_POST['incident_time'] ?? '');
    $location    = sanitize($_POST['location'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $suspectInfo = sanitize($_POST['suspect_info'] ?? '');

    if (!$fullName || !$email || !$crimeType || !$incidentDate || !$description) {
        $error = 'Please fill in all required fields.';
    } else {
        // Generate unique report number
        $reportNumber = 'OCRS-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);

        // Handle file upload
        $evidenceFile = '';
        if (!empty($_FILES['evidence_file']['name'])) {
            $allowed = ['jpg','jpeg','png','gif','pdf','doc','docx','txt','mp4','zip'];
            $ext     = strtolower(pathinfo($_FILES['evidence_file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $newName = uniqid('evidence_', true) . '.' . $ext;
                $dest    = 'uploads/' . $newName;
                if (move_uploaded_file($_FILES['evidence_file']['tmp_name'], $dest)) {
                    $evidenceFile = $newName;
                }
            } else {
                $error = 'Invalid file type for evidence.';
            }
        }

        if (!$error) {
            $stmt = $conn->prepare("INSERT INTO reports (report_number, user_id, full_name, email, phone, crime_type, incident_date, incident_time, location, description, suspect_info, evidence_file) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param('sissssssssss', $reportNumber, $userId, $fullName, $email, $phone, $crimeType, $incidentDate, $incidentTime, $location, $description, $suspectInfo, $evidenceFile);

            if ($stmt->execute()) {
                $rid = $conn->insert_id;
                // Log
                $ip  = $_SERVER['REMOTE_ADDR'];
                $log = $conn->prepare("INSERT INTO activity_log (user_id, action, details, ip_address) VALUES (?, 'Filed report', ?, ?)");
                $log->bind_param('iss', $userId, $reportNumber, $ip);
                $log->execute();
                $success = $reportNumber;
            } else {
                $error = 'Failed to submit report. Please try again.';
            }
        }
    }
}

// Prefill from user profile
$user = $conn->prepare("SELECT full_name, email, phone FROM users WHERE id = ?");
$user->bind_param('i', $_SESSION['user_id']);
$user->execute();
$u = $user->get_result()->fetch_assoc();
?>

<nav class="ocrs-navbar">
    <button id="sidebarToggle" class="btn p-0 me-2 d-md-none" style="color:var(--text)"><i class="bi bi-list fs-4"></i></button>
    <a class="ocrs-brand" href="index.php">
        <span class="brand-icon"><i class="bi bi-shield-lock-fill"></i></span>
        <span>OCRS</span>
    </a>
    <div class="ms-auto d-flex align-items-center gap-2">
        <span style="font-size:.85rem;color:var(--text-muted)"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['full_name']) ?></span>
        <a href="logout.php" class="btn btn-sm" style="color:var(--text-muted)"><i class="bi bi-box-arrow-right"></i></a>
    </div>
</nav>

<aside class="ocrs-sidebar">
    <div class="nav-section">Main Menu</div>
    <a href="dashboard.php" class="nav-link"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="report.php" class="nav-link active"><i class="bi bi-plus-circle"></i> File New Report</a>
    <a href="my-reports.php" class="nav-link"><i class="bi bi-file-text"></i> My Reports</a>
    <a href="track.php" class="nav-link"><i class="bi bi-search"></i> Track Report</a>
    <div class="nav-section mt-3">Account</div>
    <a href="profile.php" class="nav-link"><i class="bi bi-person"></i> My Profile</a>
    <a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
</aside>

<main class="ocrs-main">
    <div class="page-header fade-up">
        <h2>File a Cybercrime Report</h2>
        <p>Provide accurate details to help investigators act swiftly.</p>
    </div>

    <?php if ($success): ?>
    <div class="ocrs-card fade-up text-center py-5">
        <div style="font-size:3rem;color:var(--success)" class="mb-3"><i class="bi bi-check-circle-fill"></i></div>
        <h3>Report Submitted Successfully!</h3>
        <p class="mb-3" style="color:var(--text-muted)">Your report number is:</p>
        <div class="report-number fs-5 mb-4"><?= htmlspecialchars($success) ?></div>
        <p style="color:var(--text-muted);font-size:.88rem;max-width:420px;margin:0 auto 1.5rem">
            Keep this number safe. Use it to track the status of your report at any time.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="track.php?ref=<?= urlencode($success) ?>" class="btn-ocrs btn">Track This Report</a>
            <a href="dashboard.php" class="btn-ocrs-outline btn">Back to Dashboard</a>
        </div>
    </div>

    <?php else: ?>

    <?php if ($error): ?>
    <div class="ocrs-alert alert-danger mb-3 auto-dismiss"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="ocrs-card fade-up">
        <!-- Step indicators -->
        <div class="step-indicator mb-4">
            <div class="step active"></div>
            <div class="step"></div>
            <div class="step"></div>
        </div>

        <form method="POST" enctype="multipart/form-data" class="ocrs-form">

            <!-- Step 1: Personal Info -->
            <div class="form-step">
                <h5 class="mb-1"><i class="bi bi-person me-2" style="color:var(--accent)"></i>Your Information</h5>
                <p style="font-size:.83rem;color:var(--text-muted)" class="mb-3">Step 1 of 3 – Who are you?</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars($u['full_name']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address <span style="color:var(--danger)">*</span></label>
                        <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($u['email']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($u['phone'] ?? '') ?>">
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button type="button" class="btn-ocrs btn btn-next">Next Step <i class="bi bi-arrow-right ms-1"></i></button>
                </div>
            </div>

            <!-- Step 2: Incident Details -->
            <div class="form-step d-none">
                <h5 class="mb-1"><i class="bi bi-exclamation-triangle me-2" style="color:var(--accent)"></i>Incident Details</h5>
                <p style="font-size:.83rem;color:var(--text-muted)" class="mb-3">Step 2 of 3 – What happened?</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Crime Type <span style="color:var(--danger)">*</span></label>
                        <select name="crime_type" class="form-select" required>
                            <option value="">-- Select Crime Type --</option>
                            <option>Phishing</option>
                            <option>Online Fraud</option>
                            <option>Identity Theft</option>
                            <option>Cyberbullying</option>
                            <option>Hacking</option>
                            <option>Ransomware</option>
                            <option>Child Exploitation</option>
                            <option>Data Breach</option>
                            <option>Cyberstalking</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Incident Date <span style="color:var(--danger)">*</span></label>
                        <input type="date" name="incident_date" class="form-control" required max="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Approximate Time</label>
                        <input type="time" name="incident_time" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Location / Platform</label>
                        <input type="text" name="location" class="form-control" placeholder="e.g. Facebook, WhatsApp, Email, specific website URL...">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description <span style="color:var(--danger)">*</span></label>
                        <textarea name="description" class="form-control" rows="5" required placeholder="Describe the incident in detail — what happened, how it happened, what was lost or compromised..."></textarea>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn-ocrs-outline btn btn-prev"><i class="bi bi-arrow-left me-1"></i> Previous</button>
                    <button type="button" class="btn-ocrs btn btn-next">Next Step <i class="bi bi-arrow-right ms-1"></i></button>
                </div>
            </div>

            <!-- Step 3: Evidence & Suspect -->
            <div class="form-step d-none">
                <h5 class="mb-1"><i class="bi bi-paperclip me-2" style="color:var(--accent)"></i>Evidence & Suspect Info</h5>
                <p style="font-size:.83rem;color:var(--text-muted)" class="mb-3">Step 3 of 3 – Final details</p>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Suspect Information (if known)</label>
                        <textarea name="suspect_info" class="form-control" rows="3" placeholder="Username, email, phone number, profile link, IP address, or any other identifying information..."></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Evidence File (optional)</label>
                        <div class="upload-zone">
                            <i class="bi bi-cloud-upload fs-3 d-block mb-2"></i>
                            <div class="upload-label">Click or drag & drop file here</div>
                            <small style="color:var(--muted)">Images, PDF, DOC, video, ZIP — max 10MB</small>
                            <input type="file" name="evidence_file" id="evidenceFile" class="d-none" accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.txt,.mp4,.zip">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="ocrs-alert alert-info">
                            <i class="bi bi-info-circle-fill"></i>
                            <div>By submitting, you confirm this information is accurate to the best of your knowledge. False reports may result in legal consequences.</div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn-ocrs-outline btn btn-prev"><i class="bi bi-arrow-left me-1"></i> Previous</button>
                    <button type="submit" class="btn-ocrs btn"><i class="bi bi-send-fill me-1"></i> Submit Report</button>
                </div>
            </div>

        </form>
    </div>
    <?php endif; ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
