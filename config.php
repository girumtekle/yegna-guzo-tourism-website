<?php
require_once __DIR__ . '/../includes/functions.php';

const ADMIN_EMAIL = 'admin@yegnaguzo.com';
// Change this password after your first login.
const ADMIN_PASSWORD_HASH = '$2y$12$jgsp7hkika6vCjEN7MDM8.8fLATsgXEtKFffrxJyBYUhDWry2n6tq';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function admin_logged_in(): bool
{
    return !empty($_SESSION['is_admin']);
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        header('Location: login.php');
        exit();
    }
}

function verify_admin_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Invalid request token. Please go back and try again.');
    }
}

function save_destinations(array $items): bool
{
    return write_json(__DIR__ . '/../storage/destinations.json', array_values($items));
}
