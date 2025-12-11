<?php
// includes/functions.php
require_once __DIR__ . '/db.php';
session_start();

function is_admin_logged_in() {
    return !empty($_SESSION['admin_id']);
}

function require_admin() {
    if (!is_admin_logged_in()) {
        header('Location: /booknest/admin/login.php');
        exit;
    }
}

function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function get_genres() {
    global $pdo;
    $stmt = $pdo->query("SELECT id, name FROM genres ORDER BY name");
    return $stmt->fetchAll();
}
