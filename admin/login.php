<?php
session_start();
require_once "../config/database.php";

if (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin') {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, nom, prenom, email, password, role FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    $validPassword = $user && (
        password_verify($password, $user['password']) || hash_equals((string) $user['password'], $password)
    );

    if (!$user || $user['role'] !== 'admin' || !$validPassword) {
        $error = 'Invalid administrator credentials.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) ?: 'Administrator';
        $_SESSION['role'] = 'admin';
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ZACK Admin - Sign in</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/admin.css?v=<?= filemtime(__DIR__ . '/assets/css/admin.css') ?>">
  <style>
    body { min-height: 100vh; display:flex; align-items:center; justify-content:center; }
    .admin-login { width:min(420px, calc(100% - 32px)); border:1px solid var(--admin-line); border-radius:12px; background:#fff; padding:28px; box-shadow:0 18px 50px rgba(17,17,17,.08); }
    .admin-login-brand { display:flex; align-items:center; gap:10px; margin-bottom:22px; }
    .admin-login-brand img { width:42px; height:42px; object-fit:contain; }
    .admin-login h1 { margin:0; font-size:26px; font-weight:900; }
    .admin-login label { display:block; margin:14px 0 7px; font-size:12px; font-weight:800; }
  </style>
</head>
<body>
  <main class="admin-login">
    <div class="admin-login-brand"><img src="../client/assets/images/logo/logo.png" alt="ZACK"><h1>Admin sign in</h1></div>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
      <label for="email">Email</label>
      <input id="email" class="admin-form-control" type="email" name="email" required>
      <label for="password">Password</label>
      <input id="password" class="admin-form-control" type="password" name="password" required>
      <button class="admin-action-button w-100 mt-4" type="submit">Sign in <i class="bi bi-arrow-right"></i></button>
    </form>
  </main>
</body>
</html>
