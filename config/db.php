<?php

/**
 * @file
 * Config/db.php.
 */

/**
 *
 */
function loadEnv($path) {
  if (!file_exists($path)) {
    throw new Exception("Fisierul .env nu a fost gasit la: $path");
  }

  $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    if (strpos(trim($line), '#') === 0) {
      continue;
    }

    [$name, $value] = explode('=', $line, 2);
    $name = trim($name);
    $value = trim($value);

    if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
      putenv(sprintf('%s=%s', $name, $value));
      $_ENV[$name] = $value;
    }
  }
}

try {
  loadEnv(__DIR__ . '/../.env');
}
catch (Exception $e) {
  die("Eroare Configurare: " . $e->getMessage());
}

define('RECAPTCHA_SITE_KEY', $_ENV['RECAPTCHA_SITE_KEY']);
define('RECAPTCHA_SECRET_KEY', $_ENV['RECAPTCHA_SECRET_KEY']);

$host    = $_ENV['DB_HOST'];
$db      = $_ENV['DB_NAME'];
$user    = $_ENV['DB_USER'];
$pass    = $_ENV['DB_PASS'];
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES   => FALSE,
];

try {
  $pdo = new PDO($dsn, $user, $pass, $options);
}
catch (\PDOException $e) {
  die("Eroare conexiune baza de date. Verificați fișierul .env");
}
