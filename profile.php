<?php
require_once __DIR__ . "/includes/functions.php";
require_login();
$pageTitle = "My traveler profile";
$uid = current_user()["id"];
$msg = "";
$error = "";
$action = $_POST["action"] ?? "";
$fields = [
    "passport_number",
    "passport_expiry",
    "visa_information",
    "emergency_name",
    "emergency_phone",
    "companions",
];

if ($_SERVER["REQUEST_METHOD"] === "POST" && $action === "account") {
    // Settings tab: change email and password
    verify_csrf();
    $email = strtolower(trim($_POST["email"] ?? ""));
    $new = $_POST["new_password"] ?? "";
    $u = db()->prepare("SELECT password_hash FROM users WHERE id=?");
    $u->execute([$uid]);
    $taken = db()->prepare("SELECT COUNT(*) FROM users WHERE email=? AND id<>?");
    $taken->execute([$email, $uid]);
    if (!password_verify($_POST["current_password"] ?? "", $u->fetchColumn())) {
        $error = "Current password is incorrect.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $taken->fetchColumn()) {
        $error = "That email address cannot be used.";
    } elseif ($new !== "" && strlen($new) < 8) {
        $error = "The new password needs at least 8 characters.";
    } else {
        db()->prepare("UPDATE users SET email=? WHERE id=?")->execute([$email, $uid]);
        if ($new !== "") {
            db()->prepare("UPDATE users SET password_hash=? WHERE id=?")
                ->execute([password_hash($new, PASSWORD_DEFAULT), $uid]);
        }
        $_SESSION["user"]["email"] = $email;
        $msg = "Your settings have been saved.";
    }
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $name = trim($_POST["name"] ?? "");
    $values = array_map(fn($f) => trim($_POST[$f] ?? ""), $fields);
    $values[1] = $values[1] ?: null;
    db()
        ->prepare("UPDATE users SET name=?, phone=? WHERE id=?")
        ->execute([$name, trim($_POST["phone"] ?? ""), $uid]);
    db()->prepare("UPDATE users SET gender=? WHERE id=?")->execute([$_POST["gender"] ?? "", $uid]);
    db()
        ->prepare("INSERT IGNORE INTO user_profiles(user_id) VALUES(?)")
        ->execute([$uid]);
    db()
        ->prepare("UPDATE user_profiles SET " . implode("=?,", $fields) . "=? WHERE user_id=?")
        ->execute([...$values, $uid]);
    $_SESSION["user"]["name"] = $name;
    $msg = "Your profile has been updated.";
}

$s = db()->prepare(
    "SELECT u.name,u.email,u.phone,u.nationality,u.gender,p.* FROM users u LEFT JOIN user_profiles p ON p.user_id=u.id WHERE u.id=?"
);
$s->execute([$uid]);
$p = $s->fetch();
$b = db()->prepare(
    "SELECT b.*,t.title,t.destination FROM bookings b JOIN tours t ON t.id=b.tour_id WHERE b.user_id=? ORDER BY b.created_at DESC"
);
$b->execute([$uid]);
$bookings = $b->fetchAll();

$done = count(array_filter([$p["name"], $p["phone"], ...array_map(fn($f) => $p[$f] ?? "", $fields)]));
$percent = (int) round(($done / 8) * 100);

function field($label, $name, $p, $type = "text", $required = false)
{
    echo "<label>" .
        $label .
        '<input type="' .
        $type .
        '" name="' .
        $name .
        '" value="' .
        e($p[$name] ?? "") .
        '"' .
        ($required ? " required" : "") .
        "></label>";
}
include __DIR__ . "/includes/header.php";
?>
<section class="wrap profile">
  <div class="profile-head">
    <b class="avatar big"><?= e(preg_match("/^./u", $p["name"], $m) ? $m[0] : "U") ?></b>
    <div><h2><?= e($p["name"]) ?></h2><small class="muted"><?= e($p["email"]) ?> <?= e(
     $p["nationality"]
 ) ?></small></div>
    <div class="meter"><small><span>Profile complete</span> <?= $percent ?>%</small><progress max="100" value="<?= $percent ?>"></progress></div>
  </div>
  <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
  <?php if ($msg): ?><p class="success"><?= e($msg) ?></p><?php endif; ?>
  <div class="tabs" role="tablist">
    <button type="button" data-tab="personal">Personal</button>
    <button type="button" data-tab="passport">Passport and visa</button>
    <button type="button" data-tab="emergency">Emergency contact</button>
    <button type="button" data-tab="companions">Travel companions</button>
    <button type="button" data-tab="bookings">Booking history</button>
    <button type="button" data-tab="settings">Settings</button>
  </div>
  <form method="post" class="form-card">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <button type="button" class="btn small" id="editProfile">Edit profile</button>
    <fieldset id="profileFields" disabled>
    <div class="tab" data-panel="personal">
      <label>Gender<select name="gender">
        <?php foreach (['' => 'Choose', 'Female' => 'Female', 'Male' => 'Male'] as $value => $label): ?>
          <option value="<?= $value ?>" <?= ($p['gender'] ?? '') === $value ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
      </select></label><?php
    field("Full name", "name", $p, "text", true);
    field("Phone", "phone", $p, "tel");
    ?></div>
    <div class="tab" data-panel="passport">
      <?php
      field("Passport number", "passport_number", $p);
      field("Passport expiry date", "passport_expiry", $p, "date");
      ?>
      <label>Visa information<textarea name="visa_information" rows="2"><?= e(
          $p["visa_information"] ?? ""
      ) ?></textarea></label>
    </div>
    <div class="tab" data-panel="emergency"><?php
    field("Contact name", "emergency_name", $p);
    field("Contact phone", "emergency_phone", $p, "tel");
    ?></div>
    <div class="tab" data-panel="companions"><label>Saved companions<textarea name="companions" rows="3"><?= e(
        $p["companions"] ?? ""
    ) ?></textarea></label></div>
    </fieldset>
    <button class="btn" id="saveProfile" hidden>Save profile</button>
  </form>
  <div class="tab content-panel" data-panel="bookings">
    <?php if (
        !$bookings
    ): ?><p>You have not made a booking yet. <a href="packages.php">Explore tours</a></p><?php endif; ?>
    <?php foreach ($bookings as $bk): ?>
      <div class="booking-row">
        <b><?= e($bk['title']) ?></b>
        <span class="status status-<?= e($bk['status']) ?>"><?= e(ucfirst(str_replace('_', ' ', $bk['status']))) ?></span><br>
        <small>Booking number <b><?= booking_no($bk) ?></b> · <?= e($bk['package']) ?> · <?= e($bk['travel_date']) ?> ·
          <?= $bk['travelers'] ?> traveler(s) · <?= money($bk['total_price']) ?> · <?= e(ucfirst($bk['payment_status'])) ?></small>
        <?php if ($bk['refund_percent'] !== null): ?><br><small>Refund of amount paid: <?= (int) $bk['refund_percent'] ?>%</small><?php endif; ?>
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
    <details id="cancel-rules">
      <summary>Cancellation rules</summary>
      <ul>
        <li>Not yet confirmed: 100% refund.</li>
        <li>Within 48 hours of booking, 7 or more days before travel: 100%.</li>
        <li>30 or more days before travel: <?= e(setting("refund_30_days")) ?>%. 15 to 29 days: <?= e(
    setting("refund_15_days")
) ?>%.</li>
        <li>7 to 14 days: <?= e(setting("refund_7_days")) ?>%. Under 7 days: <?= e(
    setting("refund_under_7_days")
) ?>%.</li>
        <li>Disaster, conflict or another unavoidable event, or cancellation by us: full refund. Contact us.</li>
        <li>Refunds are paid within 14 days.</li>
      </ul>
    </details>
  </div>
  <div class="tab content-panel" data-panel="settings">
    <form method="post" class="settings">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="account">
      <label>Email<input type="email" name="email" value="<?= e($p['email']) ?>" required></label>
      <label>New password (leave empty to keep it)<input type="password" name="new_password" minlength="8"></label>
      <label>Current password<input type="password" name="current_password" required></label>
      <button class="btn">Save settings</button>
    </form>
    <label>Language<select id="prefLang"><option value="en">English</option><option value="am">አማርኛ</option><option value="fr">Français</option><option value="es">Español</option><option value="ar">العربية</option></select></label>
    <button type="button" class="btn small" id="prefTheme">Dark / Light</button>
  </div>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>
