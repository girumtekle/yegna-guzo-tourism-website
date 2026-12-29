<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$pageTitle = 'My traveler profile';
$uid = current_user()['id'];
$msg = '';
$fields = ['passport_number', 'passport_expiry', 'visa_information', 'emergency_name', 'emergency_phone'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $name = trim($_POST['name'] ?? '');
  $gender = in_array($_POST['gender'] ?? '', ['Female', 'Male'], true) ? $_POST['gender'] : '';
  if ($name !== '') {
    $values = array_map(fn($f) => trim($_POST[$f] ?? ''), $fields);
    $values[1] = $values[1] ?: null;
    db()->prepare('UPDATE users SET name=?, phone=?, gender=? WHERE id=?')
      ->execute([$name, trim($_POST['phone'] ?? ''), $gender, $uid]);
    db()->prepare('INSERT IGNORE INTO user_profiles(user_id) VALUES(?)')->execute([$uid]);
    db()->prepare('UPDATE user_profiles SET ' . implode('=?,', $fields) . '=? WHERE user_id=?')->execute([...$values, $uid]);
    $_SESSION['user']['name'] = $name;
    $msg = 'Your profile has been updated.';
  }
}

$s = db()->prepare('SELECT u.name,u.email,u.phone,u.nationality,u.gender,p.* FROM users u LEFT JOIN user_profiles p ON p.user_id=u.id WHERE u.id=?');
$s->execute([$uid]);
$p = $s->fetch();
$b = db()->prepare('SELECT b.*,t.title FROM bookings b JOIN tours t ON t.id=b.tour_id WHERE b.user_id=? ORDER BY b.created_at DESC');
$b->execute([$uid]);
$bookings = $b->fetchAll();
$done = count(array_filter([$p['name'], $p['phone'], ...array_map(fn($f) => $p[$f] ?? '', $fields)]));
$percent = (int) round($done / 7 * 100);

function field($label, $name, $p, $type = 'text', $required = false)
{
  echo '<label>' . $label . '<input type="' . $type . '" name="' . $name . '" value="' . e($p[$name] ?? '') . '"' . ($required ? ' required' : '') . '></label>';
}
include __DIR__ . '/includes/header.php';
?>
<section class="wrap profile">
  <div class="profile-head content-panel">
    <b class="avatar big"><?= e(preg_match('/^./u', $p['name'], $m) ? $m[0] : 'U') ?></b>
    <div>
      <h2><?= e($p['name']) ?></h2><small class="muted"><?= e($p['email']) ?> · <?= e($p['nationality']) ?></small>
    </div>
    <div class="meter"><small><span>Profile complete</span> <?= $percent ?>%</small><progress max="100"
        value="<?= $percent ?>"></progress>
    </div>
  </div>
  <?php if ($msg): ?>
    <p class="success"><?= e($msg) ?></p><?php endif; ?>
  <div class="tabs" role="tablist">
    <button type="button" data-tab="personal">Personal information</button>
    <button type="button" data-tab="passport">Passport and visa</button>
    <button type="button" data-tab="emergency">Emergency contact</button>
    <button type="button" data-tab="bookings">Booking history</button>
  </div>
  <form method="post" class="form-card">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <button type="button" class="btn small" id="editProfile">Edit profile</button>
    <fieldset id="profileFields" disabled>
      <div class="tab form-grid" data-panel="personal">
        <?php field('Full name', 'name', $p, 'text', true);
        field('Phone', 'phone', $p, 'tel'); ?>
        <label>Email<input value="<?= e($p['email']) ?>" disabled>
        </label>
        <label>Gender<select name="gender">
            <?php foreach (['' => 'Choose', 'Female' => 'Female', 'Male' => 'Male'] as $value => $label): ?>
              <option value="<?= $value ?>" <?= ($p['gender'] ?? '') === $value ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </label>
      </div>
      <div class="tab form-grid" data-panel="passport">
        <?php field('Passport number', 'passport_number', $p);
        field('Passport expiry date', 'passport_expiry', $p, 'date'); ?>
        <label>Visa information<textarea name="visa_information"
            rows="2"><?= e($p['visa_information'] ?? '') ?></textarea>
        </label>
      </div>
      <div class="tab form-grid" data-panel="emergency">
        <?php field('Contact name', 'emergency_name', $p);
        field('Contact phone', 'emergency_phone', $p, 'tel'); ?>
      </div>
    </fieldset>
    <button class="btn" id="saveProfile" hidden>Save profile</button>
  </form>
  <div class="tab content-panel" data-panel="bookings">
    <?php if (!$bookings): ?>
      <p>You have not made a booking yet. <a href="packages.php">Explore tours</a>
      </p><?php endif; ?>
    <?php foreach ($bookings as $bk): ?>
      <div class="booking-row">
        <b><?= e($bk['title']) ?></b>
        <span
          class="status status-<?= e($bk['status']) ?>"><?= e(ucfirst(str_replace('_', ' ', $bk['status']))) ?></span><br>
        <small>Booking number <b><?= booking_no($bk) ?></b> · <?= e($bk['package']) ?> · <?= e($bk['travel_date']) ?> ·
          <?= $bk['travelers'] ?> traveler(s) · <?= money($bk['total_price']) ?> ·
          <?= e(ucfirst($bk['payment_status'])) ?></small>
        <?php if ($bk['refund_percent'] !== null): ?><br><small>Refund of amount paid:
            <?= (int) $bk['refund_percent'] ?>%</small><?php endif; ?>
        <?= receipt_form($bk) ?>
        <?php if (in_array($bk['status'], ['pending', 'confirmed']) && $bk['travel_date'] >= date('Y-m-d')): ?>
          <form method="post" action="cancel.php" class="cancel-form">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="booking_id" value="<?= $bk['id'] ?>">
            <input name="reason" maxlength="250" placeholder="Reason for cancelling" required>
            <button class="btn small danger">Ask cancellation (refund <?= refund_percent($bk) ?>%)</button>
          </form>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    <a class="text-link" href="cancellation.php">Cancellation rules</a>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>