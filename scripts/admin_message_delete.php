<?php

/**
 * @file
 */

session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

requireStaffOrAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  die("Acces interzis.");
}

verifyCsrfToken();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id) {
  try {
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$id]);

    logActivity($pdo, 'message_delete', "Mesaj #$id sters de " . $_SESSION['user_name']);

    header("Location: /admin/mesaje?success=Mesajul a fost șters.");
  }
  catch (PDOException $e) {
    logActivity($pdo, 'db_error', "Eroare la ștergerea mesajelor:" . $e->getMessage());
    header("Location: /admin/mesaje?error=Eroare la ștergere.");
  }
}
else {
  header("Location: /admin/mesaje");
}
