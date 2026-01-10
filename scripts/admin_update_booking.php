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

$booking_id = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
$new_status = $_POST['new_status'];
$allowed_statuses = ['confirmed', 'completed', 'cancelled'];

if (!$booking_id || !in_array($new_status, $allowed_statuses)) {
  header("Location: /admin/rezervari?error=Date invalide.");
  exit;
}

try {
  $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
  $stmt->execute([$new_status, $booking_id]);

  $staff_name = $_SESSION['user_name'];
  logActivity($pdo, 'booking_update', "Staff $staff_name a schimbat statusul rezervarii #$booking_id in $new_status");

  header("Location: /admin/rezervari?success=Status actualizat cu succes.");
}
catch (PDOException $e) {
  logActivity($pdo, 'db_error', "Eroare la update booking:" . $e->getMessage());
  header("Location: /admin/rezervari?error=Eroare la baza de date.");
}
