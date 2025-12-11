<?php
require_once __DIR__ . '/includes/functions.php';
include __DIR__ . '/includes/header.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("SELECT name FROM genres WHERE id = ?");
$stmt->execute([$id]);
$genre = $stmt->fetchColumn();
if (!$genre) {
    echo "<p>Genre not found.</p>";
    include __DIR__ . '/includes/footer.php';
    exit;
}

$stmt = $pdo->prepare("SELECT b.*, g.name AS genre_name FROM books b LEFT JOIN genres g ON b.genre_id=g.id WHERE b.genre_id = ? ORDER BY b.id DESC");
$stmt->execute([$id]);
$books = $stmt->fetchAll();
?>

<section class="hero">
  <h1>Genre: <?=esc($genre)?></h1>
</section>

<section class="book-grid">
  <?php foreach ($books as $b): 
      $cover = $b['cover_image'] ? '/BookNest/' . $b['cover_image'] : 'https://via.placeholder.com/240x340?text=No+Cover';
  ?>
    <article class="card">
      <a href="/BookNest/book.php?id=<?=$b['id']?>">
        <img src="<?=esc($cover)?>" alt="<?=esc($b['title'])?>" class="cover">
      </a>
      <div class="card-body">
        <h3><?=esc($b['title'])?></h3>
        <p class="author"><?=esc($b['author'])?></p>
        <p class="summary"><?=esc(mb_strimwidth($b['summary'] ?? '', 0, 160, '...'))?></p>
      </div>
    </article>
  <?php endforeach; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
