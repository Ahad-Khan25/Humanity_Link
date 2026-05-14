<?php
// admin/donations.php
require_once 'includes/auth.php';
require_once dirname(__DIR__) . '/config/db.php';

$activePage = 'donations';
$perPage    = 15;
$page       = max(1, (int)($_GET['page'] ?? 1));
$search     = trim($_GET['search'] ?? '');
$offset     = ($page - 1) * $perPage;

$successMsg = $_SESSION['flash_success'] ?? '';
$errorMsg   = $_SESSION['flash_error']   ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

try {
    $pdo = getDB();

    $where  = '';
    $params = [];

    if ($search !== '') {
        $where = "WHERE donor_name LIKE :s OR phone LIKE :s2 OR email LIKE :s3";
        $params = [':s' => "%$search%", ':s2' => "%$search%", ':s3' => "%$search%"];
    }

    $total = $pdo->prepare("SELECT COUNT(*) FROM donations $where");
    $total->execute($params);
    $totalRows  = (int)$total->fetchColumn();
    $totalPages = max(1, ceil($totalRows / $perPage));

    $stmt = $pdo->prepare("SELECT * FROM donations $where ORDER BY donation_date DESC LIMIT $perPage OFFSET $offset");
    $stmt->execute($params);
    $donations = $stmt->fetchAll();

    $sumAll = $pdo->query("SELECT SUM(amount), COUNT(*) FROM donations")->fetch(PDO::FETCH_NUM);

} catch (PDOException $e) {
    $donations = []; $totalRows = 0; $totalPages = 1; $sumAll = [0,0];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donations | HopeForward Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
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
                    <div class="topbar-title">Donations</div>
                    <div class="topbar-subtitle"><?= number_format($totalRows) ?> total records</div>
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
                    <h1>Donation Records</h1>
                    <p>View, search, and manage all donation submissions</p>
                </div>
            </div>

            <!-- Summary cards -->
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;margin-bottom:1.5rem;">
                <div class="stat-card">
                    <div class="stat-card-info">
                        <div class="stat-card-label">Total Collected</div>
                        <div class="stat-card-value">₨<?= number_format($sumAll[0] ?? 0) ?></div>
                    </div>
                    <div class="stat-card-icon icon-gold"><i class="bi bi-currency-rupee"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-info">
                        <div class="stat-card-label">Total Donors</div>
                        <div class="stat-card-value"><?= number_format($sumAll[1] ?? 0) ?></div>
                    </div>
                    <div class="stat-card-icon icon-green"><i class="bi bi-people-fill"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-info">
                        <div class="stat-card-label">Average Donation</div>
                        <div class="stat-card-value">₨<?= ($sumAll[1] > 0) ? number_format($sumAll[0] / $sumAll[1], 0) : 0 ?></div>
                    </div>
                    <div class="stat-card-icon icon-navy"><i class="bi bi-graph-up"></i></div>
                </div>
            </div>

            <?php if ($successMsg): ?>
            <div class="admin-alert alert-success"><i class="bi bi-check-circle-fill"></i><span><?= htmlspecialchars($successMsg) ?></span></div>
            <?php endif; ?>
            <?php if ($errorMsg): ?>
            <div class="admin-alert alert-error"><i class="bi bi-exclamation-circle-fill"></i><span><?= htmlspecialchars($errorMsg) ?></span></div>
            <?php endif; ?>

            <!-- Table -->
            <div class="data-card">
                <div class="data-card-header">
                    <div>
                        <div class="data-card-title">All Donations</div>
                        <div class="data-card-subtitle">
                            <?php if ($search): ?>Showing results for "<?= htmlspecialchars($search) ?>"
                            <?php else: ?>Page <?= $page ?> of <?= $totalPages ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- Search -->
                    <form method="GET" style="display:flex;gap:.5rem;align-items:center;">
                        <div class="search-bar">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" placeholder="Search name, phone, email…" value="<?= htmlspecialchars($search) ?>">
                        </div>
                        <button type="submit" class="btn-primary-admin" style="padding:.5rem .9rem;"><i class="bi bi-search"></i></button>
                        <?php if ($search): ?>
                        <a href="/humanity_link/admin/donations.php" class="btn-outline-admin" style="padding:.5rem .9rem;"><i class="bi bi-x-lg"></i></a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>#ID</th>
                                <th>Donor Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Amount</th>
                                <th>Message</th>
                                <th>Date & Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($donations)): ?>
                            <tr><td colspan="8">
                                <div class="empty-state">
                                    <i class="bi bi-heart"></i>
                                    <p><?= $search ? 'No results found for your search.' : 'No donations recorded yet.' ?></p>
                                </div>
                            </td></tr>
                            <?php else: ?>
                            <?php foreach ($donations as $d): ?>
                            <tr>
                                <td class="td-muted" style="font-size:.78rem;">#<?= $d['id'] ?></td>
                                <td class="td-bold"><?= htmlspecialchars($d['donor_name']) ?></td>
                                <td class="td-muted"><?= htmlspecialchars($d['phone']) ?></td>
                                <td class="td-muted"><?= $d['email'] ? htmlspecialchars($d['email']) : '<span style="color:var(--border)">—</span>' ?></td>
                                <td><span class="td-amount">₨<?= number_format($d['amount']) ?></span></td>
                                <td class="td-muted" style="max-width:200px;">
                                    <?php if ($d['message']): ?>
                                        <span title="<?= htmlspecialchars($d['message']) ?>">
                                            <?= htmlspecialchars(mb_substr($d['message'], 0, 45)) ?><?= mb_strlen($d['message']) > 45 ? '…' : '' ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color:var(--border)">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="td-muted" style="white-space:nowrap;">
                                    <?= date('d M Y', strtotime($d['donation_date'])) ?><br>
                                    <span style="font-size:.75rem;"><?= date('h:i A', strtotime($d['donation_date'])) ?></span>
                                </td>
                                <td>
                                    <button class="btn-icon btn-icon-delete"
                                            onclick="confirmDelete(<?= $d['id'] ?>, '<?= htmlspecialchars(addslashes($d['donor_name'])) ?>')"
                                            title="Delete">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <div class="pagination-wrap">
                    <div class="pagination-info">
                        Showing <?= number_format($offset + 1) ?>–<?= number_format(min($offset + $perPage, $totalRows)) ?> of <?= number_format($totalRows) ?>
                    </div>
                    <div class="pagination-btns">
                        <?php if ($page > 1): ?>
                        <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>" class="pg-btn"><i class="bi bi-chevron-left"></i></a>
                        <?php endif; ?>
                        <?php for ($i = max(1, $page-2); $i <= min($totalPages, $page+2); $i++): ?>
                        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="pg-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>" class="pg-btn"><i class="bi bi-chevron-right"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

            </div><!-- /.data-card -->
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon"><i class="bi bi-trash-fill"></i></div>
        <div class="modal-title">Delete Donation Record?</div>
        <div class="modal-text">You are about to delete the donation record from <strong id="modalDonorName"></strong>. This action cannot be undone.</div>
        <div class="modal-actions">
            <button class="btn-outline-admin" onclick="closeModal()">Cancel</button>
            <form method="POST" action="/humanity_link/admin/api/delete_donation.php" style="display:inline;">
                <input type="hidden" name="id" id="deleteId">
                <input type="hidden" name="redirect" value="/humanity_link/admin/donations.php?page=<?= $page ?>&search=<?= urlencode($search) ?>">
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
    document.getElementById('modalDonorName').textContent = name;
    document.getElementById('deleteModal').classList.add('show');
}
function closeModal() {
    document.getElementById('deleteModal').classList.remove('show');
}
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
function updateTime() {
    document.getElementById('topbarTime').textContent =
        new Date().toLocaleTimeString('en-PK', { hour: '2-digit', minute: '2-digit' });
}
updateTime(); setInterval(updateTime, 1000);
</script>
</body>
</html>