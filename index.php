<?php
require_once __DIR__ . '/includes/functions.php';
include __DIR__ . '/includes/header.php';

$q = trim($_GET['q'] ?? '');
$genre_id = intval($_GET['genre'] ?? 0);

$sql = "SELECT b.*, g.name AS genre_name FROM books b LEFT JOIN genres g ON b.genre_id=g.id";
$conds = [];
$params = [];

if ($q !== '') {
    $conds[] = "(b.title LIKE ? OR b.author LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($genre_id) {
    $conds[] = "b.genre_id = ?";
    $params[] = $genre_id;
}
if ($conds) $sql .= " WHERE " . implode(' AND ', $conds);
$sql .= " ORDER BY b.id DESC LIMIT 50";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
?>

<section class="hero">
  <h1>Discover concise book summaries</h1>
  <p>Browse by genre, read short summaries, and find buy links.</p>
</section>

<section class="book-grid">
  <?php if (!$books): ?>
    <p class="muted">No books found. Try another search or genre.</p>
  <?php endif; ?>

  <?php foreach ($books as $b): 
      $cover = $b['cover_image'] ? '/BookNest/' . $b['cover_image'] : 'https://via.placeholder.com/240x340?text=No+Cover';
  ?>
    <article class="card">
      <a href="/BookNest/book.php?id=<?=$b['id']?>">
        <img src="<?=esc($cover)?>" alt="<?=esc($b['title'])?>" class="cover">
      </a>
      <div class="card-body">
        <h3><?=esc($b['title'])?></h3>
        <p class="author"><?=esc($b['author'])?> • <span class="genre"><?=esc($b['genre_name'] ?? '—')?></span></p>
        <p class="summary"><?=esc(mb_strimwidth($b['summary'] ?? '', 0, 160, '...'))?></p>
        <div class="card-actions">
          <a class="btn" href="/BookNest/book.php?id=<?=$b['id']?>">Details</a>
          <?php if(!empty($b['buy_link'])): ?>
            <a class="btn ghost" href="<?=esc($b['buy_link'])?>" target="_blank" rel="noopener">Buy Now</a>
          <?php endif; ?>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
