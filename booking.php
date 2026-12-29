<?php
require_once __DIR__ . '/includes/functions.php';
$id = (int) ($_GET['tour_id'] ?? $_POST['tour_id'] ?? 0);
if (!current_user()) {
  header('Location: login.php?next=' . urlencode('booking.php?tour_id=' . $id));
  exit;
}
$pageTitle = 'Book a tour';
$types = ['Standard', 'Family', 'Premium'];
$s = db()->prepare("SELECT * FROM tours WHERE id=? AND status='active'");
$s->execute([$id]);
$tour = $s->fetch();
$error = '';
$booking = null;
$package = $_POST['package'] ?? $_GET['package'] ?? 'Standard';
$package = in_array($package, $types, true) ? $package : 'Standard';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $date = $_POST['travel_date'] ?? '';
  $people = max(1, min(30, (int) ($_POST['travelers'] ?? 1)));
  $method = ($_POST['payment_method'] ?? '') === 'Mastercard' ? 'Mastercard' : 'Telebirr';
  $dup = db()->prepare("SELECT COUNT(*) FROM bookings WHERE user_id=? AND tour_id=? AND travel_date=?
        AND status IN ('pending','confirmed','cancel_requested')");
  $dup->execute([current_user()['id'], $id, $date]);

  if (!$tour) {
    $error = 'Choose a valid tour.';
  } elseif (!$date || $date < date('Y-m-d')) {
    $error = 'Choose a future travel date.';
  } elseif ($people > (int) $tour['available_places']) {
    $error = 'Not enough available places.';
  } elseif ($dup->fetchColumn()) {
    $error = 'You already booked this tour for that date.';
  } elseif (!($receipt = save_receipt($_FILES['receipt'] ?? null))) {
    $error = 'Attach your payment screenshot (JPG, PNG or WEBP, under 5 MB).';
  } else {
    $total = price_of($tour) * package_percent($package) / 100 * $people;
    $u = db()->prepare('SELECT name,email,phone FROM users WHERE id=?');
    $u->execute([current_user()['id']]);
    $u = $u->fetch();
    db()->prepare("INSERT INTO bookings(tour_id,user_id,travel_date,travelers,customer_name,customer_email,customer_phone,
            total_price,message,status,payment_method,payment_ref,package,receipt,payment_status) VALUES(?,?,?,?,?,?,?,?,?,'pending',?,?,?,?,'review')")
      ->execute([
        $id,
        current_user()['id'],
        $date,
        $people,
        $u['name'],
        $u['email'],
        $u['phone'] ?? '',
        $total,
        trim($_POST['message'] ?? ''),
        $method,
        substr(trim($_POST['payment_ref'] ?? ''), 0, 80),
        $package,
        $receipt
      ]);
    $new = db()->prepare('SELECT * FROM bookings WHERE id=?');
    $new->execute([db()->lastInsertId()]);
    $booking = $new->fetch();
  }
}
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero wrap slim">
  <h1>Request a booking</h1>
</section>
<section class="section wrap checkout">
  <?php if ($booking): ?>
    <div class="content-panel">
      <h2>Booking request received</h2>
      <p>Booking number: <b><?= booking_no($booking) ?></b>
      </p>
      <p><?= e($booking['package']) ?> · <?= money($booking['total_price']) ?> · <?= e($booking['payment_method']) ?></p>
      <p class="success">Your payment screenshot was sent. The admin will review it.</p>
      <a class="btn" href="profile.php#bookings">View booking history</a>
    </div>
  <?php else: ?>
    <form method="post" class="form-card" enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="tour_id" value="<?= $id ?>">
      <h2>1. Trip: <?= e($tour['title'] ?? 'Tour not found') ?></h2>
      <div class="form-grid">
        <label>Tour type
          <select name="package" id="package">
            <?php foreach ($types as $type): ?>
              <option value="<?= $type ?>" data-percent="<?= package_percent($type) ?>" <?= $type === $package ? 'selected' : '' ?>><?= $type ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Travel date<input type="date" name="travel_date" min="<?= date('Y-m-d') ?>" required>
        </label>
        <label>Number of travelers<input type="number" name="travelers" id="travelers" min="1" max="30" value="1"
            required>
        </label>
      </div>
      <label>Additional requests<textarea name="message" rows="2"></textarea>
      </label>
      <h2>2. Payment method</h2>
      <div class="pay-options">
        <label><input type="radio" name="payment_method" value="Telebirr" checked>
          Telebirr<small><?= e(setting('telebirr_number')) ?></small>
        </label>
        <label><input type="radio" name="payment_method" value="Mastercard">
          Mastercard<small><?= e(setting('mastercard_number')) ?></small>
        </label>
      </div>
      <label>Transaction number<input name="payment_ref" maxlength="80">
      </label>
      <p class="total">Total: ETB <b id="total" data-price="<?= $tour ? price_of($tour) : 0 ?>"
          data-original="<?= $tour ? (float) $tour['price'] : 0 ?>"></b>
      </p>
      <p id="saving" class="success" hidden>Original price: ETB <s id="original"></s> · You save ETB <b
          id="difference"></b>
      </p>
      <label>Payment screenshot (pay the total first)<input type="file" name="receipt"
          accept="image/jpeg,image/png,image/webp" required>
      </label>
      <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p><?php endif; ?>
      <button class="btn" <?= $tour ? '' : 'disabled' ?>>Send booking request</button>
    </form>
  <?php endif; ?>
</section>
<?php
$hs = db()->prepare('SELECT * FROM hotels WHERE destination=? ORDER BY name');
$hs->execute([$tour['destination'] ?? '']);
?>
<section class="section wrap">
  <h2>Hotels for your stay</h2>
  <div class="cards">
    <?php foreach ($hs->fetchAll() as $h): ?>
      <article class="place-card">
        <img src="<?= e(tour_image($h['image'])) ?>" alt="<?= e($h['name']) ?>">
        <div class="card-body">
          <h3><?= e($h['name']) ?></h3>
          <p><?= money($h['price']) ?> / night</p>
          <details>
            <summary>Read description</summary>
            <p><?= nl2br(e($h['description'])) ?></p>
          </details>
          <?= thumbs(hotel_gallery($h), $h['name']) ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>