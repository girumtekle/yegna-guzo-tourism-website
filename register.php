<?php require_once __DIR__ . "/includes/functions.php";
$pageTitle = "Create account";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $name = trim($_POST["name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $phone = trim($_POST["phone"] ?? "");
    $pw = $_POST["password"] ?? "";
    $gender = in_array($_POST["gender"] ?? "", ["Female", "Male"], true) ? $_POST["gender"] : "";
    $nat = trim($_POST["nationality"] ?? "");
    if ($nat === "Other") {
        $nat = trim($_POST["nationality_other"] ?? "");
    }
    if (empty($_POST["agree"])) {
        $error = "You must agree to the Terms and Conditions.";
    } elseif (!$name || !$nat || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 8) {
        $error = "Enter your name, nationality, a valid email and a password of at least 8 characters.";
    } else {
        $d = db()->prepare("SELECT COUNT(*) FROM users WHERE email=? OR (phone<>'' AND phone=?)");
        $d->execute([$email, $phone]);
        if ($d->fetchColumn()) {
            $error = "An account with this email or phone already exists.";
        } else {
            try {
                $s = db()->prepare(
                    "INSERT INTO users(name,email,phone,password_hash,role,nationality,gender) VALUES(?,?,?,?, 'user',?,?)"
                );
                $s->execute([$name, $email, $phone, password_hash($pw, PASSWORD_DEFAULT), $nat, $gender]);
                $uid = (int) db()->lastInsertId();
                db()
                    ->prepare("INSERT INTO user_profiles(user_id) VALUES(?)")
                    ->execute([$uid]);
                $_SESSION["user"] = ["id" => $uid, "name" => $name, "email" => $email, "role" => "user"];
                redirect_after_auth();
            } catch (PDOException $e) {
                $error = "That email address is already registered.";
            }
        }
    }
}
include __DIR__ . "/includes/header.php";
?>
<section class="page-hero wrap">
    <h1>Create your traveler account</h1>
    <p>Save your travel information and keep your bookings in one place.</p>
</section>
<section class="section wrap">
    <form method="post" class="form-card narrow"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input
            type="hidden" name="next" value="<?= e($_GET["next"] ?? "profile.php") ?>">
        <label>Full name<input name="name" required maxlength="120">
        </label>
        <label>Email<input type="email" name="email" required>
        </label>
        <label>Phone<input name="phone" maxlength="40">
        </label>
        <label>Gender<select name="gender">
                <option value="">Choose</option>
                <option>Female</option>
                <option>Male</option>
            </select>
        </label>
        <label>Nationality<select name="nationality" id="nationality" required>
                <option value="">Choose</option>
                <option>Ethiopian</option>
                <option>American</option>
                <option>British</option>
                <option>Canadian</option>
                <option>Chinese</option>
                <option>Emirati</option>
                <option>French</option>
                <option>German</option>
                <option>Indian</option>
                <option>Italian</option>
                <option>Kenyan</option>
                <option>Saudi</option>
                <option>Spanish</option>
                <option>Other</option>
            </select>
        </label>
        <label id="otherNation" hidden>Your nationality<input name="nationality_other" maxlength="80">
        </label>
        <label>Password<input type="password" name="password" minlength="8" required>
        </label><?php if ($error): ?>
            <p class="error"><?= e($error) ?></p><?php endif; ?><label class="terms"><input type="checkbox" name="agree"
                value="1" required> <span>I agree to the</span> <a href="terms.php" target="_blank">Terms and
                Conditions</a>
        </label><button class="btn">Create account</button>
        <p>Already registered? <a href="login.php">Log in</a>
        </p>
    </form>
</section><?php include __DIR__ .
    "/includes/footer.php"; ?>