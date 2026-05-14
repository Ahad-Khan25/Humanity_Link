<?php
// admin/reports.php  —  Impact Reports List
require_once 'includes/auth.php';
require_once dirname(__DIR__) . '/config/db.php';

$activePage = 'reports';
$successMsg = $_SESSION['flash_success'] ?? '';
$errorMsg   = $_SESSION['flash_error']   ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

try {
    $pdo = getDB();
    $reports = $pdo->query("
        SELECT ir.*, c.title AS campaign_title
        FROM impact_reports ir
        LEFT JOIN campaigns c ON c.id = ir.campaign_id
        ORDER BY ir.created_at DESC
    ")->fetchAll();
} catch (PDOException $e) {
    $reports = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impact Reports | HopeForward Admin</title>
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
                    <div class="topbar-title">Impact Reports</div>
                    <div class="topbar-subtitle"><?= count($reports) ?> reports total</div>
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
                    <h1>Impact Reports</h1>
                    <p>Document mission outcomes and publish transparency reports</p>
                </div>
                <a href="/humanity_link/admin/report_form.php" class="btn-gold">
                    <i class="bi bi-plus-lg"></i> Add New Report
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
                        <div class="data-card-title">All Impact Reports</div>
                        <div class="data-card-subtitle">Published mission outcome reports</div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Report Title</th>
                                <th>Linked Campaign</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($reports)): ?>
                            <tr><td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-file-earmark-text"></i>
                                    <p>No impact reports yet. <a href="/humanity_link/admin/report_form.php" style="color:var(--gold-500);">Add the first report</a></p>
                                </div>
                            </td></tr>
                            <?php else: ?>
                            <?php foreach ($reports as $r): ?>
                            <tr>
                                <td class="td-muted"><?= $r['id'] ?></td>
                                <td class="td-bold" style="max-width:200px;"><?= htmlspecialchars($r['report_title']) ?></td>
                                <td>
                                    <?php if ($r['campaign_title']): ?>
                                    <span class="badge-pill badge-active" style="font-size:.7rem;">
                                        <?= htmlspecialchars($r['campaign_title']) ?>
                                    </span>
                                    <?php else: ?>
                                    <span class="td-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="td-muted" style="max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    <?= htmlspecialchars(mb_substr($r['report_description'], 0, 70)) ?>…
                                </td>
                                <td class="td-muted" style="font-size:.78rem;">
                                    <?= $r['image_path'] ? '<i class="bi bi-image-fill" style="color:var(--gold-500);"></i>' : '—' ?>
                                </td>
                                <td class="td-muted" style="white-space:nowrap;"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                                <td>
                                    <div style="display:flex;gap:.4rem;">
                                        <a href="/humanity_link/admin/report_form.php?id=<?= $r['id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                        <button class="btn-icon btn-icon-delete"
                                                onclick="confirmDelete(<?= $r['id'] ?>, '<?= htmlspecialchars(addslashes($r['report_title'])) ?>')"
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
        <div class="modal-title">Delete Report?</div>
        <div class="modal-text">You are about to permanently delete the report <strong id="modalName"></strong>. This cannot be undone.</div>
        <div class="modal-actions">
            <button class="btn-outline-admin" onclick="closeModal()">Cancel</button>
            <form method="POST" action="/humanity_link/admin/api/delete_report.php" style="display:inline;">
                <input type="hidden" name="id" id="deleteId">
                <input type="hidden" name="redirect" value="/humanity_link/admin/reports.php">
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
updateTime(); setInterval(updateTime, 1000);
</script>
</body>
</html>