<?php
require_once __DIR__ . '/_layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete') {
        run('DELETE FROM ratings WHERE id=?', [$id]);
    } else {
        run('UPDATE ratings SET status=? WHERE id=?', [$_POST['status'], $id]);
    }
    back('reviews');
}
admin_start('reviews');
?>
<div class="panel"><table>
<?php foreach (rows('SELECT r.*, t.title FROM ratings r JOIN tours t ON t.id=r.tour_id ORDER BY r.id DESC') as $r): ?>
<tr><td><?= e($r['title']) ?><br><?= stars($r['rating']) ?></td><td><?= e($r['comment']) ?></td>
<td><form method="post"><?= hidden('save', $r['id']) ?><?= select('status', ['pending', 'approved', 'rejected'], $r['status']) ?><button class="btn small">Save</button></form> <?= delete_button($r['id']) ?></td></tr>
<?php endforeach; ?>
</table></div>
<?php admin_end(); ?>
