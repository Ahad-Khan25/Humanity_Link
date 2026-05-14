<?php
// admin/logout.php
require_once dirname(__DIR__) . '/config/admin.php';
session_name(ADMIN_SESSION_NAME);
session_start();
session_unset();
session_destroy();
header('Location: /humanity_link/admin/login.php');
exit;