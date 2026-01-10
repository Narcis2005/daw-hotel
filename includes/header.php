<?php

/**
 * @file
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Sync sesiune cu baza de date
if (isset($_SESSION['user_id']) && isset($pdo)) {
  try {
    $stmtSync = $pdo->prepare("SELECT role, full_name FROM users WHERE id = ?");
    $stmtSync->execute([$_SESSION['user_id']]);
    $userSync = $stmtSync->fetch();
    if ($userSync) {
      if ($_SESSION['user_role'] !== $userSync['role']) {
        $_SESSION['user_role'] = $userSync['role'];
      }
      $_SESSION['user_name'] = $userSync['full_name'];
    }
    else {
      // User-ul a fost sters
      session_unset();
      session_destroy();
      header("Location: /login?error=Contul tău a fost dezactivat.");
      exit;
    }
  }
  catch (Exception $e) {
    logActivity($pdo, 'db_error', "Eroare la sync-ul user-ului: " . $e->getMessage());
  }
}


?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Management - Rezervări Online</title>
    <link rel="icon" type="image/svg+xml" href="/assets/icons/favicon.svg">
    <meta name="description" content="Rezervă online camere de lux la cel mai bun preț. Hotelul nostru oferă servicii premium, camere single, double și suite. Verifică disponibilitatea acum!">
    <meta name="keywords" content="hotel, rezervari, cazare, camere, vacanta, turism, booking">
    <meta name="author" content="Chirilov Narcis">
    <meta name="robots" content="index, follow">

    <meta property="og:title" content="Hotel Management - Rezervă vacanța ta">
    <meta property="og:description" content="Descoperă confortul și luxul. Rezervă acum o cameră!">
    <meta property="og:type" content="website"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="/">Hotel Project</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/">Acasă</a></li>
        <li class="nav-item"><a class="nav-link" href="/camere">Camere</a></li>
        <li class="nav-item"><a class="nav-link" href="/proiect">Documentație</a></li> <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
      </ul>
      <ul class="navbar-nav">
        <?php if (isset($_SESSION['user_id'])) : ?>
            <li class="nav-item"><a class="nav-link" href="/rezervarile-mele">Rezervările Mele</a></li>
            <li class="nav-item"><a class="nav-link" href="/profil">Salut, <?php echo e($_SESSION['user_name']) ?></a></li>
            <li class="nav-item"><a class="nav-link" href="/logout">Logout</a></li>
            <?php if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'admin' || $_SESSION['user_role'] === 'staff')) : ?>
              <li class="nav-item">
                <a class="nav-link text-warning fw-bold" href="/admin/dashboard">
                  <i class="bi bi-speedometer2"></i> Panou Admin
                </a>
              </li>
            <?php endif; ?>
        <?php else : ?>
            <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="/register">Înregistrare</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="container">
