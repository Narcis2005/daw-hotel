<?php

/**
 * @file
 */

session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  die("Acces interzis.");
}

verifyCsrfToken();

$user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
$action = $_POST['action'];

if ($user_id == $_SESSION['user_id']) {
  header("Location: /admin/users?error=Nu îți poți modifica propriul cont.");
  exit;
}

if ($action === 'update_role') {
  $new_role = $_POST['new_role'];
  if (!in_array($new_role, ['admin', 'staff', 'client'])) {
    die("Rol invalid.");
  }

  $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
  $stmt->execute([$new_role, $user_id]);

  logActivity($pdo, 'user_role_change', "Admin {$_SESSION['user_name']} a schimbat rolul userului #$user_id in $new_role");
  header("Location: /admin/users?success=Rol actualizat cu succes.");
}

elseif ($action === 'delete_user') {

  $pdo->prepare("DELETE FROM bookings WHERE user_id = ?")->execute([$user_id]);
  $pdo->prepare("DELETE FROM messages WHERE email = (SELECT email FROM users WHERE id = ?)")->execute([$user_id]);

  $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
  $stmt->execute([$user_id]);

  logActivity($pdo, 'user_delete', "Admin {$_SESSION['user_name']} a sters userul #$user_id");
  header("Location: /admin/users?success=Utilizator șters definitiv.");
}
