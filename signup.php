<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$error = null;
$message = null;

try {
    $pdo = wallet_pdo();
    $csrfToken = csrf_token();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf_token($_POST['csrf_token'] ?? null);
        register_user($pdo, $_POST['email'] ?? '', $_POST['password'] ?? '');

        if (authenticate_user($pdo, $_POST['email'] ?? '', $_POST['password'] ?? '')) {
            redirect_with_flash('Wallet created successfully.', 'success', 'dashboard.php');
        }

        $error = 'Account created but sign-in failed. Please try logging in.';
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}

$layout = 'auth';
$title = 'Apex Wallets - Create Wallet';
$description = 'Create your free Apex Bitcoin wallet in under 60 seconds.';
$authCtaLabel = 'Sign in';
$authCtaUrl = 'login.php';
$extraStyles = '.auth-shell{padding-top:0;min-height:100vh;display:flex;flex-direction:column}.auth-form-wrap{flex:1;display:flex;align-items:center;justify-content:center;padding:48px 24px}.auth-card{background:var(--surface);border:1px solid var(--line);border-radius:20px;padding:40px;width:100%;max-width:420px;box-shadow:0 18px 48px rgba(15,23,42,0.08)}.auth-card h1{font-size:1.5rem;font-weight:700;margin:0 0 6px;letter-spacing:-0.3px}.auth-card .auth-sub{color:var(--muted);font-size:.9rem;margin:0 0 28px}.auth-card label{display:block;font-size:.85rem;font-weight:600;margin:0 0 4px}.auth-card input[type="email"],.auth-card input[type="password"]{width:100%;padding:10px 14px;border:1px solid var(--line);border-radius:10px;font-size:.95rem;background:var(--bg);margin-bottom:18px;outline:none;transition:border-color .15s}.auth-card input:focus{border-color:var(--blue)}.auth-card .button{width:100%;justify-content:center}.auth-card .auth-footer{text-align:center;margin-top:20px;font-size:.85rem;color:var(--muted)}.auth-card .auth-footer a{color:var(--blue);text-decoration:none}.auth-card .auth-footer a:hover{text-decoration:underline}.auth-card .flash{margin-bottom:20px}';
require __DIR__ . '/lib/header.php';
?>
<div class="auth-form-wrap">
  <div class="auth-card">
    <h1>Create your wallet</h1>
    <p class="auth-sub">Free to start. Optional KYC verification. Takes 60 seconds.</p>

    <?php if ($error !== null): ?>
      <div class="flash flash-error"><?= escape($error) ?></div>
    <?php endif; ?>

    <?php if ($message !== null): ?>
      <div class="flash flash-success"><?= escape($message) ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= escape($csrfToken) ?>">

      <label for="email">Email address</label>
      <input id="email" name="email" type="email" placeholder="you@example.com" required autofocus>

      <label for="password">Password</label>
      <input id="password" name="password" type="password" placeholder="At least 8 characters" minlength="8" required>

      <label for="password-confirm">Confirm password</label>
      <input id="password-confirm" name="password_confirm" type="password" placeholder="Re-enter your password" minlength="8" required>

      <button type="submit" class="button button-primary">Create free wallet</button>
    </form>

    <div class="auth-footer">
      Already have a wallet? <a href="login.php">Sign in</a>
    </div>
  </div>
</div>
<script>
document.querySelector('form').addEventListener('submit', function (e) {
  var pw = document.getElementById('password');
  var cf = document.getElementById('password-confirm');
  if (pw.value !== cf.value) {
    e.preventDefault();
    alert('Passwords do not match.');
  }
});
</script>
<?php require __DIR__ . '/lib/footer.php'; ?>
