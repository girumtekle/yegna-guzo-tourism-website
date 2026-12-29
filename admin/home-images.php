<?php
require_once __DIR__ . '/_layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slot = (int) ($_POST['id'] ?? 0);
    if ($slot >= 1 && $slot <= 4) {
        $path = in_array($_POST['image'] ?? '', images()) ? $_POST['image'] : '';
        if (!empty($_FILES['photo']['name'])) {
            $path = upload_photo($_FILES['photo']);
        }
        if ($path) {
            run('UPDATE settings SET v=? WHERE k=?', [$path, "hero_$slot"]);
            back('home-images');
        }
    }
    back('home-images', 'Use a JPG, PNG or WEBP under 5 MB.');
}
admin_start('home-images');
?>
<div class="stats">
<?php foreach ([1, 2, 3, 4] as $slot): ?>
<form method="post" enctype="multipart/form-data" class="panel form-card">
  <?= hidden('save', $slot) ?>
  <h3>Image <?= $slot ?></h3>
  <img class="preview" src="../<?= e(setting("hero_$slot")) ?>" alt="">
  <label>Choose a photo<?= select('image', images(), setting("hero_$slot")) ?></label>
  <label>Or upload a new one<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
  <button class="btn">Update image <?= $slot ?></button>
</form>
<?php endforeach; ?>
</div>
<?php admin_end(); ?>
