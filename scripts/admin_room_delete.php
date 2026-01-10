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

$room_id = filter_input(INPUT_POST, 'room_id', FILTER_VALIDATE_INT);

if (!$room_id) {
  header("Location: /admin/camere-list?error=ID cameră invalid.");
  exit;
}

try {
  $stmt = $pdo->prepare("SELECT image_path FROM rooms WHERE id = ?");
  $stmt->execute([$room_id]);
  $room = $stmt->fetch();

  $stmtDelete = $pdo->prepare("DELETE FROM rooms WHERE id = ?");
  $stmtDelete->execute([$room_id]);

  if ($room && !empty($room['image_path'])) {
    $filePath = __DIR__ . '/../assets/images/' . $room['image_path'];
    if (file_exists($filePath)) {
      unlink($filePath);
    }
  }

  logActivity($pdo, 'room_delete', "Admin a sters camera ID $room_id");
  header("Location: /admin/camere-list?success=Camera a fost ștearsă.");

}
catch (PDOException $e) {
  // Codul 23000 înseamnă Integrity Constraint Violation (Foreign Key)
  // Adica exista rezervări pe această cameră.
  if ($e->getCode() == '23000') {
    header("Location: /admin/camere-list?error=Nu poți șterge această cameră deoarece există rezervări asociate în istoric. Te rugăm să o dezactivezi în schimb.");
  }
  else {
    logActivity($pdo, 'db_error', "Eroare la ștergerea camerei:" . $e->getMessage());
    header("Location: /admin/camere-list?error=Eroare la ștergere: " . $e->getMessage());
  }
}
