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

$room_number = trim($_POST['room_number']);
$type        = $_POST['type'];
$price       = $_POST['price'] ?? NULL;

if (!is_numeric($price)) {
  $price = NULL;
}
else {
  $price = (float) $price;
}
$description = trim($_POST['description']);

if (empty($room_number) || !$price || empty($description)) {
  header("Location: /admin/camere_add?error=Toate câmpurile sunt obligatorii.");
  exit;
}

$imagePath = '';

if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
  $file = $_FILES['image'];

  $allowed = ['jpg', 'jpeg', 'png', 'webp'];
  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

  if (in_array($ext, $allowed)) {
    $newName = 'room_' . uniqid() . '.' . $ext;
    $destination = __DIR__ . '/../assets/images/' . $newName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
      $imagePath = $newName;
    }
    else {
      header("Location: /admin/camere_add?error=Eroare la salvarea imaginii pe server.");
      exit;
    }
  }
  else {
    header("Location: /admin/camere_add?error=Format imagine invalid. Folosește JPG sau PNG.");
    exit;
  }
}

try {
  $sql = "INSERT INTO rooms (room_number, type, price, description, image_path, is_active) VALUES (?, ?, ?, ?, ?, 1)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$room_number, $type, $price, $description, $imagePath]);

  logActivity($pdo, 'room_create', "Admin a adaugat camera $room_number");

  header("Location: /admin/camere-list?success=Camera a fost adăugată cu succes!");
}
catch (PDOException $e) {
  logActivity($pdo, 'db_error', "Eroare la adaugarea camerei:" . $e->getMessage());
  header("Location: /admin/camere_add?error=Eroare la adaugarea camerei: " . $e->getMessage());
}
