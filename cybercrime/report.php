<?php
require_once 'config.php';
$pageTitle = 'Report Cybercrime';
$error = '';
$success = '';
$tracking_id = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = sanitize($_POST['complainant_name'] ?? '');
    $email    = sanitize($_POST['complainant_email'] ?? '');
    $phone    = sanitize($_POST['complainant_phone'] ?? '');
    $crime    = sanitize($_POST['crime_type'] ?? '');
    $inc_date = sanitize($_POST['incident_date'] ?? '');
    $location = sanitize($_POST['incident_location'] ?? '');
    $suspect  = sanitize($_POST['suspect_name'] ?? '');
    $suspect_c= sanitize($_POST['suspect_contact'] ?? '');
    $desc     = sanitize($_POST['description'] ?? '');
    $user_id  = isLoggedIn() ? (int)$_SESSION['user_id'] : 'NULL';

    if (!$name || !$email || !$crime || !$desc) {
        $error = 'Please fill in all required fields (Name, Email, Crime Type, Description).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($desc) < 30) {
        $error = 'Please provide a more detailed description (at least 30 characters).';
    } else {
        $tid = generateTrackingId();
        $uid_val = isLoggedIn() ? (int)$_SESSION['user_id'] : 'NULL';

        $stmt = $conn->prepare("INSERT INTO complaints 
            (tracking_id, user_id, complainant_name, complainant_email, complainant_phone, crime_type, incident_date, incident_location, suspect_name, suspect_contact, description) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $inc_date_val = $inc_date ?: null;
        
        if (isLoggedIn()) {
            $uid_int = (int)$_SESSION['user_id'];
            $stmt->bind_param('sissssssss', 
                // Note: need to handle nullable int differently
                $tid, $uid_int, $name, $email, $phone, $crime, $inc_date_val, $location, $suspect, $suspect_c, $desc);
        } else {
            $stmt = $conn->prepare("INSERT INTO complaints 
                (tracking_id, complainant_name, complainant_email, complainant_phone, crime_type, incident_date, incident_location, suspect_name, suspect_contact, description) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('ssssssssss', $tid, $name, $email, $phone, $crime, $inc_date_val, $location, $suspect, $suspect_c, $desc);
        }

        if ($stmt->execute()) {
            $tracking_id = $tid;
            $success = true;
        } else {
            $error = 'Failed to submit complaint. Please try again. Error: ' . $conn->error;
        }
    }
}

$crime_types = [
    'Online Fraud', 'Identity Theft', 'Cyberbullying / Harassment', 'Phishing',
    'Sextortion / Non-consensual Images', 'Hacking / Unauthorized Access',
    'Malware / Ransomware', 'Social Media Impersonation', 'Mobile Money Fraud',
    'Online Scam', 'Cyber Espionage', 'Data Breach', 'Other'
];
?>
<?php include 'includes/header.php'; ?>

<div class="page-content">
<div class="page-hero">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-2 mb-2" style="font-size:13px;color:#6e8aad;">
            <a href="index.php" style="color:#6e8aad;text-decoration:none;"><i class="bi bi-house me-1"></i>Home</a>
            <i class="bi bi-chevron-right" style="font-size:10px;"></i>
            <span>Report Cybercrime</span>
        </div>
        <h1 class="page-hero-title"><i class="bi bi-exclamation-triangle me-2" style="color:#ff4d6d"></i>Report Cybercrime</h1>
        <p class="page-hero-sub">File an official complaint with the Malawi Cybercrime Unit</p>
    </div>
</div>

<div class="container-fluid px-4 py-5">
    <div class="row g-4">
        <!-- Form -->
        <div class="col-lg-8">

            <?php if($success && $tracking_id): ?>
            <!-- Success state -->
            <div class="cyber-card p-0 overflow-hidden">
                <div style="background:linear-gradient(135deg,rgba(0,212,170,0.15),rgba(0,212,255,0.08));border-bottom:1px solid rgba(0,212,170,0.2);padding:32px;">
                    <div style="width:72px;height:72px;background:rgba(0,212,170,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;margin-bottom:20px;">
                        <i class="bi bi-check-lg" style="font-size:2rem;color:#00d4aa;"></i>
                    </div>
                    <h3 class="text-white fw-bold mb-2" style="font-family:var(--font-heading);">Complaint Submitted Successfully</h3>
                    <p class="text-cs-muted mb-4">Your complaint has been received and assigned to our cybercrime unit.</p>
                    <div class="mb-2" style="font-size:12px;color:#6e8aad;text-transform:uppercase;letter-spacing:1px;">Your Tracking ID</div>
                    <div class="tracking-id-badge"><?php echo $tracking_id; ?></div>
                    <p class="mt-3" style="font-size:13px;color:#6e8aad">
                        <i class="bi bi-info-circle me-1"></i>
                        Save this ID to track your complaint status. A confirmation will also be sent to your email.
                    </p>
                </div>
                <div class="p-4 d-flex flex-wrap gap-3">
                    <a href="track.php?id=<?php echo $tracking_id; ?>" class="btn btn-cyber-primary">
                        <i class="bi bi-search me-2"></i>Track This Complaint
                    </a>
                    <a href="upload_evidence.php?tracking_id=<?php echo $tracking_id; ?>" class="btn btn-cyber-outline">
                        <i class="bi bi-upload me-2"></i>Upload Evidence
                    </a>
                    <a href="report.php" class="btn" style="color:#6e8aad;background:transparent;border:1px solid #1a3a5c">
                        <i class="bi bi-plus me-2"></i>New Complaint
                    </a>
                </div>
            </div>
            <?php else: ?>

            <?php if($error): ?>
            <div class="alert alert-danger mb-4" data-auto-dismiss>
                <i class="bi bi-exclamation-circle-fill"></i> <div><?php echo $error; ?></div>
            </div>
            <?php endif; ?>

            <form method="POST" class="needs-validation" novalidate>

                <!-- Complainant Info -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-person-badge"></i> Your Information
                    </div>
                    <?php if(isLoggedIn()): ?>
                    <div class="alert alert-info mb-3" style="font-size:13px;">
                        <i class="bi bi-person-check-fill"></i>
                        <div>Reporting as <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong> (<?php echo htmlspecialchars($_SESSION['user_email']); ?>)</div>
                    </div>
                    <input type="hidden" name="complainant_name" value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>">
                    <input type="hidden" name="complainant_email" value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>">
                    <?php else: ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name <span style="color:#ff4d6d">*</span></label>
                            <input type="text" name="complainant_name" class="form-control" placeholder="Your full name"
                                   value="<?php echo htmlspecialchars($_POST['complainant_name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address <span style="color:#ff4d6d">*</span></label>
                            <input type="email" name="complainant_email" class="form-control" placeholder="your@email.com"
                                   value="<?php echo htmlspecialchars($_POST['complainant_email'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="complainant_phone" class="form-control" placeholder="+265 9XX XXX XXX"
                                   value="<?php echo htmlspecialchars($_POST['complainant_phone'] ?? ''); ?>">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Incident Details -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-file-earmark-text"></i> Incident Details
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Crime Type <span style="color:#ff4d6d">*</span></label>
                            <select name="crime_type" class="form-select" required>
                                <option value="">Select crime type...</option>
                                <?php foreach($crime_types as $ct): ?>
                                <option value="<?php echo $ct; ?>" <?php echo (($_POST['crime_type'] ?? '') == $ct) ? 'selected' : ''; ?>>
                                    <?php echo $ct; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Incident Date</label>
                            <input type="date" name="incident_date" class="form-control"
                                   value="<?php echo htmlspecialchars($_POST['incident_date'] ?? ''); ?>"
                                   max="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Incident Location / Platform</label>
                            <input type="text" name="incident_location" class="form-control" 
                                   placeholder="e.g. Facebook, WhatsApp, Lilongwe, or website URL"
                                   value="<?php echo htmlspecialchars($_POST['incident_location'] ?? ''); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description <span style="color:#ff4d6d">*</span></label>
                            <textarea name="description" class="form-control" rows="6" 
                                      placeholder="Describe in detail what happened, when it started, how it occurred, financial losses, and any other relevant information..."
                                      required minlength="30"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                            <div style="font-size:11px;color:#6e8aad;margin-top:4px">Minimum 30 characters. Include as much detail as possible.</div>
                        </div>
                    </div>
                </div>

                <!-- Suspect Info -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-person-exclamation"></i> Suspect Information
                        <span style="font-size:11px;color:#6e8aad;font-weight:400;text-transform:none;letter-spacing:0;margin-left:4px">(if known)</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Suspect Name / Username</label>
                            <input type="text" name="suspect_name" class="form-control" 
                                   placeholder="Full name or online username"
                                   value="<?php echo htmlspecialchars($_POST['suspect_name'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Suspect Contact / Profile URL</label>
                            <input type="text" name="suspect_contact" class="form-control" 
                                   placeholder="Phone number or profile link"
                                   value="<?php echo htmlspecialchars($_POST['suspect_contact'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <button type="submit" class="btn btn-cyber-primary btn-lg px-5">
                        <i class="bi bi-send me-2"></i>Submit Complaint
                    </button>
                    <a href="index.php" class="btn btn-lg" style="color:#6e8aad;background:transparent;border:1px solid #1a3a5c">
                        Cancel
                    </a>
                </div>
            </form>
            <?php endif; ?>

        </div>

        <!-- Sidebar tips -->
        <div class="col-lg-4">
            <div class="cyber-card mb-4">
                <div class="card-body">
                    <h6 style="font-family:var(--font-heading);color:#fff;font-size:1rem;letter-spacing:1px;margin-bottom:16px">
                        <i class="bi bi-lightbulb text-warning me-2"></i>REPORTING TIPS
                    </h6>
                    <div class="d-flex flex-column gap-3">
                        <?php
                        $tips = [
                            ['bi-camera','Include screenshots','Take screenshots of messages, transactions, or suspicious activity.'],
                            ['bi-clock-history','Note exact dates','Record when each incident occurred as precisely as possible.'],
                            ['bi-person-vcard','Preserve suspect info','Save usernames, phone numbers, and profile links.'],
                            ['bi-cash-stack','Record financial loss','Note exact amounts lost and transaction references.'],
                            ['bi-shield-check','Your data is safe','All information is encrypted and handled confidentially.'],
                        ];
                        foreach($tips as $t): ?>
                        <div class="d-flex gap-3 align-items-start">
                            <div style="width:32px;height:32px;background:rgba(0,212,255,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px;color:#00d4ff;flex-shrink:0;">
                                <i class="bi <?php echo $t[0]; ?>"></i>
                            </div>
                            <div>
                                <div style="font-size:13px;font-weight:600;color:#e8f0f8;margin-bottom:2px"><?php echo $t[1]; ?></div>
                                <div style="font-size:12px;color:#6e8aad"><?php echo $t[2]; ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="cyber-card">
                <div class="card-body">
                    <h6 style="font-family:var(--font-heading);color:#ff4d6d;font-size:1rem;letter-spacing:1px;margin-bottom:12px">
                        <i class="bi bi-telephone me-2"></i>NEED IMMEDIATE HELP?
                    </h6>
                    <p style="font-size:13px;color:#6e8aad;margin-bottom:12px">Call our 24/7 emergency cybercrime hotline:</p>
                    <div style="font-family:var(--font-heading);font-size:1.5rem;font-weight:700;color:#fff;margin-bottom:8px">+265 01 788 888</div>
                    <div style="font-size:12px;color:#6e8aad">Available 24 hours, 7 days a week</div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
