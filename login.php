<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$error = null;

if (empty($_SESSION['user_id']) === false) {
    header('Location: dashboard.php');
    exit;
}

try {
    $pdo = wallet_pdo();
    $csrfToken = csrf_token();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf_token($_POST['csrf_token'] ?? null);

        if (authenticate_user($pdo, $_POST['email'] ?? '', $_POST['password'] ?? '')) {
            $target = trim((string) ($_GET['redirect'] ?? ''));
            $target = $target !== '' ? $target : 'dashboard.php';
            redirect_with_flash('Welcome back.', 'success', $target);
        }

        $error = 'Invalid email or password.';
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
    $csrfToken = csrf_token();
}

$layout = 'auth';
$title = 'Apex Wallets - Sign In';
$description = 'Sign in to your Apex Bitcoin wallet.';
$extraStyles = '.auth-shell{padding-top:0;min-height:100vh;display:flex;flex-direction:column}.auth-form-wrap{flex:1;display:flex;align-items:center;justify-content:center;padding:48px 24px}.auth-card{background:var(--surface);border:1px solid var(--line);border-radius:20px;padding:40px;width:100%;max-width:420px;box-shadow:0 18px 48px rgba(15,23,42,0.08)}.auth-card h1{font-size:1.5rem;font-weight:700;margin:0 0 6px;letter-spacing:-0.3px}.auth-card .auth-sub{color:var(--muted);font-size:.9rem;margin:0 0 28px}.auth-card label{display:block;font-size:.85rem;font-weight:600;margin:0 0 4px}.auth-card input[type="email"],.auth-card input[type="password"]{width:100%;padding:10px 14px;border:1px solid var(--line);border-radius:10px;font-size:.95rem;background:var(--bg);margin-bottom:18px;outline:none;transition:border-color .15s}.auth-card input:focus{border-color:var(--blue)}.auth-card .button{width:100%;justify-content:center}.auth-card .auth-footer{text-align:center;margin-top:20px;font-size:.85rem;color:var(--muted)}.auth-card .auth-footer a{color:var(--blue);text-decoration:none}.auth-card .auth-footer a:hover{text-decoration:underline}.auth-card .flash{margin-bottom:20px}';
require __DIR__ . '/lib/header.php';
?>
<div class="auth-form-wrap">
  <div class="auth-card">
    <h1>Sign in</h1>
    <p class="auth-sub">Welcome back to your wallet.</p>

    <?php if ($error !== null): ?>
      <div class="flash flash-error"><?= escape($error) ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= escape($csrfToken) ?>">

      <label for="email">Email address</label>
      <input id="email" name="email" type="email" placeholder="you@example.com" required autofocus>

      <label for="password">Password</label>
      <input id="password" name="password" type="password" placeholder="Enter your password" required>

      <button type="submit" class="button button-primary">Sign in</button>
    </form>

    <div class="auth-footer">
      Don't have a wallet? <a href="signup.php">Create one</a>
    </div>
  </div>
</div>
<?php require __DIR__ . '/lib/footer.php'; ?>
