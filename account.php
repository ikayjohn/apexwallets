<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

require_auth();

$flash = pull_flash();
$installError = null;

try {
    $pdo = wallet_pdo();
    handle_post_actions($pdo);
    $settings = fetch_wallet_settings($pdo);
    $transactions = fetch_transactions($pdo, null, 50);
    $userId = (int) $_SESSION['user_id'];
    $kycStatus = fetch_kyc_status($pdo, $userId);
} catch (Throwable $exception) {
    $installError = $exception->getMessage();
    $settings = default_wallet_settings();
    $transactions = [];
    $kycStatus = ['status' => 'not_submitted', 'verified_at' => null];
}

$pendingBtc = (float) $settings['pending_btc'];
$singleSendLimitBtc = (float) ($settings['single_send_limit_btc'] ?? 0.25000000);
$dailySendLimitBtc = (float) ($settings['daily_send_limit_btc'] ?? 1.00000000);
$emailAlertsEnabled = ((int) ($settings['email_alerts_enabled'] ?? 1)) === 1;
$browserAlertsEnabled = ((int) ($settings['browser_alerts_enabled'] ?? 1)) === 1;
$pendingTransactions = 0;
$latestActivityAt = null;

foreach ($transactions as $transaction) {
    if (stripos((string) $transaction['status'], 'pending') !== false) {
        $pendingTransactions++;
    }
    if ($latestActivityAt === null) {
        $latestActivityAt = (string) $transaction['created_at'];
    }
}

$securityChecks = 0;
$securityChecks += $emailAlertsEnabled ? 1 : 0;
$securityChecks += $browserAlertsEnabled ? 1 : 0;
$securityChecks += $singleSendLimitBtc > 0 && $dailySendLimitBtc > 0 ? 1 : 0;
$securityChecks += $pendingTransactions === 0 ? 1 : 0;
$securityScore = (int) round(($securityChecks / 4) * 100);
$alertChannels = [];
if ($emailAlertsEnabled) { $alertChannels[] = 'Email'; }
if ($browserAlertsEnabled) { $alertChannels[] = 'Browser'; }
$alertStatus = $alertChannels === [] ? 'Manual only' : implode(' + ', $alertChannels);
$deviceLabel = 'Current browser';
$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
if (preg_match('/Edg\/(\d+)/', $ua)) { $deviceLabel = 'Edge'; }
elseif (preg_match('/Chrome\/(\d+)/', $ua)) { $deviceLabel = 'Chrome'; }
elseif (preg_match('/Firefox\/(\d+)/', $ua)) { $deviceLabel = 'Firefox'; }
elseif (preg_match('/Safari\/(\d+)/', $ua)) { $deviceLabel = 'Safari'; }
$accountUpdatedText = $latestActivityAt !== null ? 'Latest activity ' . $latestActivityAt : 'No recent activity';
$csrfToken = csrf_token();

$layout = 'account';
$title = 'Account - Apex Wallets';
$description = 'Manage wallet spending limits and alert settings.';
$bodyClass = 'account-shell';
$extraStyles = '';
require __DIR__ . '/lib/header.php';
?>
<main class="account-main">
  <section class="account-hero">
    <div>
      <p class="section-kicker">Account</p>
      <h1>Security and delivery settings</h1>
      <p class="account-intro">Review your security settings, manage limits, and control how you hear from us.</p>
    </div>
    <div class="account-score-card">
      <span class="account-score-label">Security score</span>
      <strong><?= escape((string) $securityScore) ?>%</strong>
      <div class="security-meter" aria-hidden="true">
        <span style="width:<?= escape((string) $securityScore) ?>%"></span>
      </div>
      <p><?= escape((string) $securityChecks) ?> of 4 protections active.</p>
    </div>
  </section>

  <?php if ($flash !== null): ?>
    <div class="flash flash-<?= escape($flash['type']) ?>"><?= escape($flash['message']) ?></div>
  <?php endif; ?>

  <?php if ($installError !== null): ?>
    <div class="flash flash-error">
      Wallet data is unavailable. Complete database configuration, import
      <a href="/database/schema.sql">database/schema.sql</a>, then finish initialization in
      <a href="/setup.php">setup.php</a>.
      <br>
      <small><?= escape($installError) ?></small>
    </div>
  <?php endif; ?>

  <section class="account-grid">
    <article class="panel account-panel" id="security-settings">
      <div class="panel-heading">
        <div>
          <p class="section-kicker">Security controls</p>
          <h3>Spending limits</h3>
        </div>
        <span class="section-note">Managed from your dashboard</span>
      </div>

      <p class="account-status-line">Per transfer: <?= escape(format_btc($singleSendLimitBtc)) ?> per transfer</p>
      <p class="account-status-line">Daily limit: <?= escape(format_btc($dailySendLimitBtc)) ?> total</p>
      <p class="account-status-line">Used today: <?= escape(format_btc($pendingBtc)) ?> pending</p>

      <form method="post" class="settings-form">
        <input type="hidden" name="action" value="set_limits">
        <input type="hidden" name="csrf_token" value="<?= escape($csrfToken) ?>">

        <label for="single-send-limit-btc">Maximum per transfer</label>
        <input id="single-send-limit-btc" name="single_send_limit_btc" type="number" min="0.00000001" step="0.00000001" value="<?= escape(number_format($singleSendLimitBtc, 8, '.', '')) ?>" required>

        <label for="daily-send-limit-btc">Daily send limit</label>
        <input id="daily-send-limit-btc" name="daily_send_limit_btc" type="number" min="0.00000001" step="0.00000001" value="<?= escape(number_format($dailySendLimitBtc, 8, '.', '')) ?>" required>

        <button type="submit" class="button button-primary full-width">Save limits</button>
      </form>
    </article>

    <article class="panel account-panel">
      <div class="panel-heading">
        <div>
          <p class="section-kicker">Identity</p>
          <h3>KYC verification</h3>
        </div>
        <span class="section-note"><?php
          $kycLabels = ['not_submitted' => 'Not done', 'pending' => 'Under review', 'verified' => 'Verified', 'rejected' => 'Rejected'];
          echo escape($kycLabels[$kycStatus['status']] ?? 'Not done');
        ?></span>
      </div>
      <p class="account-status-line">
        <?php if ($kycStatus['status'] === 'verified'): ?>
          Verified on <?= escape(date('j M Y', strtotime($kycStatus['verified_at']))) ?>
        <?php elseif ($kycStatus['status'] === 'pending'): ?>
          Your information is under review.
        <?php elseif ($kycStatus['status'] === 'rejected'): ?>
          Your submission was not approved. Please resubmit.
        <?php else: ?>
          Verify your identity to unlock higher spending limits.
        <?php endif; ?>
      </p>
      <a href="kyc.php" class="button button-secondary full-width btn-center"><?= $kycStatus['status'] === 'not_submitted' ? 'Start verification' : 'View details' ?></a>
    </article>

    <article class="panel account-panel" id="alert-settings">
      <div class="panel-heading">
        <div>
          <p class="section-kicker">Alerts</p>
          <h3>Notification preferences</h3>
        </div>
        <span class="section-note"><?= escape($alertStatus) ?></span>
      </div>

      <p class="account-status-line">Turn on the channels where you want to receive transfer alerts.</p>

      <form method="post" class="settings-form">
        <input type="hidden" name="action" value="save_alert_settings">
        <input type="hidden" name="csrf_token" value="<?= escape($csrfToken) ?>">

        <label class="checkbox-row" for="email-alerts-enabled">
          <input id="email-alerts-enabled" name="email_alerts_enabled" type="checkbox" value="1" <?= $emailAlertsEnabled ? 'checked' : '' ?>>
          <span>Email alerts</span>
        </label>

        <label class="checkbox-row" for="browser-alerts-enabled">
          <input id="browser-alerts-enabled" name="browser_alerts_enabled" type="checkbox" value="1" <?= $browserAlertsEnabled ? 'checked' : '' ?>>
          <span>Browser alerts</span>
        </label>

        <button type="submit" class="button button-primary full-width">Save alerts</button>
      </form>
    </article>

    <article class="panel account-panel">
      <div class="panel-heading">
        <div>
          <p class="section-kicker">Session</p>
          <h3>Device activity</h3>
        </div>
      </div>
      <p class="account-status-line">Your session is active and secure</p>
      <p id="device-activity" data-device-label="<?= escape($deviceLabel) ?>"><?= escape($deviceLabel) ?></p>
      <p class="account-status-line"><?= escape($accountUpdatedText) ?></p>
    </article>

    <article class="panel account-panel">
      <div class="panel-heading">
        <div>
          <p class="section-kicker">Overview</p>
          <h3>Alert summary</h3>
        </div>
      </div>
      <p class="account-status-line"><?= escape((string) $pendingTransactions) ?> pending transfers</p>
      <p class="account-status-line"><?= escape((string) $securityChecks) ?> protections active</p>
      <p class="account-status-line"><?= escape($alertStatus) ?></p>
    </article>
  </section>
</main>
<script src="assets/js/main.js"></script>
<?php require __DIR__ . '/lib/footer.php'; ?>
