<?php
// Shows a payment screenshot to the admin only.
require_once __DIR__ . '/_layout.php';
$s = db()->prepare('SELECT receipt FROM bookings WHERE id=?');
$s->execute([(int) ($_GET['id'] ?? 0)]);
$file = __DIR__ . '/../uploads/receipts/' . basename((string) $s->fetchColumn());
if (!is_file($file)) {
    http_response_code(404);
    exit('No screenshot');
}
header('Content-Type: ' . getimagesize($file)['mime']);
header('X-Content-Type-Options: nosniff');
readfile($file);
