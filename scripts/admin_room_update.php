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

$room_id = isset($_POST['room_id']) && is_numeric($_POST['room_id'])
    ? (int) $_POST['room_id']
    : NULL;

$price = isset($_POST['price']) && is_numeric($_POST['price'])
    ? (float) $_POST['price']
    : NULL;
$is_active = isset($_POST['is_active']) ? 1 : 0;

if ($room_id && $price) {
  $stmt = $pdo->prepare("UPDATE rooms SET price = ?, is_active = ? WHERE id = ?");
  $stmt->execute([$price, $is_active, $room_id]);

  logActivity($pdo, 'room_update', "Actualizare camera ID $room_id");
  header("Location: /admin/camere-list?success=Cameră actualizată.");
}
else {
  header("Location: /admin/camere-list?error=Date invalide.");
}
