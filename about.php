<?php
// about.php  —  About Us Page
$pageTitle  = 'About Us';
$activePage = 'about';
include 'includes/header.php';
?>

<!-- ─── PAGE HERO ───────────────────────────────────────── -->
<section class="about-hero">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-7 fade-up">
                <div class="section-label justify-content-center" style="color:var(--gold-400);">
                    Our Story
                </div>
                <h1 class="hero-title mb-3">About HopeForward</h1>
                <p style="color:rgba(255,255,255,.65);font-size:1.05rem;line-height:1.8;max-width:580px;margin:0 auto;">
                    A movement born from empathy — driven by dedicated volunteers committed to restoring dignity and hope to those who need it most.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ─── WHO WE ARE ──────────────────────────────────────── -->
<section class="py-5 bg-white" style="padding-top:5rem;padding-bottom:5rem;">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <div class="section-label">Our Foundation</div>
                <h2 class="section-title">Who We Are</h2>
                <div class="divider"></div>
                <p style="color:var(--text-muted);line-height:1.85;margin-bottom:1rem;">
                    HumanityLink was established in 2026 in Wah Cantt by SP24-BSE batch from COMSATS Universiry Wah Campus. What started as a university society project now works in Wah Cantt, Rawalpindi and Islamabad and supports anyone in need. With plans to expand this initiative across Pakistan, we are committed to reaching every corner of the country where help is needed.
                </p>
                <p style="color:var(--text-muted);line-height:1.85;margin-bottom:1rem;">
                    We operate on a principle of radical transparency — every donation is tracked, every mission is documented, and our impact reports are publicly shared. We believe the people who give deserve to see exactly where their generosity goes.
                </p>
                <p style="color:var(--text-muted);line-height:1.85;">
                    Our team includes social workers, healthcare volunteers, and educators who run learning programs. United by a single purpose: <strong style="color:var(--navy-900);">no one should be left behind.</strong>
                </p>
            </div>
            <div class="col-lg-6 reveal">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div style="border-radius:var(--radius-md);overflow:hidden;aspect-ratio:1;background:var(--navy-800);">
                        <img src="assets/images/team1.jpg" alt="Volunteers" style="width:100%;height:100%;object-fit:cover;" onerror="this.style.display='none'">
                    </div>
                    <div style="border-radius:var(--radius-md);overflow:hidden;aspect-ratio:1;background:var(--navy-700);margin-top:2rem;">
                        <img src="assets/images/team2.jpg" alt="Distribution" style="width:100%;height:100%;object-fit:cover;" onerror="this.style.display='none'">
                    </div>
                    <div style="border-radius:var(--radius-md);overflow:hidden;aspect-ratio:1;background:var(--navy-700);margin-top:-2rem;">
                        <img src="assets/images/team3.jpg" alt="Water project" style="width:100%;height:100%;object-fit:cover;" onerror="this.style.display='none'">
                    </div>
                    <div style="border-radius:var(--radius-md);overflow:hidden;aspect-ratio:1;background:var(--navy-800);">
                        <img src="assets/images/team4.jpg" alt="Education" style="width:100%;height:100%;object-fit:cover;" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── MISSION & VISION ─────────────────────────────────── -->
<section class="py-5 bg-cream" style="padding-top:5rem;padding-bottom:5rem;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6 reveal">
                <div style="background:var(--navy-900);border-radius:var(--radius-lg);padding:2.5rem;height:100%;position:relative;overflow:hidden;">
                    <div style="position:absolute;top:-20px;right:-20px;width:100px;height:100px;border-radius:50%;background:rgba(212,168,83,.08);"></div>
                    <div style="width:54px;height:54px;background:rgba(212,168,83,.15);border:1px solid rgba(212,168,83,.3);border-radius:14px;display:flex;align-items:center;justify-content:center;color:var(--gold-400);font-size:1.4rem;margin-bottom:1.5rem;">
                        <i class="bi bi-bullseye"></i>
                    </div>
                    <h3 style="color:var(--white);font-size:1.5rem;margin-bottom:1rem;">Our Mission</h3>
                    <p style="color:rgba(255,255,255,.65);line-height:1.8;margin:0;">
                        To provide immediate and sustainable relief to underprivileged families and communities in Pakistan through food assistance, healthcare support, educational support, and emergency need projects — with full transparency and accountability to our donors and beneficiaries.
                    </p>
                </div>
            </div>
            <div class="col-lg-6 reveal">
                <div style="background:var(--gold-500);border-radius:var(--radius-lg);padding:2.5rem;height:100%;position:relative;overflow:hidden;">
                    <div style="position:absolute;bottom:-20px;left:-20px;width:100px;height:100px;border-radius:50%;background:rgba(13,27,42,.08);"></div>
                    <div style="width:54px;height:54px;background:rgba(13,27,42,.1);border-radius:14px;display:flex;align-items:center;justify-content:center;color:var(--navy-900);font-size:1.4rem;margin-bottom:1.5rem;">
                        <i class="bi bi-eye-fill"></i>
                    </div>
                    <h3 style="color:var(--navy-900);font-size:1.5rem;margin-bottom:1rem;">Our Vision</h3>
                    <p style="color:rgba(13,27,42,.75);line-height:1.8;margin:0;">
                        A Pakistan where every family has access to food, clean water, education, and healthcare — where no child goes to bed hungry and no community is left without support in times of crisis. We envision a self-sufficient society built on compassion and mutual aid.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── FOUNDING STORY / TIMELINE ───────────────────────── -->
<section class="py-5" style="padding-top:5rem;padding-bottom:5rem;">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5 reveal">
                <div class="section-label">Our Journey</div>
                <h2 class="section-title">How It All<br>Started</h2>
                <div class="divider"></div>
                <p style="color:var(--text-muted);line-height:1.8;">
                    May 2026 where one idea, one desire to do something good, to give back to the commuity and to make a difference in the lives of those who are less fortunate, sparked the creation of HumanityLink. What began as a small group of university students coming together to help one soul at a time now helps people in 3 cities and has plans to expand across Pakistan. Our journey is a testament to the power of collective action and the belief that even the smallest efforts can create ripples of change in the world.
                </p>
            </div>
            <div class="col-lg-7 reveal">
                <div class="timeline">
                    <?php
                    $milestones = [
                        ['2026', 'Foundation', 'HumanityLink is founded.'],
                        // ['2019', 'Expanding Reach', 'Distribution drives extended to Nowshera and Charsadda. 500+ families supported.'],
                        // ['2020', 'COVID Response', 'Emergency ration packs distributed to 2,000+ families during the pandemic lockdown.'],
                        // ['2021', 'Clean Water Initiative', 'First water pump installed in Village Lachhi, Swabi — serving 600 residents.'],
                        // ['2022', 'Education Program', 'Back-to-School drive equips 860 children with school supplies and uniforms.'],
                        // ['2023', 'Flood Relief', 'Rapid-response team deployed for 5,200 flood-affected families within 24 hours.'],
                        // ['2024', 'Orphan Support Fund', 'Monthly stipend and nutrition program launched for 320 orphaned children.'],
                    ];
                    foreach ($milestones as $m):
                    ?>
                    <div class="timeline-item">
                        <div class="tl-date"><?= $m[0] ?></div>
                        <h6><?= $m[1] ?></h6>
                        <p><?= $m[2] ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── CORE VALUES ──────────────────────────────────────── -->
<section class="py-5 bg-cream" style="padding-top:5rem;padding-bottom:5rem;">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="section-label justify-content-center">What We Stand For</div>
            <h2 class="section-title">Our Core Values</h2>
            <div class="divider centered"></div>
        </div>
        <div class="row g-4">
            <?php
            $values = [
                ['bi-shield-check-fill', 'Transparency',   'We publish full financial and impact reports. Every donor can see exactly where their money goes.'],
                ['bi-people-fill',        'Community First','Our programs are designed with and for the communities we serve — not imposed from the outside.'],
                ['bi-lightning-charge-fill','Rapid Action', 'In emergencies, we mobilise within 24 hours. Speed saves lives.'],
                ['bi-lock-fill',          'Accountability', 'We hold ourselves to the highest standards of conduct and financial management.'],
                ['bi-award-fill',         'Dignity',        'Every beneficiary is treated with respect and compassion, never as a charity case.'],
                ['bi-recycle',            'Sustainability', 'We design solutions that outlast our presence — self-sufficient water systems, education programs, livelihood support.'],
            ];
            foreach ($values as $i => $v):
            ?>
            <div class="col-lg-4 col-md-6 reveal" style="transition-delay:<?= $i * 0.08 ?>s">
                <div class="value-card">
                    <div class="value-icon"><i class="bi <?= $v[0] ?>"></i></div>
                    <h5><?= $v[1] ?></h5>
                    <p><?= $v[2] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ─── CONTACT / REACH US ───────────────────────────────── -->
<section class="py-5" style="padding-top:5rem;padding-bottom:5rem;">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5 reveal">
                <div class="section-label">Get In Touch</div>
                <h2 class="section-title">Reach Out to Us</h2>
                <div class="divider"></div>
                <p style="color:var(--text-muted);line-height:1.8;margin-bottom:2rem;">
                    Whether you want to volunteer, partner with us, inquire about our programs, or simply say hello — we would love to hear from you. Our team responds within 24 hours.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="support.php" class="btn-primary-custom"><i class="bi bi-heart-fill"></i> Donate Now</a>
                    <a href="https://wa.me/923001234567" target="_blank" class="btn-navy"><i class="bi bi-whatsapp"></i> WhatsApp Us</a>
                </div>
            </div>
            <div class="col-lg-7 reveal">
                <div class="row g-3">
                    <?php
                    $contacts = [
                        ['bi-geo-alt-fill',    'Our Location',    'Peshawar, Khyber Pakhtunkhwa, Pakistan', '#'],
                        ['bi-telephone-fill',  'Phone',           '+92 300 1234567', 'tel:+923001234567'],
                        ['bi-envelope-fill',   'Email',           'hopeforward@gmail.com', 'mailto:hopeforward@gmail.com'],
                        ['bi-whatsapp',        'WhatsApp',        '+92 300 1234567', 'https://wa.me/923001234567'],
                        ['bi-youtube',         'YouTube',         'youtube.com/@hopeforward', 'https://youtube.com'],
                        ['bi-instagram',       'Instagram',       '@hopeforward.pk', 'https://instagram.com'],
                    ];
                    foreach ($contacts as $c):
                    ?>
                    <div class="col-md-6">
                        <div class="contact-info-card">
                            <div class="ci-icon"><i class="bi <?= $c[0] ?>"></i></div>
                            <div>
                                <div class="ci-label"><?= $c[1] ?></div>
                                <div class="ci-value">
                                    <?php if ($c[3] !== '#'): ?>
                                        <a href="<?= $c[3] ?>" <?= str_starts_with($c[3], 'http') ? 'target="_blank"' : '' ?>><?= htmlspecialchars($c[2]) ?></a>
                                    <?php else: ?>
                                        <?= htmlspecialchars($c[2]) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── CTA ─────────────────────────────────────────────── -->
<section class="cta-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8 reveal">
                <h2 class="mb-2">Join the HopeForward Family</h2>
                <p class="mb-0">Support a cause that changes lives. Every donation — big or small — moves us closer to a more just world.</p>
            </div>
            <div class="col-lg-4 text-lg-end reveal">
                <a href="support.php" class="btn-navy">
                    <i class="bi bi-heart-fill me-1"></i> Donate Now
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
