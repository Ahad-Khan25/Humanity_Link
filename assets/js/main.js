/* ============================================================
   assets/js/main.js  —  HopeForward Site Scripts
   ============================================================ */

'use strict';

// ── NAVBAR: add .scrolled class on scroll ─────────────────
const mainNav = document.getElementById('mainNav');
if (mainNav) {
    window.addEventListener('scroll', () => {
        mainNav.classList.toggle('scrolled', window.scrollY > 50);
    }, { passive: true });
}

// ── SCROLL-REVEAL: .reveal elements ──────────────────────
function initReveal() {
    const els = document.querySelectorAll('.reveal');
    if (!els.length) return;

    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('visible');
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.12 });

    els.forEach(el => io.observe(el));
}

// ── ANIMATED STAT COUNTERS ────────────────────────────────
function animateCounter(el) {
    const target  = parseFloat(el.dataset.target);
    const isFloat = el.dataset.float === 'true';
    const prefix  = el.dataset.prefix  || '';
    const suffix  = el.dataset.suffix  || '';
    const duration = 2000; // ms
    const step     = 16;   // ~60fps
    const increment = target / (duration / step);
    let current = 0;

    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        const display = isFloat ? current.toFixed(1) : Math.floor(current).toLocaleString();
        el.textContent = prefix + display + suffix;
    }, step);
}

function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting && !e.target.dataset.done) {
                e.target.dataset.done = 'true';
                animateCounter(e.target);
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(c => io.observe(c));
}

// ── PROGRESS BARS: animate on scroll ─────────────────────
function initProgressBars() {
    const bars = document.querySelectorAll('.progress-bar[data-width]');
    if (!bars.length) return;

    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting && !e.target.dataset.done) {
                e.target.dataset.done = 'true';
                e.target.style.width = e.target.dataset.width + '%';
            }
        });
    }, { threshold: 0.4 });

    bars.forEach(b => {
        b.style.width = '0%';
        io.observe(b);
    });
}

// ── QUICK AMOUNT BUTTONS (support page) ──────────────────
function initAmountButtons() {
    const buttons = document.querySelectorAll('.amount-btn');
    const input   = document.getElementById('donationAmount');
    if (!buttons.length || !input) return;

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            input.value = btn.dataset.amount;
        });
    });

    // Remove active state if user manually edits amount
    input.addEventListener('input', () => {
        buttons.forEach(b => b.classList.remove('active'));
    });
}

// ── DONATION FORM: AJAX submission ────────────────────────
function initDonationForm() {
    const form = document.getElementById('donationForm');
    if (!form) return;

    const successMsg = document.getElementById('donationSuccess');
    const submitBtn  = document.getElementById('submitBtn');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Basic client-side validation
        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

        try {
            const formData = new FormData(form);
            const res  = await fetch('api/submit_donation.php', {
                method: 'POST',
                body: formData
            });
            const data = await res.json();

            if (data.success) {
                form.reset();
                form.classList.remove('was-validated');
                document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
                successMsg.style.display = 'block';
                successMsg.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                setTimeout(() => { successMsg.style.display = 'none'; }, 8000);
            } else {
                showFormError(data.message || 'Something went wrong. Please try again.');
            }
        } catch (err) {
            showFormError('Network error. Please check your connection and try again.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
}

function showFormError(msg) {
    let el = document.getElementById('formError');
    if (!el) {
        el = document.createElement('div');
        el.id = 'formError';
        el.className = 'alert alert-danger mt-3 rounded-3';
        document.getElementById('donationForm')?.appendChild(el);
    }
    el.textContent = msg;
    el.style.display = 'block';
    setTimeout(() => { el.style.display = 'none'; }, 6000);
}

// ── INIT ALL ──────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    initReveal();
    initCounters();
    initProgressBars();
    initAmountButtons();
    initDonationForm();
});
