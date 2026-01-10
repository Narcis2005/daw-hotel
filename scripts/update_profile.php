<?php

/**
 * @file
 */

session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: /login");
  exit;
}

verifyCsrfToken();

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

if ($action === 'update_info') {
  $full_name = trim(filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_SPECIAL_CHARS));
  $email     = trim(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL));

  if (!$email || empty($full_name)) {
    header("Location: /profil?error=Date invalide.");
    exit;
  }

  $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
  $stmt->execute([$email, $user_id]);
  if ($stmt->rowCount() > 0) {
    header("Location: /profil?error=Acest email este deja utilizat de alt cont.");
    exit;
  }

  try {
    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
    $stmt->execute([$full_name, $email, $user_id]);

    $_SESSION['user_name'] = $full_name;

    logActivity($pdo, 'profile_update', "Actualizare date personale");
    header("Location: /profil?success=Datele au fost actualizate.");
  }
  catch (PDOException $e) {
    logActivity($pdo, 'db_error', "Eroare la update-ul profilului:" . $e->getMessage());
    header("Location: /profil?error=Eroare la baza de date.");
  }
}

elseif ($action === 'change_password') {
  $current_pass = $_POST['current_password'];
  $new_pass     = $_POST['new_password'];
  $confirm_pass = $_POST['confirm_password'];

  if ($new_pass !== $confirm_pass) {
    header("Location: /profil?error=Parolele noi nu coincid.");
    exit;
  }
  if (strlen($new_pass) < 6) {
    header("Location: /profil?error=Parola nouă trebuie să aibă minim 6 caractere.");
    exit;
  }

  $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
  $stmt->execute([$user_id]);
  $user = $stmt->fetch();

  if (!$user || !password_verify($current_pass, $user['password'])) {
    logActivity($pdo, 'password_change_fail', "Parolă actuală greșită");
    header("Location: /profil?error=Parola curentă este incorectă.");
    exit;
  }

  $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);

  try {
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->execute([$new_hash, $user_id]);

    logActivity($pdo, 'password_change_success', "Parola a fost schimbată");
    header("Location: /profil?success=Parola a fost schimbată cu succes.");
  }
  catch (PDOException $e) {
    logActivity($pdo, 'db_error', "Eroare la update parola:" . $e->getMessage());

    header("Location: /profil?error=Eroare server.");
  }
}
else {
  header("Location: /profil");
}
