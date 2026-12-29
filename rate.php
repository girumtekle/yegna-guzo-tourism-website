<?php require_once __DIR__ . "/includes/functions.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}
require_login();
verify_csrf();
$id = (int) ($_POST["tour_id"] ?? 0);
$r = (int) ($_POST["rating"] ?? 0);
$u = current_user()["id"];
if ($id && $r >= 1 && $r <= 5) {
    $s = db()->prepare("SELECT id FROM ratings WHERE tour_id=? AND user_id=? LIMIT 1");
    $s->execute([$id, $u]);
    if ($old = $s->fetchColumn()) {
        db()
            ->prepare("UPDATE ratings SET rating=? WHERE id=?")
            ->execute([$r, $old]);
    } else {
        db()
            ->prepare(
                "INSERT INTO ratings(tour_id,user_id,rating,comment,status) VALUES(?,?,?,'','approved')"
            )
            ->execute([$id, $u, $r]);
    }
}
header("Location: index.php#top-activities");
exit();
