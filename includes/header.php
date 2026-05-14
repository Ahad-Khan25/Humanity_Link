<?php
// includes/header.php
// Usage: include at top of every page.
// $pageTitle  — set before including this file
// $activePage — 'home' | 'about' | 'impact' | 'support'

$pageTitle  = $pageTitle  ?? 'HopeForward';
$activePage = $activePage ?? 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | Humanity Link</title>
    <meta name="description" content="Humanity Link — A humanitarian nonprofit dedicated to helping communities in need through food drives, clean water, education, and emergency relief.">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/humanity_link/assets/css/style.css">
</head>
<body>

<!-- ─── TOP BAR ────────────────────────────────────────── -->
<div class="topbar d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
        <span><i class="bi bi-envelope-fill me-1"></i> hopeforward@gmail.com &nbsp;|&nbsp; <i class="bi bi-telephone-fill me-1"></i> +92 300 1234567</span>
        <div class="topbar-social">
            <a href="https://youtube.com" target="_blank" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
            <a href="https://instagram.com" target="_blank" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="https://wa.me/923001234567" target="_blank" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
        </div>
    </div>
</div>

<!-- ─── NAVBAR ─────────────────────────────────────────── -->
<nav class="navbar navbar-expand-lg sticky-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand" href="/humanity_link/index.php">
            <span class="brand-icon"><i class="bi bi-heart-fill"></i></span>
            <span class="brand-text">Humanity <strong>Link</strong></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'home'   ? 'active' : '' ?>" href="/humanity_link/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'about'  ? 'active' : '' ?>" href="/humanity_link/about.php">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'impact' ? 'active' : '' ?>" href="/humanity_link/impact.php">Our Impact</a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-donate <?= $activePage === 'support' ? 'active' : '' ?>" href="/humanity_link/support.php">
                        <i class="bi bi-heart-fill me-1"></i> Donate Now
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
