<?php require_once __DIR__ . '/../includes/functions.php';
$error = '';
if (!empty($_SESSION['admin_id'])) {
  header('Location: dashboard.php');
  exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $s = db()->prepare('SELECT * FROM admins WHERE email=?');
  $s->execute([strtolower(trim($_POST['email'] ?? ''))]);
  $a = $s->fetch();
  if ($a && password_verify($_POST['password'] ?? '', $a['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $a['id'];
    $_SESSION['admin_name'] = $a['name'];
    $_SESSION['admin_email'] = $a['email'];
    header('Location: dashboard.php');
    exit;
  }
  $error = 'Incorrect admin email or password.';
} ?><!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin login | Yegna Guzo</title>
  <link rel="stylesheet" href="admin.css">
  <link rel="stylesheet" href="../assets/style.css">
</head>

<body class="login-page">
  <main class="login-card"><a class="brand" href="../index.php">YG <span>Yegna Guzo</span></a>
    <p class="eyebrow">PRIVATE ADMIN PORTAL</p>
    <h1>Administrator login</h1>
    <p>Manage tours, bookings, customer messages and reviews.</p><?php if ($error): ?>
      <p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Email<input type="email"
          name="email" required></label><label>Password<input type="password" name="password" required></label><button
        class="button">Sign in</button></form><a href="../index.php">← Back to public website</a>
    <p class="muted">Initial login: admin@yegnaguzo.com / ChangeMe@2026. Change this password after first login.</p>
  </main>
</body>

</html>