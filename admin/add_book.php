<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$genres = get_genres();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $genre_id = intval($_POST['genre_id'] ?? 0);
    $summary = trim($_POST['summary'] ?? '');
    $buy_link = trim($_POST['buy_link'] ?? '');

    $cover_path = null;
    if (!empty($_FILES['cover']['name'])) {
        $f = $_FILES['cover'];
        if ($f['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
            $name = 'uploads/' . uniqid('cover_') . '.' . $ext;
            if (!is_dir(__DIR__ . '/../uploads')) mkdir(__DIR__ . '/../uploads', 0777, true);
            if (move_uploaded_file($f['tmp_name'], __DIR__ . '/../' . $name)) $cover_path = $name;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO books (title, author, genre_id, summary, buy_link, cover_image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $author, $genre_id ?: null, $summary, $buy_link ?: null, $cover_path]);
    header('Location: dashboard.php?msg=added');
    exit;
}
include __DIR__ . '/../includes/header.php';
?>

<section class="hero"><h1>Add Book</h1></section>
<section>
  <form method="post" enctype="multipart/form-data" class="panel" id="addBookForm">
    <input class="input" name="title" placeholder="Title" required>
    <input class="input" name="author" placeholder="Author" required>
    <select class="input" name="genre_id">
      <option value="">-- Select Genre --</option>
      <?php foreach($genres as $g): ?>
        <option value="<?=$g['id']?>"><?=esc($g['name'])?></option>
      <?php endforeach; ?>
    </select>
    <textarea class="input" name="summary" placeholder="Summary" style="height:140px"></textarea>
    <input class="input" name="buy_link" placeholder="Buy link (optional)">

    <!-- Cover Image Upload -->
    <label style="margin-bottom:8px;">Cover Image:</label>
    <input type="file" name="cover" class="input" accept="image/*" id="coverInput">
    <img id="coverPreview" src="/BookNest/images/default_cover.jpg" alt="Cover Preview" style="width:150px;margin-top:10px;border-radius:8px;display:block;">

    <button class="btn" style="margin-top:15px;">Save Book</button>
  </form>
</section>

<script>
// Live image preview
document.getElementById('coverInput').addEventListener('change', function(event) {
    const [file] = event.target.files;
    if (file) {
        document.getElementById('coverPreview').src = URL.createObjectURL(file);
    } else {
        document.getElementById('coverPreview').src = '/BookNest/images/default_cover.jpg';
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
