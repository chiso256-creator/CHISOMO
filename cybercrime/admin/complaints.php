<?php
require_once '../config.php';
$pageTitle = 'All Complaints';
if (!isAdmin()) redirect('login.php');

// Filters
$filter_status   = sanitize($_GET['status'] ?? '');
$filter_priority = sanitize($_GET['priority'] ?? '');
$filter_type     = sanitize($_GET['type'] ?? '');
$search          = sanitize($_GET['q'] ?? '');

$where = ['1=1'];
if ($filter_status)   $where[] = "status='$filter_status'";
if ($filter_priority) $where[] = "priority='$filter_priority'";
if ($filter_type)     $where[] = "crime_type='$filter_type'";
if ($search)          $where[] = "(complainant_name LIKE '%$search%' OR tracking_id LIKE '%$search%' OR complainant_email LIKE '%$search%' OR crime_type LIKE '%$search%')";

$where_str = implode(' AND ', $where);

// Pagination
$per_page = 15;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;
$total_count = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE $where_str")->fetch_assoc()['c'];
$total_pages = ceil($total_count / $per_page);

$complaints = $conn->query("SELECT * FROM complaints WHERE $where_str ORDER BY created_at DESC LIMIT $per_page OFFSET $offset")->fetch_all(MYSQLI_ASSOC);

// Crime types for filter
$crime_types = $conn->query("SELECT DISTINCT crime_type FROM complaints ORDER BY crime_type")->fetch_all(MYSQLI_ASSOC);

// Handle bulk status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bulk_action'])) {
    $ids = $_POST['selected_ids'] ?? [];
    $action = sanitize($_POST['bulk_action']);
    $valid_statuses = ['pending','under_review','investigating','resolved','closed'];
    if (in_array($action, $valid_statuses) && !empty($ids)) {
        $ids_str = implode(',', array_map('intval', $ids));
        $conn->query("UPDATE complaints SET status='$action' WHERE id IN($ids_str)");
        redirect('complaints.php?' . http_build_query(array_filter(['status'=>$filter_status,'priority'=>$filter_priority,'q'=>$search])));
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><i class="bi bi-folder2-open me-2 text-accent"></i>All Complaints</h1>
        <div class="admin-breadcrumb">
            <a href="dashboard.php"><i class="bi bi-house"></i></a>
            <i class="bi bi-chevron-right" style="font-size:9px"></i>
            <span>Complaints</span>
            <?php if($filter_status): ?>
            <i class="bi bi-chevron-right" style="font-size:9px"></i>
            <span style="text-transform:capitalize"><?php echo str_replace('_',' ',$filter_status); ?></span>
            <?php endif; ?>
        </div>
    </div>
    <div style="font-size:13px;color:#6e8aad">
        <i class="bi bi-list-ol me-1"></i><?php echo number_format($total_count); ?> complaints found
    </div>
</div>

<!-- Filter Bar -->
<form method="GET" class="filter-bar mb-4">
    <div class="input-group" style="max-width:280px">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="q" class="form-control" placeholder="Search name, ID, email..." 
               value="<?php echo htmlspecialchars($search); ?>"
               style="border-radius:0 10px 10px 0 !important">
    </div>
    <select name="status" class="form-select" style="max-width:160px">
        <option value="">All Statuses</option>
        <?php foreach(['pending','under_review','investigating','resolved','closed'] as $s): ?>
        <option value="<?php echo $s; ?>" <?php echo $filter_status==$s?'selected':''; ?>>
            <?php echo ucwords(str_replace('_',' ',$s)); ?>
        </option>
        <?php endforeach; ?>
    </select>
    <select name="priority" class="form-select" style="max-width:150px">
        <option value="">All Priorities</option>
        <?php foreach(['critical','high','medium','low'] as $p): ?>
        <option value="<?php echo $p; ?>" <?php echo $filter_priority==$p?'selected':''; ?>><?php echo ucfirst($p); ?></option>
        <?php endforeach; ?>
    </select>
    <select name="type" class="form-select" style="max-width:180px">
        <option value="">All Crime Types</option>
        <?php foreach($crime_types as $ct): ?>
        <option value="<?php echo htmlspecialchars($ct['crime_type']); ?>" <?php echo $filter_type==$ct['crime_type']?'selected':''; ?>>
            <?php echo htmlspecialchars($ct['crime_type']); ?>
        </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-cyber-primary px-4" style="font-size:13px">
        <i class="bi bi-funnel me-1"></i>Filter
    </button>
    <?php if($filter_status || $filter_priority || $search || $filter_type): ?>
    <a href="complaints.php" class="btn btn-sm" style="background:rgba(255,77,109,0.1);color:#ff4d6d;border:1px solid rgba(255,77,109,0.2);border-radius:8px;font-size:12px;padding:8px 14px">
        <i class="bi bi-x me-1"></i>Clear
    </a>
    <?php endif; ?>
</form>

<!-- Bulk Action Form -->
<form method="POST" id="bulkForm">
    <div class="d-flex align-items-center gap-3 mb-3" id="bulkBar" style="display:none !important">
        <span style="font-size:13px;color:#6e8aad" id="selectedCount">0 selected</span>
        <select name="bulk_action" class="form-select" style="max-width:180px;font-size:13px !important;padding:6px 12px !important">
            <option value="">Bulk Action...</option>
            <option value="under_review">Mark: Under Review</option>
            <option value="investigating">Mark: Investigating</option>
            <option value="resolved">Mark: Resolved</option>
            <option value="closed">Mark: Closed</option>
        </select>
        <button type="submit" class="btn btn-cyber-primary btn-sm px-3">Apply</button>
    </div>

    <!-- Table -->
    <div class="table-wrapper">
        <div class="table-responsive">
            <table class="table cyber-table mb-0">
                <thead>
                    <tr>
                        <th style="width:40px"><input type="checkbox" id="selectAll" style="border-radius:4px !important"></th>
                        <th>Tracking ID</th>
                        <th>Complainant</th>
                        <th>Crime Type</th>
                        <th>Incident Date</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Reported</th>
                        <th>Officer</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($complaints)): ?>
                    <tr>
                        <td colspan="10" class="text-center py-5" style="color:#6e8aad">
                            <i class="bi bi-folder-x" style="font-size:2rem;display:block;margin-bottom:8px"></i>
                            No complaints found matching your filters.
                        </td>
                    </tr>
                    <?php endif; ?>

                    <?php foreach($complaints as $c): ?>
                    <tr>
                        <td><input type="checkbox" name="selected_ids[]" value="<?php echo $c['id']; ?>" class="row-checkbox" style="border-radius:4px !important"></td>
                        <td><span style="font-family:var(--font-heading);color:#00d4ff;font-size:11px;letter-spacing:1px"><?php echo $c['tracking_id']; ?></span></td>
                        <td>
                            <div style="font-size:13px;color:#e8f0f8"><?php echo htmlspecialchars($c['complainant_name']); ?></div>
                            <div style="font-size:11px;color:#6e8aad"><?php echo htmlspecialchars($c['complainant_email']); ?></div>
                        </td>
                        <td style="font-size:12px;color:#e8f0f8;max-width:130px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                            <?php echo htmlspecialchars($c['crime_type']); ?>
                        </td>
                        <td style="font-size:12px;color:#6e8aad">
                            <?php echo $c['incident_date'] ? date('d M Y', strtotime($c['incident_date'])) : '—'; ?>
                        </td>
                        <td><span class="badge-status status-<?php echo $c['status']; ?>"><?php echo ucwords(str_replace('_',' ',$c['status'])); ?></span></td>
                        <td><span class="badge-status priority-<?php echo $c['priority']; ?>"><?php echo ucfirst($c['priority']); ?></span></td>
                        <td style="font-size:11px;color:#6e8aad"><?php echo timeAgo($c['created_at']); ?></td>
                        <td style="font-size:12px;color:#6e8aad">
                            <?php echo $c['assigned_officer'] ? htmlspecialchars($c['assigned_officer']) : '<span style="color:#3a5a7a">Unassigned</span>'; ?>
                        </td>
                        <td>
                            <a href="view_complaint.php?id=<?php echo $c['id']; ?>" class="btn btn-sm" style="background:rgba(0,212,255,0.1);color:#00d4ff;border:1px solid rgba(0,212,255,0.2);border-radius:6px;padding:4px 10px;font-size:11px">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</form>

<!-- Pagination -->
<?php if($total_pages > 1): ?>
<div class="d-flex justify-content-between align-items-center mt-4">
    <div style="font-size:13px;color:#6e8aad">
        Showing <?php echo $offset+1; ?>–<?php echo min($offset+$per_page, $total_count); ?> of <?php echo number_format($total_count); ?>
    </div>
    <nav>
        <ul class="pagination mb-0" style="gap:4px">
            <?php if($page>1): ?>
            <li class="page-item">
                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET,['page'=>$page-1])); ?>" 
                   style="background:var(--cs-bg-card);border:1px solid var(--cs-border);color:#6e8aad;border-radius:8px">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </li>
            <?php endif; ?>
            <?php for($p=max(1,$page-2); $p<=min($total_pages,$page+2); $p++): ?>
            <li class="page-item <?php echo $p==$page?'active':''; ?>">
                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET,['page'=>$p])); ?>"
                   style="background:<?php echo $p==$page?'var(--cs-accent)':'var(--cs-bg-card)'; ?>;border:1px solid <?php echo $p==$page?'var(--cs-accent)':'var(--cs-border)'; ?>;color:<?php echo $p==$page?'#000':'#6e8aad'; ?>;border-radius:8px">
                    <?php echo $p; ?>
                </a>
            </li>
            <?php endfor; ?>
            <?php if($page<$total_pages): ?>
            <li class="page-item">
                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET,['page'=>$page+1])); ?>"
                   style="background:var(--cs-bg-card);border:1px solid var(--cs-border);color:#6e8aad;border-radius:8px">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>
<?php endif; ?>

<script>
// Select all checkbox
const selectAll = document.getElementById('selectAll');
const checkboxes = document.querySelectorAll('.row-checkbox');
const bulkBar = document.getElementById('bulkBar');
const selectedCount = document.getElementById('selectedCount');

function updateBulkBar() {
    const checked = document.querySelectorAll('.row-checkbox:checked').length;
    selectedCount.textContent = checked + ' selected';
    bulkBar.style.display = checked > 0 ? 'flex' : 'none';
}

selectAll.addEventListener('change', function() {
    checkboxes.forEach(cb => cb.checked = this.checked);
    updateBulkBar();
});

checkboxes.forEach(cb => cb.addEventListener('change', updateBulkBar));
</script>

<?php include 'includes/footer.php'; ?>
