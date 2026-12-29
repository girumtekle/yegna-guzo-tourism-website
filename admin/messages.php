<?php
require_once __DIR__ . '/_layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    run('DELETE FROM inquiries WHERE id=?', [(int) ($_POST['id'] ?? 0)]);
    back('messages', 'Deleted.');
}
admin_start('messages');
?>
<div class="panel"><table>
<?php foreach (rows('SELECT * FROM inquiries ORDER BY id DESC') as $r): ?>
<tr><td><?= e($r['name']) ?><br><small><?= e($r['email']) ?></small></td><td><b><?= e($r['subject']) ?></b><br><?= e($r['message']) ?></td><td><?= delete_button($r['id']) ?></td></tr>
<?php endforeach; ?>
</table></div>
<?php admin_end(); ?>
