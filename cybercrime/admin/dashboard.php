<?php
require_once '../config.php';
$pageTitle = 'Dashboard';
if (!isAdmin()) redirect('login.php');

// Stats
$stats = [];
$stats['total']       = $conn->query("SELECT COUNT(*) as c FROM complaints")->fetch_assoc()['c'];
$stats['pending']     = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE status='pending'")->fetch_assoc()['c'];
$stats['active']      = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE status IN('under_review','investigating')")->fetch_assoc()['c'];
$stats['resolved']    = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE status='resolved'")->fetch_assoc()['c'];
$stats['users']       = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$stats['evidence']    = $conn->query("SELECT COUNT(*) as c FROM evidence")->fetch_assoc()['c'];
$stats['critical']    = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE priority='critical' AND status!='resolved'")->fetch_assoc()['c'];
$stats['today']       = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'];

// Recent complaints
$recent = $conn->query("SELECT * FROM complaints ORDER BY created_at DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);

// Crime type breakdown
$crime_data = $conn->query("SELECT crime_type, COUNT(*) as cnt FROM complaints GROUP BY crime_type ORDER BY cnt DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);
?>
<?php include 'includes/header.php'; ?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><i class="bi bi-speedometer2 me-2 text-accent"></i>Dashboard</h1>
        <div class="admin-breadcrumb">
            <i class="bi bi-house"></i> <span>Admin</span> <i class="bi bi-chevron-right" style="font-size:9px"></i> <span>Dashboard</span>
        </div>
    </div>
    <div class="d-flex gap-2">
        <span style="font-size:12px;color:#6e8aad;display:flex;align-items:center;gap:4px">
            <i class="bi bi-calendar3"></i> <?php echo date('l, d F Y'); ?>
        </span>
    </div>
</div>

<!-- Top Stats -->
<div class="row g-3 mb-4">
    <?php
    $top_stats = [
        ['total','bi-folder2-open','stat-icon-blue','Total Complaints',$stats['total'],'All time'],
        ['pending','bi-clock-history','stat-icon-orange','Pending Review',$stats['pending'],'Needs attention'],
        ['active','bi-search','stat-icon-blue','Investigating',$stats['active'],'Active cases'],
        ['resolved','bi-check2-all','stat-icon-green','Resolved',$stats['resolved'],'Closed cases'],
        ['critical','bi-exclamation-octagon','stat-icon-red','Critical Priority',$stats['critical'],'Urgent cases'],
        ['today','bi-calendar-day','stat-icon-blue','Today\'s Reports',$stats['today'],'New today'],
        ['users','bi-people','stat-icon-green','Registered Users',$stats['users'],'Total users'],
        ['evidence','bi-paperclip','stat-icon-orange','Evidence Files',$stats['evidence'],'Uploaded'],
    ];
    foreach($top_stats as $s): ?>
    <div class="col-xl-3 col-md-4 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon <?php echo $s[2]; ?>">
                    <i class="bi <?php echo $s[1]; ?>"></i>
                </div>
                <?php if($s[0]=='pending' && $stats['pending']>0): ?>
                <span style="background:rgba(245,166,35,0.15);color:#f5a623;border-radius:8px;padding:2px 8px;font-size:10px;font-weight:700">REVIEW</span>
                <?php endif; ?>
                <?php if($s[0]=='critical' && $stats['critical']>0): ?>
                <span style="background:rgba(255,45,85,0.15);color:#ff2d55;border-radius:8px;padding:2px 8px;font-size:10px;font-weight:700">URGENT</span>
                <?php endif; ?>
            </div>
            <div class="stat-value" data-count="<?php echo $s[4]; ?>"><?php echo $s[4]; ?></div>
            <div class="stat-label"><?php echo $s[3]; ?></div>
            <div style="font-size:11px;color:#3a5a7a;margin-top:2px"><?php echo $s[5]; ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Recent Complaints + Crime Breakdown -->
<div class="row g-4">
    <!-- Recent Complaints Table -->
    <div class="col-xl-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="text-white mb-0" style="font-family:var(--font-heading)">
                <i class="bi bi-clock-history me-2 text-accent"></i>Recent Complaints
            </h5>
            <a href="complaints.php" class="btn btn-sm btn-cyber-outline px-3">View All</a>
        </div>
        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="table cyber-table mb-0">
                    <thead>
                        <tr>
                            <th>Tracking ID</th>
                            <th>Complainant</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent as $c): ?>
                        <tr>
                            <td><span style="font-family:var(--font-heading);color:#00d4ff;font-size:11px;letter-spacing:1px"><?php echo $c['tracking_id']; ?></span></td>
                            <td style="font-size:13px"><?php echo htmlspecialchars($c['complainant_name']); ?></td>
                            <td style="font-size:12px;color:#6e8aad;max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?php echo htmlspecialchars($c['crime_type']); ?></td>
                            <td><span class="badge-status status-<?php echo $c['status']; ?>"><?php echo ucwords(str_replace('_',' ',$c['status'])); ?></span></td>
                            <td><span class="badge-status priority-<?php echo $c['priority']; ?>"><?php echo ucfirst($c['priority']); ?></span></td>
                            <td style="font-size:12px;color:#6e8aad"><?php echo date('d M', strtotime($c['created_at'])); ?></td>
                            <td>
                                <a href="view_complaint.php?id=<?php echo $c['id']; ?>" class="btn btn-sm" style="background:rgba(0,212,255,0.1);color:#00d4ff;border:1px solid rgba(0,212,255,0.2);border-radius:6px;padding:3px 10px;font-size:11px">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Crime Breakdown -->
    <div class="col-xl-4">
        <h5 class="text-white mb-3" style="font-family:var(--font-heading)">
            <i class="bi bi-pie-chart me-2 text-accent"></i>Crime Breakdown
        </h5>
        <div class="cyber-card">
            <div class="card-body">
                <?php
                $max = max(array_column($crime_data, 'cnt') ?: [1]);
                $colors = ['#00d4ff','#00d4aa','#f5a623','#ff4d6d','#a855f7','#4dabf7'];
                foreach($crime_data as $i => $cd):
                    $pct = round(($cd['cnt'] / max($stats['total'],1)) * 100);
                    $bar_w = round(($cd['cnt'] / $max) * 100);
                ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:12px;color:#e8f0f8;max-width:75%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                            <?php echo htmlspecialchars($cd['crime_type']); ?>
                        </span>
                        <span style="font-size:12px;color:<?php echo $colors[$i % count($colors)]; ?>;font-weight:700"><?php echo $cd['cnt']; ?></span>
                    </div>
                    <div style="height:6px;background:#1a3a5c;border-radius:3px;overflow:hidden">
                        <div style="height:100%;width:<?php echo $bar_w; ?>%;background:<?php echo $colors[$i % count($colors)]; ?>;border-radius:3px;transition:width 1s ease;"></div>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if(empty($crime_data)): ?>
                <p style="font-size:13px;color:#6e8aad;text-align:center;padding:20px 0">No data yet</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick actions -->
        <h5 class="text-white mb-3 mt-4" style="font-family:var(--font-heading)">
            <i class="bi bi-lightning me-2 text-accent"></i>Quick Actions
        </h5>
        <div class="d-flex flex-column gap-2">
            <a href="complaints.php?status=pending" class="btn btn-cyber-outline w-100 text-start" style="font-size:13px">
                <i class="bi bi-clock me-2"></i>Review Pending Cases
                <?php if($stats['pending']>0): ?>
                <span class="float-end" style="background:#f5a623;color:#000;border-radius:8px;padding:1px 7px;font-size:10px;font-weight:700"><?php echo $stats['pending']; ?></span>
                <?php endif; ?>
            </a>
            <a href="complaints.php?priority=critical" class="btn w-100 text-start" style="background:rgba(255,45,85,0.08);border:1px solid rgba(255,45,85,0.2);color:#ff4d6d;font-size:13px;border-radius:8px;padding:9px 16px">
                <i class="bi bi-exclamation-octagon me-2"></i>Critical Priority Cases
            </a>
            <a href="users.php" class="btn w-100 text-start" style="background:rgba(0,212,170,0.08);border:1px solid rgba(0,212,170,0.2);color:#00d4aa;font-size:13px;border-radius:8px;padding:9px 16px">
                <i class="bi bi-people me-2"></i>Manage Users
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
