<?php
require_once 'config.php';
$pageTitle = 'Track Complaint';
$complaint = null;
$evidence = [];
$searched = false;
$error = '';

$tracking_input = sanitize($_GET['id'] ?? $_POST['tracking_id'] ?? '');

if ($tracking_input) {
    $searched = true;
    $stmt = $conn->prepare("SELECT * FROM complaints WHERE tracking_id=?");
    $stmt->bind_param('s', $tracking_input);
    $stmt->execute();
    $result = $stmt->get_result();
    $complaint = $result->fetch_assoc();

    if ($complaint) {
        $eid = (int)$complaint['id'];
        $ev = $conn->query("SELECT * FROM evidence WHERE complaint_id=$eid ORDER BY uploaded_at DESC");
        $evidence = $ev ? $ev->fetch_all(MYSQLI_ASSOC) : [];
    } else {
        $error = 'No complaint found with tracking ID: <strong>' . htmlspecialchars($tracking_input) . '</strong>';
    }
}

// Status steps mapping
$all_statuses = ['pending','under_review','investigating','resolved'];
$status_labels = ['Submitted','Under Review','Investigating','Resolved'];
$status_icons = ['bi-send','bi-eye','bi-search','bi-check2-circle'];

function getStatusStep($status) {
    $map = ['pending'=>0,'under_review'=>1,'investigating'=>2,'resolved'=>3,'closed'=>3];
    return $map[$status] ?? 0;
}

$priority_labels = ['low'=>'Low','medium'=>'Medium','high'=>'High','critical'=>'Critical'];
?>
<?php include 'includes/header.php'; ?>

<div class="page-content">
<div class="page-hero">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-2 mb-2" style="font-size:13px;color:#6e8aad;">
            <a href="index.php" style="color:#6e8aad;text-decoration:none;"><i class="bi bi-house me-1"></i>Home</a>
            <i class="bi bi-chevron-right" style="font-size:10px;"></i>
            <span>Track Complaint</span>
        </div>
        <h1 class="page-hero-title"><i class="bi bi-search me-2 text-accent"></i>Track Your Complaint</h1>
        <p class="page-hero-sub">Enter your tracking ID to check real-time case status</p>
    </div>
</div>

<div class="container-fluid px-4 py-5">
    <!-- Search form -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-7">
            <div class="cyber-card">
                <div class="card-body p-4">
                    <form method="POST" class="d-flex gap-3 align-items-end flex-wrap">
                        <div class="flex-grow-1">
                            <label class="form-label">Complaint Tracking ID</label>
                            <input type="text" name="tracking_id" id="tracking_id" class="form-control form-control-lg" 
                                   placeholder="e.g. MW-A1B2-2025-1001"
                                   value="<?php echo htmlspecialchars($tracking_input); ?>"
                                   style="font-family:var(--font-heading);font-size:1.1rem;letter-spacing:2px;"
                                   required>
                        </div>
                        <button type="submit" class="btn btn-cyber-primary btn-lg px-4">
                            <i class="bi bi-search me-2"></i>Track
                        </button>
                    </form>
                    <?php if(!$tracking_input): ?>
                    <div class="mt-3 pt-3 border-top" style="border-color:var(--cs-border) !important">
                        <div style="font-size:12px;color:#6e8aad;margin-bottom:8px"><i class="bi bi-info-circle me-1"></i>Sample tracking IDs for demo:</div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach(['MW-A1B2-2025-1001','MW-C3D4-2025-1002','MW-I9J0-2025-1005'] as $demo): ?>
                            <a href="?id=<?php echo $demo; ?>" class="badge" 
                               style="background:rgba(0,212,255,0.08);color:#00d4ff;border:1px solid rgba(0,212,255,0.2);font-size:11px;padding:5px 10px;text-decoration:none;border-radius:6px;font-family:var(--font-heading)">
                               <?php echo $demo; ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if($searched): ?>
        <?php if($error): ?>
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="text-center py-5">
                    <div style="width:80px;height:80px;background:rgba(255,77,109,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:2rem;color:#ff4d6d;">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <h4 class="text-white mb-2">Complaint Not Found</h4>
                    <p style="color:#6e8aad"><?php echo $error; ?></p>
                    <a href="report.php" class="btn btn-cyber-primary mt-2">
                        <i class="bi bi-plus me-2"></i>File New Complaint
                    </a>
                </div>
            </div>
        </div>

        <?php else: ?>
        <!-- Complaint Found -->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="tracking-result mb-4">
                    <!-- Header -->
                    <div class="tracking-header">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                            <div>
                                <div style="font-size:12px;color:#6e8aad;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px">Tracking ID</div>
                                <div class="tracking-id-badge"><?php echo $complaint['tracking_id']; ?></div>
                            </div>
                            <div class="d-flex gap-2 flex-wrap align-items-center">
                                <span class="badge-status status-<?php echo $complaint['status']; ?>">
                                    <?php echo ucwords(str_replace('_',' ',$complaint['status'])); ?>
                                </span>
                                <span class="badge-status priority-<?php echo $complaint['priority']; ?>">
                                    <?php echo $priority_labels[$complaint['priority']] ?? $complaint['priority']; ?> Priority
                                </span>
                            </div>
                        </div>

                        <!-- Timeline -->
                        <div class="tracking-timeline mt-4">
                            <?php 
                            $current_step = getStatusStep($complaint['status']);
                            foreach($all_statuses as $i => $s): 
                                $cls = $i < $current_step ? 'done' : ($i == $current_step ? 'active' : '');
                            ?>
                            <div class="timeline-step <?php echo $cls; ?>">
                                <div class="timeline-dot">
                                    <?php if($i < $current_step): ?>
                                    <i class="bi bi-check-lg"></i>
                                    <?php elseif($i == $current_step): ?>
                                    <i class="bi <?php echo $status_icons[$i]; ?>"></i>
                                    <?php else: ?>
                                    <i class="bi <?php echo $status_icons[$i]; ?>"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="timeline-label"><?php echo $status_labels[$i]; ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Details body -->
                    <div class="p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div style="background:var(--cs-bg-panel);border:1px solid var(--cs-border);border-radius:12px;padding:20px">
                                    <h6 style="font-family:var(--font-heading);color:#00d4ff;font-size:0.85rem;letter-spacing:1px;text-transform:uppercase;margin-bottom:14px">
                                        <i class="bi bi-file-earmark-text me-2"></i>Complaint Details
                                    </h6>
                                    <?php
                                    $details = [
                                        ['bi-person','Complainant', $complaint['complainant_name']],
                                        ['bi-tag','Crime Type', $complaint['crime_type']],
                                        ['bi-calendar','Incident Date', $complaint['incident_date'] ? date('d M Y', strtotime($complaint['incident_date'])) : 'Not specified'],
                                        ['bi-geo-alt','Location', $complaint['incident_location'] ?: 'Not specified'],
                                        ['bi-clock','Reported On', date('d M Y, g:i A', strtotime($complaint['created_at']))],
                                    ];
                                    foreach($details as $d): ?>
                                    <div class="d-flex gap-3 mb-3">
                                        <i class="bi <?php echo $d[0]; ?> text-accent mt-1" style="font-size:14px;flex-shrink:0;width:16px;"></i>
                                        <div>
                                            <div style="font-size:11px;color:#6e8aad;text-transform:uppercase;letter-spacing:0.5px"><?php echo $d[1]; ?></div>
                                            <div style="font-size:13.5px;color:#e8f0f8"><?php echo htmlspecialchars($d[2]); ?></div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div style="background:var(--cs-bg-panel);border:1px solid var(--cs-border);border-radius:12px;padding:20px;margin-bottom:16px">
                                    <h6 style="font-family:var(--font-heading);color:#00d4ff;font-size:0.85rem;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px">
                                        <i class="bi bi-person-exclamation me-2"></i>Investigation Status
                                    </h6>
                                    <?php if($complaint['assigned_officer']): ?>
                                    <div class="mb-2">
                                        <div style="font-size:11px;color:#6e8aad">Assigned Officer</div>
                                        <div style="color:#e8f0f8"><?php echo htmlspecialchars($complaint['assigned_officer']); ?></div>
                                    </div>
                                    <?php endif; ?>
                                    <?php if($complaint['officer_notes']): ?>
                                    <div class="mb-2">
                                        <div style="font-size:11px;color:#6e8aad;margin-bottom:4px">Officer Notes</div>
                                        <div style="font-size:13px;color:#e8f0f8;background:rgba(0,212,255,0.04);border:1px solid rgba(0,212,255,0.1);border-radius:8px;padding:10px;">
                                            <?php echo nl2br(htmlspecialchars($complaint['officer_notes'])); ?>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    <p style="font-size:13px;color:#6e8aad;font-style:italic">No notes yet. Our team is reviewing your complaint.</p>
                                    <?php endif; ?>
                                    <div class="mt-3">
                                        <div style="font-size:11px;color:#6e8aad">Last Updated</div>
                                        <div style="color:#e8f0f8"><?php echo date('d M Y, g:i A', strtotime($complaint['updated_at'])); ?></div>
                                    </div>
                                </div>

                                <!-- Evidence -->
                                <div style="background:var(--cs-bg-panel);border:1px solid var(--cs-border);border-radius:12px;padding:20px">
                                    <div class="d-flex justify-content-between align-items-center mb-12">
                                        <h6 style="font-family:var(--font-heading);color:#00d4ff;font-size:0.85rem;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px">
                                            <i class="bi bi-paperclip me-2"></i>Evidence (<?php echo count($evidence); ?>)
                                        </h6>
                                    </div>
                                    <?php if($evidence): ?>
                                    <?php foreach($evidence as $ev): ?>
                                    <div class="d-flex align-items-center gap-2 mb-2 p-2 rounded-2" style="background:rgba(0,212,255,0.04);border:1px solid rgba(0,212,255,0.08)">
                                        <i class="bi bi-file-earmark text-accent"></i>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div style="font-size:12px;color:#e8f0f8;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?php echo htmlspecialchars($ev['original_name']); ?></div>
                                            <div style="font-size:10px;color:#6e8aad"><?php echo date('d M Y', strtotime($ev['uploaded_at'])); ?></div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <p style="font-size:12px;color:#6e8aad;margin:0">No evidence uploaded yet.</p>
                                    <?php endif; ?>
                                    <a href="upload_evidence.php?tracking_id=<?php echo $complaint['tracking_id']; ?>" class="btn btn-cyber-outline btn-sm w-100 mt-2">
                                        <i class="bi bi-upload me-1"></i>Upload Evidence
                                    </a>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="col-12">
                                <div style="background:var(--cs-bg-panel);border:1px solid var(--cs-border);border-radius:12px;padding:20px">
                                    <h6 style="font-family:var(--font-heading);color:#00d4ff;font-size:0.85rem;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px">
                                        <i class="bi bi-text-paragraph me-2"></i>Description
                                    </h6>
                                    <p style="font-size:14px;color:#e8f0f8;line-height:1.7;margin:0"><?php echo nl2br(htmlspecialchars($complaint['description'])); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="upload_evidence.php?tracking_id=<?php echo $complaint['tracking_id']; ?>" class="btn btn-cyber-primary">
                        <i class="bi bi-upload me-2"></i>Add Evidence
                    </a>
                    <a href="track.php" class="btn btn-cyber-outline">
                        <i class="bi bi-search me-2"></i>Track Another
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    <?php endif; ?>

</div>
</div>

<?php include 'includes/footer.php'; ?>
