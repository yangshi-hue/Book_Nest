<?php
require_once __DIR__ . '/../includes/db.php';
session_start();

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';

    if ($u && $p) {

        // Fetch admin by username
        $stmt = $pdo->prepare("SELECT id, username, password FROM admin WHERE username = ?");
        $stmt->execute([$u]);
        $admin = $stmt->fetch();

        if ($admin) {

            // Verify hashed password
            if (password_verify($p, $admin['password'])) {

                $_SESSION['admin_id'] = $admin['id'];
                header("Location: dashboard.php");
                exit;

            } else {
                $msg = "Incorrect password.";
            }

        } else {
            $msg = "Admin user not found.";
        }

    } else {
        $msg = "Please enter username and password.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Login - BookNest</title>
  <link rel="stylesheet" href="/BookNest/assets/css/style.css">
</head>
<body class="admin-login">

  <div class="panel small">
    <h2>Admin Login</h2>

    <?php if ($msg): ?>
      <p class="err"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>

    <form method="POST" action="/BookNest/admin/login.php">
      <input type="text" name="username" class="input" placeholder="Username" required>
      <input type="password" name="password" class="input" placeholder="Password" required>
      <button type="submit" class="btn">Login</button>
    </form>

  </div>

</body>
</html>
