<?php
// Shared layout for text pages. Set $pageTitle and $sections before including it.
include __DIR__ . '/header.php'; ?>
<section class="page-hero wrap slim">
  <h1><?= e($pageTitle) ?></h1>
</section>
<section class="section wrap info">
  <?php foreach ($sections as $heading => $text): ?>
    <details class="content-panel" open>
      <summary><?= e($heading) ?></summary>
      <p><?= e($text) ?></p>
    </details>
  <?php endforeach; ?>
</section>
<?php include __DIR__ . '/footer.php'; ?>