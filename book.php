<?php
require_once __DIR__ . '/includes/functions.php';
include __DIR__ . '/includes/header.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    echo "<p>Book not specified.</p>";
    include __DIR__ . '/includes/footer.php';
    exit;
}
$stmt = $pdo->prepare("SELECT b.*, g.name AS genre_name FROM books b LEFT JOIN genres g ON b.genre_id=g.id WHERE b.id = ?");
$stmt->execute([$id]);
$b = $stmt->fetch();
if (!$b) {
    echo "<p>Book not found.</p>";
    include __DIR__ . '/includes/footer.php';
    exit;
}
$cover = $b['cover_image'] ? '/BookNest/' . $b['cover_image'] : 'https://via.placeholder.com/360x520?text=No+Cover';
?>

<section class="book-detail">
  <div class="detail-left">
    <img src="<?=esc($cover)?>" alt="<?=esc($b['title'])?>" class="cover-large">
  </div>
  <div class="detail-right">
    <h1><?=esc($b['title'])?></h1>
    <p class="author">By <?=esc($b['author'])?> • Genre: <?=esc($b['genre_name'] ?? '—')?></p>
    <h3>Summary</h3>
    <div class="summary"><?=nl2br(esc($b['summary']))?></div>
    <?php if (!empty($b['buy_link'])): ?>
      <p><a class="btn big" href="<?=esc($b['buy_link'])?>" target="_blank" rel="noopener">Buy Now</a></p>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
