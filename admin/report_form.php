<?php
// admin/report_form.php  —  Add & Edit Impact Report
require_once 'includes/auth.php';
require_once dirname(__DIR__) . '/config/db.php';

$activePage = 'reports';
$isEdit     = false;
$report     = ['id'=>'','campaign_id'=>'','report_title'=>'','report_description'=>'','image_path'=>''];
$errors     = [];

try {
    $pdo = getDB();
    $campaignList = $pdo->query("SELECT id, title FROM campaigns ORDER BY title ASC")->fetchAll();
} catch (PDOException $e) {
    $campaignList = [];
}

if (!empty($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM impact_reports WHERE id = :id");
        $stmt->execute([':id' => (int)$_GET['id']]);
        $row = $stmt->fetch();
        if ($row) { $report = $row; $isEdit = true; }
        else { header('Location: /humanity_link/admin/reports.php'); exit; }
    } catch (PDOException $e) {
        header('Location: /humanity_link/admin/reports.php'); exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'campaign_id'        => !empty($_POST['campaign_id']) ? (int)$_POST['campaign_id'] : null,
        'report_title'       => trim($_POST['report_title']       ?? ''),
        'report_description' => trim($_POST['report_description'] ?? ''),
        'image_path'         => trim($_POST['image_path']         ?? ''),
    ];

    if (empty($data['report_title']))       $errors[] = 'Report title is required.';
    if (mb_strlen($data['report_title']) > 255) $errors[] = 'Title too long (max 255 chars).';
    if (empty($data['report_description'])) $errors[] = 'Report description is required.';

    if (empty($errors)) {
        try {
            if ($isEdit) {
                $stmt = $pdo->prepare("
                    UPDATE impact_reports SET
                        campaign_id=:cid, report_title=:title,
                        report_description=:desc, image_path=:img
                    WHERE id=:id
                ");
                $stmt->execute([
                    ':cid'   => $data['campaign_id'],
                    ':title' => $data['report_title'],
                    ':desc'  => $data['report_description'],
                    ':img'   => $data['image_path'] ?: null,
                    ':id'    => (int)$report['id'],
                ]);
                $_SESSION['flash_success'] = 'Report updated successfully.';
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO impact_reports (campaign_id, report_title, report_description, image_path)
                    VALUES (:cid, :title, :desc, :img)
                ");
                $stmt->execute([
                    ':cid'   => $data['campaign_id'],
                    ':title' => $data['report_title'],
                    ':desc'  => $data['report_description'],
                    ':img'   => $data['image_path'] ?: null,
                ]);
                $_SESSION['flash_success'] = 'Report "' . $data['report_title'] . '" created successfully.';
            }
            header('Location: /humanity_link/admin/reports.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Database error. Please try again.';
        }
    }
    $report = array_merge($report, $data);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Edit' : 'Add' ?> Report | HopeForward Admin</title>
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
                    <div class="topbar-title"><?= $isEdit ? 'Edit Report' : 'New Report' ?></div>
                    <div class="topbar-subtitle"><?= $isEdit ? 'Update report details' : 'Create a new impact report' ?></div>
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
                    <h1><?= $isEdit ? 'Edit Report' : 'Add Impact Report' ?></h1>
                    <p><?= $isEdit ? 'Update this report' : 'Document a mission outcome or transparency update' ?></p>
                </div>
                <a href="/humanity_link/admin/reports.php" class="btn-outline-admin">
                    <i class="bi bi-arrow-left"></i> Back to Reports
                </a>
            </div>

            <?php if (!empty($errors)): ?>
            <div class="admin-alert alert-error" style="margin-bottom:1.5rem;">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div><?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?></div>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start;">

                    <div style="display:flex;flex-direction:column;gap:1.5rem;">
                        <div class="form-card">
                            <div class="form-section-title">Report Details</div>
                            <div style="margin-bottom:1.25rem;">
                                <label class="admin-label" for="report_title">Report Title <span style="color:var(--red);">*</span></label>
                                <input type="text" id="report_title" name="report_title" class="admin-input"
                                       placeholder="e.g. Clean Water Reaches Village Lachhi"
                                       value="<?= htmlspecialchars($report['report_title']) ?>" required>
                            </div>
                            <div>
                                <label class="admin-label" for="report_description">Full Description <span style="color:var(--red);">*</span></label>
                                <textarea id="report_description" name="report_description" class="admin-textarea" rows="7"
                                          placeholder="Describe what was achieved, how many people were helped, key outcomes…"
                                          required><?= htmlspecialchars($report['report_description']) ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div style="display:flex;flex-direction:column;gap:1.5rem;">
                        <div class="form-card">
                            <div class="form-section-title">Report Settings</div>
                            <div style="margin-bottom:1.25rem;">
                                <label class="admin-label" for="campaign_id">Linked Campaign</label>
                                <select id="campaign_id" name="campaign_id" class="admin-select">
                                    <option value="">— Not linked —</option>
                                    <?php foreach ($campaignList as $c): ?>
                                    <option value="<?= $c['id'] ?>" <?= (string)$report['campaign_id'] === (string)$c['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($c['title']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="input-hint">Optionally link this report to a campaign.</div>
                            </div>
                            <div>
                                <label class="admin-label" for="image_path">Image Path</label>
                                <input type="text" id="image_path" name="image_path" class="admin-input"
                                       placeholder="assets/images/report1.jpg"
                                       value="<?= htmlspecialchars($report['image_path'] ?? '') ?>">
                                <div class="input-hint">Relative path from project root.</div>
                            </div>
                        </div>

                        <div style="display:flex;flex-direction:column;gap:.75rem;">
                            <button type="submit" class="btn-gold" style="width:100%;justify-content:center;padding:.8rem;">
                                <i class="bi bi-<?= $isEdit ? 'check-lg' : 'plus-lg' ?>"></i>
                                <?= $isEdit ? 'Save Changes' : 'Create Report' ?>
                            </button>
                            <a href="/humanity_link/admin/reports.php" class="btn-outline-admin" style="width:100%;justify-content:center;padding:.8rem;">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function toggleSidebar() {
    document.getElementById('adminSidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('show');
}
function updateTime() {
    document.getElementById('topbarTime').textContent =
        new Date().toLocaleTimeString('en-PK',{hour:'2-digit',minute:'2-digit'});
}
updateTime(); setInterval(updateTime, 1000);
</script>
</body>
</html>