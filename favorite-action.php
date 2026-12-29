<?php require_once __DIR__ . "/includes/functions.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit();
}
verify_csrf();
$id = (int) ($_POST["tour_id"] ?? 0);
if ($id) {
    $arr = $_SESSION["favorites"] ?? [];
    if (in_array($id, $arr, true)) {
        $arr = array_values(array_diff($arr, [$id]));
    } else {
        $arr[] = $id;
    }
    $_SESSION["favorites"] = $arr;
}
$return = $_POST["return"] ?? "packages.php";
if (!preg_match('/^[a-z-]+\.php([?#][\w=&%#.-]*)?$/', $return)) {
    $return = "packages.php";
}
header("Location: " . $return);
exit();
