<?php

/**
 * @file
 */

session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  die("Acces interzis.");
}

verifyCsrfToken();

$email = trim($_POST['email']);
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
  $_SESSION['user_id'] = $user['id'];
  $_SESSION['user_name'] = $user['full_name'];
  $_SESSION['user_role'] = $user['role'];

  logActivity($pdo, 'login_success', "Utilizatorul {$user['email']} s-a logat.");

  if ($user['role'] === 'admin') {
    header("Location: /admin/dashboard");
  }
  else {
    header("Location: /");
  }
  exit;

}
else {
  logActivity($pdo, 'login_failed', "Încercare eșuată pentru: $email");

  header("Location: /login?error=Email sau parolă incorectă.");
  exit;
}
