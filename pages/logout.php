<?php

/**
 * @file
 */

session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (isset($_SESSION['user_id'])) {
  logActivity($pdo, 'logout', "User ID {$_SESSION['user_id']} s-a delogat.");
}

session_unset();

session_destroy();

header("Location: /login?success=Te-ai delogat cu succes.");
exit;
