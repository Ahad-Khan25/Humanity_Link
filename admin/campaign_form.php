<?php
// admin/campaign_form.php  —  Add & Edit Campaign
require_once 'includes/auth.php';
require_once dirname(__DIR__) . '/config/db.php';

$activePage = 'campaigns';
$isEdit     = false;
$campaign   = [
    'id'=>'','title'=>'','description'=>'',
    'goal_amount'=>'','amount_collected'=>'',
    'people_helped'=>'','status'=>'active','cover_image'=>''
];
$errors = [];

// Load existing campaign if editing
if (!empty($_GET['id'])) {
    try {
        $pdo  = getDB();
        $stmt = $pdo->prepare("SELECT * FROM campaigns WHERE id = :id");
        $stmt->execute([':id' => (int)$_GET['id']]);
        $row  = $stmt->fetch();
        if ($row) { $campaign = $row; $isEdit = true; }
        else { header('Location: /humanity_link/admin/campaigns.php'); exit; }
    } catch (PDOException $e) {
        header('Location: /humanity_link/admin/campaigns.php'); exit;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title'            => trim($_POST['title']            ?? ''),
        'description'      => trim($_POST['description']      ?? ''),
        'goal_amount'      => trim($_POST['goal_amount']      ?? ''),
        'amount_collected' => trim($_POST['amount_collected'] ?? ''),
        'people_helped'    => trim($_POST['people_helped']    ?? ''),
        'status'           => trim($_POST['status']           ?? 'active'),
        'cover_image'      => trim($_POST['cover_image']      ?? ''),
    ];

    // Validation
    if (empty($data['title']))                               $errors[] = 'Campaign title is required.';
    if (mb_strlen($data['title']) > 255)                    $errors[] = 'Title too long (max 255 chars).';
    if (empty($data['description']))                        $errors[] = 'Description is required.';
    if (!is_numeric($data['goal_amount']) || $data['goal_amount'] < 0) $errors[] = 'Enter a valid goal amount.';
    if (!is_numeric($data['amount_collected']) || $data['amount_collected'] < 0) $errors[] = 'Enter a valid amount collected.';
    if (!is_numeric($data['people_helped'])    || $data['people_helped']    < 0) $errors[] = 'Enter a valid people helped count.';
    if (!in_array($data['status'], ['active','completed','paused'])) $errors[] = 'Invalid status.';

    if (empty($errors)) {
        try {
            $pdo = getDB();
            if ($isEdit) {
                $stmt = $pdo->prepare("
                    UPDATE campaigns SET
                        title=:title, description=:description,
                        goal_amount=:goal, amount_collected=:collected,
                        people_helped=:helped, status=:status, cover_image=:img
                    WHERE id=:id
                ");
                $stmt->execute([
                    ':title'     => $data['title'],
                    ':description'=> $data['description'],
                    ':goal'      => (float)$data['goal_amount'],
                    ':collected' => (float)$data['amount_collected'],
                    ':helped'    => (int)$data['people_helped'],
                    ':status'    => $data['status'],
                    ':img'       => $data['cover_image'] ?: null,
                    ':id'        => (int)$campaign['id'],
                ]);
                $_SESSION['flash_success'] = 'Campaign "' . $data['title'] . '" updated successfully.';
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO campaigns (title, description, goal_amount, amount_collected, people_helped, status, cover_image)
                    VALUES (:title, :description, :goal, :collected, :helped, :status, :img)
                ");
                $stmt->execute([
                    ':title'      => $data['title'],
                    ':description'=> $data['description'],
                    ':goal'       => (float)$data['goal_amount'],
                    ':collected'  => (float)$data['amount_collected'],
                    ':helped'     => (int)$data['people_helped'],
                    ':status'     => $data['status'],
                    ':img'        => $data['cover_image'] ?: null,
                ]);
                $_SESSION['flash_success'] = 'Campaign "' . $data['title'] . '" created successfully.';
            }
            header('Location: /humanity_link/admin/campaigns.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Database error. Please try again.';
        }
    }

    // Repopulate form on error
    $campaign = array_merge($campaign, $data);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Edit' : 'Add' ?> Campaign | HopeForward Admin</title>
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
                    <div class="topbar-title"><?= $isEdit ? 'Edit Campaign' : 'New Campaign' ?></div>
                    <div class="topbar-subtitle"><?= $isEdit ? 'Update campaign details' : 'Create a new welfare campaign' ?></div>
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
                    <h1><?= $isEdit ? 'Edit Campaign' : 'Add New Campaign' ?></h1>
                    <p><?= $isEdit ? 'Update the details for "' . htmlspecialchars($campaign['title']) . '"' : 'Fill in the details to create a new campaign' ?></p>
                </div>
                <a href="/humanity_link/admin/campaigns.php" class="btn-outline-admin">
                    <i class="bi bi-arrow-left"></i> Back to Campaigns
                </a>
            </div>

            <?php if (!empty($errors)): ?>
            <div class="admin-alert alert-error" style="margin-bottom:1.5rem;">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div>
                    <?php foreach ($errors as $e): ?>
                    <div><?= htmlspecialchars($e) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start;">

                    <!-- Left: Main Fields -->
                    <div style="display:flex;flex-direction:column;gap:1.5rem;">

                        <div class="form-card">
                            <div class="form-section-title">Campaign Information</div>
                            <div style="margin-bottom:1.25rem;">
                                <label class="admin-label" for="title">Campaign Title <span style="color:var(--red);">*</span></label>
                                <input type="text" id="title" name="title" class="admin-input"
                                       placeholder="e.g. Winter Food Drive 2025"
                                       value="<?= htmlspecialchars($campaign['title']) ?>" required>
                            </div>
                            <div>
                                <label class="admin-label" for="description">Description <span style="color:var(--red);">*</span></label>
                                <textarea id="description" name="description" class="admin-textarea" rows="5"
                                          placeholder="Describe the campaign, its goals, and who it helps…"
                                          required><?= htmlspecialchars($campaign['description']) ?></textarea>
                            </div>
                        </div>

                        <div class="form-card">
                            <div class="form-section-title">Financial & Impact Data</div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
                                <div>
                                    <label class="admin-label" for="goal_amount">Goal Amount (PKR) <span style="color:var(--red);">*</span></label>
                                    <input type="number" id="goal_amount" name="goal_amount" class="admin-input"
                                           placeholder="500000" min="0" step="0.01"
                                           value="<?= htmlspecialchars($campaign['goal_amount']) ?>" required>
                                </div>
                                <div>
                                    <label class="admin-label" for="amount_collected">Amount Collected (PKR)</label>
                                    <input type="number" id="amount_collected" name="amount_collected" class="admin-input"
                                           placeholder="0" min="0" step="0.01"
                                           value="<?= htmlspecialchars($campaign['amount_collected']) ?>">
                                </div>
                            </div>
                            <div>
                                <label class="admin-label" for="people_helped">People Helped</label>
                                <input type="number" id="people_helped" name="people_helped" class="admin-input"
                                       placeholder="0" min="0"
                                       value="<?= htmlspecialchars($campaign['people_helped']) ?>">
                            </div>
                        </div>

                    </div>

                    <!-- Right: Settings -->
                    <div style="display:flex;flex-direction:column;gap:1.5rem;">

                        <div class="form-card">
                            <div class="form-section-title">Campaign Settings</div>
                            <div style="margin-bottom:1.25rem;">
                                <label class="admin-label" for="status">Status <span style="color:var(--red);">*</span></label>
                                <select id="status" name="status" class="admin-select">
                                    <option value="active"    <?= $campaign['status']==='active'    ? 'selected':'' ?>>Active</option>
                                    <option value="completed" <?= $campaign['status']==='completed' ? 'selected':'' ?>>Completed</option>
                                    <option value="paused"    <?= $campaign['status']==='paused'    ? 'selected':'' ?>>Paused</option>
                                </select>
                            </div>
                            <div>
                                <label class="admin-label" for="cover_image">Cover Image Path</label>
                                <input type="text" id="cover_image" name="cover_image" class="admin-input"
                                       placeholder="assets/images/campaign1.jpg"
                                       value="<?= htmlspecialchars($campaign['cover_image'] ?? '') ?>">
                                <div class="input-hint">Relative path from project root. Place image in assets/images/ first.</div>
                            </div>
                        </div>

                        <!-- Progress Preview -->
                        <?php
                        $pct = 0;
                        $goal_val      = (float)($campaign['goal_amount']      ?? 0);
                        $collected_val = (float)($campaign['amount_collected'] ?? 0);
                        if ($goal_val > 0 && $collected_val >= 0) {
                            $pct = min(100, round(($collected_val / $goal_val) * 100));
                        }
                        ?>
                        <div class="form-card">
                            <div class="form-section-title">Progress Preview</div>
                            <div style="display:flex;justify-content:space-between;font-size:.82rem;color:var(--text-muted);margin-bottom:.5rem;">
                                <span>₨<?= number_format((float)($campaign['amount_collected'] ?? 0)) ?> raised</span>
                                <span><?= $pct ?>%</span>
                            </div>
                            <div class="mini-progress" style="height:8px;">
                                <div class="mini-progress-bar" id="progressPreview" style="width:<?= $pct ?>%"></div>
                            </div>
                            <div style="font-size:.78rem;color:var(--text-muted);margin-top:.4rem;">
                                of ₨<?= number_format((float)($campaign['goal_amount'] ?? 0)) ?> goal
                            </div>
                        </div>

                        <!-- Submit -->
                        <div style="display:flex;flex-direction:column;gap:.75rem;">
                            <button type="submit" class="btn-gold" style="width:100%;justify-content:center;padding:.8rem;">
                                <i class="bi bi-<?= $isEdit ? 'check-lg' : 'plus-lg' ?>"></i>
                                <?= $isEdit ? 'Save Changes' : 'Create Campaign' ?>
                            </button>
                            <a href="/nonprofit/admin/campaigns.php" class="btn-outline-admin" style="width:100%;justify-content:center;padding:.8rem;">
                                Cancel
                            </a>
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
// Live progress bar preview
function updatePreview() {
    const goal = parseFloat(document.getElementById('goal_amount').value) || 0;
    const col  = parseFloat(document.getElementById('amount_collected').value) || 0;
    const pct  = goal > 0 ? Math.min(100, Math.round((col / goal) * 100)) : 0;
    document.getElementById('progressPreview').style.width = pct + '%';
}
document.getElementById('goal_amount').addEventListener('input', updatePreview);
document.getElementById('amount_collected').addEventListener('input', updatePreview);
function updateTime() {
    document.getElementById('topbarTime').textContent =
        new Date().toLocaleTimeString('en-PK',{hour:'2-digit',minute:'2-digit'});
}
updateTime(); setInterval(updateTime, 1000);
</script>
</body>
</html>