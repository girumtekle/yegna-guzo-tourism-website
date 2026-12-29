<?php require_once __DIR__ . "/includes/functions.php";
$pageTitle = "Tours & packages";
$sql = "SELECT * FROM tours WHERE status='active'";
$p = [];
if (!empty($_GET["destination"])) {
  $sql .= " AND destination LIKE ?";
  $p[] = "%" . $_GET["destination"] . "%";
}
if (isset($_GET["max_price"]) && $_GET["max_price"] !== "") {
  $sql .= " AND price<=?";
  $p[] = (float) $_GET["max_price"];
}
if (!empty($_GET["travel_type"])) {
  $sql .= " AND travel_type=?";
  $p[] = $_GET["travel_type"];
}
$sql .= " ORDER BY featured DESC,created_at DESC";
$s = db()->prepare($sql);
$s->execute($p);
$tours = $s->fetchAll();
include __DIR__ . "/includes/header.php";
?>
<section class="page-hero wrap"><span class="eyebrow">TRAVEL IDEAS</span>
  <h1>Find a tour that feels like yours.</h1>
  <p>Explore guided journeys, compare prices and choose the right experience.</p>
</section>
<section class="section wrap">
  <form class="filter-bar">
    <label>Destination<input name="destination" value="<?= e($_GET["destination"] ?? "") ?>">
    </label>
    <label>Maximum price (ETB)<input type="number" name="max_price" value="<?= e($_GET["max_price"] ?? "") ?>">
    </label>
    <label>Travel type<select name="travel_type">
        <option value="">All types</option>
        <?php foreach (["Adventure", "Culture", "Nature", "Heritage", "Relaxation"] as $v): ?>
          <option <?= ($_GET["travel_type"] ?? "") === $v ? "selected" : "" ?>><?= $v ?></option><?php endforeach; ?>
      </select>
    </label><button class="btn">Apply filters</button>
  </form>
  <p class="muted"><?= count($tours) ?> tours found</p>
  <div class="cards"><?php foreach ($tours as $t):
    $r = average_rating((int) $t["id"]); ?>
      <article class="place-card">
        <div class="photo-wrap"><a class="photo" href="tour.php?id=<?= $t["id"] ?>"><img
              src="<?= e(tour_image($t["image"])) ?>" alt="<?= e($t["title"]) ?>"></a>
          <form class="heart-form" method="post" action="favorite-action.php"><input type="hidden" name="csrf"
              value="<?= e(csrf_token()) ?>"><input type="hidden" name="tour_id" value="<?= $t["id"] ?>"><input
              type="hidden" name="return" value="packages.php"><button
              class="heart-btn"><?= is_favorite((int) $t["id"]) ? "♥" : "♡" ?></button>
          </form>
        </div>
        <div class="card-body">
          <h3><?= e($t["title"]) ?></h3><small class="badge">Standard · Family · Premium</small>
          <p><?= e($t["destination"]) ?> · <?= e($t["duration"]) ?></p>
          <p><?= e($t["short_description"]) ?></p>
          <div class="card-foot"><b><?= price_html($t) ?></b><a class="text-link"
              href="tour.php?id=<?= $t["id"] ?>">Details →</a>
          </div><small><?= $r["count"] ? stars($r["average"]) . " (" . $r["count"] . ")" : "No reviews yet" ?></small><a
            class="btn book" href="booking.php?tour_id=<?= $t["id"] ?>">Book now</a>
        </div>
      </article><?php endforeach; ?>
  </div><?php if (!$tours): ?>
    <div class="empty">No tours match your search.</div><?php endif; ?>
</section><?php include __DIR__ .
  "/includes/footer.php"; ?>