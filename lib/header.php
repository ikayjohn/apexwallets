<?php

declare(strict_types=1);

$layout = $layout ?? 'public';
$title = $title ?? 'Apex Wallets';
$description = $description ?? '';
$bodyClass = $bodyClass ?? '';
$extraStyles = $extraStyles ?? '';
$activeNav = $activeNav ?? '';
$authCtaLabel = $authCtaLabel ?? 'Create wallet';
$authCtaUrl = $authCtaUrl ?? 'signup.php';

if (!function_exists('escape')) {
    function escape($v): string {
        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= escape($title) ?></title>
  <meta name="description" content="<?= escape($description) ?>">
  <link rel="preload" href="assets/fonts/inter/InterVariable.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="assets/fonts/inter/InterVariable-Italic.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="assets/fonts/inter/inter.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <?php if ($extraStyles !== ''): ?>
  <style><?= $extraStyles ?></style>
  <?php endif; ?>
</head>
<body<?= $layout === 'dash' ? ' class="dash-shell"' : ($bodyClass !== '' ? ' class="' . escape($bodyClass) . '"' : '') ?>>
<?php if ($layout === 'home'): ?>
<!-- Nav -->
<nav class="site-nav" id="nav">
  <div class="home-container">
    <div class="nav-inner">
      <a href="index.php" class="nav-logo">
        <img src="assets/media/logo-icon.png" alt="Apex Wallets logo" class="nav-logo-img">
        <div>
          <div class="nav-logo-text">Apex Wallets</div>
          <span class="nav-logo-sub">Built for Secure Digital Control</span>
        </div>
      </a>
      <div class="nav-links">
        <a href="#features">Features</a>
        <a href="#how">How it works</a>
        <a href="#security">Security</a>
        <a href="#faq">FAQ</a>
      </div>
      <div class="nav-cta">
        <a href="login.php" class="button button-secondary compact-button">Sign in</a>
        <a href="signup.php" class="button button-primary compact-button">Create wallet</a>
      </div>
    </div>
  </div>
</nav>
<script src="https://unpkg.com/lucide@latest"></script>

<?php elseif ($layout === 'public'): ?>
<div class="page-shell<?= $bodyClass !== '' ? ' ' . escape($bodyClass) : '' ?>">
  <header class="site-header">
    <nav class="topbar">
      <div class="topbar-primary">
        <a class="brand brand-link" href="index.php" aria-label="Apex Wallets home">
          <span class="brand-mark">
            <img src="assets/media/logo-icon.png" alt="Apex Wallets logo">
          </span>
          <div>
            <p>Apex Wallets</p>
            <span>Built for Secure Digital Control</span>
          </div>
        </a>
        <div class="topbar-nav">
          <a href="dashboard.php" class="text-link">Dashboard</a>
          <a href="dashboard.php#buy-panel" class="text-link">Buy</a>
          <a href="dashboard.php#send-panel" class="text-link">Send</a>
          <a href="dashboard.php#receive-panel" class="text-link">Receive</a>
          <a href="transactions.php" class="text-link">Transactions</a>
          <a href="account.php" class="text-link">Account</a>
        </div>
      </div>
      <div class="topbar-actions">
        <a href="login.php" class="text-link">Sign in</a>
        <a href="signup.php" class="button button-primary compact-button">Create wallet</a>
      </div>
    </nav>
  </header>

<?php elseif ($layout === 'auth'): ?>
<div class="page-shell auth-shell<?= $bodyClass !== '' ? ' ' . escape($bodyClass) : '' ?>">
  <header class="site-header">
    <nav class="topbar">
      <div class="topbar-primary">
        <a class="brand brand-link" href="index.php" aria-label="Apex Wallets home">
          <span class="brand-mark">
            <img src="assets/media/logo-icon.png" alt="Apex Wallets logo">
          </span>
          <div>
            <p>Apex Wallets</p>
            <span>Built for Secure Digital Control</span>
          </div>
        </a>
        <div class="topbar-nav">
          <a href="index.php#features" class="text-link">Features</a>
          <a href="index.php#how" class="text-link">How it works</a>
          <a href="index.php#security" class="text-link">Security</a>
          <a href="index.php#faq" class="text-link">FAQ</a>
        </div>
      </div>
      <div class="topbar-actions">
        <a href="<?= escape($authCtaUrl) ?>" class="button button-primary compact-button"><?= escape($authCtaLabel) ?></a>
      </div>
    </nav>
  </header>

<?php elseif ($layout === 'account'): ?>
<div class="page-shell<?= $bodyClass !== '' ? ' ' . escape($bodyClass) : '' ?>">
  <header class="site-header">
    <nav class="topbar">
      <div class="topbar-primary">
        <a class="brand brand-link" href="index.php" aria-label="Apex Wallets home">
          <span class="brand-mark">
            <img src="assets/media/logo-icon.png" alt="Apex Wallets logo">
          </span>
          <div>
            <p>Apex Wallets</p>
            <span>Built for Secure Digital Control</span>
          </div>
        </a>
        <div class="topbar-nav">
          <a href="dashboard.php" class="text-link">Dashboard</a>
          <a href="dashboard.php#buy-panel" class="text-link">Buy</a>
          <a href="dashboard.php#send-panel" class="text-link">Send</a>
          <a href="dashboard.php#receive-panel" class="text-link">Receive</a>
          <a href="transactions.php" class="text-link">Transactions</a>
        </div>
      </div>
      <div class="topbar-actions">
        <div class="user-menu">
          <button class="user-avatar" id="user-menu-btn" aria-haspopup="true" aria-expanded="false"><?= escape(strtoupper(substr(current_user_name() ?: current_user_email(), 0, 1))) ?></button>
          <div class="user-dropdown" id="user-dropdown">
            <div class="user-dropdown-header"><?= escape(current_user_name() ?: current_user_email()) ?></div>
            <div class="user-dropdown-email"><?= escape(current_user_email()) ?></div>
            <div class="user-dropdown-divider"></div>
              <a href="account.php">Account settings</a>
              <a href="kyc.php">Identity verification</a>
              <a href="logout.php">Sign out</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

<?php elseif ($layout === 'dash'): ?>
  <header class="site-header">
    <nav class="topbar">
      <div class="topbar-primary">
        <a class="brand brand-link" href="index.php" aria-label="Apex Wallets home">
          <span class="brand-mark">
            <img src="assets/media/logo-icon.png" alt="Apex Wallets logo">
          </span>
          <div>
            <p>Apex Wallets</p>
            <span>Built for Secure Digital Control</span>
          </div>
        </a>
        <div class="topbar-nav">
          <a href="dashboard.php" class="text-link<?= $activeNav === 'dashboard' ? ' is-active' : '' ?>">Dashboard</a>
          <a href="dashboard.php#buy-panel" class="text-link<?= $activeNav === 'buy' ? ' is-active' : '' ?>">Buy</a>
          <a href="dashboard.php#send-panel" class="text-link<?= $activeNav === 'send' ? ' is-active' : '' ?>">Send</a>
          <a href="dashboard.php#receive-panel" class="text-link<?= $activeNav === 'receive' ? ' is-active' : '' ?>">Receive</a>
          <a href="transactions.php" class="text-link<?= $activeNav === 'transactions' ? ' is-active' : '' ?>">Transactions</a>
        </div>
      </div>
      <div class="topbar-actions">
        <div class="user-menu">
          <button class="user-avatar" id="user-menu-btn" aria-haspopup="true" aria-expanded="false"><?= escape(strtoupper(substr(current_user_name() ?: current_user_email(), 0, 1))) ?></button>
          <div class="user-dropdown" id="user-dropdown">
            <div class="user-dropdown-header"><?= escape(current_user_name() ?: current_user_email()) ?></div>
            <div class="user-dropdown-email"><?= escape(current_user_email()) ?></div>
            <div class="user-dropdown-divider"></div>
              <a href="account.php">Account settings</a>
              <a href="kyc.php">Identity verification</a>
              <a href="logout.php">Sign out</a>
          </div>
        </div>
      </div>
    </nav>
  </header>
  <div class="dash-page">
<?php endif; ?>
