<?php
require_once __DIR__ . '/_layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (strlen($_POST['new'] ?? '') < 8) {
        back('password', 'Password needs at least 8 characters.');
    }
    run('UPDATE users SET password_hash=? WHERE id=?', [password_hash($_POST['new'], PASSWORD_DEFAULT), $_SESSION['admin']['id']]);
    back('password', 'Password changed.');
}
admin_start('password');
?>
<form method="post" class="panel form-card narrow">
    <?= hidden('save') ?><label>New password<input type="password" name="new" minlength="8" required></label><button
        class="btn">Change password</button>
</form>
<?php admin_end(); ?>