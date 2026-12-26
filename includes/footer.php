<?php // includes/footer.php ?>

<!-- ─── FOOTER ─────────────────────────────────────────── -->
<footer class="site-footer">
    <div class="footer-wave">
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="var(--footer-bg)"/>
        </svg>
    </div>

    <div class="footer-body">
        <div class="container">
            <div class="row g-5">

                <!-- Brand + Mission -->
                <div class="col-lg-4">
                    <div class="footer-brand">
                        <i class="bi bi-heart-fill"></i>
                        <span>Humanity<strong>Link</strong></span>
                    </div>
                    <p class="footer-tagline">
                        Changing lives for the better through compassion, action, and transparency. Every rupee makes a difference.
                    </p>
                    <div class="footer-social">
                        <a href="https://youtube.com"          target="_blank" aria-label="YouTube">   <i class="bi bi-youtube"></i></a>
                        <a href="https://instagram.com"        target="_blank" aria-label="Instagram"> <i class="bi bi-instagram"></i></a>
                        <a href="https://wa.me/923001234567"   target="_blank" aria-label="WhatsApp">  <i class="bi bi-whatsapp"></i></a>
                        <a href="mailto:hopeforward@gmail.com" aria-label="Email">                     <i class="bi bi-envelope-fill"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-6">
                    <h6 class="footer-heading">Quick Links</h6>
                    <ul class="footer-links">
                        <li><a href="/humanity_link/index.php">Home</a></li>
                        <li><a href="/humanity_link/about.php">About Us</a></li>
                        <li><a href="/humanity_link/impact.php">Our Impact</a></li>
                        <li><a href="/humanity_link/support.php">Donate</a></li>
                    </ul>
                </div>

                <!-- Causes -->
                <div class="col-lg-2 col-6">
                    <h6 class="footer-heading">Our Causes</h6>
                    <ul class="footer-links">
                        <li><a href="impact.php">Education</a></li>
                        <li><a href="impact.php">Patient Relief</a></li>
                        <li><a href="impact.php">Food Drives</a></li>
                        <li><a href="impact.php">Orphan Support</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="col-lg-4">
                    <h6 class="footer-heading">Contact Us</h6>
                    <ul class="footer-contact">
                        <li><i class="bi bi-geo-alt-fill"></i> Wah Cantt, Punjab, Pakistan</li>
                        <li><i class="bi bi-telephone-fill"></i> <a href="tel:+92-91-0000000">+92-91-0000000</a></li>
                        <li><i class="bi bi-envelope-fill"></i> <a href="mailto:humanitylink@gmail.com">humanitylink@gmail.com</a></li>
                        <li><i class="bi bi-whatsapp"></i> <a href="https://wa.me/+92-91-0000000" target="_blank">Chat on WhatsApp</a></li>
                    </ul>
                </div>

            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.footer-body -->

    <div class="footer-bottom">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p class="mb-0">&copy; <?= date('Y') ?> HumanityLink. All rights reserved.</p>
            <p class="mb-0 text-muted small">Built with <i class="bi bi-heart-fill text-danger"></i> for humanity.</p>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="/humanity_link/assets/js/main.js"></script>
</body>
</html>
