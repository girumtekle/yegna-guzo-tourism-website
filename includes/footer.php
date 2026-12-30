<?php if (basename($_SERVER["SCRIPT_NAME"]) === "about.php"): ?>
  <section class="section wrap">
    <h2>Gallery</h2>
    <div class="gallery"><?php foreach (
      glob(__DIR__ . "/../assets/images/*.{jpg,png,webp}", GLOB_BRACE)
      as $f
    ):
      $n = basename($f); ?><img loading="lazy" src="assets/images/<?= e($n) ?>"
          alt="<?= e(str_replace("-", " ", pathinfo($n, PATHINFO_FILENAME))) ?>"><?php endforeach; ?></div>
  </section><?php endif; ?></main>
<footer class="site-footer">
  <div class="wrap foot">
    <div>
      <h3 class="logo">Yegna <span>Guzo</span>
      </h3>
      <p>Thoughtful journeys across Ethiopia.</p>
    </div>
    <div>
      <h4>Help</h4><?php
      navlink("faq.php", "›", "FAQ", $cur);
      navlink("tour-policy.php", "›", "Tour policy", $cur);
      navlink("cancellation.php", "›", "Cancellation rules", $cur);
      navlink("contact.php", "›", "Contact us", $cur);
      ?>
    </div>
    <div>
      <h4>Company</h4><?php
      navlink("about.php", "›", "About us", $cur);
      navlink("team.php", "›", "Our team", $cur);
      navlink("privacy.php", "›", "Privacy policy", $cur);
      ?>
    </div>
    <div>
      <h4>Reach us</h4>
      <a href="tel:<?= e(str_replace(" ", "", setting("phone"))) ?>">☎&#xFE0E; <?= e(setting("phone")) ?></a>
      <a href="mailto:<?= e(setting("email")) ?>">✉&#xFE0E; <?= e(setting("email")) ?></a>
      <p>⚑ <?= e(setting("address")) ?></p>
      <p><?= e(setting("hours")) ?></p>
      <p>Telegram: <?= e(setting("telegram")) ?></p>
    </div>
  </div>
  <p class="wrap copy">© 2026 Yegna Guzo</p>
</footer>
<dialog id="viewer"><img src="" alt="">
</dialog>
<script src="assets/js/lang.js?v=<?= filemtime(__DIR__ . "/../assets/js/lang.js") ?>">
</script>
<script src="assets/js/main.js?v=<?= filemtime(__DIR__ . "/../assets/js/main.js") ?>">
</script>
</body>

</html>