<?php require_once __DIR__ . "/includes/functions.php";
$pageTitle = "Login";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  verify_csrf();
  $email = strtolower(trim($_POST["email"] ?? ""));
  $blocked = login_blocked($email);
  $s = db()->prepare("SELECT * FROM users WHERE email=? AND role='user'");
  $s->execute([$email]);
  $u = $s->fetch();
  if (!$blocked && $u && password_verify($_POST["password"] ?? "", $u["password_hash"])) {
    session_regenerate_id(true);
    $_SESSION["user"] = [
      "id" => (int) $u["id"],
      "name" => $u["name"],
      "email" => $u["email"],
      "role" => $u["role"],
    ];
    redirect_after_auth();
  }
  login_failed($email);
  $error = $blocked ? "Too many tries. Wait 15 minutes." : "Email or password is incorrect.";
}
include __DIR__ . "/includes/header.php";
?>
<section class="page-hero wrap">
  <h1>Welcome back</h1>
  <p>Log in to manage your trips and traveler profile.</p>
</section>
<section class="section wrap">
  <form method="post" class="form-card narrow"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input
      type="hidden" name="next" value="<?= e($_GET["next"] ?? "profile.php") ?>">
    <label>Email<input type="email" name="email" required>
    </label>
    <label>Password<input type="password" name="password" required>
    </label><?php if ($error): ?>
      <p class="error"><?= e($error) ?></p><?php endif; ?><button class="btn">Log in</button>
    <p>New to Yegna Guzo? <a href="register.php?next=<?= urlencode($_GET["next"] ?? "profile.php") ?>">Create an
        account</a>
    </p>
  </form>
</section><?php include __DIR__ . "/includes/footer.php"; ?>