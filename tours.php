<?php require_once __DIR__ . '/header.php';
$error = '';
$edit = null;
if (isset($_GET['edit'])) {
  $s = db()->prepare('SELECT * FROM tours WHERE id=?');
  $s->execute([(int) $_GET['edit']]);
  $edit = $s->fetch();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $action = $_POST['action'] ?? '';
  try {
    if ($action === 'delete') {
      db()->prepare('DELETE FROM tours WHERE id=?')->execute([(int) $_POST['id']]);
      header('Location: tours.php?done=deleted');
      exit;
    }
    if ($action === 'save') {
      $id = (int) ($_POST['id'] ?? 0);
      $title = trim($_POST['title'] ?? '');
      $dest = trim($_POST['destination'] ?? '');
      $short = trim($_POST['short_description'] ?? '');
      $desc = trim($_POST['description'] ?? '');
      $duration = trim($_POST['duration'] ?? '');
      $type = trim($_POST['travel_type'] ?? 'Adventure');
      $price = (float) ($_POST['price'] ?? 0);
      $image = upload_tour_image('image', $_POST['old_image'] ?? null);
      if (!$title || !$dest || !$short || !$desc || !$duration || $price <= 0)
        throw new RuntimeException('Complete all required fields and enter a price above zero.');
      $data = [$title, $dest, $short, $desc, $duration, $type, $price, $image, trim($_POST['itinerary'] ?? ''), trim($_POST['included'] ?? ''), trim($_POST['excluded'] ?? ''), ($_POST['available_date'] ?: null), max(0, (int) $_POST['available_places']), trim($_POST['meeting_point'] ?? ''), trim($_POST['cancellation_policy'] ?? ''), isset($_POST['featured']) ? 1 : 0, ($_POST['status'] ?? 'active')];
      if ($id) {
        $data[] = $id;
        db()->prepare('UPDATE tours SET title=?,destination=?,short_description=?,description=?,duration=?,travel_type=?,price=?,image=?,itinerary=?,included=?,excluded=?,available_date=?,available_places=?,meeting_point=?,cancellation_policy=?,featured=?,status=? WHERE id=?')->execute($data);
      } else {
        db()->prepare('INSERT INTO tours(title,destination,short_description,description,duration,travel_type,price,image,itinerary,included,excluded,available_date,available_places,meeting_point,cancellation_policy,featured,status) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')->execute($data);
      }
      header('Location: tours.php?done=saved');
      exit;
    }
  } catch (Throwable $ex) {
    $error = $ex->getMessage();
  }
}
$all = db()->query('SELECT * FROM tours ORDER BY created_at DESC')->fetchAll(); ?>
<h1>Manage tours</h1><?php if (isset($_GET['done'])): ?>
  <p class="success">Tour <?= e($_GET['done']) ?> successfully.</p><?php endif; ?><?php if ($error): ?>
  <p class="error"><?= e($error) ?></p><?php endif; ?>
<section class="admin-form-panel">
  <h2><?= $edit ? 'Edit tour' : 'Add a new tour' ?></h2>
  <form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input
      type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e($edit['id'] ?? 0) ?>"><input
      type="hidden" name="old_image" value="<?= e($edit['image'] ?? '') ?>">
    <div class="admin-form-grid"><label>Tour title<input name="title" required
          value="<?= e($edit['title'] ?? '') ?>"></label><label>Destination<input name="destination" required
          value="<?= e($edit['destination'] ?? '') ?>"></label><label>Duration<input name="duration" required
          placeholder="5 days / 4 nights" value="<?= e($edit['duration'] ?? '') ?>"></label><label>Travel type<input
          name="travel_type" value="<?= e($edit['travel_type'] ?? 'Adventure') ?>"
          placeholder="Adventure, Culture, Nature"></label><label>Price (ETB)<input type="number" min="1" step="0.01"
          name="price" required value="<?= e($edit['price'] ?? '') ?>"></label><label>Available date<input type="date"
          name="available_date" value="<?= e($edit['available_date'] ?? '') ?>"></label><label>Available places<input
          type="number" min="0" name="available_places"
          value="<?= e($edit['available_places'] ?? 10) ?>"></label><label>Tour photo (JPG/PNG/WEBP, max 5MB)<input
          type="file" name="image" accept="image/jpeg,image/png,image/webp"></label><label>Status<select name="status">
          <option value="active">Active</option>
          <option value="inactive" <?= ($edit['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
        </select></label></div><label>Short description<input name="short_description" maxlength="500" required
        value="<?= e($edit['short_description'] ?? '') ?>"></label><label>Full description<textarea name="description"
        required rows="3"><?= e($edit['description'] ?? '') ?></textarea></label><label>Day-by-day itinerary<textarea
        name="itinerary" rows="5"><?= e($edit['itinerary'] ?? '') ?></textarea></label>
    <div class="admin-form-grid"><label>Included services<textarea name="included"
          rows="3"><?= e($edit['included'] ?? '') ?></textarea></label><label>Excluded services<textarea name="excluded"
          rows="3"><?= e($edit['excluded'] ?? '') ?></textarea></label></div><label>Meeting point & transport<input
        name="meeting_point" value="<?= e($edit['meeting_point'] ?? '') ?>"></label><label>Cancellation policy<textarea
        name="cancellation_policy" rows="3"><?= e($edit['cancellation_policy'] ?? '') ?></textarea></label><label
      class="inline-check"><input type="checkbox" name="featured" <?= !empty($edit['featured']) ? 'checked' : '' ?>> Show as
      featured tour</label><button class="button">Save tour</button> <a href="tours.php">Clear form</a>
  </form>
</section>
<h2>Existing tours</h2>
<div class="admin-table-wrap">
  <table>
    <tr>
      <th>Photo</th>
      <th>Tour</th>
      <th>Destination</th>
      <th>Price</th>
      <th>Status</th>
      <th>Actions</th>
    </tr><?php foreach ($all as $t): ?>
      <tr>
        <td><img class="admin-thumb" src="../<?= e($t['image']) ?>" alt=""></td>
        <td><?= e($t['title']) ?></td>
        <td><?= e($t['destination']) ?></td>
        <td><?= money($t['price']) ?></td>
        <td><?= e($t['status']) ?></td>
        <td><a href="?edit=<?= $t['id'] ?>">Edit</a>
          <form method="post" class="inline-form"
            onsubmit="return confirm('Delete this tour? Existing bookings may prevent deletion.')"><input type="hidden"
              name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input
              type="hidden" name="id" value="<?= $t['id'] ?>"><button class="danger-link">Delete</button></form>
        </td>
      </tr><?php endforeach; ?>
  </table>
</div><?php require __DIR__ . '/footer.php'; ?>