<?php
require_once __DIR__ . '/_layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    back('photos', upload_photo($_FILES['photo'] ?? null) ? 'Saved.' : 'Use a JPG, PNG or WEBP under 5 MB.');
}
admin_start('photos');
?>
<form method="post" enctype="multipart/form-data" class="panel form-card">
    <?= hidden('upload') ?><input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required><button
        class="btn">Upload</button>
</form>
<div class="stats"><?php foreach (images() as $path): ?><img class="preview" src="../<?= e($path) ?>"
            alt=""><?php endforeach; ?></div>
<?php admin_end(); ?>