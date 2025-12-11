<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$id = $_POST['id'];

// Fetch old book data
$stmt = $pdo->prepare("SELECT * FROM books WHERE id=?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    die("Book not found.");
}

// Form fields
$title = $_POST['title'];
$author = $_POST['author'];
$genre_id = $_POST['genre_id'];
$summary = $_POST['summary'];
$buy_link = $_POST['buy_link'];

$cover_image = $book['cover_image']; // default keep old one

// If a new image is uploaded
if (!empty($_FILES['cover_image']['name'])) {
    $upload_dir = "uploads/";
    $filename = "cover_" . uniqid() . "_" . basename($_FILES['cover_image']['name']);
    $target_path = $upload_dir . $filename;

    if (move_uploaded_file($_FILES['cover_image']['tmp_name'], "../" . $target_path)) {
        $cover_image = $target_path;
    }
}

// Update DB
$stmt = $pdo->prepare(
    "UPDATE books SET 
        title=?, 
        author=?, 
        genre_id=?, 
        summary=?, 
        buy_link=?, 
        cover_image=?
     WHERE id=?"
);

$stmt->execute([$title, $author, $genre_id, $summary, $buy_link, $cover_image, $id]);

header("Location: dashboard.php?msg=updated");
exit;
