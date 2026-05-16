<?php
require_once 'config.php';
$pageTitle = 'My Dashboard';
if (!isLoggedIn()) redirect('login.php');

$uid = (int)$_SESSION['user_id'];

// Get user details
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param('i', $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Stats
$stats = [];
$r = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE user_id=$uid"); $stats['total'] = $r->fetch_assoc()['c'];
$r = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE user_id=$uid AND status='resolved'"); $stats['resolved'] = $r->fetch_assoc()['c'];
$r = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE user_id=$uid AND status IN('pending','under_review','investigating')"); $stats['active'] = $r->fetch_assoc()['c'];

// Complaints
$complaints = $conn->query("SELECT * FROM complaints WHERE user_id=$uid ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<?php include 'includes/header.php'; ?>

<div class="page-content">
<div class="page-hero">
    <div class="container-fluid px-4">
        <h1 class="page-hero-title">
            <i class="bi bi-grid me-2 text-accent"></i>My Dashboard
        </h1>
        <p class="page-hero-sub">Manage and track all your cybercrime complaints</p>
    </div>
</div>

<div class="container-fluid px-4 py-4">
    <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="dash-sidebar">
                <div class="dash-user-info">
                    <div class="dash-avatar"><?php echo strtoupper(substr($user['full_name'], 0, 1)); ?></div>
                    <div class="text-white fw-600 mb-1"><?php echo htmlspecialchars($user['full_name']); ?></div>
                    <div style="font-size:12px;color:#6e8aad"><?php echo htmlspecialchars($user['email']); ?></div>
                    <div class="mt-2">
                        <span class="badge-status status-resolved">
                            <i class="bi bi-check-circle me-1"></i>Verified Account
                        </span>
                    </div>
                </div>

                <a href="dashboard.php" class="dash-nav-link active">
                    <i class="bi bi-grid"></i> My Complaints
                </a>
                <a href="report.php" class="dash-nav-link">
                    <i class="bi bi-plus-circle"></i> New Complaint
                </a>
                <a href="track.php" class="dash-nav-link">
                    <i class="bi bi-search"></i> Track Complaint
                </a>
                <a href="upload_evidence.php" class="dash-nav-link">
                    <i class="bi bi-upload"></i> Upload Evidence
                </a>
                <hr style="border-color:var(--cs-border);margin:12px 0">
                <a href="logout.php" class="dash-nav-link" style="color:#ff4d6d80">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>

        <!-- Main -->
        <div class="col-lg-9">
            <!-- Stats row -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="stat-icon stat-icon-blue"><i class="bi bi-folder2-open"></i></div>
                        </div>
                        <div class="stat-value" data-count="<?php echo $stats['total']; ?>"><?php echo $stats['total']; ?></div>
                        <div class="stat-label">Total Complaints</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="stat-icon stat-icon-orange"><i class="bi bi-hourglass-split"></i></div>
                        </div>
                        <div class="stat-value" data-count="<?php echo $stats['active']; ?>"><?php echo $stats['active']; ?></div>
                        <div class="stat-label">Active Cases</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="stat-icon stat-icon-green"><i class="bi bi-check2-all"></i></div>
                        </div>
                        <div class="stat-value" data-count="<?php echo $stats['resolved']; ?>"><?php echo $stats['resolved']; ?></div>
                        <div class="stat-label">Resolved</div>
                    </div>
                </div>
            </div>

            <!-- Complaints table -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="text-white mb-0" style="font-family:var(--font-heading)">
                    <i class="bi bi-list-ul me-2 text-accent"></i>My Complaints
                </h5>
                <a href="report.php" class="btn btn-cyber-primary btn-sm px-3">
                    <i class="bi bi-plus me-1"></i>New Complaint
                </a>
            </div>

            <?php if(empty($complaints)): ?>
            <div class="cyber-card">
                <div class="card-body text-center py-5">
                    <div style="width:72px;height:72px;background:rgba(0,212,255,0.08);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:2rem;color:#00d4ff;">
                        <i class="bi bi-folder-x"></i>
                    </div>
                    <h5 class="text-white mb-2">No Complaints Yet</h5>
                    <p class="text-cs-muted mb-4">You haven't filed any complaints. Report a cybercrime to get started.</p>
                    <a href="report.php" class="btn btn-cyber-primary">
                        <i class="bi bi-exclamation-triangle me-2"></i>Report a Cybercrime
                    </a>
                </div>
            </div>

            <?php else: ?>
            <div class="table-wrapper">
                <div class="table-responsive">
                    <table class="table cyber-table mb-0">
                        <thead>
                            <tr>
                                <th>Tracking ID</th>
                                <th>Crime Type</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($complaints as $c): ?>
                            <tr>
                                <td>
                                    <span style="font-family:var(--font-heading);color:#00d4ff;font-size:12px;letter-spacing:1px">
                                        <?php echo $c['tracking_id']; ?>
                                    </span>
                                </td>
                                <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                                    <?php echo htmlspecialchars($c['crime_type']); ?>
                                </td>
                                <td style="font-size:13px;color:#6e8aad">
                                    <?php echo date('d M Y', strtotime($c['created_at'])); ?>
                                </td>
                                <td>
                                    <span class="badge-status status-<?php echo $c['status']; ?>">
                                        <?php echo ucwords(str_replace('_',' ',$c['status'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge-status priority-<?php echo $c['priority']; ?>">
                                        <?php echo ucfirst($c['priority']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="track.php?id=<?php echo $c['tracking_id']; ?>" 
                                           class="btn btn-sm" style="background:rgba(0,212,255,0.1);color:#00d4ff;border:1px solid rgba(0,212,255,0.2);border-radius:6px;padding:4px 10px;font-size:12px">
                                            <i class="bi bi-eye me-1"></i>View
                                        </a>
                                        <a href="upload_evidence.php?tracking_id=<?php echo $c['tracking_id']; ?>"
                                           class="btn btn-sm" style="background:rgba(0,212,170,0.1);color:#00d4aa;border:1px solid rgba(0,212,170,0.2);border-radius:6px;padding:4px 10px;font-size:12px">
                                            <i class="bi bi-upload me-1"></i>Evidence
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
