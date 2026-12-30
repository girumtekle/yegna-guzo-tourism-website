<?php require_once __DIR__ . "/includes/functions.php";
$pageTitle = "Our Team";
$team = [
    ["Girum Tekle", "Core and database", "config/, database/, includes/"],
    ["Selam Amare", "Accounts", "login.php, register.php, profile.php"],
    ["Tsion Aklilu", "Home and tour pages", "index.php, destinations.php, packages.php, tour.php, search.php"],
    ["Befekadu Yacob", "Booking and favorites", "booking.php, favorites.php, cancellation.php"],
    ["Tedla Getachew", "Admin panel", "admin/"],
];
include __DIR__ . "/includes/header.php";
?>
<section class="page-hero wrap"><span class="eyebrow">YEGNA GUZO</span>
  <h1>Our team</h1>
  <p>Each member and their assigned section of the project.</p>
</section>
<section class="section wrap">
  <?php foreach ($team as [$name, $role, $files]): ?>
    <div class="form-card" style="margin:0 auto 16px">
      <h3><?= e($name) ?></h3>
      <p><strong><?= e($role) ?></strong></p>
      <p style="overflow-wrap:anywhere"><?= e($files) ?></p>
    </div>
  <?php endforeach; ?>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>
