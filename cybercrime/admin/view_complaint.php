<?php
require_once '../config.php';
$pageTitle = 'View Complaint';
if (!isAdmin()) redirect('login.php');

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('complaints.php');

$complaint = $conn->query("SELECT * FROM complaints WHERE id=$id")->fetch_assoc();
if (!$complaint) redirect('complaints.php');

$evidence = $conn->query("SELECT * FROM evidence WHERE complaint_id=$id ORDER BY uploaded_at DESC")->fetch_all(MYSQLI_ASSOC);

$success = '';
$error   = '';

// Handle status/notes update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_status   = sanitize($_POST['status'] ?? '');
    $new_priority = sanitize($_POST['priority'] ?? '');
    $officer      = sanitize($_POST['assigned_officer'] ?? '');
    $notes        = sanitize($_POST['officer_notes'] ?? '');

    $valid_statuses = ['pending','under_review','investigating','resolved','closed'];
    $valid_priorities = ['low','medium','high','critical'];

    if (!in_array($new_status, $valid_statuses) || !in_array($new_priority, $valid_priorities)) {
        $error = 'Invalid status or priority value.';
    } else {
        $stmt = $conn->prepare("UPDATE complaints SET status=?, priority=?, assigned_officer=?, officer_notes=?, updated_at=NOW() WHERE id=?");
        $stmt->bind_param('ssssi', $new_status, $new_priority, $officer, $notes, $id);
        if ($stmt->execute()) {
            $success = 'Complaint updated successfully.';
            $complaint = $conn->query("SELECT * FROM complaints WHERE id=$id")->fetch_assoc();
        } else {
            $error = 'Update failed: ' . $conn->error;
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><i class="bi bi-file-earmark-text me-2 text-accent"></i>Complaint Details</h1>
        <div class="admin-breadcrumb">
            <a href="dashboard.php"><i class="bi bi-house"></i></a>
            <i class="bi bi-chevron-right" style="font-size:9px"></i>
            <a href="complaints.php">Complaints</a>
            <i class="bi bi-chevron-right" style="font-size:9px"></i>
            <span style="color:#00d4ff;font-family:var(--font-heading)"><?php echo $complaint['tracking_id']; ?></span>
        </div>
    </div>
    <div class="d-flex gap-2">
        <span class="badge-status status-<?php echo $complaint['status']; ?>">
            <?php echo ucwords(str_replace('_',' ',$complaint['status'])); ?>
        </span>
        <span class="badge-status priority-<?php echo $complaint['priority']; ?>">
            <?php echo ucfirst($complaint['priority']); ?> Priority
        </span>
    </div>
</div>

<?php if($success): ?>
<div class="alert alert-success mb-4" data-auto-dismiss><i class="bi bi-check-circle-fill me-2"></i><?php echo $success; ?></div>
<?php endif; ?>
<?php if($error): ?>
<div class="alert alert-danger mb-4"><i class="bi bi-exclamation-circle-fill me-2"></i><?php echo $error; ?></div>
<?php endif; ?>

<div class="row g-4">
    <!-- Left: Complaint info -->
    <div class="col-lg-7">

        <!-- Tracking badge -->
        <div class="mb-4 p-3 rounded-3 d-flex align-items-center gap-3" style="background:rgba(0,212,255,0.05);border:1px solid rgba(0,212,255,0.15)">
            <i class="bi bi-qr-code-scan text-accent" style="font-size:1.5rem"></i>
            <div>
                <div style="font-size:11px;color:#6e8aad;text-transform:uppercase;letter-spacing:1px">Tracking ID</div>
                <div style="font-family:var(--font-heading);font-size:1.2rem;font-weight:700;color:#00d4ff;letter-spacing:2px">
                    <?php echo $complaint['tracking_id']; ?>
                </div>
            </div>
        </div>

        <!-- Complainant info -->
        <div class="detail-section mb-3">
            <h6 style="font-family:var(--font-heading);color:#00d4ff;font-size:0.85rem;letter-spacing:1px;text-transform:uppercase;margin-bottom:16px">
                <i class="bi bi-person-badge me-2"></i>Complainant Information
            </h6>
            <div class="row g-3">
                <?php
                $fields = [
                    ['Name', $complaint['complainant_name']],
                    ['Email', $complaint['complainant_email']],
                    ['Phone', $complaint['complainant_phone'] ?: 'Not provided'],
                    ['Reported', date('d M Y, g:i A', strtotime($complaint['created_at']))],
                ];
                foreach($fields as $f): ?>
                <div class="col-md-6">
                    <div class="detail-label"><?php echo $f[0]; ?></div>
                    <div class="detail-value"><?php echo htmlspecialchars($f[1]); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Incident details -->
        <div class="detail-section mb-3">
            <h6 style="font-family:var(--font-heading);color:#00d4ff;font-size:0.85rem;letter-spacing:1px;text-transform:uppercase;margin-bottom:16px">
                <i class="bi bi-file-earmark-text me-2"></i>Incident Details
            </h6>
            <div class="row g-3 mb-3">
                <?php
                $inc_fields = [
                    ['Crime Type', $complaint['crime_type']],
                    ['Incident Date', $complaint['incident_date'] ? date('d M Y', strtotime($complaint['incident_date'])) : 'Not specified'],
                    ['Location / Platform', $complaint['incident_location'] ?: 'Not specified'],
                    ['Last Updated', date('d M Y, g:i A', strtotime($complaint['updated_at']))],
                ];
                foreach($inc_fields as $f): ?>
                <div class="col-md-6">
                    <div class="detail-label"><?php echo $f[0]; ?></div>
                    <div class="detail-value"><?php echo htmlspecialchars($f[1]); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <div>
                <div class="detail-label mb-2">Description</div>
                <div style="background:rgba(0,212,255,0.03);border:1px solid rgba(0,212,255,0.1);border-radius:10px;padding:14px;font-size:14px;color:#e8f0f8;line-height:1.7">
                    <?php echo nl2br(htmlspecialchars($complaint['description'])); ?>
                </div>
            </div>
        </div>

        <!-- Suspect -->
        <?php if($complaint['suspect_name'] || $complaint['suspect_contact']): ?>
        <div class="detail-section mb-3">
            <h6 style="font-family:var(--font-heading);color:#f5a623;font-size:0.85rem;letter-spacing:1px;text-transform:uppercase;margin-bottom:16px">
                <i class="bi bi-person-exclamation me-2"></i>Suspect Information
            </h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="detail-label">Name / Username</div>
                    <div class="detail-value"><?php echo htmlspecialchars($complaint['suspect_name'] ?: '—'); ?></div>
                </div>
                <div class="col-md-6">
                    <div class="detail-label">Contact / Profile URL</div>
                    <div class="detail-value"><?php echo htmlspecialchars($complaint['suspect_contact'] ?: '—'); ?></div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Evidence -->
        <div class="detail-section">
            <h6 style="font-family:var(--font-heading);color:#00d4ff;font-size:0.85rem;letter-spacing:1px;text-transform:uppercase;margin-bottom:16px">
                <i class="bi bi-paperclip me-2"></i>Evidence Files (<?php echo count($evidence); ?>)
            </h6>
            <?php if($evidence): ?>
            <div class="d-flex flex-column gap-2">
                <?php foreach($evidence as $ev): ?>
                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:rgba(0,212,255,0.04);border:1px solid rgba(0,212,255,0.1)">
                    <div style="width:40px;height:40px;background:rgba(0,212,255,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#00d4ff;font-family:var(--font-heading)">
                        <?php echo strtoupper(pathinfo($ev['original_name'], PATHINFO_EXTENSION)); ?>
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-size:13px;color:#e8f0f8"><?php echo htmlspecialchars($ev['original_name']); ?></div>
                        <div style="font-size:11px;color:#6e8aad">
                            <?php echo round($ev['file_size']/1024, 1); ?> KB &middot; 
                            <?php echo date('d M Y', strtotime($ev['uploaded_at'])); ?>
                        </div>
                    </div>
                    <a href="../uploads/evidence/<?php echo htmlspecialchars($ev['file_name']); ?>" 
                       target="_blank" class="btn btn-sm" 
                       style="background:rgba(0,212,255,0.1);color:#00d4ff;border:1px solid rgba(0,212,255,0.2);border-radius:6px;font-size:12px;padding:4px 12px">
                        <i class="bi bi-download me-1"></i>View
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p style="font-size:13px;color:#6e8aad;font-style:italic">No evidence uploaded for this complaint.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right: Update panel -->
    <div class="col-lg-5">
        <div class="cyber-card" style="position:sticky;top:80px">
            <div class="card-body">
                <h5 style="font-family:var(--font-heading);color:#fff;font-size:1rem;letter-spacing:1px;text-transform:uppercase;margin-bottom:20px;padding-bottom:14px;border-bottom:1px solid var(--cs-border)">
                    <i class="bi bi-pencil-square me-2 text-accent"></i>Update Case
                </h5>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Case Status</label>
                        <select name="status" class="form-select">
                            <?php foreach(['pending','under_review','investigating','resolved','closed'] as $s): ?>
                            <option value="<?php echo $s; ?>" <?php echo $complaint['status']==$s?'selected':''; ?>>
                                <?php echo ucwords(str_replace('_',' ',$s)); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Priority Level</label>
                        <select name="priority" class="form-select">
                            <?php foreach(['low','medium','high','critical'] as $p): ?>
                            <option value="<?php echo $p; ?>" <?php echo $complaint['priority']==$p?'selected':''; ?>>
                                <?php echo ucfirst($p); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Assigned Officer</label>
                        <input type="text" name="assigned_officer" class="form-control" 
                               placeholder="Officer name"
                               value="<?php echo htmlspecialchars($complaint['assigned_officer'] ?? ''); ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Officer Notes / Updates</label>
                        <textarea name="officer_notes" class="form-control" rows="5" 
                                  placeholder="Add investigation notes, updates, or findings for the complainant..."><?php echo htmlspecialchars($complaint['officer_notes'] ?? ''); ?></textarea>
                        <div style="font-size:11px;color:#6e8aad;margin-top:4px">These notes are visible to the complainant when tracking.</div>
                    </div>

                    <button type="submit" class="btn btn-cyber-primary w-100 py-3">
                        <i class="bi bi-check2 me-2"></i>Save Changes
                    </button>
                </form>

                <div class="mt-3 d-flex gap-2">
                    <a href="complaints.php" class="btn w-100" style="background:rgba(0,212,255,0.06);border:1px solid rgba(0,212,255,0.15);color:#6e8aad;font-size:13px;border-radius:8px">
                        <i class="bi bi-arrow-left me-1"></i>Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
