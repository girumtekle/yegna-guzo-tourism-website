<?php
// A traveler asks to cancel. The admin approves or rejects the request.
require_once __DIR__ . '/includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $s = db()->prepare("SELECT * FROM bookings WHERE id=? AND user_id=? AND status IN ('pending','confirmed') AND travel_date>=CURDATE()");
    $s->execute([(int) ($_POST['booking_id'] ?? 0), current_user()['id']]);
    if ($b = $s->fetch()) {
        db()->prepare("UPDATE bookings SET status='cancel_requested', previous_status=?, refund_percent=?, cancel_reason=? WHERE id=?")
            ->execute([$b['status'], refund_percent($b), substr(trim($_POST['reason'] ?? ''), 0, 250), $b['id']]);
    }
}
header('Location: profile.php#bookings');
exit;
