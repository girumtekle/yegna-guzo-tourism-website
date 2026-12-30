<?php
require_once __DIR__ . "/includes/functions.php";
$pageTitle = "Discover Ethiopia";
$featured = db()
  ->query("SELECT * FROM tours WHERE status='active' ORDER BY featured DESC, created_at DESC LIMIT 3")
  ->fetchAll();
$seen = array_map('intval', array_column($featured, 'id')) ?: [0];
$activities = db()
  ->query("SELECT t.* FROM tours t WHERE t.status='active' AND t.id NOT IN (" . implode(',', $seen) . ")
        ORDER BY (SELECT AVG(rating) FROM ratings r WHERE r.tour_id=t.id AND r.status='approved') DESC LIMIT 6")
  ->fetchAll();
$seen = array_merge($seen, array_map('intval', array_column($activities, 'id')));
$gallery = db()
  ->query("SELECT * FROM tours WHERE status='active' AND id NOT IN (" . implode(',', $seen) . ") LIMIT 3")
  ->fetchAll();
$types = db()
  ->query(
    "SELECT DISTINCT travel_type FROM tours WHERE status='active' AND travel_type<>'' ORDER BY travel_type"
  )
  ->fetchAll(PDO::FETCH_COLUMN);
include __DIR__ . "/includes/header.php";
?>
<section class="hero"><?php $bg = [];
foreach ([1, 2, 3, 4] as $slot) {
  $bg[setting("hero_$slot")] = "Ethiopia photo $slot";
} ?>
  <div class="hero-image" data-slideshow><?php
  $i = 0;
  foreach ($bg as $file => $label): ?>
      <div class="hero-slide <?= $i++ ? "" : "is-active" ?>" style="background-image:url('<?= e($file) ?>')" role="img"
        aria-label="<?= $label ?>">
      </div><?php endforeach; ?>
    <div class="hero-image-shade">
    </div>
  </div>
  <div class="wrap hero-copy"><span class="eyebrow"><?= e(setting("hero_kicker")) ?></span>
    <h1><span><?= e(setting("hero_line1")) ?></span> <em><?= e(setting("hero_line2")) ?></em>
    </h1>
    <p><?= e(setting("hero_text")) ?></p>
    <div class="hero-actions"><a class="btn" href="packages.php">Explore tours →</a><a class="text-link"
        href="destinations.php">Browse destinations</a>
    </div>
  </div>
  <div class="image-note"><strong class="slide-caption"></strong>
  </div>
  <div class="slide-controls"><button class="slide-arrow slide-prev" type="button" aria-label="Previous">‹</button>
    <div class="slide-dots"><?php foreach ($bg as $l): ?><button class="slide-dot" type="button"
          aria-label="<?= $l ?>"></button><?php endforeach; ?></div><button class="slide-arrow slide-next" type="button"
      aria-label="Next">›</button><button class="slide-pause" type="button" aria-label="Pause">Ⅱ</button>
  </div>
</section>
<section class="section wrap">
  <div class="section-head">
    <div><span class="eyebrow">HANDPICKED FOR YOU</span>
      <h2>Featured journeys</h2>
      <p>Start with a few memorable ways to experience Ethiopia.</p>
    </div><a class="text-link" href="packages.php">View all tours →</a>
  </div>
  <div class="cards"><?php foreach ($featured as $t): ?>
      <article class="place-card"><a class="photo" href="tour.php?id=<?= $t["id"] ?>"><img
            src="<?= e(tour_image($t["image"])) ?>" alt="<?= e($t["title"]) ?>"></a>
        <div class="card-body">
          <h3><?= e($t["title"]) ?></h3>
          <p><?= e($t["destination"]) ?> · <?= e($t["duration"]) ?></p>
          <div class="card-foot"><b><?= price_html($t) ?></b><a class="text-link"
              href="tour.php?id=<?= $t["id"] ?>">Details →</a>
          </div>
        </div>
      </article><?php endforeach; ?>
  </div>
</section>
<section class="section wrap top-activities" id="top-activities">
  <div class="section-head">
    <div><span class="eyebrow">TRAVELER FAVORITES</span>
      <h2>Top activities</h2>
      <p>Highly rated activities rise to the top as approved reviews are added.</p>
    </div><a class="text-link" href="packages.php">Explore all →</a>
  </div>
  <div class="activity-toolbar">
    <div class="activity-filters"><button class="activity-filter active" data-filter="all">All
        activities</button><?php foreach ($types as $type): ?><button class="activity-filter"
          data-filter="<?= e(strtolower($type)) ?>"><?= e($type) ?></button><?php endforeach; ?></div>
    <label class="activity-sort">Sort by <select id="activitySort">
        <option value="featured">Recommended</option>
        <option value="price-low">Price low to high</option>
        <option value="price-high">Price high to low</option>
        <option value="name">Name</option>
      </select>
    </label>
  </div>
  <div class="activity-grid" id="activityGrid">
    <?php foreach ($activities as $t):
      $r = average_rating((int) $t["id"]); ?>
      <article class="activity-card" data-type="<?= e(strtolower($t["travel_type"])) ?>" data-price="<?= $t["price"] ?>"
        data-title="<?= e(strtolower($t["title"])) ?>" data-featured="<?= !empty($t["featured"]) ? 1 : 0 ?>">
        <div class="activity-photo"><a href="tour.php?id=<?= $t["id"] ?>"><img src="<?= e(tour_image($t["image"])) ?>"
              alt="<?= e($t["title"]) ?>"></a>
          <form class="heart-form" method="post" action="favorite-action.php"><input type="hidden" name="csrf"
              value="<?= e(csrf_token()) ?>"><input type="hidden" name="tour_id" value="<?= $t["id"] ?>"><input
              type="hidden" name="return" value="index.php#top-activities"><button
              class="heart-btn"><?= is_favorite((int) $t["id"]) ? "♥" : "♡" ?></button>
          </form>
        </div>
        <div class="activity-content">
          <div class="activity-meta"><span><?= e($t["destination"]) ?></span><span><?= e($t["duration"]) ?></span>
          </div>
          <h3><?= e($t["title"]) ?></h3>
          <p><?= e($t["short_description"]) ?></p>
          <div class="activity-rating">
            <small><?= $r["count"] ? stars($r["average"]) . " (" . $r["count"] . ")" : "No reviews yet" ?></small>
          </div>
          <div class="activity-bottom">
            <div><small>Estimated / person</small><strong><?= price_html($t) ?></strong>
            </div><a class="activity-view" href="tour.php?id=<?= $t["id"] ?>">View details →</a>
          </div>
        </div>
      </article><?php endforeach; ?>
  </div>
</section>
<section class="section wrap">
  <div class="section-head">
    <div><span class="eyebrow">THE CAPITAL IS YOUR GATEWAY</span>
      <h2>Start Your Journey in Addis Ababa</h2>
      <p>Begin in Ethiopia's vibrant capital, then follow the roads and routes to highlands, heritage sites, lakes and
        remarkable landscapes.</p>
    </div>
  </div>
  <div class="hero-side-images"><?php foreach ($gallery as $gt):
    $galleryPhoto = tour_image($gt["image"]); ?>
      <div class="gallery-local-photo"
        style="background-image:<?= $galleryPhoto ? "url('" . e($galleryPhoto) . "')" : "none" ?>;background-color:var(--surface2)"
        role="img" aria-label="<?= e($gt["title"]) ?>"><span><?= e($gt["destination"]) ?></span>
      </div><?php endforeach; ?>
  </div>
  <div class="home-info-grid" style="margin-top:18px">
    <article><span class="info-icon">✈</span>
      <h3>Arrive through Bole</h3>
      <p>Plan your arrival and confirm pickup arrangements with the tour team.</p>
    </article>
    <article><span class="info-icon">🚐</span>
      <h3>Connect across Ethiopia</h3>
      <p>Explore day trips, cultural visits and multi-day journeys from the capital.</p><a class="text-link"
        href="destinations.php">Discover destinations →</a>
    </article>
    <article><span class="info-icon">🧭</span>
      <h3>Build your itinerary</h3>
      <p>Compare tours and save the experiences that interest you.</p><a class="text-link" href="packages.php">Find a
        tour →</a>
    </article>
  </div>
</section>
<?php include __DIR__ . "/includes/footer.php"; ?>
//hi