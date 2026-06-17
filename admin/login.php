<?php

declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = null;

try {
    $pdo = wallet_pdo();
    $csrfToken = csrf_token();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf_token($_POST['csrf_token'] ?? null);

        if (admin_authenticate($pdo, $_POST['email'] ?? '', $_POST['password'] ?? '')) {
            header('Location: index.php');
            exit;
        }

        $error = 'Invalid admin credentials.';
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
    $csrfToken = csrf_token();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login - Apex Wallets</title>
  <link rel="stylesheet" href="../assets/fonts/inter/inter.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
  body { background:#f8fafc; display:flex; align-items:center; justify-content:center; min-height:100vh; }
  .adm-login-card { background:var(--surface); border:1px solid var(--line); border-radius:16px; padding:36px; width:100%; max-width:380px; box-shadow:0 18px 48px rgba(15,23,42,.08); }
  .adm-login-card h1 { font-size:20px; font-weight:700; margin:0 0 4px; text-align:center; }
  .adm-login-card .sub { color:var(--muted); font-size:14px; margin:0 0 24px; text-align:center; }
  .adm-login-card label { display:block; font-size:13px; font-weight:600; margin:0 0 4px; }
  .adm-login-card input { width:100%; padding:10px 14px; border:1px solid var(--line); border-radius:10px; font-size:14px; background:var(--bg); margin-bottom:16px; outline:none; }
  .adm-login-card input:focus { border-color:var(--blue); }
  .adm-login-card .button { width:100%; justify-content:center; }
  </style>
</head>
<body>
  <div class="adm-login-card">
    <h1>Admin Panel</h1>
    <p class="sub">Sign in to manage the platform.</p>

    <?php if ($error !== null): ?>
      <div class="flash flash-error"><?= escape($error) ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= escape($csrfToken) ?>">
      <label for="email">Admin email</label>
      <input id="email" name="email" type="email" placeholder="admin@apexwallets.io" required autofocus>
      <label for="password">Password</label>
      <input id="password" name="password" type="password" placeholder="Enter admin password" required>
      <button type="submit" class="button button-primary">Sign in</button>
    </form>
  </div>
</body>
</html>
