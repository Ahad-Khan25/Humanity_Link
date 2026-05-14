<?php
// admin/campaigns.php
require_once 'includes/auth.php';
require_once dirname(__DIR__) . '/config/db.php';

$activePage = 'campaigns';

$successMsg = $_SESSION['flash_success'] ?? '';
$errorMsg   = $_SESSION['flash_error']   ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

try {
    $pdo = getDB();
    $campaigns = $pdo->query("SELECT * FROM campaigns ORDER BY created_at DESC")->fetchAll();
} catch (PDOException $e) {
    $campaigns = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaigns | HopeForward Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/humanity_link/assets/css/admin.css">
</head>
<body>
<div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <div class="admin-main">

        <div class="admin-topbar">
            <div class="topbar-left">
                <button class="btn-menu-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
                <div>
                    <div class="topbar-title">Campaigns</div>
                    <div class="topbar-subtitle"><?= count($campaigns) ?> campaigns total</div>
                </div>
            </div>
            <div class="topbar-right">
                <span class="topbar-time" id="topbarTime"></span>
                <a href="/humanity_link/admin/logout.php" class="topbar-logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>

        <div class="admin-content">

            <div class="page-header">
                <div class="page-header-left">
                    <h1>Campaigns</h1>
                    <p>Create, edit and manage all welfare campaigns</p>
                </div>
                <a href="/humanity_link/admin/campaign_form.php" class="btn-gold">
                    <i class="bi bi-plus-lg"></i> Add New Campaign
                </a>
            </div>

            <?php if ($successMsg): ?>
            <div class="admin-alert alert-success"><i class="bi bi-check-circle-fill"></i><span><?= htmlspecialchars($successMsg) ?></span></div>
            <?php endif; ?>
            <?php if ($errorMsg): ?>
            <div class="admin-alert alert-error"><i class="bi bi-exclamation-circle-fill"></i><span><?= htmlspecialchars($errorMsg) ?></span></div>
            <?php endif; ?>

            <div class="data-card">
                <div class="data-card-header">
                    <div>
                        <div class="data-card-title">All Campaigns</div>
                        <div class="data-card-subtitle">Manage fundraising campaigns and their progress</div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Goal</th>
                                <th>Raised</th>
                                <th>Progress</th>
                                <th>People Helped</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($campaigns)): ?>
                            <tr><td colspan="9">
                                <div class="empty-state">
                                    <i class="bi bi-flag"></i>
                                    <p>No campaigns yet. <a href="/humanity_link/admin/campaign_form.php" style="color:var(--gold-500);">Add your first campaign</a></p>
                                </div>
                            </td></tr>
                            <?php else: ?>
                            <?php foreach ($campaigns as $c):
                                $pct = $c['goal_amount'] > 0 ? min(100, round(($c['amount_collected'] / $c['goal_amount']) * 100)) : 0;
                            ?>
                            <tr>
                                <td class="td-muted"><?= $c['id'] ?></td>
                                <td>
                                    <div class="td-bold"><?= htmlspecialchars($c['title']) ?></div>
                                    <div class="td-muted" style="font-size:.78rem;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                        <?= htmlspecialchars(mb_substr($c['description'], 0, 60)) ?>…
                                    </div>
                                </td>
                                <td><span class="badge-pill badge-<?= $c['status'] ?>"><?= ucfirst($c['status']) ?></span></td>
                                <td class="td-muted">₨<?= number_format($c['goal_amount']) ?></td>
                                <td class="td-amount">₨<?= number_format($c['amount_collected']) ?></td>
                                <td style="min-width:130px;">
                                    <div style="display:flex;align-items:center;gap:.5rem;">
                                        <div class="mini-progress" style="flex:1;"><div class="mini-progress-bar" style="width:<?= $pct ?>%"></div></div>
                                        <span style="font-size:.75rem;font-weight:600;color:var(--text-muted);width:34px;"><?= $pct ?>%</span>
                                    </div>
                                </td>
                                <td class="td-muted"><?= number_format($c['people_helped']) ?></td>
                                <td class="td-muted" style="white-space:nowrap;"><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                                <td>
                                    <div style="display:flex;gap:.4rem;">
                                        <a href="/humanity_link/admin/campaign_form.php?id=<?= $c['id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                        <button class="btn-icon btn-icon-delete"
                                                onclick="confirmDelete(<?= $c['id'] ?>, '<?= htmlspecialchars(addslashes($c['title'])) ?>')"
                                                title="Delete">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon"><i class="bi bi-trash-fill"></i></div>
        <div class="modal-title">Delete Campaign?</div>
        <div class="modal-text">You are about to delete <strong id="modalName"></strong>. This will also unlink any associated impact reports. This cannot be undone.</div>
        <div class="modal-actions">
            <button class="btn-outline-admin" onclick="closeModal()">Cancel</button>
            <form method="POST" action="/humanity_link/admin/api/delete_campaign.php" style="display:inline;">
                <input type="hidden" name="id" id="deleteId">
                <input type="hidden" name="redirect" value="/humanity_link/admin/campaigns.php">
                <button type="submit" class="btn-danger-admin"><i class="bi bi-trash-fill"></i> Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
function toggleSidebar() {
    document.getElementById('adminSidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('show');
}
function confirmDelete(id, name) {
    document.getElementById('deleteId').value = id;
    document.getElementById('modalName').textContent = name;
    document.getElementById('deleteModal').classList.add('show');
}
function closeModal() { document.getElementById('deleteModal').classList.remove('show'); }
document.getElementById('deleteModal').addEventListener('click', function(e) { if(e.target===this) closeModal(); });
function updateTime() {
    document.getElementById('topbarTime').textContent =
        new Date().toLocaleTimeString('en-PK',{hour:'2-digit',minute:'2-digit'});
}
updateTime(); setInterval(updateTime,1000);
</script>
</body>
</html>