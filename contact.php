<?php require_once __DIR__ . "/includes/functions.php";
$pageTitle = "Contact us";
$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $n = trim($_POST["name"] ?? "");
    $em = trim($_POST["email"] ?? "");
    $sub = trim($_POST["subject"] ?? "");
    $body = trim($_POST["message"] ?? "");
    if ($n && filter_var($em, FILTER_VALIDATE_EMAIL) && $sub && $body) {
        db()
            ->prepare("INSERT INTO inquiries(name,email,subject,message) VALUES(?,?,?,?)")
            ->execute([$n, $em, $sub, $body]);
        $msg = "Thank you. Your message has been received.";
    } else {
        $msg = "Please complete all required fields.";
    }
}
include __DIR__ . "/includes/header.php";
?>
<section class="page-hero wrap">
    <h1>Let's talk about your next journey.</h1>
    <p>Ask a question or request a custom trip.</p>
</section>
<section class="section wrap">
    <form class="form-card narrow" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Name<input name="name" required>
        </label>
        <label>Email<input type="email" name="email" required>
        </label>
        <label>Subject<input name="subject" required>
        </label>
        <label>Message<textarea name="message" rows="5" required></textarea>
        </label><?php if ($msg): ?>
            <p class="success"><?= e($msg) ?></p><?php endif; ?><button class="btn">Send inquiry</button>
    </form>
</section><?php include __DIR__ .
    "/includes/footer.php"; ?>