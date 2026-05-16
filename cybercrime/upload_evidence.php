<?php
require_once 'config.php';
$pageTitle = 'Upload Evidence';
$error = '';
$success = '';

$prefill_tid = sanitize($_GET['tracking_id'] ?? '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tracking_id = sanitize($_POST['tracking_id'] ?? '');

    if (!$tracking_id) {
        $error = 'Please enter a tracking ID.';
    } elseif (empty($_FILES['evidence_files']['name'][0])) {
        $error = 'Please select at least one file to upload.';
    } else {
        // Verify complaint exists
        $stmt = $conn->prepare("SELECT id FROM complaints WHERE tracking_id=?");
        $stmt->bind_param('s', $tracking_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $complaint = $result->fetch_assoc();

        if (!$complaint) {
            $error = 'No complaint found with tracking ID: ' . htmlspecialchars($tracking_id);
        } else {
            $complaint_id = $complaint['id'];
            $allowed_types = ['image/jpeg','image/png','image/gif','image/webp','application/pdf',
                              'video/mp4','video/mpeg','audio/mpeg','audio/mp3',
                              'application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                              'text/plain'];
            $max_size = 10 * 1024 * 1024; // 10MB
            $uploaded = 0;
            $upload_errors = [];

            $upload_dir = __DIR__ . '/uploads/evidence/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

            foreach ($_FILES['evidence_files']['name'] as $i => $name) {
                if (!$name) continue;
                $tmp   = $_FILES['evidence_files']['tmp_name'][$i];
                $type  = $_FILES['evidence_files']['type'][$i];
                $size  = $_FILES['evidence_files']['size'][$i];
                $err   = $_FILES['evidence_files']['error'][$i];

                if ($err !== UPLOAD_ERR_OK) { $upload_errors[] = "Upload error for $name"; continue; }
                if ($size > $max_size) { $upload_errors[] = "$name exceeds 10MB limit"; continue; }
                if (!in_array($type, $allowed_types)) { $upload_errors[] = "$name: file type not allowed"; continue; }

                $ext = pathinfo($name, PATHINFO_EXTENSION);
                $new_name = 'ev_' . $complaint_id . '_' . uniqid() . '.' . $ext;
                $dest = $upload_dir . $new_name;

                if (move_uploaded_file($tmp, $dest)) {
                    $orig = $conn->real_escape_string($name);
                    $nname = $conn->real_escape_string($new_name);
                    $ftype = $conn->real_escape_string($type);
                    $conn->query("INSERT INTO evidence (complaint_id, tracking_id, file_name, original_name, file_type, file_size) 
                                  VALUES ($complaint_id, '$tracking_id', '$nname', '$orig', '$ftype', $size)");
                    $uploaded++;
                }
            }

            if ($uploaded > 0) {
                $success = "$uploaded file(s) uploaded successfully for complaint $tracking_id.";
            }
            if ($upload_errors) {
                $error = implode('<br>', $upload_errors);
            }
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="page-content">
<div class="page-hero">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-2 mb-2" style="font-size:13px;color:#6e8aad;">
            <a href="index.php" style="color:#6e8aad;text-decoration:none;"><i class="bi bi-house me-1"></i>Home</a>
            <i class="bi bi-chevron-right" style="font-size:10px;"></i>
            <span>Upload Evidence</span>
        </div>
        <h1 class="page-hero-title"><i class="bi bi-upload me-2 text-accent"></i>Upload Evidence</h1>
        <p class="page-hero-sub">Submit digital evidence files to support your complaint</p>
    </div>
</div>

<div class="container-fluid px-4 py-5">
    <div class="row g-4">
        <div class="col-lg-8">

            <?php if($success): ?>
            <div class="alert alert-success mb-4" data-auto-dismiss>
                <i class="bi bi-check-circle-fill"></i> <div><?php echo $success; ?></div>
            </div>
            <?php endif; ?>

            <?php if($error): ?>
            <div class="alert alert-danger mb-4">
                <i class="bi bi-exclamation-circle-fill"></i> <div><?php echo $error; ?></div>
            </div>
            <?php endif; ?>

            <div class="cyber-card">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>

                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="bi bi-hash"></i> Complaint Reference
                            </div>
                            <div>
                                <label class="form-label">Tracking ID <span style="color:#ff4d6d">*</span></label>
                                <input type="text" name="tracking_id" id="tracking_id" class="form-control" 
                                       placeholder="e.g. MW-A1B2-2025-1001"
                                       value="<?php echo htmlspecialchars($_POST['tracking_id'] ?? $prefill_tid); ?>"
                                       style="font-family:var(--font-heading);letter-spacing:2px;font-size:1rem;"
                                       required>
                                <div style="font-size:12px;color:#6e8aad;margin-top:4px">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Enter the tracking ID you received when you submitted your complaint.
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="bi bi-files"></i> Evidence Files
                            </div>

                            <div class="upload-zone" id="uploadZone">
                                <div class="upload-icon">
                                    <i class="bi bi-cloud-upload"></i>
                                </div>
                                <h5 class="text-white mb-1" style="font-family:var(--font-heading);">Drag & Drop Files Here</h5>
                                <p class="text-cs-muted small mb-3">or click to browse your files</p>
                                <input type="file" name="evidence_files[]" id="evidence_files" multiple 
                                       accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.mp4,.mp3,.doc,.docx,.txt"
                                       style="display:none" required>
                                <button type="button" class="btn btn-cyber-outline btn-sm px-3" 
                                        onclick="document.getElementById('evidence_files').click()">
                                    <i class="bi bi-folder2-open me-1"></i>Browse Files
                                </button>
                                <div style="font-size:11px;color:#3a5a7a;margin-top:12px">
                                    Max 10MB per file · JPG, PNG, PDF, MP4, MP3, DOC, TXT
                                </div>
                            </div>

                            <div id="fileList" style="display:none;margin-top:12px"></div>
                        </div>

                        <button type="submit" class="btn btn-cyber-primary btn-lg w-100">
                            <i class="bi bi-upload me-2"></i>Upload Evidence Files
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="cyber-card mb-4">
                <div class="card-body">
                    <h6 style="font-family:var(--font-heading);color:#fff;font-size:1rem;letter-spacing:1px;margin-bottom:16px">
                        <i class="bi bi-info-circle text-accent me-2"></i>ACCEPTED FILES
                    </h6>
                    <?php
                    $file_types = [
                        ['bi-image','Images','JPG, PNG, GIF, WEBP','Screenshots, photos'],
                        ['bi-file-pdf','Documents','PDF, DOC, DOCX, TXT','Reports, logs, agreements'],
                        ['bi-camera-video','Video','MP4, MPEG','Screen recordings, CCTV'],
                        ['bi-music-note','Audio','MP3, WAV','Voice notes, recordings'],
                    ];
                    foreach($file_types as $ft): ?>
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <div style="width:36px;height:36px;background:rgba(0,212,255,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1rem;color:#00d4ff;flex-shrink:0;">
                            <i class="bi <?php echo $ft[0]; ?>"></i>
                        </div>
                        <div>
                            <div style="font-size:13px;font-weight:600;color:#e8f0f8"><?php echo $ft[1]; ?> <span style="color:#6e8aad;font-weight:400;font-size:11px"><?php echo $ft[2]; ?></span></div>
                            <div style="font-size:11px;color:#6e8aad"><?php echo $ft[3]; ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="cyber-card">
                <div class="card-body">
                    <h6 style="font-family:var(--font-heading);color:#fff;font-size:1rem;letter-spacing:1px;margin-bottom:12px">
                        <i class="bi bi-shield-check text-success me-2"></i>SECURITY NOTICE
                    </h6>
                    <p style="font-size:13px;color:#6e8aad;line-height:1.6;margin:0">
                        All uploaded files are encrypted and stored securely. Only authorized cybercrime investigators have access to your evidence. 
                        Files are used exclusively for case investigation purposes.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
