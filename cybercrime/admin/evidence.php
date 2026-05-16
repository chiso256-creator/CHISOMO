<?php
require_once '../config.php';
$pageTitle = 'Evidence Files';
if (!isAdmin()) redirect('login.php');

$evidence = $conn->query("
    SELECT e.*, c.tracking_id, c.complainant_name, c.crime_type 
    FROM evidence e 
    JOIN complaints c ON e.complaint_id = c.id 
    ORDER BY e.uploaded_at DESC
")->fetch_all(MYSQLI_ASSOC);
?>
<?php include 'includes/header.php'; ?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><i class="bi bi-paperclip me-2 text-accent"></i>Evidence Files</h1>
        <div class="admin-breadcrumb">
            <a href="dashboard.php"><i class="bi bi-house"></i></a>
            <i class="bi bi-chevron-right" style="font-size:9px"></i><span>Evidence</span>
        </div>
    </div>
    <div style="font-size:13px;color:#6e8aad"><?php echo count($evidence); ?> files total</div>
</div>

<div class="table-wrapper">
    <div class="table-responsive">
        <table class="table cyber-table mb-0">
            <thead>
                <tr>
                    <th>File</th>
                    <th>Complaint</th>
                    <th>Complainant</th>
                    <th>Type</th>
                    <th>Size</th>
                    <th>Uploaded</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($evidence)): ?>
                <tr>
                    <td colspan="7" class="text-center py-5" style="color:#6e8aad">
                        <i class="bi bi-folder-x" style="font-size:2rem;display:block;margin-bottom:8px"></i>
                        No evidence files uploaded yet.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach($evidence as $ev): 
                    $ext = strtoupper(pathinfo($ev['original_name'], PATHINFO_EXTENSION));
                    $is_image = in_array(strtolower($ext), ['jpg','jpeg','png','gif','webp']);
                ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:36px;height:36px;background:rgba(0,212,255,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#00d4ff;font-family:var(--font-heading)">
                                <?php echo $ext; ?>
                            </div>
                            <div style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:13px;color:#e8f0f8">
                                <?php echo htmlspecialchars($ev['original_name']); ?>
                            </div>
                        </div>
                    </td>
                    <td>
                        <a href="view_complaint.php?id=<?php echo $ev['complaint_id']; ?>" style="font-family:var(--font-heading);color:#00d4ff;font-size:11px;letter-spacing:1px;text-decoration:none">
                            <?php echo $ev['tracking_id']; ?>
                        </a>
                    </td>
                    <td style="font-size:13px;color:#e8f0f8"><?php echo htmlspecialchars($ev['complainant_name']); ?></td>
                    <td style="font-size:12px;color:#6e8aad"><?php echo htmlspecialchars($ev['file_type'] ?? '—'); ?></td>
                    <td style="font-size:12px;color:#6e8aad"><?php echo $ev['file_size'] ? round($ev['file_size']/1024, 1) . ' KB' : '—'; ?></td>
                    <td style="font-size:12px;color:#6e8aad"><?php echo date('d M Y', strtotime($ev['uploaded_at'])); ?></td>
                    <td>
                        <a href="../uploads/evidence/<?php echo htmlspecialchars($ev['file_name']); ?>" 
                           target="_blank" 
                           class="btn btn-sm" style="background:rgba(0,212,255,0.1);color:#00d4ff;border:1px solid rgba(0,212,255,0.2);border-radius:6px;padding:4px 10px;font-size:11px">
                            <i class="bi bi-download me-1"></i>Download
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
