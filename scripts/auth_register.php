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


if (!isset($_POST['g-recaptcha-response']) || !verifyRecaptcha($_POST['g-recaptcha-response'])) {
  header("Location: /register?error=Te rugăm să bifezi că nu ești robot.");
  exit;
}

$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if ($password !== $confirm_password) {
  header("Location: /register?error=Parolele nu coincid.");
  exit;
}
if (strlen($password) < 6) {
  header("Location: /register?error=Parola trebuie să aibă minim 6 caractere.");
  exit;
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->rowCount() > 0) {
  header("Location: /register?error=Acest email este deja utilizat.");
  exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

try {
  $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'client')");
  $stmt->execute([$full_name, $email, $password_hash]);

  header("Location: /login?success=Cont creat cu succes!");
}
catch (PDOException $e) {
  logActivity($pdo, 'db_error', "Eroare la crearea contului:" . $e->getMessage());
  header("Location: /register?error=Eroare la baza de date.");
}
