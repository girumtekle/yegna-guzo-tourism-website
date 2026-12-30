<?php require_once __DIR__ . '/header.php';
$counts = [];
foreach (['tours', 'bookings', 'users', 'inquiries'] as $table) {
  $counts[$table] = (int) db()->query("SELECT COUNT(*) FROM $table")->fetchColumn();
}
$pending = (int) db()->query("SELECT COUNT(*) FROM reviews WHERE status='pending'")->fetchColumn();
$new = (int) db()->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn(); ?>
<h1>Welcome, <?= e($_SESSION['admin_name']) ?></h1>
<p class="muted">Manage the public Yegna Guzo website from this private dashboard.</p>
<div class="admin-stats">
  <article><small>Active tours</small><strong><?= $counts['tours'] ?></strong></article>
  <article><small>Booking requests</small><strong><?= $counts['bookings'] ?></strong></article>
  <article><small>Registered customers</small><strong><?= $counts['users'] ?></strong></article>
  <article><small>Inquiries</small><strong><?= $counts['inquiries'] ?></strong></article>
</div>
<div class="admin-shortcuts"><a href="tours.php">＋ Manage tours</a><a href="bookings.php">Booking requests (<?= $new ?>
    pending)</a><a href="reviews.php">Review approvals (<?= $pending ?> pending)</a><a href="inquiries.php">Customer
    inquiries</a></div>
<h2>Recent bookings</h2>
<div class="admin-table-wrap">
  <table>
    <tr>
      <th>Ref</th>
      <th>Customer</th>
      <th>Tour</th>
      <th>Date</th>
      <th>Total</th>
      <th>Status</th>
    </tr>
    
   <?php foreach (db()->query('SELECT b.*,t.title FROM bookings b JOIN tours t ON t.id=b.tour_id ORDER BY b.created_at DESC LIMIT 8') as $b): ?>
      <tr>
        <td>#<?= $b['id'] ?></td>
        <td><?= e($b['customer_name']) ?></td>
        <td><?= e($b['title']) ?></td>
        <td><?= e($b['travel_date']) ?></td>
        <td><?= money($b['total_price']) ?></td>
        <td><?= e($b['status']) ?></td>
        </tr><?php endforeach; ?>
  </table>
</div><?php require __DIR__ . '/footer.php'; ?>