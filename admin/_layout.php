<?php
// Shared parts of every admin page: login check, helpers, menu.
require_once __DIR__ . '/../includes/functions.php';
$check = db()->prepare("SELECT COUNT(*) FROM users WHERE id=? AND email=? AND role='admin'");
$check->execute([$_SESSION['admin']['id'] ?? 0, $_SESSION['admin']['email'] ?? '']);
if (!$check->fetchColumn()) {
    unset($_SESSION['admin']);
    header('Location: login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
}

const PAGES = [
    'index' => 'Dashboard', 'tours' => 'Tours', 'hotels' => 'Hotels', 'bookings' => 'Bookings',
    'reviews' => 'Reviews', 'messages' => 'Messages', 'users' => 'Users', 'home-images' => 'Home images',
    'content' => 'Page text and prices', 'photos' => 'Photos', 'password' => 'Password',
];

function rows($sql)
{
    return db()->query($sql)->fetchAll();
}

function run($sql, $values = [])
{
    db()->prepare($sql)->execute($values);
}

function back($page, $message = 'Saved.')
{
    $_SESSION['flash'] = $message;
    header("Location: $page.php");
    exit;
}

function hidden($action, $id = 0)
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'
        . '<input type="hidden" name="action" value="' . e($action) . '">'
        . '<input type="hidden" name="id" value="' . (int) $id . '">';
}

function select($name, $options, $current)
{
    $html = '<select name="' . $name . '">';
    foreach ($options as $option) {
        $selected = (string) $option === (string) $current ? ' selected' : '';
        $html .= '<option value="' . e($option) . '"' . $selected . '>' . e($option) . '</option>';
    }
    return $html . '</select>';
}

function delete_button($id)
{
    return '<form method="post" onsubmit="return confirm(\'Delete this item?\')">'
        . hidden('delete', $id) . '<button class="btn small danger">Delete</button></form>';
}

function images()
{
    $files = glob(__DIR__ . '/../assets/images/*.{jpg,png,webp}', GLOB_BRACE);
    return array_map(fn($file) => 'assets/images/' . basename($file), $files);
}

// Returns the path of the saved photo, or an empty string if the file is not accepted.
function upload_photo($file)
{
    if (!$file || $file['error'] !== 0 || $file['size'] > 5000000) {
        return '';
    }
    $info = @getimagesize($file['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$info['mime'] ?? ''] ?? '';
    if (!$ext) {
        return '';
    }
    foreach (images() as $path) { // do not store the same photo twice
        if (md5_file(__DIR__ . '/../' . $path) === md5_file($file['tmp_name'])) {
            return $path;
        }
    }
    $name = preg_replace('/[^a-z0-9-]+/', '-', strtolower(pathinfo($file['name'], PATHINFO_FILENAME)));
    $path = 'assets/images/' . $name . '-' . time() . '.' . $ext;
    return move_uploaded_file($file['tmp_name'], __DIR__ . '/../' . $path) ? $path : '';
}

function admin_start($page)
{
    $title = PAGES[$page];
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>' . $title . ' | Yegna Guzo Admin</title><link rel="icon" href="../assets/logo.svg">'
        . '<link rel="stylesheet" href="../assets/css/admin.css"></head><body><div class="admin-shell">'
        . '<aside class="admin-menu"><a class="logo" href="index.php"><img src="../assets/logo.svg" alt="">Yegna <span>Guzo</span></a>';
    foreach (PAGES as $file => $label) {
        $class = $file === $page ? ' class="current"' : '';
        echo '<a href="' . $file . '.php"' . $class . '>' . $label . '</a>';
    }
    echo '<a href="../index.php" target="_blank">View site</a><a href="logout.php">Log out</a></aside>'
        . '<main class="admin"><h1>' . $title . '</h1>';
    if (!empty($_SESSION['flash'])) {
        echo '<p class="success">' . e($_SESSION['flash']) . '</p>';
        unset($_SESSION['flash']);
    }
}

function admin_end()
{
    echo '</main></div></body></html>';
}
