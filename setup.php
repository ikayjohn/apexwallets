<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$message = null;
$error = null;

try {
    $pdo = wallet_pdo();
    $csrfToken = csrf_token();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf_token($_POST['csrf_token'] ?? null);
        seed_wallet_data($pdo);
        $message = 'Wallet data initialized successfully.';
    }
} catch (Throwable $exception) {
    $error = $exception->getMessage();
    $csrfToken = csrf_token();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Apex Wallets Initialization</title>
  <link rel="preload" href="assets/fonts/inter/InterVariable.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="assets/fonts/inter/InterVariable-Italic.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="assets/fonts/inter/inter.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="page-shell">
    <main class="setup-shell">
      <section class="panel setup-panel">
        <div class="panel-heading">
          <div>
            <p class="section-kicker">Initialization</p>
            <h3>Initialize wallet data</h3>
          </div>
        </div>

        <p class="hero-text">
          1. Copy `config.php.example` to `config.php`.
          2. SQLite setups create the schema automatically. MySQL setups should import `database/schema.sql`.
          3. Run the initialization button below once.
        </p>

        <?php if ($message !== null): ?>
          <div class="flash flash-success"><?= escape($message) ?></div>
        <?php endif; ?>

        <?php if ($error !== null): ?>
          <div class="flash flash-error"><?= escape($error) ?></div>
        <?php endif; ?>

        <form method="post">
          <input type="hidden" name="csrf_token" value="<?= escape($csrfToken) ?>">
          <button class="button button-primary" type="submit">Initialize wallet data</button>
          <a class="button button-secondary" href="dashboard.php">Open wallet</a>
        </form>
      </section>
    </main>
  </div>
</body>
</html>
