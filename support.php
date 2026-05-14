<?php
// support.php  —  Donate / Support Page
$pageTitle  = 'Support Us';
$activePage = 'support';
include 'includes/header.php';
?>

<!-- ─── PAGE HERO ───────────────────────────────────────── -->
<section class="support-hero">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-7 fade-up">
                <div class="section-label justify-content-center" style="color:var(--gold-400);">Make a Difference</div>
                <h1 class="hero-title mb-3">Support Our Mission</h1>
                <p style="color:rgba(255,255,255,.65);font-size:1.05rem;line-height:1.8;max-width:560px;margin:0 auto;">
                    Your generosity directly funds a childs education, a familys healthcare, someones meals, and emergency relief for people in need.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ─── MAIN SECTION ─────────────────────────────────────── -->
<section class="py-5 bg-cream" style="padding-top:5rem;padding-bottom:5rem;">
    <div class="container">
        <div class="row g-5 align-items-start">

            <!-- ── LEFT: Payment Details ── -->
            <div class="col-lg-5 reveal">

                <!-- Bank Account -->
                <div class="bank-card mb-4">
                    <h6><i class="bi bi-bank2 me-2"></i>Bank Account Details</h6>
                    <div class="bank-detail-row">
                        <span class="bank-detail-label">Account Name</span>
                        <span class="bank-detail-value">HopeForward Trust</span>
                    </div>
                    <div class="bank-detail-row">
                        <span class="bank-detail-label">Account No.</span>
                        <span class="bank-detail-value">0123 4567 8901 2345</span>
                    </div>
                    <div class="bank-detail-row">
                        <span class="bank-detail-label">Bank</span>
                        <span class="bank-detail-value">Meezan Bank Ltd.</span>
                    </div>
                    <div class="bank-detail-row">
                        <span class="bank-detail-label">Branch</span>
                        <span class="bank-detail-value">Peshawar, Saddar</span>
                    </div>
                    <div class="bank-detail-row">
                        <span class="bank-detail-label">IBAN</span>
                        <span class="bank-detail-value">PK36 MEZN 0001 2300 0123 45</span>
                    </div>
                </div>

                <!-- Easypaisa -->
                <div class="bank-card mb-4" style="background:var(--navy-800);">
                    <h6><i class="bi bi-phone-fill me-2"></i>Easypaisa / JazzCash</h6>
                    <div class="bank-detail-row">
                        <span class="bank-detail-label">Account Title</span>
                        <span class="bank-detail-value">HopeForward</span>
                    </div>
                    <div class="bank-detail-row">
                        <span class="bank-detail-label">Mobile No.</span>
                        <span class="bank-detail-value">0300-1234567</span>
                    </div>
                    <div class="bank-detail-row">
                        <span class="bank-detail-label">JazzCash No.</span>
                        <span class="bank-detail-value">0321-9876543</span>
                    </div>
                </div>

                <!-- How to Donate -->
                <div style="background:var(--white);border-radius:var(--radius-md);padding:1.75rem;border:1px solid var(--border);box-shadow:var(--shadow-sm);">
                    <h6 style="color:var(--navy-900);font-family:'DM Sans',sans-serif;font-size:.85rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:1rem;">
                        <i class="bi bi-info-circle-fill me-2" style="color:var(--gold-500);"></i>How to Donate
                    </h6>
                    <ol style="padding-left:1.2rem;margin:0;">
                        <?php
                        $steps = [
                            'Transfer your donation to the bank account or mobile wallet above.',
                            'Take a screenshot of the transaction confirmation.',
                            'Fill in the donation form on this page with your details.',
                            'Optionally attach your transaction screenshot as proof.',
                            'We will confirm your donation and send you a thank-you.',
                        ];
                        foreach ($steps as $s):
                        ?>
                        <li style="font-size:.88rem;color:var(--text-muted);line-height:1.65;margin-bottom:.5rem;"><?= $s ?></li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <!-- Trust Badges -->
                <div class="mt-4 d-flex flex-column gap-2">
                    <div class="trust-badge"><i class="bi bi-shield-check-fill"></i> 100% of your donation goes to beneficiaries</div>
                    <div class="trust-badge"><i class="bi bi-lock-fill"></i> Secure & encrypted form submission</div>
                    <div class="trust-badge"><i class="bi bi-file-earmark-text-fill"></i> Full transparency reports published</div>
                    <div class="trust-badge"><i class="bi bi-patch-check-fill"></i> Registered nonprofit organisation</div>
                </div>

            </div><!-- /.col-lg-5 -->

            <!-- ── RIGHT: Donation Form ── -->
            <div class="col-lg-7 reveal">
                <div class="donation-form-card">

                    <div class="mb-4">
                        <h3 style="font-size:1.6rem;color:var(--navy-900);margin-bottom:.4rem;">Record Your Donation</h3>
                        <p style="color:var(--text-muted);font-size:.9rem;margin:0;">Fill in your details so we can acknowledge your generous contribution. JazakAllah Khair!</p>
                    </div>

                    <!-- Success message -->
                    <div class="alert-success-custom" id="donationSuccess">
                        <i class="bi bi-check-circle-fill me-2" style="font-size:1.1rem;"></i>
                        <strong>Thank you!</strong> Your donation has been recorded. We will get in touch with you shortly. JazakAllah Khair!
                    </div>

                    <form id="donationForm" novalidate>

                        <!-- Quick Amount -->
                        <div class="mb-4">
                            <label class="form-label">Choose Amount (PKR)</label>
                            <div class="amount-btns mb-2">
                                <button type="button" class="amount-btn" data-amount="500">₨500</button>
                                <button type="button" class="amount-btn" data-amount="1000">₨1,000</button>
                                <button type="button" class="amount-btn" data-amount="2500">₨2,500</button>
                                <button type="button" class="amount-btn" data-amount="5000">₨5,000</button>
                                <button type="button" class="amount-btn" data-amount="10000">₨10,000</button>
                            </div>
                            <input type="number"
                                   id="donationAmount"
                                   name="amount"
                                   class="form-control"
                                   placeholder="Or enter custom amount (min ₨100)"
                                   min="100"
                                   required>
                            <div class="invalid-feedback">Please enter a valid donation amount (minimum ₨100).</div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="donorName" class="form-label">Full Name <span style="color:#dc3545;">*</span></label>
                                <input type="text"
                                       id="donorName"
                                       name="donor_name"
                                       class="form-control"
                                       placeholder="e.g. Ahmad Khan"
                                       minlength="2"
                                       maxlength="150"
                                       required>
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="donorPhone" class="form-label">Phone Number <span style="color:#dc3545;">*</span></label>
                                <input type="tel"
                                       id="donorPhone"
                                       name="phone"
                                       class="form-control"
                                       placeholder="e.g. 0300-1234567"
                                       required>
                                <div class="invalid-feedback">Please enter a valid phone number.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="donorEmail" class="form-label">
                                Email Address
                                <span style="color:var(--text-muted);font-weight:400;font-size:.8rem;"> (optional)</span>
                            </label>
                            <input type="email"
                                   id="donorEmail"
                                   name="email"
                                   class="form-control"
                                   placeholder="yourname@email.com">
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>

                        <div class="mb-4">
                            <label for="donorMessage" class="form-label">
                                Message / Dua
                                <span style="color:var(--text-muted);font-weight:400;font-size:.8rem;"> (optional)</span>
                            </label>
                            <textarea id="donorMessage"
                                      name="message"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Leave a message of hope or a prayer for those you're helping…"
                                      maxlength="500"></textarea>
                        </div>

                        <!-- Terms -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                                <label class="form-check-label" for="agreeTerms" style="font-size:.85rem;color:var(--text-muted);">
                                    I confirm this donation is voluntary and I agree to HopeForward's
                                    <a href="about.php" style="color:var(--gold-500);">transparency policy</a>.
                                </label>
                                <div class="invalid-feedback">You must agree before submitting.</div>
                            </div>
                        </div>

                        <button type="submit" id="submitBtn" class="btn-primary-custom w-100 justify-content-center" style="padding:.85rem;">
                            <i class="bi bi-heart-fill"></i> Submit Donation Record
                        </button>

                        <p style="font-size:.78rem;color:var(--text-muted);text-align:center;margin-top:1rem;margin-bottom:0;">
                            <i class="bi bi-lock-fill me-1"></i>
                            Your information is encrypted and will never be shared with third parties.
                        </p>

                    </form>
                </div><!-- /.donation-form-card -->
            </div><!-- /.col-lg-7 -->

        </div>
    </div>
</section>

<!-- ─── WHAT YOUR DONATION DOES ──────────────────────────── -->
<section class="py-5" style="padding-top:5rem;padding-bottom:5rem;">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="section-label justify-content-center">Donor Impact</div>
            <h2 class="section-title">What Your Donation Does</h2>
            <div class="divider centered"></div>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            $impacts = [
                ['bi-cup-hot-fill',        '₨500',   'Feeds a family of 5 for one day with a nutritious meal package.'],
                ['bi-droplet-fill',        '₨2,500', 'Provides clean water access for a family for one full month.'],
                ['bi-book-fill',           '₨5,000', 'Equips one child with a full set of school supplies for the year.'],
                ['bi-box-seam-fill',       '₨10,000','Funds one complete emergency relief package for a flood-affected family.'],
                ['bi-droplet-half',        '₨50,000','Contributes toward drilling a community hand pump in a water-scarce village.'],
                ['bi-house-heart-fill',    '₨1 Lakh','Sponsors a family with food, water, and educational support for 3 months.'],
            ];
            foreach ($impacts as $i => $imp):
            ?>
            <div class="col-lg-4 col-md-6 reveal" style="transition-delay:<?= ($i % 3) * 0.1 ?>s">
                <div style="background:var(--white);border-radius:var(--radius-md);padding:1.75rem;border:1px solid var(--border);box-shadow:var(--shadow-sm);display:flex;gap:1rem;align-items:flex-start;transition:var(--transition);"
                     onmouseover="this.style.borderColor='var(--gold-400)';this.style.boxShadow='var(--shadow-md)'"
                     onmouseout="this.style.borderColor='var(--border)';this.style.boxShadow='var(--shadow-sm)'">
                    <div style="width:48px;height:48px;background:var(--gold-light);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--gold-500);font-size:1.2rem;flex-shrink:0;">
                        <i class="bi <?= $imp[0] ?>"></i>
                    </div>
                    <div>
                        <div style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:var(--navy-900);margin-bottom:.25rem;"><?= $imp[1] ?></div>
                        <p style="font-size:.87rem;color:var(--text-muted);margin:0;line-height:1.65;"><?= $imp[2] ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ─── SOCIAL SHARE / CONNECT ───────────────────────────── -->
<section class="py-5 bg-cream" style="padding-top:4rem;padding-bottom:4rem;">
    <div class="container">
        <div class="row align-items-center g-4 justify-content-center text-center">
            <div class="col-lg-7 reveal">
                <h3 style="color:var(--navy-900);margin-bottom:.75rem;">Can't Donate? Spread the Word!</h3>
                <p style="color:var(--text-muted);font-size:.95rem;margin-bottom:1.75rem;">
                    Sharing our cause on social media is one of the most powerful things you can do. Help us reach more donors and make a bigger impact.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="https://wa.me/?text=Support+HopeForward+%E2%80%94+a+nonprofit+helping+families+in+KPK.+Donate+at+hopeforward.org" target="_blank"
                       style="display:inline-flex;align-items:center;gap:.5rem;background:#25D366;color:#fff;padding:.6rem 1.4rem;border-radius:50px;font-size:.88rem;font-weight:600;text-decoration:none;">
                        <i class="bi bi-whatsapp"></i> Share on WhatsApp
                    </a>
                    <a href="https://instagram.com" target="_blank"
                       style="display:inline-flex;align-items:center;gap:.5rem;background:linear-gradient(135deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);color:#fff;padding:.6rem 1.4rem;border-radius:50px;font-size:.88rem;font-weight:600;text-decoration:none;">
                        <i class="bi bi-instagram"></i> Follow on Instagram
                    </a>
                    <a href="https://youtube.com" target="_blank"
                       style="display:inline-flex;align-items:center;gap:.5rem;background:#FF0000;color:#fff;padding:.6rem 1.4rem;border-radius:50px;font-size:.88rem;font-weight:600;text-decoration:none;">
                        <i class="bi bi-youtube"></i> Watch on YouTube
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── APPRECIATION ─────────────────────────────────────── -->
<section class="quote-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center reveal">
                <p class="quote-text">
                    "Charity does not decrease wealth. No one forgives another, except that Allah increases his honour; and no one humbles himself for the sake of Allah, except that Allah raises his status."
                </p>
                <div class="quote-author">— Prophet Muhammad ﷺ (Sahih Muslim)</div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
