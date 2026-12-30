<?php
// A traveler sends a payment screenshot for his or her own booking.
require_once __DIR__ . '/includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $s = db()->prepare("SELECT id FROM bookings WHERE id=? AND user_id=? AND payment_status<>'paid'
        AND status NOT IN ('cancelled','completed')");
    $s->execute([(int) ($_POST['booking_id'] ?? 0), current_user()['id']]);
    $id = $s->fetchColumn();
    if ($id && ($name = save_receipt($_FILES['receipt'] ?? null))) {
        db()->prepare("UPDATE bookings SET receipt=?, payment_status='review' WHERE id=?")->execute([$name, $id]);
    }
}
header('Location: profile.php#bookings');
exit;
