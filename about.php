<?php require_once __DIR__ . "/includes/functions.php";
$pageTitle = "About Yegna Guzo";
$aboutTour = db()
  ->query("SELECT image,title FROM tours WHERE status='active' ORDER BY featured DESC LIMIT 1")
  ->fetch();
$aboutPhoto = $aboutTour ? tour_image($aboutTour["image"]) : "";
include __DIR__ . "/includes/header.php";
?>
<section class="page-hero wrap"><span class="eyebrow">ABOUT YEGNA GUZO</span>
  <h1>Our Ethiopia. Your journey.</h1>
  <p>We help travelers discover Ethiopia through thoughtful, locally informed journeys.</p>
</section>
<section class="section wrap detail-layout">
  <div>
    <h2>About our tour site</h2>
    <p><?= e(setting("about_site")) ?></p>
    <h2>Who we are</h2>
    <p><?= e(setting("about_who")) ?></p>
    <h2>What we value</h2>
    <p><?= e(setting("about_values")) ?></p>
    <h2>Where we go</h2>
    <p><?= e(setting("about_where")) ?></p>
  </div><?php if ($aboutPhoto): ?><img class="about-photo" src="<?= e($aboutPhoto) ?>"
      alt="<?= e($aboutTour["title"]) ?>"><?php else: ?>
    <div class="about-photo local-photo-fallback">Yegna Guzo · Explore Ethiopia</div><?php endif; ?>
</section><?php include __DIR__ . "/includes/footer.php"; ?>