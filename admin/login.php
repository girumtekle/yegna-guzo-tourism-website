<?php require_once __DIR__ . "/../includes/functions.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  verify_csrf();
  $s = db()->prepare("SELECT * FROM users WHERE (email=? OR username=?) AND role='admin'");
  $s->execute([trim($_POST["email"] ?? ""), trim($_POST["email"] ?? "")]);
  $u = $s->fetch();
  $blocked = login_blocked($_POST["email"] ?? "");
  if (!$blocked && $u && password_verify($_POST["password"] ?? "", $u["password_hash"])) {
    session_regenerate_id(true);
    $_SESSION["admin"] = [
      "id" => (int) $u["id"],
      "name" => $u["name"],
      "email" => $u["email"],
      "role" => "admin",
    ];
    header("Location: index.php");
    exit();
  }
  login_failed($_POST["email"] ?? "");
  $error = $blocked ? "Too many tries. Wait 15 minutes." : "Username or password is incorrect.";
}
?>
<!doctype html>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin login</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<div class="admin">
  <form method="post" class="form-card narrow">
    <h2>Admin login</h2><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Username or email<input type="text" name="email" required>
    </label>
    <label>Password<input type="password" name="password" required>
    </label>
    <p class="error"><?= e($error) ?></p><button class="btn">Log in</button>
  </form>
</div>