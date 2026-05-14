<?php
// admin/index.php  —  Dashboard Home
require_once 'includes/auth.php';
require_once dirname(__DIR__) . '/config/db.php';

$activePage = 'dashboard';

// ── Fetch all stats ──────────────────────────────────────
try {
    $pdo = getDB();

    // Donation stats
    $dStats = $pdo->query("
        SELECT
            COUNT(*)        AS total_donations,
            SUM(amount)     AS total_amount,
            COUNT(CASE WHEN DATE(donation_date) = CURDATE() THEN 1 END) AS today_donations,
            SUM(CASE WHEN MONTH(donation_date) = MONTH(NOW())
                     AND YEAR(donation_date)  = YEAR(NOW())
                THEN amount ELSE 0 END) AS month_amount
        FROM donations
    ")->fetch();

    // Campaign stats
    $cStats = $pdo->query("
        SELECT
            COUNT(*)  AS total,
            SUM(CASE WHEN status='active'    THEN 1 ELSE 0 END) AS active,
            SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) AS completed,
            SUM(people_helped) AS total_helped
        FROM campaigns
    ")->fetch();

    // Recent donations (last 8)
    $recentDonations = $pdo->query("
        SELECT * FROM donations ORDER BY donation_date DESC LIMIT 8
    ")->fetchAll();

    // All campaigns
    $campaigns = $pdo->query("
        SELECT * FROM campaigns ORDER BY created_at DESC LIMIT 5
    ")->fetchAll();

    // Monthly donations for mini chart (last 6 months)
    $monthlyData = $pdo->query("
        SELECT
            DATE_FORMAT(donation_date, '%b') AS month,
            SUM(amount) AS total
        FROM donations
        WHERE donation_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
        GROUP BY YEAR(donation_date), MONTH(donation_date)
        ORDER BY donation_date ASC
    ")->fetchAll();

} catch (PDOException $e) {
    $dStats = ['total_donations'=>0,'total_amount'=>0,'today_donations'=>0,'month_amount'=>0];
    $cStats = ['total'=>0,'active'=>0,'completed'=>0,'total_helped'=>0];
    $recentDonations = []; $campaigns = []; $monthlyData = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | HopeForward Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/humanity_link/assets/css/admin.css">
</head>
<body>
<div class="admin-wrapper">

    <?php include 'includes/sidebar.php'; ?>

    <div class="admin-main">

        <!-- Topbar -->
        <div class="admin-topbar">
            <div class="topbar-left">
                <button class="btn-menu-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
                <div>
                    <div class="topbar-title">Dashboard</div>
                    <div class="topbar-subtitle">Welcome back, Administrator</div>
                </div>
            </div>
            <div class="topbar-right">
                <span class="topbar-time" id="topbarTime"></span>
                <a href="/humanity_link/admin/logout.php" class="topbar-logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>

        <!-- Content -->
        <div class="admin-content">

            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-left">
                    <h1>Overview</h1>
                    <p>All key metrics at a glance — <?= date('l, d F Y') ?></p>
                </div>
                <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
                    <a href="/humanity_link/admin/campaign_form.php" class="btn-gold">
                        <i class="bi bi-plus-lg"></i> New Campaign
                    </a>
                    <a href="/humanity_link/admin/donations.php" class="btn-outline-admin">
                        <i class="bi bi-heart-fill"></i> View Donations
                    </a>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="stat-cards">
                <div class="stat-card">
                    <div class="stat-card-info">
                        <div class="stat-card-label">Total Donations</div>
                        <div class="stat-card-value">₨<?= number_format($dStats['total_amount'] ?? 0) ?></div>
                        <div class="stat-card-sub"><?= number_format($dStats['total_donations'] ?? 0) ?> total records</div>
                    </div>
                    <div class="stat-card-icon icon-gold"><i class="bi bi-currency-rupee"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-info">
                        <div class="stat-card-label">This Month</div>
                        <div class="stat-card-value">₨<?= number_format($dStats['month_amount'] ?? 0) ?></div>
                        <div class="stat-card-sub"><?= $dStats['today_donations'] ?? 0 ?> donations today</div>
                    </div>
                    <div class="stat-card-icon icon-green"><i class="bi bi-graph-up-arrow"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-info">
                        <div class="stat-card-label">Active Campaigns</div>
                        <div class="stat-card-value"><?= $cStats['active'] ?? 0 ?></div>
                        <div class="stat-card-sub"><?= $cStats['completed'] ?? 0 ?> completed</div>
                    </div>
                    <div class="stat-card-icon icon-navy"><i class="bi bi-flag-fill"></i></div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-info">
                        <div class="stat-card-label">People Helped</div>
                        <div class="stat-card-value"><?= number_format($cStats['total_helped'] ?? 0) ?></div>
                        <div class="stat-card-sub">Across all campaigns</div>
                    </div>
                    <div class="stat-card-icon icon-amber"><i class="bi bi-people-fill"></i></div>
                </div>
            </div>

            <!-- Two column layout -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">

                <!-- Recent Donations -->
                <div class="data-card" style="grid-column:1/3;">
                    <div class="data-card-header">
                        <div>
                            <div class="data-card-title">Recent Donations</div>
                            <div class="data-card-subtitle">Latest 8 donation records</div>
                        </div>
                        <a href="/humanity_link/admin/donations.php" class="btn-outline-admin" style="font-size:.8rem;padding:.45rem 1rem;">
                            View All <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Donor Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentDonations)): ?>
                                <tr><td colspan="7"><div class="empty-state"><i class="bi bi-heart"></i><p>No donations yet.</p></div></td></tr>
                                <?php else: ?>
                                <?php foreach ($recentDonations as $d): ?>
                                <tr>
                                    <td class="td-muted">#<?= $d['id'] ?></td>
                                    <td class="td-bold"><?= htmlspecialchars($d['donor_name']) ?></td>
                                    <td class="td-muted"><?= htmlspecialchars($d['phone']) ?></td>
                                    <td class="td-muted"><?= $d['email'] ? htmlspecialchars($d['email']) : '—' ?></td>
                                    <td class="td-amount">₨<?= number_format($d['amount']) ?></td>
                                    <td class="td-muted"><?= date('d M Y', strtotime($d['donation_date'])) ?></td>
                                    <td class="td-muted" style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                        <?= $d['message'] ? htmlspecialchars(mb_substr($d['message'], 0, 40)) . '…' : '—' ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- Campaigns Overview -->
            <div class="data-card">
                <div class="data-card-header">
                    <div>
                        <div class="data-card-title">Campaigns Overview</div>
                        <div class="data-card-subtitle">Recent campaigns and their progress</div>
                    </div>
                    <a href="/humanity_link/admin/campaigns.php" class="btn-outline-admin" style="font-size:.8rem;padding:.45rem 1rem;">
                        Manage All <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Campaign</th>
                                <th>Status</th>
                                <th>Goal</th>
                                <th>Raised</th>
                                <th>Progress</th>
                                <th>People Helped</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($campaigns)): ?>
                            <tr><td colspan="7"><div class="empty-state"><i class="bi bi-flag"></i><p>No campaigns yet.</p></div></td></tr>
                            <?php else: ?>
                            <?php foreach ($campaigns as $c):
                                $pct = $c['goal_amount'] > 0 ? min(100, round(($c['amount_collected'] / $c['goal_amount']) * 100)) : 0;
                            ?>
                            <tr>
                                <td>
                                    <div class="td-bold"><?= htmlspecialchars($c['title']) ?></div>
                                    <div class="td-muted" style="font-size:.78rem;"><?= date('d M Y', strtotime($c['created_at'])) ?></div>
                                </td>
                                <td><span class="badge-pill badge-<?= $c['status'] ?>"><?= ucfirst($c['status']) ?></span></td>
                                <td class="td-muted">₨<?= number_format($c['goal_amount']) ?></td>
                                <td class="td-amount">₨<?= number_format($c['amount_collected']) ?></td>
                                <td style="min-width:120px;">
                                    <div style="display:flex;align-items:center;gap:.5rem;">
                                        <div class="mini-progress" style="flex:1;"><div class="mini-progress-bar" style="width:<?= $pct ?>%"></div></div>
                                        <span style="font-size:.75rem;font-weight:600;color:var(--text-muted);width:32px;"><?= $pct ?>%</span>
                                    </div>
                                </td>
                                <td class="td-muted"><?= number_format($c['people_helped']) ?></td>
                                <td>
                                    <div style="display:flex;gap:.4rem;">
                                        <a href="/humanity_link/admin/campaign_form.php?id=<?= $c['id'] ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div><!-- /.admin-content -->
    </div><!-- /.admin-main -->
</div><!-- /.admin-wrapper -->

<script>
function toggleSidebar() {
    document.getElementById('adminSidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('show');
}
function updateTime() {
    const now = new Date();
    document.getElementById('topbarTime').textContent =
        now.toLocaleTimeString('en-PK', { hour: '2-digit', minute: '2-digit' });
}
updateTime();
setInterval(updateTime, 1000);
</script>
</body>
</html>