<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$username || !$password) {
        $error = 'Please enter both username and password.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_user'] = $admin['username'];
            header('Location: admin.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}

$pageTitle = 'Admin Login';
include 'header.php';
?>

<header>
  <a href="index.php" class="back-btn">← Home</a>
  <span class="page-title-hdr">🔐 Admin Login</span>
  <div class="spacer"></div>
</header>

<div class="page-wrap" style="max-width:480px;">
  <h2 class="section-title">Admin Access</h2>
  <p style="color:#888;margin-bottom:1.5rem;font-size:0.95rem;">Sign in to manage books, students, and records.</p>

  <?php if ($error): ?>
    <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="card-box">
    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="admin"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" autofocus>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">🔐 Login</button>
    </form>
  </div>

  <div class="alert alert-info" style="margin-top:1.5rem;">
    💡 Default credentials: <strong>admin</strong> / <strong>admin123</strong>
  </div>
</div>

<footer>© School Library System – All Rights Reserved</footer>
</body>
</html>