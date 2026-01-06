<?php

/**
 * @file
 */

session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Management System</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            <li class="nav-item"><a class="nav-link" href="/profil">Salut, <?php echo e($_SESSION['user_name']) ?></a></li>
            <li class="nav-item"><a class="nav-link btn btn-outline-light btn-sm ms-2" href="/logout">Logout</a></li>
        <?php else : ?>
            <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="/register">Înregistrare</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="container">
