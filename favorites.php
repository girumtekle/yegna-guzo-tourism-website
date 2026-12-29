<?php require_once __DIR__ . "/includes/functions.php";
$pageTitle = "Favorite tours";
$ids = $_SESSION["favorites"] ?? [];
$tours = [];
if ($ids) {
  $in = implode(",", array_fill(0, count($ids), "?"));
  $s = db()->prepare("SELECT * FROM tours WHERE id IN ($in) AND status='active'");
  $s->execute($ids);
  $tours = $s->fetchAll();
}
include __DIR__ . "/includes/header.php";
?>
<section class="page-hero wrap">
  <h1>Your favorite tours</h1>
  <p>Keep the journeys you love in one place.</p>
</section>
<section class="section wrap">
  <div class="cards"><?php foreach ($tours as $t): ?>
      <article class="place-card"><a class="photo" href="tour.php?id=<?= $t["id"] ?>"><img
            src="<?= e(tour_image($t["image"])) ?>" alt="<?= e($t["title"]) ?>"></a>
        <div class="card-body">
          <h3><?= e($t["title"]) ?></h3>
          <p><?= e($t["destination"]) ?></p><b><?= price_html($t) ?></b><a class="btn book"
            href="booking.php?tour_id=<?= $t["id"] ?>">Book now</a>
        </div>
      </article><?php endforeach; ?>
  </div><?php if (!$tours): ?>
    <div class="empty">No saved tours yet. Browse tours and tap the heart icon.</div><?php endif; ?>
</section><?php include __DIR__ .
  "/includes/footer.php"; ?>