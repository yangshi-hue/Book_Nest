<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
include __DIR__ . '/../includes/header.php';

// handle messages
$msg = $_GET['msg'] ?? '';

$stmt = $pdo->query("SELECT b.*, g.name AS genre_name FROM books b LEFT JOIN genres g ON b.genre_id=g.id ORDER BY b.id DESC");
$books = $stmt->fetchAll();
?>
<section class="hero"><h1>Admin Dashboard</h1></section>
<section>
  <p><a class="btn" href="add_book.php">Add New Book</a></p>
  <?php if ($msg === 'updated'): ?>
    <p style="padding:10px; background:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:5px;">
        ✔ Book updated successfully!
    </p>
<?php endif; ?>

<?php if ($msg === 'added'): ?>
    <p style="padding:10px; background:#cfe2ff; color:#084298; border:1px solid #b6d4fe; border-radius:5px;">
        ✔ Book added successfully!
    </p>
<?php endif; ?>

<?php if ($msg === 'deleted'): ?>
    <p style="padding:10px; background:#f8d7da; color:#842029; border:1px solid #f5c2c7; border-radius:5px;">
        ✔ Book deleted successfully!
    </p>
<?php endif; ?>

  <?php if ($msg) echo '<p class="notice">'.esc($msg).'</p>'; ?>
  <table class="admin-table">
    <thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Genre</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($books as $b): ?>
      <tr>
        <td><?=esc($b['id'])?></td>
        <td><?=esc($b['title'])?></td>
        <td><?=esc($b['author'])?></td>
        <td><?=esc($b['genre_name'])?></td>
        <td>
          <a href="edit.php?id=<?=$b['id']?>">Edit</a> |
          <a href="delete.php?id=<?=$b['id']?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
