<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
require_once __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$id = intval($_GET['id']);

// Fetch book
$stmt = $pdo->prepare("SELECT * FROM books WHERE id=?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    die("Book not found");
}

// Fetch genres
$genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll();

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title      = trim($_POST['title']);
    $author     = trim($_POST['author']);
    $genre_id   = intval($_POST['genre_id']);
    $summary    = trim($_POST['summary']);
    $buy_link   = trim($_POST['buy_link']);

    // Cover image
    $cover_path = $book['cover_image']; // keep old one unless replaced

    if (!empty($_FILES['cover']['name'])) {

        $f = $_FILES['cover'];
        if ($f['error'] === UPLOAD_ERR_OK) {

            $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
            $newName = 'uploads/' . uniqid('cover_') . "." . $ext;

            if (!is_dir(__DIR__ . '/../uploads')) {
                mkdir(__DIR__ . '/../uploads', 0777, true);
            }

            if (move_uploaded_file($f['tmp_name'], __DIR__ . '/../' . $newName)) {
                $cover_path = $newName;
            }
        }
    }

    // Save to DB
    $stmt = $pdo->prepare("
        UPDATE books 
        SET title=?, author=?, genre_id=?, summary=?, buy_link=?, cover_image=?
        WHERE id=?
    ");

    $stmt->execute([
        $title, $author, $genre_id, $summary, $buy_link, $cover_path, $id
    ]);

    header("Location: dashboard.php?msg=Book+Updated");
    exit;
}
?>

<section class="hero"><h1>Edit Book</h1></section>

<div class="edit-container">
    <h2>Edit Book</h2>

    <form method="POST" enctype="multipart/form-data" class="edit-form">

        <label>Title</label>
        <input type="text" name="title" value="<?= esc($book['title']) ?>" required>

        <label>Author</label>
        <input type="text" name="author" value="<?= esc($book['author']) ?>" required>

        <label>Genre</label>
        <select name="genre_id" required>
            <?php foreach ($genres as $g): ?>
                <option value="<?= $g['id'] ?>" <?= ($book['genre_id'] == $g['id']) ? 'selected' : '' ?>>
                    <?= esc($g['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Summary</label>
        <textarea name="summary"><?= esc($book['summary']) ?></textarea>

        <label>Buy Link</label>
        <input type="url" name="buy_link" value="<?= esc($book['buy_link']) ?>">

        <label>Current Cover:</label><br>
        <?php if ($book['cover_image']): ?>
        <img src="../<?= $book['cover_image'] ?>" 
         width="120" 
         style="border-radius:8px;margin-bottom:10px;">
        <?php else: ?>
        <p>No cover uploaded.</p>
        <?php endif; ?>


        <label>Upload New Cover (optional)</label>
        <input type="file" name="cover">

        <button type="submit">Update Book</button>
        <a href="dashboard.php" class="cancel-btn">Cancel</a>

    </form>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
