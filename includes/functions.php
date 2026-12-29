<?php
require_once __DIR__ . "/../config/config.php";
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        "cookie_httponly" => true,
        "cookie_samesite" => "Lax",
        "cookie_secure" => !empty($_SERVER["HTTPS"]),
        "use_strict_mode" => true,
    ]);
}
ini_set("display_errors", "0"); // errors go to the Apache error log, not to visitors
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: same-origin");
// Stops with a clear message instead of a blank page.
function stop_with_message($message)
{
    http_response_code(500);
    exit('<!doctype html><meta charset="utf-8"><title>Yegna Guzo</title>'
        . '<body style="font-family:sans-serif;max-width:560px;margin:60px auto;padding:0 16px">'
        . '<h2>The website cannot start</h2><p>' . $message . '</p></body>');
}

// Creates the database, or adds what is missing, from database/yegna_guzo.sql.
// The file never replaces existing data or passwords.
function prepare_database($pdo)
{
    try {
        $pdo->query('USE ' . DB_NAME);
        $pdo->query('SELECT username, gender, nationality FROM users LIMIT 1');
        $pdo->query('SELECT discount, discount_status, extra FROM tours LIMIT 1');
        $pdo->query('SELECT package, payment_status, receipt, refund_percent, cancel_reason FROM bookings LIMIT 1');
        $pdo->query('SELECT 1 FROM login_attempts LIMIT 1');
        $pdo->query('SELECT 1 FROM hotels LIMIT 1');
        $done = $pdo->query("SELECT v FROM settings WHERE k='discount_reset'")->fetchColumn();
        if ($done === false) {
            throw new PDOException('The database needs a small update.');
        }
    } catch (PDOException $missing) {
        $sql = file_get_contents(__DIR__ . '/../database/yegna_guzo.sql');
        $sql = preg_replace('/^--.*$/m', '', str_replace("\r", '', $sql));
        foreach (preg_split('/;[ \t]*\n/', $sql) as $statement) {
            if (trim($statement) !== '') {
                $pdo->query(trim($statement))->closeCursor();
            }
        }
    }
}

function db()
{
    static $d;
    if ($d) {
        return $d;
    }
    $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
    try {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        stop_with_message('Start <b>MySQL</b> in the XAMPP Control Panel. Then check the user name and password in config/config.php.');
    }
    try {
        prepare_database($pdo);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        stop_with_message('The database could not be prepared. Import database/yegna_guzo.sql in phpMyAdmin.<br><small>'
            . htmlspecialchars($e->getMessage()) . '</small>');
    }
    return $d = $pdo;
}
function e($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8");
}
function money($n)
{
    return "ETB " . number_format((float) $n) . ' (≈ $' . number_format($n / USD_RATE) . ")";
}
function tour_image($i)
{
    return $i ?: "assets/images/simien-viewpoint.jpg";
}
function setting($k)
{
    static $c;
    $c ??= db()
        ->query("SELECT k,v FROM settings")
        ->fetchAll(PDO::FETCH_KEY_PAIR);
    return $c[$k] ?? "";
}
// Extra discount for Ethiopian nationals (percentage set in the admin panel).
function national_discount()
{
    static $percent = null;
    if ($percent === null) {
        $percent = 0;
        if ($user = current_user()) {
            $s = db()->prepare('SELECT nationality FROM users WHERE id=?');
            $s->execute([$user['id']]);
            if (strcasecmp(trim((string) $s->fetchColumn()), 'Ethiopian') === 0) {
                $percent = min(90, max(0, (int) setting('ethiopian_discount')));
            }
        }
    }
    return $percent;
}

function price_of($t)
{
    $price = (float) $t['price'];
    if (($t['discount_status'] ?? '') === 'active') {
        $price *= 1 - min(90, max(0, (int) $t['discount'])) / 100;
    }
    return round($price * (1 - national_discount() / 100), 2);
}

// Tour discount set by the admin. It is for every visitor.
function tour_discount($t)
{
    return ($t['discount_status'] ?? '') === 'active' ? min(90, max(0, (int) $t['discount'])) : 0;
}

// Original price, new price and the difference.
function price_html($t)
{
    $new = price_of($t);
    if ($new >= $t['price']) {
        return money($t['price']);
    }
    $labels = '';
    if (tour_discount($t)) {
        $labels .= ' <mark>-' . tour_discount($t) . '%</mark>';
    }
    if (national_discount()) {
        $labels .= '<small class="save">+ ' . national_discount() . '% Ethiopian special discount</small>';
    }
    return '<s>ETB ' . number_format($t['price']) . '</s> ' . money($new) . $labels
        . '<small class="save">You save ETB ' . number_format($t['price'] - $new) . '</small>';
}

function refund_percent($b)
{
    if ($b["status"] === "pending") {
        return 100;
    }
    $days = (int) floor((strtotime($b["travel_date"]) - strtotime("today")) / 86400);
    if ($days >= 7 && time() - strtotime($b["created_at"]) <= 172800) {
        return 100;
    }
    $key =
        $days >= 30
        ? "refund_30_days"
        : ($days >= 15
            ? "refund_15_days"
            : ($days >= 7
                ? "refund_7_days"
                : "refund_under_7_days"));
    return (int) setting($key);
}
function current_user()
{
    static $checked = false;
    if (!$checked && !empty($_SESSION['user'])) {
        $checked = true;
        $s = db()->prepare("SELECT COUNT(*) FROM users WHERE id=? AND email=? AND role='user'");
        $s->execute([$_SESSION['user']['id'], $_SESSION['user']['email']]);
        if (!$s->fetchColumn()) {
            unset($_SESSION['user']);
        }
    }
    return $_SESSION['user'] ?? null;
}
function require_login()
{
    if (!current_user()) {
        header(
            "Location: login.php?next=" .
            urlencode(
                basename($_SERVER["REQUEST_URI"]) === "rate.php"
                ? "index.php"
                : basename($_SERVER["REQUEST_URI"])
            )
        );
        exit();
    }
}
function csrf_token()
{
    return $_SESSION["csrf"] ??= bin2hex(random_bytes(32));
}
function verify_csrf()
{
    if (!hash_equals(csrf_token(), (string) ($_POST["csrf"] ?? ""))) {
        http_response_code(403);
        exit("Invalid request. Go back and reload the page.");
    }
}
function redirect_after_auth()
{
    $n = $_POST["next"] ?? "";
    if (!preg_match('/^[a-z-]+\.php(\?[\w=&%-]*)?$/', $n)) {
        $n = "profile.php";
    }
    header("Location: " . $n);
    exit();
}
function average_rating($id)
{
    $s = db()->prepare("SELECT COUNT(*) c,AVG(rating) a FROM ratings WHERE tour_id=? AND status='approved'");
    $s->execute([$id]);
    $r = $s->fetch();
    return ["count" => (int) $r["c"], "average" => number_format((float) $r["a"], 1)];
}
function is_favorite($id)
{
    return in_array($id, $_SESSION["favorites"] ?? [], true);
}

function stars($value)
{
    $number = round((float) $value, 1); // shows 4.5 or 3
    return '<span class="rating" aria-label="' . $number . ' out of 5">' . $number . '⭐</span>';
}

// Big score, star row and one bar for each star level.
function rating_summary($tourId)
{
    $s = db()->prepare("SELECT rating, COUNT(*) FROM ratings WHERE tour_id=? AND status='approved' GROUP BY rating");
    $s->execute([$tourId]);
    $counts = $s->fetchAll(PDO::FETCH_KEY_PAIR);
    $total = array_sum($counts);
    $sum = 0;
    foreach ($counts as $star => $count) {
        $sum += $star * $count;
    }
    $average = $total ? $sum / $total : 0;
    $html = '<div class="play-rating"><div class="score"><b>' . round($average, 1) . '⭐</b>'
        . '<small>' . number_format($total) . ' reviews</small></div><div class="bars">';
    for ($star = 5; $star >= 1; $star--) {
        $percent = $total ? round((($counts[$star] ?? 0) / $total) * 100) : 0;
        $html .= '<div><span>' . $star . '</span><i><em style="width:' . $percent . '%"></em></i></div>';
    }
    return $html . '</div></div>';
}

function receipt_form($booking)
{
    if ($booking['payment_status'] === 'paid' || in_array($booking['status'], ['cancelled', 'completed'])) {
        return '';
    }
    $note = $booking['receipt'] ? '<small class="success">Screenshot sent. Waiting for admin to check.</small>' : '';
    $number = $booking['payment_method'] === 'Mastercard' ? setting('mastercard_number') : setting('telebirr_number');
    return '<form method="post" action="receipt.php" enctype="multipart/form-data" class="receipt-form">'
        . '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'
        . '<input type="hidden" name="booking_id" value="' . (int) $booking['id'] . '">'
        . '<small>Pay by ' . e($booking['payment_method']) . ' to <b>' . e($number) . '</b></small>' . $note
        . '<input type="file" name="receipt" accept="image/jpeg,image/png,image/webp" required>'
        . '<button class="btn small">Send screenshot</button></form>';
}

function package_percent($package)
{
    return (int) setting('package_' . strtolower($package)) ?: 100;
}

function booking_no($booking)
{
    return 'YG-' . date('Y', strtotime($booking['created_at'])) . '-' . str_pad($booking['id'], 5, '0', STR_PAD_LEFT);
}

// Saves a payment screenshot. Returns the new file name, or '' if the file is not accepted.
function save_receipt($file)
{
    if (!$file || $file['error'] !== 0 || $file['size'] > 5000000) {
        return '';
    }
    $info = @getimagesize($file['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$info['mime'] ?? ''] ?? '';
    if (!$ext) {
        return '';
    }
    $name = bin2hex(random_bytes(16)) . '.' . $ext;
    return move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/receipts/' . $name) ? $name : '';
}

// Main image plus the extra images of a tour.
function tour_gallery($tour)
{
    $saved = setting('gallery_' . $tour['id']);
    if ($saved !== '') {
        $extra = json_decode($saved, true) ?: [];
    } else {
        // starting photos of the same place, until the admin saves a list
        $groups = [
            ['lalibela-cross', 'lalibela-church'],
            ['camel-caravan', 'camels-reflection', 'camels-sunset'],
            ['dallol-pools', 'dallol-rocks'],
            ['simien-viewpoint', 'simien-waterfall', 'gelada'],
            ['addis-towers-sunset', 'city-boulevard', 'addis-streetlights'],
            ['waterfall-flag', 'waterfall-flag-sitting'],
        ];
        $extra = [];
        foreach ($groups as $group) {
            if (in_array(pathinfo((string) $tour['image'], PATHINFO_FILENAME), $group)) {
                $extra = array_map(fn($name) => "assets/images/$name.jpg", $group);
            }
        }
    }
    return array_values(array_unique(array_merge([tour_image($tour['image'])], $extra)));
}

// Main image plus the extra images of a hotel.
function hotel_gallery($hotel)
{
    $extra = json_decode(setting('gallery_hotel_' . $hotel['id']), true) ?: [];
    return array_values(array_unique(array_merge([tour_image($hotel['image'])], $extra)));
}

function thumbs($photos, $label)
{
    $html = '<div class="thumbs">';
    foreach ($photos as $n => $photo) {
        $html .= '<button type="button" class="thumb"><img loading="lazy" src="' . e($photo) . '" alt="' . e($label) . ' photo ' . ($n + 1) . '"></button>';
    }
    return $html . '</div>';
}

// Stop password guessing: 5 wrong tries lock that email for 15 minutes on this computer.
function login_key($email)
{
    return sha1(strtolower(trim($email)) . '|' . ($_SERVER['REMOTE_ADDR'] ?? ''));
}

function login_blocked($email)
{
    $s = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE k=? AND created_at > NOW() - INTERVAL 15 MINUTE');
    $s->execute([login_key($email)]);
    return $s->fetchColumn() >= 5;
}

function login_failed($email)
{
    db()->prepare('INSERT INTO login_attempts(k) VALUES(?)')->execute([login_key($email)]);
}
