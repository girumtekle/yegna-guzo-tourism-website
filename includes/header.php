<?php $u = current_user(); 
?><!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($pageTitle ?? "Yegna Guzo") ?> | Yegna Guzo</title>
  <link rel="icon" href="assets/logo.svg">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . "/../assets/css/style.css") ?>">
</head>

<body>
  <header class="site-header">
    <div class="wrap bar"><a class="logo" href="index.php"><img src="assets/logo.svg" alt="">Yegna <span>Guzo</span></a>
      <button id="menu" type="button" aria-label="Menu">☰</button>
      <nav>
        <?php
        $cur = basename($_SERVER["SCRIPT_NAME"]);
        function navlink($f, $i, $t, $cur)
        {
          echo '<a href="' .
            $f .
            '"' .
            ($f === $cur ? ' class="current" aria-current="page"' : "") .
            "><i>" .
            $i .
            "</i> <span>" .
            $t .
            "</span></a>";
        }
        foreach (
          [
            ["index.php", "⌂", "Home"],
            ["destinations.php", "⚑", "Destinations"],
            ["packages.php", "✈&#xFE0E;", "Booking"],
            ["favorites.php", "♥&#xFE0E;", "Favorites"],
          ]
          as $n
        ) {
          navlink($n[0], $n[1], $n[2], $cur);
        }
        ?>
      </nav>
      <form class="head-search" action="search.php"><input name="q" placeholder="Search tours...">
      </form>
      <select id="lang" aria-label="Language">
        <option value="en">English</option>
        <option value="am">አማርኛ</option>
        <option value="fr">Français</option>
        <option value="es">Español</option>
        <option value="ar">العربية</option>
      </select>

      <button id="theme" type="button" aria-label="Dark or light mode">☀</button>
      <details class="user-menu">
        <summary><?php if ($u):
          preg_match("/^./u", $u["name"], $m); ?><b class="avatar"><?= e($m[0] ?? "U") ?></b>
            <?= e($u["name"]); else: ?><span>Account</span><?php endif; ?></summary>
        <div><?php if ($u): ?><a href="profile.php">My profile</a><a href="favorites.php">♥&#xFE0E;
              <span>Favorites</span></a><a href="logout.php">Log out</a><?php else: ?><a href="login.php">Log in</a><a
              href="register.php">Create account</a><?php endif; ?></div>
      </details>
    </div>
  </header><?php if (basename($_SERVER['SCRIPT_NAME']) !== 'index.php'): ?>
    <a class="back" id="back" href="index.php" aria-label="Back">←</a>
  <?php endif; ?>
  <main>