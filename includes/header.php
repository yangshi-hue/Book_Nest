<?php
// includes/header.php
require_once __DIR__ . '/functions.php';
$genres = get_genres();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>BookNest</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="/BookNest/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container">
    <a class="brand" href="/BookNest/index.php">BookNest</a>
    <nav>
      <a href="/BookNest/index.php">Home</a>
      <div class="dropdown">
        <button class="dropbtn">Genres ▾</button>
        <div class="dropdown-content">
          <?php foreach($genres as $g): ?>
            <a href="/BookNest/genre.php?id=<?=$g['id']?>"><?=esc($g['name'])?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <a href="/BookNest/index.php">Browse</a>
      <?php if(is_admin_logged_in()): ?>
        <a href="/BookNest/admin/dashboard.php">Admin</a>
        <a href="/BookNest/admin/logout.php">Logout</a>
      <?php else: ?>
        <a href="/BookNest/admin/login.php">Admin Login</a>
      <?php endif; ?>
    </nav>
    <form class="search" action="/BookNest/index.php" method="get">
      <input name="q" placeholder="Search by title or author" value="<?=esc($_GET['q'] ?? '')?>">
      <button type="submit">Search</button>
    </form>
  </div>
</header>
<main class="container">
