<?php

/**
 * @file
 */

session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: /login?error=Trebuie să fii autentificat.");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  die("Acces interzis.");
}

verifyCsrfToken();

$room_id   = filter_input(INPUT_POST, 'room_id', FILTER_VALIDATE_INT);
$check_in  = $_POST['check_in'];
$check_out = $_POST['check_out'];
$user_id   = $_SESSION['user_id'];

$today = date('Y-m-d');
if ($check_in < $today) {
  header("Location: /rezervare?room_id=$room_id&error=Nu poți rezerva în trecut.");
  exit;
}
if ($check_out <= $check_in) {
  header("Location: /rezervare?room_id=$room_id&error=Data de plecare trebuie să fie după data de sosire.");
  exit;
}

$sqlOverlap = "SELECT id FROM bookings 
               WHERE room_id = ? 
               AND status != 'cancelled'
               AND check_in < ? 
               AND check_out > ?";

$stmt = $pdo->prepare($sqlOverlap);
$stmt->execute([$room_id, $check_out, $check_in]);

if ($stmt->rowCount() > 0) {
  header("Location: /rezervare?room_id=$room_id&error=Camera este deja rezervată în această perioadă. Te rugăm să alegi alte date.");
  exit;
}

$stmtRoom = $pdo->prepare("SELECT price FROM rooms WHERE id = ?");
$stmtRoom->execute([$room_id]);
$room = $stmtRoom->fetch();

$d1 = new DateTime($check_in);
$d2 = new DateTime($check_out);
$interval = $d1->diff($d2);
$days = $interval->days;

$total_price = $days * $room['price'];

try {
  $stmtInsert = $pdo->prepare("INSERT INTO bookings (user_id, room_id, check_in, check_out, total_price, status) VALUES (?, ?, ?, ?, ?, 'pending')");
  $stmtInsert->execute([$user_id, $room_id, $check_in, $check_out, $total_price]);

  logActivity($pdo, 'new_booking', "Rezervare ID cameră: $room_id, User ID: $user_id");

  header("Location: /rezervarile-mele?success=1");
  exit;
}
catch (PDOException $e) {
  logActivity($pdo, 'db_error', "Eroare la creare booking:" . $e->getMessage());
  header("Location: /rezervare?room_id=$room_id&error=Eroare server: " . $e->getMessage());
}
