<?php require_once __DIR__ . "/includes/functions.php";
$pageTitle = "Search";
$q = trim($_GET["q"] ?? "");
$s = db()->prepare(
  "SELECT * FROM tours WHERE status='active' AND (title LIKE ? OR destination LIKE ? OR short_description LIKE ?) ORDER BY featured DESC"
);
$like = "%" . $q . "%";
$s->execute([$like, $like, $like]);
$results = $s->fetchAll();
include __DIR__ . "/includes/header.php";
?>
<section class="page-hero wrap">
  <h1>Search results</h1>
  <p>Showing results for “<?= e($q) ?>”</p>
</section>
<section class="section wrap">
  <div class="cards"><?php foreach ($results as $t): ?>
      <article class="place-card"><a class="photo" href="tour.php?id=<?= $t["id"] ?>"><img
            src="<?= e(tour_image($t["image"])) ?>" alt="<?= e($t["title"]) ?>"></a>
        <div class="card-body">
          <h3><?= e($t["title"]) ?></h3>
          <p><?= e($t["destination"]) ?></p><b><?= price_html($t) ?></b><a class="btn book"
            href="booking.php?tour_id=<?= $t["id"] ?>">Book now</a>
        </div>
      </article><?php endforeach; ?>
  </div><?php if (!$results): ?>
    <div class="empty">No matching tours found. Try another search.</div><?php endif; ?>
</section><?php include __DIR__ .
  "/includes/footer.php"; ?>