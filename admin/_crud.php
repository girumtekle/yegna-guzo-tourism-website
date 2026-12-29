<?php
// Add, edit and delete for tours and hotels.
require_once __DIR__ . '/_layout.php';

function crud($page, $table, $fields, $extra = null)
{
    $options = [
        'travel_type' => ['Adventure', 'Culture', 'Nature', 'Heritage', 'Relaxation'],
        'featured' => ['0', '1'],
        'status' => ['active', 'inactive'],
        'discount_status' => ['inactive', 'active'],
    ];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int) ($_POST['id'] ?? 0);
        if (($_POST['action'] ?? '') === 'delete') {
            run("DELETE FROM $table WHERE id=?", [$id]);
            back($page, 'Deleted.');
        }
        $values = array_map(fn($f) => trim($_POST[$f] ?? ''), $fields);
        if ($id) {
            run("UPDATE $table SET " . implode('=?,', $fields) . '=? WHERE id=?', [...$values, $id]);
        } else {
            $marks = implode(',', array_fill(0, count($fields), '?'));
            run("INSERT INTO $table(" . implode(',', $fields) . ") VALUES($marks)", $values);
        }
        back($page);
    }
    $s = db()->prepare("SELECT * FROM $table WHERE id=?");
    $s->execute([(int) ($_GET['edit'] ?? 0)]);
    $edit = $s->fetch() ?: [];
    admin_start($page);

    echo '<details class="panel"' . ($edit ? ' open' : '') . '><summary>' . ($edit ? 'Edit item' : 'Add new') . '</summary>';
    echo '<form method="post" class="form-card">' . hidden('save', $edit['id'] ?? 0) . '<div class="form-grid">';
    foreach ($fields as $field) {
        $value = $edit[$field] ?? '';
        echo '<label>' . ucfirst(str_replace('_', ' ', $field));
        if ($field === 'image') {
            echo select($field, images(), $value);
        } elseif (isset($options[$field])) {
            echo select($field, $options[$field], $value);
        } elseif (in_array($field, ['description', 'extra'])) {
            echo '<textarea name="' . $field . '" rows="3">' . e($value) . '</textarea>';
        } else {
            $type = in_array($field, ['price', 'available_places', 'discount']) ? 'number' : 'text';
            $value = $value === '' && $field === 'discount' ? 0 : $value;
            echo '<input type="' . $type . '" name="' . $field . '" value="' . e($value) . '" required>';
        }
        echo '</label>';
    }
    echo '</div><button class="btn">Save</button></form></details>';
    if ($extra && $edit) {
        $extra($edit);
    }
    echo '<div class="panel"><table>';
    foreach (rows("SELECT * FROM $table ORDER BY id DESC") as $row) {
        echo '<tr><td><img src="../' . e(tour_image($row['image'])) . '" alt=""></td>'
            . '<td>' . e($row['title'] ?? $row['name']) . '<br><small>' . e($row['destination']) . '</small></td>'
            . '<td>' . money($row['price']) . '</td>'
            . '<td><a href="?edit=' . $row['id'] . '">Edit</a> ' . delete_button($row['id']) . '</td></tr>';
    }
    echo '</table></div>';
    admin_end();
}

// Saves the extra images of one tour or hotel.
function gallery_save($page, $prefix)
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['action'] ?? '') !== 'gallery') {
        return;
    }
    $id = (int) ($_POST['id'] ?? 0);
    $list = [];
    foreach ((array) ($_POST['gallery'] ?? []) as $i => $path) {
        if (!empty($_FILES['upload']['name'][$i])) { // a new upload replaces the chosen photo
            $file = [];
            foreach (['name', 'tmp_name', 'error', 'size'] as $key) {
                $file[$key] = $_FILES['upload'][$key][$i];
            }
            $path = upload_photo($file) ?: $path;
        }
        if (in_array($path, images())) {
            $list[] = $path;
        }
    }
    run('INSERT INTO settings(k,v) VALUES(?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)',
        [$prefix . $id, json_encode(array_values(array_unique($list)))]);
    $_SESSION['flash'] = 'Images saved.';
    header("Location: $page.php?edit=$id");
    exit;
}

function gallery_form($key, $title, $extra, $id)
{
    echo '<form method="post" enctype="multipart/form-data" class="panel form-card">' . hidden('gallery', $id)
        . '<h2>Extra images: ' . e($title) . '</h2><p><small>Choose or upload a photo. Choose the empty line to remove one.</small></p><div class="stats">';
    for ($i = 0; $i < max(3, count($extra) + 1); $i++) {
        $current = $extra[$i] ?? '';
        echo '<div class="form-card">' . ($current ? '<img class="preview" src="../' . e($current) . '" alt="">' : '')
            . '<label>Image ' . ($i + 1) . select("gallery[$i]", array_merge([''], images()), $current) . '</label>'
            . '<input type="file" name="upload[' . $i . ']" accept="image/jpeg,image/png,image/webp"></div>';
    }
    echo '</div><button class="btn">Save images</button></form>';
}
