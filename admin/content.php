<?php
require_once __DIR__ . '/_layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['s'] ?? [] as $key => $value) {
        run('UPDATE settings SET v=? WHERE k=?', [trim($value), $key]);
    }
    back('content');
}
admin_start('content');
?>
<form method="post" class="panel form-card">
<?= hidden('save') ?>
<?php foreach (rows("SELECT k, v FROM settings WHERE k NOT IN ('hero_1','hero_2','hero_3','hero_4') AND k NOT LIKE 'gallery%'") as $r): ?>
<label><?= ucfirst(str_replace('_', ' ', $r['k'])) ?><input name="s[<?= e($r['k']) ?>]" value="<?= e($r['v']) ?>"></label>
<?php endforeach; ?>
<p><small>Package values are a percentage of the tour price per person. 100 means the normal price.</small></p>
<button class="btn">Save</button>
</form>
<?php admin_end(); ?>
