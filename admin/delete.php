<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin(); 
require_once __DIR__ . '/../includes/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: dashboard.php");
    exit;
}

// Delete the book
$stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
$stmt->execute([$id]);

// Redirect with success message
header("Location: dashboard.php?msg=deleted");
exit;
?>
