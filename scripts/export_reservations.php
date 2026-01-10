<?php

/**
 * @file
 */

session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

requireStaffOrAdmin();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=rezervari_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');

fputcsv($output, ['ID Rezervare', 'Client', 'Email', 'Camera', 'Check-In', 'Check-Out', 'Pret Total (RON)', 'Status', 'Data Crearii']);

$sql = "SELECT b.id, u.full_name, u.email, r.room_number, b.check_in, b.check_out, b.total_price, b.status, b.created_at 
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN rooms r ON b.room_id = r.id
        ORDER BY b.created_at DESC";
$stmt = $pdo->query($sql);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  fputcsv($output, $row);
}

fclose($output);
exit;
