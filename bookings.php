<?php require_once __DIR__ . '/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $id = (int) $_POST['id'];
  $status = $_POST['status'] ?? 'pending';
  if (in_array($status, ['pending', 'confirmed', 'cancelled'], true)) {
    db()->prepare('UPDATE bookings SET status=? WHERE id=?')->execute([$status, $id]);
  }
}
$rows = db()->query('SELECT b.*,t.title FROM bookings b JOIN tours t ON t.id=b.tour_id ORDER BY b.created_at DESC')->fetchAll(); ?>
<h1>Booking requests</h1>
<p class="muted">Review customer requests and update their status. Confirm dates and payment directly with the customer.
</p>
<div class="admin-table-wrap">
  <table>
    <tr>
      <th>Ref / Created</th>
      <th>Customer</th>
      <th>Tour & date</th>
      <th>Travelers</th>
      <th>Total</th>
      <th>Contact</th>
      <th>Status</th>
    </tr><?php foreach ($rows as $b): ?>
      <tr>
        <td>#<?= $b['id'] ?><br><small><?= e($b['created_at']) ?></small></td>
        <td><?= e($b['customer_name']) ?></td>
        <td><?= e($b['title']) ?><br><?= e($b['travel_date']) ?></td>
        <td><?= $b['travelers'] ?></td>
        <td><?= money($b['total_price']) ?></td>
        <td><?= e($b['customer_email']) ?><br><?= e($b['customer_phone']) ?></td>
        <td>
          <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden"
              name="id" value="<?= $b['id'] ?>"><select name="status">
              <option value="pending" <?= $b['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
              <option value="confirmed" <?= $b['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
              <option value="cancelled" <?= $b['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select><button class="button small">Update</button></form>
        </td>
      </tr><?php endforeach; ?>
  </table>
</div><?php require __DIR__ . '/footer.php'; ?>