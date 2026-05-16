<?php
require_once '../config.php';
$pageTitle = 'Users';
if (!isAdmin()) redirect('login.php');

$search = sanitize($_GET['q'] ?? '');
$filter = sanitize($_GET['status'] ?? '');

$where = ['1=1'];
if ($search) $where[] = "(full_name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%')";
if ($filter) $where[] = "status='$filter'";
$where_str = implode(' AND ', $where);

$users = $conn->query("SELECT u.*, (SELECT COUNT(*) FROM complaints c WHERE c.user_id=u.id) as complaint_count FROM users u WHERE $where_str ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Handle status toggle
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['toggle_status'])) {
    $uid = (int)$_POST['user_id'];
    $new = sanitize($_POST['new_status']);
    if (in_array($new, ['active','suspended'])) {
        $conn->query("UPDATE users SET status='$new' WHERE id=$uid");
        redirect('users.php?' . http_build_query(array_filter(['q'=>$search,'status'=>$filter])));
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><i class="bi bi-people me-2 text-accent"></i>Users</h1>
        <div class="admin-breadcrumb">
            <a href="dashboard.php"><i class="bi bi-house"></i></a>
            <i class="bi bi-chevron-right" style="font-size:9px"></i> <span>Users</span>
        </div>
    </div>
    <div style="font-size:13px;color:#6e8aad"><?php echo count($users); ?> users found</div>
</div>

<!-- Filter -->
<form method="GET" class="filter-bar mb-4">
    <div class="input-group" style="max-width:300px">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="q" class="form-control" placeholder="Search name, email, phone..."
               value="<?php echo htmlspecialchars($search); ?>"
               style="border-radius:0 10px 10px 0 !important">
    </div>
    <select name="status" class="form-select" style="max-width:160px">
        <option value="">All Status</option>
        <option value="active" <?php echo $filter=='active'?'selected':''; ?>>Active</option>
        <option value="suspended" <?php echo $filter=='suspended'?'selected':''; ?>>Suspended</option>
    </select>
    <button type="submit" class="btn btn-cyber-primary px-4" style="font-size:13px">
        <i class="bi bi-funnel me-1"></i>Filter
    </button>
    <?php if($search || $filter): ?>
    <a href="users.php" class="btn btn-sm" style="background:rgba(255,77,109,0.1);color:#ff4d6d;border:1px solid rgba(255,77,109,0.2);border-radius:8px;font-size:12px;padding:8px 14px">
        <i class="bi bi-x me-1"></i>Clear
    </a>
    <?php endif; ?>
</form>

<div class="table-wrapper">
    <div class="table-responsive">
        <table class="table cyber-table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Phone</th>
                    <th>National ID</th>
                    <th>Complaints</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($users)): ?>
                <tr>
                    <td colspan="8" class="text-center py-5" style="color:#6e8aad">
                        <i class="bi bi-person-x" style="font-size:2rem;display:block;margin-bottom:8px"></i>
                        No users found.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach($users as $u): ?>
                <tr>
                    <td style="font-size:12px;color:#3a5a7a"><?php echo $u['id']; ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px;height:34px;background:var(--cs-gradient-1);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:white;font-family:var(--font-heading);flex-shrink:0">
                                <?php echo strtoupper(substr($u['full_name'],0,1)); ?>
                            </div>
                            <div>
                                <div style="font-size:13px;font-weight:500;color:#e8f0f8"><?php echo htmlspecialchars($u['full_name']); ?></div>
                                <div style="font-size:11px;color:#6e8aad"><?php echo htmlspecialchars($u['email']); ?></div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:13px;color:#6e8aad"><?php echo htmlspecialchars($u['phone'] ?: '—'); ?></td>
                    <td style="font-size:12px;color:#6e8aad"><?php echo htmlspecialchars($u['national_id'] ?: '—'); ?></td>
                    <td>
                        <a href="complaints.php" style="font-size:13px;color:#00d4ff;text-decoration:none">
                            <?php echo $u['complaint_count']; ?> complaint<?php echo $u['complaint_count']!=1?'s':''; ?>
                        </a>
                    </td>
                    <td>
                        <?php if($u['status']=='active'): ?>
                        <span class="badge-status status-resolved">Active</span>
                        <?php else: ?>
                        <span class="badge-status status-closed">Suspended</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-size:12px;color:#6e8aad"><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                    <td>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                            <input type="hidden" name="new_status" value="<?php echo $u['status']=='active'?'suspended':'active'; ?>">
                            <button type="submit" name="toggle_status" class="btn btn-sm"
                                    style="background:<?php echo $u['status']=='active'?'rgba(255,77,109,0.1)':'rgba(0,212,170,0.1)'; ?>;color:<?php echo $u['status']=='active'?'#ff4d6d':'#00d4aa'; ?>;border:1px solid <?php echo $u['status']=='active'?'rgba(255,77,109,0.2)':'rgba(0,212,170,0.2)'; ?>;border-radius:6px;padding:4px 10px;font-size:11px"
                                    onclick="return confirm('<?php echo $u['status']=='active'?'Suspend':'Activate'; ?> this user?')">
                                <i class="bi <?php echo $u['status']=='active'?'bi-slash-circle':'bi-check-circle'; ?> me-1"></i>
                                <?php echo $u['status']=='active'?'Suspend':'Activate'; ?>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
