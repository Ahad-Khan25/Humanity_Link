<?php
// impact.php  —  Our Impact Page
$pageTitle  = 'Our Impact';
$activePage = 'impact';
require_once 'config/db.php';

try {
    $pdo = getDB();
    $allCampaigns = $pdo->query("SELECT * FROM campaigns ORDER BY created_at DESC")->fetchAll();
    $reports      = $pdo->query("
        SELECT ir.*, c.title AS campaign_title
        FROM impact_reports ir
        LEFT JOIN campaigns c ON c.id = ir.campaign_id
        ORDER BY ir.created_at DESC
    ")->fetchAll();
    $stats = $pdo->query("
        SELECT
            SUM(amount_collected) AS total_raised,
            SUM(people_helped)    AS total_helped,
            COUNT(*)              AS total_campaigns,
            SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) AS completed
        FROM campaigns
    ")->fetch();
} catch (PDOException $e) {
    $allCampaigns = []; $reports = [];
    $stats = ['total_raised' => 1850000, 'total_helped' => 11120, 'total_campaigns' => 5, 'completed' => 2];
}

include 'includes/header.php';
?>

<!-- ─── PAGE HERO ───────────────────────────────────────── -->
<section class="impact-hero">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-7 fade-up">
                <div class="section-label justify-content-center" style="color:var(--gold-400);">Real Change</div>
                <h1 class="hero-title mb-3">Our Impact</h1>
                <p style="color:rgba(255,255,255,.65);font-size:1.05rem;line-height:1.8;max-width:560px;margin:0 auto;">
                    Every campaign, every meal served, every well drilled — here is the documented record of what your trust and generosity has made possible.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ─── IMPACT STATS ─────────────────────────────────────── -->
<section class="py-5 bg-cream" style="padding-top:4rem;padding-bottom:4rem;">
    <div class="container">
        <div class="row g-3 justify-content-center">
            <?php
            $iStats = [
                ['bi-people-fill',       (int)($stats['total_helped'] ?? 11120), '+', false, 'People Helped',     'var(--navy-900)'],
                ['bi-currency-rupee',    round(($stats['total_raised'] ?? 1850000)/1000000, 1), 'M+', true, 'PKR Raised', 'var(--navy-900)'],
                ['bi-flag-fill',         (int)($stats['total_campaigns'] ?? 5), '',   false, 'Total Campaigns',   'var(--navy-900)'],
                ['bi-check-circle-fill', (int)($stats['completed'] ?? 2), '',          false, 'Completed Missions','var(--navy-900)'],
            ];
            foreach ($iStats as $i => [$icon, $val, $suf, $fl, $label, $col]):
            ?>
            <div class="col-6 col-md-3 reveal" style="transition-delay:<?= $i * 0.1 ?>s">
                <div style="background:var(--white);border-radius:var(--radius-md);padding:1.75rem 1.25rem;text-align:center;border:1px solid var(--border);box-shadow:var(--shadow-sm);">
                    <div style="width:52px;height:52px;background:var(--gold-light);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--gold-500);font-size:1.3rem;margin:0 auto 1rem;">
                        <i class="bi <?= $icon ?>"></i>
                    </div>
                    <div style="font-family:'Playfair Display',serif;font-size:2rem;font-weight:800;color:<?= $col ?>;line-height:1;"
                         data-counter data-target="<?= $val ?>" data-suffix="<?= $suf ?>" <?= $fl ? 'data-float="true"' : '' ?>>0</div>
                    <div style="font-size:.78rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.07em;margin-top:.4rem;"><?= $label ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ─── ALL CAMPAIGNS ────────────────────────────────────── -->
<section class="py-5" style="padding-top:5rem;padding-bottom:5rem;">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="section-label justify-content-center">All Campaigns</div>
            <h2 class="section-title">Every Cause We've<br>Championed</h2>
            <div class="divider centered"></div>
        </div>

        <?php if (!empty($allCampaigns)): ?>
        <!-- Filter tabs -->
        <div class="d-flex justify-content-center gap-2 flex-wrap mb-5 reveal">
            <button class="filter-btn active" data-filter="all">All Campaigns</button>
            <button class="filter-btn" data-filter="active">Active</button>
            <button class="filter-btn" data-filter="completed">Completed</button>
        </div>

        <div class="row g-4" id="campaignGrid">
            <?php foreach ($allCampaigns as $i => $c):
                $pct = $c['goal_amount'] > 0 ? min(100, round(($c['amount_collected'] / $c['goal_amount']) * 100)) : 0;
            ?>
            <div class="col-lg-4 col-md-6 campaign-item reveal" data-status="<?= $c['status'] ?>" style="transition-delay:<?= ($i % 3) * 0.1 ?>s">
                <div class="cause-card">
                    <div class="cause-card-img">
                        <img src="<?= htmlspecialchars($c['cover_image'] ?? '') ?>"
                             alt="<?= htmlspecialchars($c['title']) ?>"
                             onerror="this.style.display='none'">
                        <span class="cause-card-badge badge-<?= htmlspecialchars($c['status']) ?>">
                            <?= ucfirst(htmlspecialchars($c['status'])) ?>
                        </span>
                    </div>
                    <div class="cause-card-body">
                        <h5><?= htmlspecialchars($c['title']) ?></h5>
                        <p><?= htmlspecialchars(mb_substr($c['description'], 0, 130)) ?>…</p>
                        <div class="cause-progress">
                            <div class="progress-bar-label">
                                <span>₨<?= number_format($c['amount_collected']) ?> raised</span>
                                <span><?= $pct ?>%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" data-width="<?= $pct ?>" style="width:0%"
                                     role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span style="font-size:.8rem;color:var(--text-muted);">
                                <i class="bi bi-people-fill me-1" style="color:var(--gold-500);"></i>
                                <?= number_format($c['people_helped']) ?> people helped
                            </span>
                            <?php if ($c['status'] === 'active'): ?>
                            <a href="support.php" class="btn-primary-custom" style="font-size:.8rem;padding:.4rem 1rem;">
                                <i class="bi bi-heart-fill"></i> Support
                            </a>
                            <?php else: ?>
                            <span style="font-size:.8rem;color:var(--emerald);font-weight:600;">
                                <i class="bi bi-check-circle-fill me-1"></i>Goal Reached
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-flag" style="font-size:3rem;opacity:.3;"></i>
            <p class="mt-3">No campaigns found. Check back soon.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ─── IMPACT REPORTS ───────────────────────────────────── -->
<?php if (!empty($reports)): ?>
<section class="py-5 bg-cream" style="padding-top:5rem;padding-bottom:5rem;">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="section-label justify-content-center">Documented Outcomes</div>
            <h2 class="section-title">Mission Reports</h2>
            <div class="divider centered"></div>
            <p class="section-subtitle mx-auto">Transparency is core to who we are. Read the detailed outcomes of our completed and ongoing operations.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($reports as $i => $r): ?>
            <div class="col-lg-4 col-md-6 reveal" style="transition-delay:<?= ($i % 3) * 0.1 ?>s">
                <div class="report-card">
                    <div class="report-card-img">
                        <img src="<?= htmlspecialchars($r['image_path'] ?? '') ?>"
                             alt="<?= htmlspecialchars($r['report_title']) ?>"
                             onerror="this.style.display='none'">
                    </div>
                    <div class="report-card-body">
                        <?php if (!empty($r['campaign_title'])): ?>
                        <div style="font-size:.73rem;font-weight:600;color:var(--gold-500);text-transform:uppercase;letter-spacing:.07em;margin-bottom:.4rem;">
                            <?= htmlspecialchars($r['campaign_title']) ?>
                        </div>
                        <?php endif; ?>
                        <h5><?= htmlspecialchars($r['report_title']) ?></h5>
                        <p><?= htmlspecialchars(mb_substr($r['report_description'], 0, 140)) ?>…</p>
                        <div style="font-size:.75rem;color:var(--text-muted);margin-top:1rem;">
                            <i class="bi bi-calendar3 me-1"></i>
                            <?= date('d M Y', strtotime($r['created_at'])) ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ─── SUCCESS STORIES / TESTIMONIALS ──────────────────── -->
<section class="py-5" style="padding-top:5rem;padding-bottom:5rem;">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="section-label justify-content-center">Voices from the Field</div>
            <h2 class="section-title">Stories of Change</h2>
            <div class="divider centered"></div>
        </div>
        <div class="row g-4">
            <?php
            $stories = [
                ['Nadia Bibi',   'Nowshera',   'bi-person-circle', 'The food package arrived just when we had nothing left. My children ate a proper meal for the first time in days. May Allah reward everyone who donated.'],
                ['Haji Karim',   'Swabi',      'bi-person-circle', 'The hand pump they installed changed everything for our village. Women no longer walk 3 kilometres for water. It is a true blessing.'],
                ['Yasir Ahmed',  'Charsadda',  'bi-person-circle', 'After the flood we lost everything. HopeForward reached us within a day with food and blankets. I do not know how we would have survived without them.'],
            ];
            foreach ($stories as $i => $s):
            ?>
            <div class="col-lg-4 col-md-6 reveal" style="transition-delay:<?= $i * 0.1 ?>s">
                <div style="background:var(--white);border-radius:var(--radius-md);padding:2rem;border:1px solid var(--border);box-shadow:var(--shadow-sm);height:100%;position:relative;">
                    <div style="color:var(--gold-400);font-size:2.5rem;font-family:'Playfair Display',serif;line-height:.8;margin-bottom:.75rem;">"</div>
                    <p style="color:var(--text-muted);font-size:.9rem;line-height:1.75;font-style:italic;margin-bottom:1.5rem;"><?= $s[3] ?></p>
                    <div style="display:flex;align-items:center;gap:.75rem;border-top:1px solid var(--border);padding-top:1rem;">
                        <i class="bi <?= $s[2] ?>" style="font-size:2rem;color:var(--navy-700);"></i>
                        <div>
                            <div style="font-weight:600;font-size:.9rem;color:var(--navy-900);"><?= $s[0] ?></div>
                            <div style="font-size:.78rem;color:var(--text-muted);"><?= $s[1] ?>, KPK</div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ─── CTA ─────────────────────────────────────────────── -->
<section class="cta-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8 reveal">
                <h2 class="mb-2">Help Us Write the Next Chapter</h2>
                <p class="mb-0">These stories are only possible because of people like you. Your donation today becomes someone's story of hope tomorrow.</p>
            </div>
            <div class="col-lg-4 text-lg-end reveal">
                <a href="support.php" class="btn-navy">
                    <i class="bi bi-heart-fill me-1"></i> Donate Now
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Filter script -->
<style>
.filter-btn {
    padding: .45rem 1.25rem;
    border-radius: 50px;
    border: 1.5px solid var(--border);
    background: var(--white);
    font-size: .85rem;
    font-weight: 600;
    color: var(--text-muted);
    cursor: pointer;
    transition: var(--transition);
}
.filter-btn:hover, .filter-btn.active {
    background: var(--navy-900);
    border-color: var(--navy-900);
    color: var(--white);
}
</style>
<script>
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const filter = btn.dataset.filter;
        document.querySelectorAll('.campaign-item').forEach(item => {
            item.style.display = (filter === 'all' || item.dataset.status === filter) ? '' : 'none';
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
