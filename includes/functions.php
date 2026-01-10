<?php

/**
 * @file
 * Includes/functions.php.
 */

/**
 * Anti xss.
 */
function e($string) {
  return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Curs Bnr.
 */
function getCursBNR() {
  $url = "https://www.bnr.ro/nbrfxrates.xml";

  $xml = @simplexml_load_file($url);

  if ($xml) {
    foreach ($xml->Body->Cube->Rate as $rate) {
      if ($rate['currency'] == 'EUR') {
        return (float) $rate;
      }
    }
  }
  // Fallback hardcodat dacă pică BNR-ul.
  return 4.97;
}

/**
 * Anti csrf.
 */
function generateCsrfToken() {
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

/**
 *
 */
function csrfInput() {
  $token = generateCsrfToken();
  return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

/**
 *
 */
function verifyCsrfToken() {
  if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) ||
        $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('Eroare de securitate: CSRF Token Invalid (Formular expirat sau cerere falsă).');
  }
}

/**
 *
 */
function logActivity($pdo, $action, $details = "") {
  $ip = $_SERVER['REMOTE_ADDR'];
  $userId = $_SESSION['user_id'] ?? NULL;

  $sql = "INSERT INTO activity_logs (user_id, action_type, details, ip_address) VALUES (?, ?, ?, ?)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$userId, $action, $details, $ip]);
}

/**
 *
 */
function verifyRecaptcha($responseToken) {
  if (empty($responseToken)) {
    return FALSE;
  }

  $url = 'https://www.google.com/recaptcha/api/siteverify';
  $data = [
    'secret' => RECAPTCHA_SECRET_KEY,
    'response' => $responseToken,
    'remoteip' => $_SERVER['REMOTE_ADDR'],
  ];

  $options = [
    'http' => [
      'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
      'method'  => 'POST',
      'content' => http_build_query($data),
    ],
  ];

  $context = stream_context_create($options);
  $result = file_get_contents($url, FALSE, $context);

  if ($result === FALSE) {
    return FALSE;
  }

  $json = json_decode($result);
  return $json->success;
}

/**
 * Middleware care verifica staff sau admin.
 */
function requireStaffOrAdmin() {
  if (!isset($_SESSION['user_id'])) {
    header("Location: /login?error=Te rugăm să te autentifici.");
    exit;
  }

  if ($_SESSION['user_role'] !== 'staff' && $_SESSION['user_role'] !== 'admin') {
    header("Location: /?error=Acces interzis! Nu ai permisiuni suficiente.");
    exit;
  }

}

/**
 * Middleware care verifica admin.
 */
function requireAdmin() {
  if (!isset($_SESSION['user_id'])) {
    header("Location: /login?error=Te rugăm să te autentifici.");
    exit;
  }

  if ($_SESSION['user_role'] !== 'admin') {
    header("Location: /admin/dashboard?error=Această acțiune necesită drepturi de Administrator.");
    exit;
  }
}
