<?php

/**
 * @file
 * Includes/functions.php.
 */

/**
 * 1. Securitate XSS (pentru afișare date din BD)
 */
function e($string) {
  return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * 2. Integrare Externă: Curs Valutar BNR (Parsare XML)
 */
function getCursBNR() {
  $url = "https://www.bnr.ro/nbrfxrates.xml";

  // Verificăm dacă putem accesa URL-ul (poate fi blocat pe unele servere locale)
  $xml = @simplexml_load_file($url);

  if ($xml) {
    foreach ($xml->Body->Cube->Rate as $rate) {
      if ($rate['currency'] == 'EUR') {
        // Returnează valoarea (ex: 4.97)
        return (float) $rate;
      }
    }
  }
  // Fallback hardcodat dacă pică BNR-ul.
  return 4.97;
}

/**
 * 3. Verificare Admin (Middleware simplu)
 */
function requireAdmin() {
  if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
  }
}
