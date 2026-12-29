<?php require_once __DIR__ . "/includes/functions.php";
$id = (int) ($_GET["id"] ?? 0);
$s = db()->prepare("SELECT * FROM tours WHERE id=? AND status='active'");
$s->execute([$id]);
$tour = $s->fetch();
if (!$tour) {
  http_response_code(404);
  exit("Tour not found");
}
$pageTitle = $tour["title"];
$rating = average_rating($id);
$reviews = db()->prepare(
  "SELECT r.*,u.name FROM ratings r JOIN users u ON u.id=r.user_id WHERE r.tour_id=? AND r.status='approved' ORDER BY r.created_at DESC"
);
$reviews->execute([$id]);
$reviews = $reviews->fetchAll();
$msg = isset($_GET["rated"]) ? "Thanks! Your rating has been added." : "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  require_login();
  verify_csrf();
  $score = (int) ($_POST["rating"] ?? 0);
  $comment = trim($_POST["comment"] ?? "");
  if ($score >= 1 && $score <= 5) {
    $old = db()->prepare("SELECT id FROM ratings WHERE tour_id=? AND user_id=? LIMIT 1");
    $old->execute([$id, current_user()["id"]]);
    if ($ratingId = $old->fetchColumn()) {
      db()->prepare("UPDATE ratings SET rating=?, comment=?, status='approved' WHERE id=?")->execute([$score, $comment, $ratingId]);
    } else {
      db()->prepare("INSERT INTO ratings(tour_id,user_id,rating,comment,status) VALUES(?,?,?,?,'approved')")
        ->execute([$id, current_user()["id"], $score, $comment]);
    }
    header("Location: tour.php?id=$id&rated=1");
    exit;
  }
}
include __DIR__ . "/includes/header.php";
?>
<section class="page-hero wrap"><span class="eyebrow"><?= e($tour["destination"]) ?> ·
    <?= e($tour["duration"]) ?></span>
  <h1><?= e($tour["title"]) ?></h1>
  <p><?= e($tour["short_description"]) ?></p>
</section>
<section class="section wrap detail-layout">
  <div><img class="tour-detail-image" src="<?= e(tour_image($tour["image"])) ?>" alt="<?= e($tour["title"]) ?>">
    <div class="content-panel" style="margin-top:18px">
      <h2>About this journey</h2>
      <p><?= nl2br(e($tour["description"])) ?></p>
      <p><b>Estimated price:</b> <?= price_html($tour) ?> per person</p>
      <p><b>Duration:</b> <?= e($tour["duration"]) ?></p>
      <p><b>Available places:</b> <?= e($tour["available_places"]) ?></p><a class="btn"
        href="booking.php?tour_id=<?= $id ?>">Book now →</a>
    </div>
    <div class="content-panel" style="margin-top:18px">
      <h2>Photos</h2><?= thumbs(tour_gallery($tour), $tour["title"]) ?>
    </div>
  </div>
  <aside>
    <?php
    $h = db()->prepare("SELECT * FROM hotels WHERE destination=? LIMIT 3");
    $h->execute([$tour["destination"]]);
    $hotels = $h->fetchAll();
    ?>
    <div class="content-panel">
      <h2>Recommended hotels</h2><?php foreach ($hotels as $x): ?>
        <details class="hotel">
          <summary><img src="<?= e(tour_image($x["image"])) ?>"
              alt=""><span><?= e($x["name"]) ?><small><?= e($x["destination"]) ?> ·
                <?= money($x["price"]) ?></small></span>
          </summary>
          <p><?= e($x["description"]) ?></p><?= thumbs(hotel_gallery($x), $x["name"]) ?>
        </details><?php endforeach; ?>
    </div>
    <div class="content-panel">
      <h2>Choose your tour type</h2>
      <?php if (!current_user() && setting("ethiopian_discount") > 0): ?>
        <p class="success">Ethiopian nationals get an extra <?= (int) setting("ethiopian_discount") ?>% off after logging
          in.</p><?php endif; ?>
      <?php foreach (['Standard', 'Family', 'Premium'] as $type): ?>
        <p><a class="text-link" href="booking.php?tour_id=<?= $id ?>&amp;package=<?= $type ?>"><?= $type ?></a>:
          <?= money(price_of($tour) * package_percent($type) / 100) ?> per person
        </p>
      <?php endforeach; ?>
    </div>
    <div class="content-panel">
      <h2>Additional information</h2>
      <p><?= nl2br(e($tour["extra"] ?? "")) ?></p>
    </div>
    <div class="content-panel reviews">
      <h2>Traveler ratings</h2><?= rating_summary($id) ?><?php foreach ($reviews as $r): ?>
        <div class="booking-row"><b><?= e($r["name"]) ?></b> <?= stars($r["rating"]) ?>
          <p><?= e($r["comment"]) ?></p>
        </div><?php endforeach; ?>
      <h3>Write a review</h3><?php if ($msg): ?>
        <p class="success"><?= e($msg) ?></p><?php endif; ?>
      <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Rating<select name="rating" required>
            <option value="">Choose</option>
            <?php for ($i = 5; $i >= 1; $i--): ?>
              <option value="<?= $i ?>"><?= $i ?>⭐</option><?php endfor; ?>
          </select>
        </label>
        <label>Comment<textarea name="comment" rows="4"></textarea>
        </label><button class="btn">Submit rating</button>
      </form>
    </div>
  </aside>
</section><?php include __DIR__ .
  "/includes/footer.php"; ?>