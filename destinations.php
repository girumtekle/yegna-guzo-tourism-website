<?php require_once __DIR__ . "/includes/functions.php";
$pageTitle = "Destinations";
$rows = db()
  ->query(
    "SELECT destination,COUNT(*) tours,MIN(id) tour_id,MIN(price*IF(discount_status='active',1-LEAST(90,GREATEST(0,discount))/100,1)) price,MIN(image) image FROM tours WHERE status='active' GROUP BY destination ORDER BY destination"
  )
  ->fetchAll();
include __DIR__ . "/includes/header.php";
?>
<section class="page-hero wrap"><span class="eyebrow">EXPLORE ETHIOPIA</span>
  <h1>Destinations worth discovering.</h1>
  <p>Choose a destination and explore the tours and experiences available there.</p><input class="search"
    id="placeSearch" placeholder="Search destinations...">
</section>
<section class="section wrap">
  <div class="cards"><?php foreach ($rows as $d): ?>
      <article class="place-card searchable" data-name="<?= e(strtolower($d["destination"])) ?>"><a class="photo"
          href="packages.php?destination=<?= urlencode($d["destination"]) ?>"><img src="<?= e(tour_image($d["image"])) ?>"
            alt="<?= e($d["destination"]) ?>"></a>
        <div class="card-body">
          <h3><?= e($d["destination"]) ?></h3> //haffdf
          <p><?= $d["tours"] ?> available tour(s)</p>
          <div class="card-foot"><b>From <?= money($d["price"] * (1 - national_discount() / 100)) ?></b><a
              class="text-link" href="packages.php?destination=<?= urlencode($d["destination"]) ?>">Explore →</a>
          </div><a class="btn book"
            href="<?= $d["tours"] == 1 ? "booking.php?tour_id=" . (int) $d["tour_id"] : "packages.php?destination=" . urlencode($d["destination"]) ?>">Book
            now</a>
        </div>
      </article><?php endforeach; ?>
  </div>
</section><?php include __DIR__ .
  "/includes/footer.php"; ?>
