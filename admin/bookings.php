<?php
require_once __DIR__ . '/_layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'approve') {
        run("UPDATE bookings SET status='cancelled' WHERE id=? AND status='cancel_requested'", [$id]);
    } elseif ($action === 'reject') {
        run("UPDATE bookings SET status=previous_status, refund_percent=NULL WHERE id=? AND status='cancel_requested'", [$id]);
    } elseif ($action === 'save' && in_array($_POST['status'] ?? '', ['pending', 'confirmed', 'cancelled', 'completed'])) {
        $status = $_POST['status'];
        $paid = in_array($_POST['payment_status'] ?? '', ['unpaid', 'review', 'paid']) ? $_POST['payment_status'] : 'unpaid';
        run("UPDATE bookings SET refund_percent=IF(?<>'cancelled', NULL, IFNULL(refund_percent, 100)), status=?, payment_status=? WHERE id=?",
            [$status, $status, $paid, $id]);
    } elseif ($action === 'delete') {
        run('DELETE FROM bookings WHERE id=?', [$id]);
    }
    back('bookings');
}
admin_start('bookings');
?>
<div class="panel"><table>
<tr><th>Booking</th><th>Trip</th><th>Payment</th><th>Status</th></tr>
<?php foreach (rows('SELECT b.*, t.title FROM bookings b JOIN tours t ON t.id=b.tour_id ORDER BY b.id DESC') as $r): ?>
<tr>
  <td><b><?= booking_no($r) ?></b><br><?= e($r['customer_name']) ?><br><small><?= e($r['customer_email']) ?></small></td>
  <td><?= e($r['title']) ?><br><small><?= e($r['package']) ?> · <?= e($r['travel_date']) ?> · <?= $r['travelers'] ?> traveler(s)</small></td>
  <td><?= money($r['total_price']) ?><br><small><?= e($r['payment_method']) ?> <?= e($r['payment_ref']) ?></small>
  <?php if ($r['receipt']): ?><br><a class="text-link" href="receipt.php?id=<?= $r['id'] ?>" target="_blank">View screenshot</a><?php endif; ?></td>
  <td>
  <?php if ($r['status'] === 'cancel_requested'): ?>
    <p>Cancellation asked. Refund <?= (int) $r['refund_percent'] ?>%.<br><small><?= e($r['cancel_reason']) ?></small></p>
    <form method="post"><?= hidden('approve', $r['id']) ?><button class="btn small">Approve</button></form>
    <form method="post"><?= hidden('reject', $r['id']) ?><button class="btn small danger">Reject</button></form>
  <?php else: ?>
    <form method="post"><?= hidden('save', $r['id']) ?><?= select('status', ['pending', 'confirmed', 'cancelled', 'completed'], $r['status']) ?><?= select('payment_status', ['unpaid', 'review', 'paid'], $r['payment_status']) ?><button class="btn small">Save</button></form>
    <?= delete_button($r['id']) ?>
  <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</table></div>
<?php admin_end(); ?>
