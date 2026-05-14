<?php
// config/admin.php
// ============================================================
//  Admin Credentials — Single Account
//  To change your password:
//  1. Go to http://localhost/nonprofit/admin/generate_hash.php
//  2. Enter your new password
//  3. Copy the generated hash and replace ADMIN_PASSWORD_HASH below
//  4. Delete generate_hash.php immediately after
// ============================================================

define('ADMIN_EMAIL',         'admin@hopeforward.org');

// Default password: HopeForward@2024
// Generated with password_hash('HopeForward@2024', PASSWORD_BCRYPT)
define('ADMIN_PASSWORD_HASH', '$2y$10$fBPe.HqR8Ln9xJr2sZC5P.MCmScNK/DyGgtptrxb0UyFDQftFYHaW');

define('ADMIN_SESSION_NAME',  'hf_admin_session');
define('ADMIN_SESSION_EXPIRY', 3600); // 1 hour in seconds