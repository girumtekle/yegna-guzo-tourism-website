<?php
require_once __DIR__ . '/_layout.php';

admin_start('index');
?>
<div class="stats">
<?php foreach (['tours' => 'tours', 'hotels' => 'hotels', 'bookings' => 'bookings', 'reviews' => 'ratings', 'messages' => 'inquiries', 'users' => 'users'] as $file => $table): ?>
  <a class="panel" href="<?= $file ?>.php"><b><?= (int) db()->query("SELECT COUNT(*) FROM $table")->fetchColumn() ?></b><?= PAGES[$file] ?></a>
<?php endforeach; ?>
</div>
<p><?= (int) db()->query("SELECT COUNT(*) FROM bookings WHERE status='cancel_requested'")->fetchColumn() ?> cancellation request(s) waiting. <a href="bookings.php">Open bookings</a></p>
<?php admin_end(); ?>
