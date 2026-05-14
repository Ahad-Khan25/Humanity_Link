<?php
// admin/includes/sidebar.php
// $activePage must be set before including this file
$activePage = $activePage ?? '';
?>
<aside class="admin-sidebar" id="adminSidebar">

    <!-- Brand -->
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon"><i class="bi bi-heart-fill"></i></div>
        <div class="sidebar-brand-text">Hope<strong>Forward</strong></div>
    </div>

    <!-- Nav -->
    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Main</div>
        <a href="/humanity_link/admin/index.php"
           class="sidebar-link <?= $activePage === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>

        <div class="sidebar-section-label">Manage</div>
        <a href="/humanity_link/admin/donations.php"
           class="sidebar-link <?= $activePage === 'donations' ? 'active' : '' ?>">
            <i class="bi bi-heart-fill"></i>
            <span>Donations</span>
        </a>
        <a href="/humanity_link/admin/campaigns.php"
           class="sidebar-link <?= $activePage === 'campaigns' ? 'active' : '' ?>">
            <i class="bi bi-flag-fill"></i>
            <span>Campaigns</span>
        </a>
        <a href="/humanity_link/admin/reports.php"
           class="sidebar-link <?= $activePage === 'reports' ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-text-fill"></i>
            <span>Impact Reports</span>
        </a>

        <div class="sidebar-section-label">Site</div>
        <a href="/humanity_link/index.php" target="_blank" class="sidebar-link">
            <i class="bi bi-globe"></i>
            <span>View Website</span>
        </a>
        <a href="/humanity_link/admin/logout.php" class="sidebar-link sidebar-link-danger">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </nav>

    <!-- Admin badge -->
    <div class="sidebar-footer">
        <div class="sidebar-admin-badge">
            <div class="sab-avatar"><i class="bi bi-person-fill"></i></div>
            <div>
                <div class="sab-name">Administrator</div>
                <div class="sab-role">Full Access</div>
            </div>
        </div>
    </div>

</aside>

<!-- Mobile overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>