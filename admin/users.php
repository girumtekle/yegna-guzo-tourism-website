<?php
require_once __DIR__ . '/_layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    run("DELETE FROM users WHERE id=? AND role='user'", [(int) ($_POST['id'] ?? 0)]);
    back('users', 'Deleted.');
}
admin_start('users');
?>
<div class="panel"><table>
<tr><th>Name</th><th>Email</th><th>Phone</th><th>Nationality</th><th>Gender</th><th></th></tr>
<?php foreach (rows("SELECT * FROM users WHERE role='user' ORDER BY id DESC") as $r): ?>
<tr><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['phone']) ?></td><td><?= e($r['nationality']) ?></td><td><?= e($r['gender']) ?></td><td><?= delete_button($r['id']) ?></td></tr>
<?php endforeach; ?>
</table></div>
<?php admin_end(); ?>
