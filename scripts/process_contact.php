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
  header("Location: /contact?error=Verificarea anti-robot a eșuat. Încearcă din nou.");
  exit;
}

$name    = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
$email   = trim(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL));
$subject = trim(filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS));
$message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS));

if (!$email || empty($name) || empty($message)) {
  header("Location: /contact?error=Toate câmpurile sunt obligatorii.");
  exit;
}

try {
  $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
  $stmt->execute([$name, $email, $subject, $message]);

  logActivity($pdo, 'contact_message', "Mesaj nou de la $email");

  header("Location: /contact?success=1");
}
catch (PDOException $e) {
  logActivity($pdo, 'db_error', "Eroare la procesarea formularului de contact:" . $e->getMessage());

  header("Location: /contact?error=A apărut o eroare internă.");
}
