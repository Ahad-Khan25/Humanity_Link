<?php
// index.php  —  Home Page
$pageTitle  = 'Home';
$activePage = 'home';
require_once 'config/db.php';

// Fetch active campaigns for featured section
try {
    $pdo = getDB();
    $stmt = $pdo->query("SELECT * FROM campaigns WHERE status = 'active' ORDER BY created_at DESC LIMIT 3");
    $campaigns = $stmt->fetchAll();

    // Totals for stats
    $stats = $pdo->query("
        SELECT
            SUM(amount_collected) AS total_raised,
            SUM(people_helped)    AS total_helped,
            COUNT(*)              AS total_campaigns
        FROM campaigns
    ")->fetch();
    $donorCount = $pdo->query("SELECT COUNT(DISTINCT phone) FROM donations")->fetchColumn();

} catch (PDOException $e) {
    $campaigns  = [];
    $stats      = ['total_raised' => 1850000, 'total_helped' => 11120, 'total_campaigns' => 5];
    $donorCount = 0;
}

$totalRaised  = $stats['total_raised']   ?? 1850000;
$totalHelped  = $stats['total_helped']   ?? 11120;
$totalCampaigns = $stats['total_campaigns'] ?? 5;

include 'includes/header.php';
?>

<!-- ─── HERO SECTION ────────────────────────────────────── -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Left Content -->
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="hero-badge fade-up">
                        <i class="bi bi-heart-pulse-fill"></i>
                        Working for a better Pakistan since 2026
                    </div>

                    <h1 class="hero-title fade-up delay-1">
                        Together We Can <span class="accent">Restore</span><br>
                        Hope & Dignity
                    </h1>

                    <p class="hero-subtitle fade-up delay-2">
                        Humanity Link is a nonprofit organization dedicated to uplifting vulnerable communities across Pakistan. Through food drives, clean water projects, education initiatives, and emergency relief efforts, we strive to create lasting change and empower those in need.
                    </p>

                    <div class="d-flex flex-wrap gap-3 fade-up delay-3">
                        <a href="support.php" class="btn-primary-custom">
                            <i class="bi bi-heart-fill"></i> Donate Now
                        </a>
                        <a href="impact.php" class="btn-outline-custom">
                            <i class="bi bi-play-circle-fill"></i> Our Impact
                        </a>
                    </div>

                    <div class="hero-stats fade-up delay-4">
                        <div class="hero-stat-item">
                            <span class="hero-stat-number" data-counter data-target="<?= (int)$totalHelped ?>" data-suffix="+">0</span>
                            <div class="hero-stat-label">Lives Touched</div>
                        </div>
                        <div class="hero-stat-item">
                            <span class="hero-stat-number" data-counter data-target="<?= round($totalRaised / 100000, 1) ?>" data-float="true" data-prefix="₨" data-suffix="L+">0</span>
                            <div class="hero-stat-label">Funds Raised</div>
                        </div>
                        <div class="hero-stat-item">
                            <span class="hero-stat-number" data-counter data-target="<?= (int)$totalCampaigns ?>" data-suffix="">0</span>
                            <div class="hero-stat-label">Campaigns Run</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Image -->
            <div class="col-lg-6">
                <div class="hero-image-wrap fade-up delay-2">
                    <div class="hero-image-card">
                        <img src="assets/images/hero.png"
                             alt="Volunteers distributing food packages"
                             onerror="this.style.background='linear-gradient(135deg,#1B2D42,#243B55)';this.style.height='100%';this.alt='';">
                    </div>
                    <div class="hero-floating-card">
                        <div class="icon-wrap"><i class="bi bi-people-fill"></i></div>
                        <div>
                            <div class="card-stat" data-counter data-target="<?= (int)$totalHelped ?>" data-suffix="+">0</div>
                            <div class="card-label">People Helped</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ─── MISSION STRIP ───────────────────────────────────── -->
<div class="mission-strip">
    <div class="container">
        <i class="bi bi-heart-fill"></i>
        <p>Education &nbsp;·&nbsp; HealthCare &nbsp;·&nbsp; Food &nbsp;·&nbsp;Disaster Relief &nbsp;·&nbsp; Orphan Support</p>
    </div>
</div>

<!-- ─── ABOUT SNAPSHOT ──────────────────────────────────── -->
<section class="py-6 py-md-7" style="padding-top:5rem;padding-bottom:5rem;">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 reveal">
                <div style="position:relative;">
                    <div style="border-radius:var(--radius-lg);overflow:hidden;aspect-ratio:1/1;background:var(--navy-800);">
                        <img src="assets/images/about.jpg" alt="Our team" style="width:100%;height:100%;object-fit:cover;"
                             onerror="this.style.display='none'">
                    </div>
                    <!-- Accent card -->
                    <div style="position:absolute;bottom:2rem;right:-1.5rem;background:var(--gold-500);color:var(--navy-900);border-radius:var(--radius-md);padding:1.25rem 1.5rem;box-shadow:var(--shadow-lg);min-width:160px;text-align:center;">
                        <div style="font-family:'Playfair Display',serif;font-size:2rem;font-weight:800;line-height:1;">Humanity Link</div>
                        <div style="font-size:.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;margin-top:.25rem;">Since 2026</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 reveal">
                <div class="section-label"><span>Who We Are</span></div>
                <h2 class="section-title">A Community Built<br>on Compassion</h2>
                <div class="divider"></div>
                <p style="color:var(--text-muted);line-height:1.8;margin-bottom:1.25rem;">
                    Humanity Link is a nonprofit organization founded in 2026 with a mission to uplift people in need. Established in 2026 by a group of university students, it is based in Wah Cantt, Punjab. This society is the vision of a group of students wanting to make a change in the world. We are dedicated to providing food, clean water, education, and emergency relief to vulnerable communities across Pakistan. With a focus on transparency and community-led initiatives, we strive to create lasting impact and restore hope for a better future.
                </p>

                <div class="row g-3 mb-3">
                    <?php
                    $values = [
                        ['bi-shield-check-fill', 'Transparent',    'Every rupee is accounted for.'],
                        ['bi-people-fill',        'Community-Led',  'Driven by locals who know the need.'],
                        ['bi-lightning-charge-fill','Rapid Response','On the ground within 24 hours.'],
                    ];
                    foreach ($values as $v): ?>
                    <div class="col-md-4">
                        <div class="d-flex gap-3 align-items-start">
                            <div style="width:40px;height:40px;background:var(--gold-light);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--gold-500);font-size:1rem;flex-shrink:0;">
                                <i class="bi <?= $v[0] ?>"></i>
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:.9rem;color:var(--navy-900);margin-bottom:.2rem;"><?= $v[1] ?></div>
                                <div style="font-size:.82rem;color:var(--text-muted);"><?= $v[2] ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <a href="about.php" class="btn-navy mt-2">Learn Our Story <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ─── FEATURED CAMPAIGNS ──────────────────────────────── -->
<?php if (!empty($campaigns)): ?>
<!-- ─── FEATURED CAMPAIGNS ──────────────────────────────── -->
<section class="py-5 bg-cream">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="section-label justify-content-center">Primary Missions</div>
            <h2 class="section-title">Causes That Are<br>Our Primary Focus</h2>
            <div class="divider centered"></div>
            <p class="section-subtitle mx-auto">Each campaign represents real people with real needs. Your contribution makes a measurable difference.</p>
        </div>

        <div class="row g-4">

            <!-- Card 1: Back to School -->
            <div class="col-lg-4 col-md-6 reveal">
                <div class="cause-card">
                    <div class="cause-card-img">
                        <img src="assets/images/campaign3.jpg"
                             alt="Back to School Program"
                             onerror="this.style.display='none'">
                        <span class="cause-card-badge badge-active">Active</span>
                    </div>
                    <div class="cause-card-body">
                        <h5>Back to School Program</h5>
                        <p>Distributing school bags, stationery, and uniforms to children from low-income families to ensure no child misses out on education.</p>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div style="width:36px;height:36px;background:var(--gold-light);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--gold-500);flex-shrink:0;">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <div>
                                <div style="font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:var(--navy-900);line-height:1;">860</div>
                                <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.05em;">Students Admitted</div>
                            </div>
                        </div>
                        <a href="support.php" class="btn-primary-custom" style="font-size:.85rem;padding:.55rem 1.25rem;">
                            <i class="bi bi-heart-fill"></i> Support This Cause
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 2: Medical Relief -->
            <div class="col-lg-4 col-md-6 reveal" style="transition-delay:.1s">
                <div class="cause-card">
                    <div class="cause-card-img">
                        <img src="assets/images/medical.jpg"
                             alt="Medical Relief Program"
                             onerror="this.style.display='none'">
                        <span class="cause-card-badge badge-active">Active</span>
                    </div>
                    <div class="cause-card-body">
                        <h5>Medical Relief Program</h5>
                        <p>Providing free medical consultations, medicines, and treatment to underprivileged patients who cannot afford basic healthcare.</p>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div style="width:36px;height:36px;background:var(--gold-light);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--gold-500);flex-shrink:0;">
                                <i class="bi bi-heart-pulse-fill"></i>
                            </div>
                            <div>
                                <div style="font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:var(--navy-900);line-height:1;">1,240</div>
                                <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.05em;">Patients Helped</div>
                            </div>
                        </div>
                        <a href="support.php" class="btn-primary-custom" style="font-size:.85rem;padding:.55rem 1.25rem;">
                            <i class="bi bi-heart-fill"></i> Support This Cause
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5 reveal">
            <a href="impact.php" class="btn-navy">
                View All Campaigns <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ─── STATS SECTION ───────────────────────────────────── -->
<section class="stats-section">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="section-label justify-content-center" style="color:var(--gold-400);">Our Impact in Numbers</div>
            <h2 class="section-title" style="color:var(--white);">The Change We've Created Together</h2>
        </div>
        <div class="row g-0">
            <?php
            $statItems = [
                ['bi-people-fill',        $totalHelped,  '',  '+',  false, 'People Helped'],
                ['bi-currency-rupee',     round($totalRaised/1000000, 1), 'M+', '', true,  'PKR Raised'],
                ['bi-flag-fill',          $totalCampaigns, '', '+', false, 'Campaigns Run'],
                ['bi-geo-alt-fill',       3,             '',  '+', false, 'Cities Reached'],
            ];
            foreach ($statItems as $i => [$icon, $val, $suffix, $extra, $float, $label]):
            ?>
            <div class="col-6 col-md-3 reveal" style="transition-delay:<?= $i * 0.1 ?>s">
                <div class="stat-box">
                    <div class="stat-icon"><i class="bi <?= $icon ?>"></i></div>
                    <span class="stat-number"
                          data-counter
                          data-target="<?= $val ?>"
                          data-suffix="<?= $suffix . $extra ?>"
                          <?= $float ? 'data-float="true"' : '' ?>
                          >0</span>
                    <div class="stat-label"><?= $label ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ─── QUOTE SECTION ───────────────────────────────────── -->
<section class="quote-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center reveal">
                <p class="quote-text">
                    "The best of people are those who are most beneficial to others."
                </p>
                <div class="quote-author">— Prophet Muhammad ﷺ (Hadith)</div>
            </div>
        </div>
    </div>
</section>

<!-- ─── HOW TO DONATE ───────────────────────────────────── -->
<section class="py-5" style="padding-top:5rem;padding-bottom:5rem;">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="section-label justify-content-center">Simple Process</div>
            <h2 class="section-title">How Your Donation Works</h2>
            <div class="divider centered"></div>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            $steps = [
                ['1', 'bi-heart-fill',         'Choose to Give',    'Visit our Support page and decide how much you would like to contribute.'],
                ['2', 'bi-bank2',              'Transfer Funds',    'Send your donation via our bank account or Easypaisa mobile wallet.'],
                ['3', 'bi-pencil-fill',        'Record Your Gift',  'Fill in the donation form so we can acknowledge your generosity.'],
                ['4', 'bi-people-fill',        'We Deliver Impact', 'Your funds reach beneficiaries through transparent, audited missions.'],
            ];
            foreach ($steps as $i => [$num, $icon, $title, $desc]):
            ?>
            <div class="col-lg-3 col-md-6 reveal" style="transition-delay:<?= $i * 0.1 ?>s">
                <div style="text-align:center;padding:1.5rem 1rem;">
                    <div style="position:relative;display:inline-flex;margin-bottom:1.5rem;">
                        <div style="width:70px;height:70px;background:var(--gold-light);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--gold-500);font-size:1.6rem;">
                            <i class="bi <?= $icon ?>"></i>
                        </div>
                        <div style="position:absolute;top:-6px;right:-6px;width:24px;height:24px;background:var(--navy-900);color:var(--white);border-radius:50%;font-size:.7rem;font-weight:700;display:flex;align-items:center;justify-content:center;"><?= $num ?></div>
                    </div>
                    <h5 style="font-size:1rem;color:var(--navy-900);margin-bottom:.5rem;"><?= $title ?></h5>
                    <p style="font-size:.87rem;color:var(--text-muted);line-height:1.65;margin:0;"><?= $desc ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ─── CTA SECTION ─────────────────────────────────────── -->
<section class="cta-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8 reveal">
                <h2 class="mb-2">Ready to Make a Difference?</h2>
                <p class="mb-0">Every rupee you donate goes directly to helping those who need it most. Join donors who trust HumanityLink to make a difference.</p>
            </div>
            <div class="col-lg-4 text-lg-end reveal">
                <a href="support.php" class="btn-navy">
                    <i class="bi bi-heart-fill me-1"></i> Donate Today
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
