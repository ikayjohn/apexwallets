<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

require_auth();

$flash = pull_flash();
$installError = null;
$rateError = null;

try {
    $pdo = wallet_pdo();
    handle_post_actions($pdo);
    handle_get_actions($pdo);
    $settings = fetch_wallet_settings($pdo);
    $searchQuery = normalize_search_query($_GET['q'] ?? '');
    $transactions = fetch_transactions($pdo, $searchQuery, 50);
    $todaySentBtc = fetch_today_sent_btc($pdo);
} catch (Throwable $exception) {
    $installError = $exception->getMessage();
    $settings = default_wallet_settings();
    $transactions = [];
    $searchQuery = '';
    $todaySentBtc = 0.0;
}

$balanceBtc = (float) $settings['balance_btc'];
$pendingBtc = (float) $settings['pending_btc'];
$availableBtc = $balanceBtc - $pendingBtc;
$savedRateUsd = (float) $settings['btc_usd_rate'];
$singleSendLimitBtc = (float) ($settings['single_send_limit_btc'] ?? 0.25000000);
$dailySendLimitBtc = (float) ($settings['daily_send_limit_btc'] ?? 1.00000000);
$emailAlertsEnabled = ((int) ($settings['email_alerts_enabled'] ?? 1)) === 1;
$browserAlertsEnabled = ((int) ($settings['browser_alerts_enabled'] ?? 1)) === 1;
$liveRate = null;

try {
    $liveRate = fetch_live_btc_usd_rate();
} catch (Throwable $exception) {
    $rateError = $exception->getMessage();
}

$rateUsd = $liveRate['rate'] ?? 0.0;
$rateUpdatedAt = $liveRate['last_updated_at'] ?? null;
$rateUpdatedAtIso = $rateUpdatedAt !== null ? gmdate('c', $rateUpdatedAt) : null;
$updatedText = $rateUpdatedAt !== null
    ? 'Updated ' . date('j M Y, H:i', $rateUpdatedAt)
    : 'Live price unavailable';
$btcBalance = number_format($balanceBtc, 8, '.', '');
$usdBalance = $liveRate !== null
    ? format_usd($balanceBtc * $rateUsd)
    : 'Live price unavailable';
$csrfToken = csrf_token();
$inflowBtc = 0.0;
$outflowBtc = 0.0;

foreach ($transactions as $transaction) {
    $amount = (float) $transaction['amount_btc'];
    if ($amount > 0) { $inflowBtc += $amount; continue; }
    if ($amount < 0) { $outflowBtc += abs($amount); }
}

$flowTotalBtc = $inflowBtc + $outflowBtc;
$inflowPercent = $flowTotalBtc > 0 ? round(($inflowBtc / $flowTotalBtc) * 100) : 50;
$outflowPercent = $flowTotalBtc > 0 ? round(($outflowBtc / $flowTotalBtc) * 100) : 50;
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

$deviceLabel = $_SERVER['HTTP_USER_AGENT'] ?? 'Current browser session';
$deviceLabel = preg_replace('/\s+/', ' ', trim($deviceLabel));
$deviceLabel = $deviceLabel !== '' ? $deviceLabel : 'Current browser session';
$deviceLabel = substr($deviceLabel, 0, 68);
$securityStatusText = $pendingTransactions > 0 ? 'Review needed' : 'All clear';
$securityStatusNote = $pendingTransactions > 0
    ? $pendingTransactions . ' transfer' . ($pendingTransactions === 1 ? '' : 's') . ' awaiting review.'
    : 'No pending transfer flags right now.';
$securityStatusClass = $pendingTransactions > 0 ? 'warn' : 'ok';
$alertChannels = [];

if ($emailAlertsEnabled) { $alertChannels[] = 'email alerts'; }
if ($browserAlertsEnabled) { $alertChannels[] = 'browser alerts'; }

$accessStatusNote = $alertChannels === []
    ? 'No delivery alerts are enabled.'
    : 'Alerts + send caps active.';
$latestActivityText = $latestActivityAt !== null ? $latestActivityAt : 'No activity recorded yet';
$pricingStatusText = $rateError === null ? 'Live connected' : 'Live unavailable';
$pricingStatusNote = $rateError === null ? 'BTC feed active for this session.' : $rateError;
$pricingStatusClass = $rateError === null ? 'ok' : 'warn';

$priceSeries = [];
$priceBase = $savedRateUsd;
$priceTarget = $rateUsd > 0 ? $rateUsd : $savedRateUsd;
$priceRangeMagnitude = max(abs($priceTarget - $priceBase), max($priceTarget, $priceBase) * 0.02, 1);
$chartWidth = 100;
$chartHeight = 100;
$priceChangeUsd = $rateUsd - $savedRateUsd;
$priceChangeText = ($priceChangeUsd >= 0 ? '+' : '-') . format_usd(abs($priceChangeUsd));
$priceChangeDirectionText = $priceChangeUsd >= 0 ? 'up today' : 'down today';
$activitySectionNote = $searchQuery !== ''
    ? 'Matching ' . count($transactions) . ' entries'
    : 'Showing ' . min(5, count($transactions)) . ' of ' . count($transactions) . ' transactions';
$totalTransactions = count($transactions);
$displayTransactions = array_slice($transactions, 0, 5);
$csvExportUrl = 'dashboard.php?' . http_build_query(['export' => 'csv', 'q' => $searchQuery]);
$pdfExportUrl = 'dashboard.php?' . http_build_query(['export' => 'pdf', 'q' => $searchQuery]);
$accountUrl = 'account.php';

$buildPriceSeries = static function (float $start, float $end, int $count, float $amplitudeScale, float $cycles): array {
    $series = [];
    for ($i = 0; $i < $count; $i++) {
        $progress = $count === 1 ? 1 : $i / ($count - 1);
        $wave = sin($progress * M_PI * $cycles) * $amplitudeScale;
        $series[] = round($start + (($end - $start) * $progress) + $wave, 2);
    }
    return $series;
};
$buildPriceChartPayload = static function (array $values, array $labels) use ($chartWidth, $chartHeight): array {
    $min = min($values);
    $max = max($values);
    $padding = max(($max - $min) * 0.16, max($max, $min) * 0.004, 1);
    $chartMin = $min - $padding;
    $chartMax = $max + $padding;
    $points = [];
    foreach ($values as $index => $value) {
        $x = count($values) === 1 ? 0 : ($index / (count($values) - 1)) * $chartWidth;
        $normalized = ($value - $chartMin) / max($chartMax - $chartMin, 1);
        $y = $chartHeight - ($normalized * $chartHeight);
        $points[] = number_format($x, 2, '.', '') . ',' . number_format($y, 2, '.', '');
    }
    return [
        'labels' => array_values($labels),
        'values' => array_values($values),
        'path' => implode(' ', $points),
        'min' => round($chartMin, 2),
        'max' => round($chartMax, 2),
        'current' => round((float) end($values), 2),
    ];
};
$priceRangeSeries = [
    '1D' => $buildPriceChartPayload(
        $buildPriceSeries($savedRateUsd, $priceTarget, 8, $priceRangeMagnitude * 0.08, 1.6),
        ['00:00', '04:00', '08:00', '10:00', '12:00', '16:00', '20:00', 'Now']
    ),
    '7D' => $buildPriceChartPayload(
        $buildPriceSeries($priceBase * 0.985, $priceTarget, 7, $priceRangeMagnitude * 0.14, 2.1),
        ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']
    ),
    '1M' => $buildPriceChartPayload(
        $buildPriceSeries($priceBase * 0.96, $priceTarget, 6, $priceRangeMagnitude * 0.2, 2.6),
        ['W1', 'W2', 'W3', 'W4', 'W5', 'Now']
    ),
    '1Y' => $buildPriceChartPayload(
        $buildPriceSeries($priceBase * 0.88, $priceTarget, 6, $priceRangeMagnitude * 0.32, 3.1),
        ['Jan', 'Mar', 'May', 'Jul', 'Sep', 'Now']
    ),
];
$activePriceRange = '1D';
$priceChartData = $priceRangeSeries[$activePriceRange];
$priceChartPath = (string) $priceChartData['path'];
$priceMin = (float) $priceChartData['min'];
$priceMax = (float) $priceChartData['max'];
$priceCurrent = (float) $priceChartData['current'];

$securityChecks = 0;
$securityChecks += $emailAlertsEnabled ? 1 : 0;
$securityChecks += $browserAlertsEnabled ? 1 : 0;
$securityChecks += $singleSendLimitBtc > 0 && $dailySendLimitBtc > 0 ? 1 : 0;
$securityChecks += $pendingTransactions === 0 ? 1 : 0;
$securityScore = (int) round(($securityChecks / 4) * 100);

$buyPresets = [50, 100, 250, 500];
$availableUsd = $liveRate !== null ? format_usd($availableBtc * $rateUsd) : '';
$usdBalanceFormatted = $liveRate !== null ? format_usd($balanceBtc * $rateUsd) : '';
$todayDate = date('l, j F Y');

$layout = 'dash';
$title = escape($settings['wallet_name']) . ' Dashboard';
$description = 'A Bitcoin wallet with balances, transfers, pricing, and transaction history.';
$activeNav = 'dashboard';
$extraStyles = '.dash-activity-row{cursor:pointer}.dash-activity-row:hover{background:var(--surface-alt)}';
require __DIR__ . '/lib/header.php';
?>

<div class="dash-page-header">
  <h1>Hello, <?= escape(current_user_name()) ?></h1>
  <p>Here's your portfolio overview - <?= escape($todayDate) ?></p>
</div>

<?php if ($flash !== null): ?>
  <div class="dash-flash dash-flash-<?= escape($flash['type']) ?>"><?= escape($flash['message']) ?></div>
<?php endif; ?>

<?php if ($installError !== null): ?>
  <div class="dash-flash dash-flash-error">
    Wallet data is unavailable. Complete database configuration, import
    <a href="/database/schema.sql" style="color:inherit;font-weight:600;">database/schema.sql</a>, then finish initialization in
    <a href="/setup.php" style="color:inherit;font-weight:600;">setup.php</a>.
    <br><small><?= escape($installError) ?></small>
  </div>
<?php endif; ?>

<!-- BALANCE CARD -->
<div class="dash-card dash-balance-card">
  <div class="dash-balance-left">
    <div class="dash-balance-label">Total balance</div>
    <div class="dash-balance-btc" data-dash-sensitive><?= escape($btcBalance) ?> <span>BTC</span></div>
    <div class="dash-balance-usd" data-dash-sensitive><?= escape($usdBalanceFormatted ?: $usdBalance) ?> USD</div>
  </div>
  <div class="dash-balance-right">
    <div class="dash-balance-right-header">
      <div>
        <div class="dash-balance-right-title">Wallet summary</div>
        <div class="dash-balance-right-updated"<?= $rateUpdatedAtIso !== null ? ' data-local-epoch="' . escape((string) $rateUpdatedAt) . '"' : '' ?>><?= escape($updatedText) ?></div>
      </div>
      <button id="dash-toggle-balance" class="dash-hide-btn" aria-pressed="false">Hide balance</button>
    </div>

    <div class="dash-stats">
      <div class="dash-stat-item">
        <div class="dash-stat-label">Available</div>
        <div class="dash-stat-value" id="dash-stat-available" data-dash-sensitive><?= escape(number_format($availableBtc, 8, '.', '')) ?> BTC</div>
      </div>
      <div class="dash-stat-item">
        <div class="dash-stat-label">Pending</div>
        <div class="dash-stat-value" data-dash-sensitive><?= escape(number_format($pendingBtc, 8, '.', '')) ?> BTC</div>
      </div>
      <div class="dash-stat-item">
        <div class="dash-stat-label">Access</div>
        <div class="dash-stat-access"><?= $alertChannels === [] ? 'Manual review' : 'Protected' ?></div>
        <div class="dash-stat-access-sub"><?= escape($accessStatusNote) ?> <a href="<?= escape($accountUrl) ?>#security-settings" class="dash-stat-manage">Manage</a></div>
      </div>
    </div>

    <div class="dash-balance-actions">
      <a href="#buy-panel" class="dash-btn dash-btn-secondary dash-btn-sm">Buy Bitcoin</a>
      <a href="#send-panel" class="dash-btn dash-btn-primary dash-btn-sm">Send Bitcoin</a>
      <a href="#activity" class="dash-btn dash-btn-secondary dash-btn-sm">View activity</a>
    </div>
  </div>
</div>

<!-- MAIN GRID: Transfer + Market -->
<div class="dash-main-grid">

  <!-- TRANSFER CARD -->
  <div class="dash-card dash-transfer-card">
    <div class="dash-transfer-header">
      <div class="dash-transfer-eyebrow">Transfers</div>
      <div class="dash-transfer-title">Send, receive, and fund the wallet</div>
      <div class="dash-transfer-tabs" role="tablist" aria-label="Transfer actions">
        <button type="button" class="dash-tab active" data-dash-tab="send" aria-pressed="true">Send</button>
        <button type="button" class="dash-tab" data-dash-tab="receive" aria-pressed="false">Receive</button>
        <button type="button" class="dash-tab" data-dash-tab="buy" aria-pressed="false">Buy</button>
      </div>
    </div>
    <div class="dash-transfer-body">

      <!-- SEND -->
      <div class="dash-tab-panel active" id="dash-tab-send">
        <form method="post" id="dash-send-form">
          <input type="hidden" name="action" value="send_btc">
          <input type="hidden" name="csrf_token" value="<?= escape($csrfToken) ?>">

          <div class="dash-form-group">
            <label class="dash-form-label" for="dash-recipient">Recipient address</label>
            <input class="dash-form-input" id="dash-recipient" name="recipient" type="text" placeholder="bc1q..." required>
          </div>
          <div class="dash-form-group">
            <label class="dash-form-label" for="dash-amount-btc">Amount in BTC</label>
            <div class="dash-input-suffix-wrap">
              <input class="dash-form-input" id="dash-amount-btc" name="amount_btc" type="number" min="0.00000001" step="0.00000001" placeholder="0.01500000" style="padding-right:50px;" required>
              <span class="dash-input-suffix">BTC</span>
            </div>
          </div>
          <div class="dash-form-group">
            <label class="dash-form-label" for="dash-label">Reference (optional)</label>
            <input class="dash-form-input" id="dash-label" name="label" type="text" placeholder="e.g. Cold storage transfer">
          </div>
          <div class="dash-fee-rows">
            <div class="dash-fee-row">
              <span class="dash-fee-row-label">Estimated USD value</span>
              <span class="dash-fee-row-value" id="dash-usd-preview">$0.00</span>
            </div>
            <div class="dash-fee-row">
              <span class="dash-fee-row-label">Network fee</span>
              <span class="dash-fee-row-value">
                <span id="dash-fee-preview">~ 0.00000800 BTC</span>
                <small id="dash-fee-usd">≈ $0.53</small>
              </span>
            </div>
          </div>
          <button type="submit" class="dash-btn dash-btn-primary dash-btn-full">Review send</button>
        </form>
      </div>

      <!-- RECEIVE -->
      <div class="dash-tab-panel" id="dash-tab-receive">
        <div class="dash-receive-panel">
          <div class="dash-qr-wrap">
            <div id="dash-wallet-qr" class="dash-qr-placeholder"></div>
          </div>
          <div class="dash-address-display" id="dash-wallet-address"><?= escape($settings['wallet_address']) ?></div>
          <button id="dash-copy-address" class="dash-btn dash-btn-secondary dash-btn-full">Copy address</button>
        </div>
      </div>

      <!-- BUY -->
      <div class="dash-tab-panel" id="dash-tab-buy">
        <p style="font-size:13px;color:var(--dash-text-secondary);margin-bottom:16px;">Select an amount to buy via card or bank transfer.</p>
        <form method="post" id="dash-buy-form">
          <input type="hidden" name="action" value="create_buy_order">
          <input type="hidden" name="csrf_token" value="<?= escape($csrfToken) ?>">
          <input type="hidden" name="payment_rail" value="bank_transfer">

          <div class="dash-buy-options">
            <?php foreach ($buyPresets as $preset): ?>
            <?php $presetBtc = $rateUsd > 0 ? number_format($preset / $rateUsd, 8, '.', '') : '-'; ?>
            <div class="dash-amount-chip<?= $preset === 100 ? ' selected' : '' ?>" data-amount="<?= escape((string) $preset) ?>">
              <div class="dash-amount-chip-usd">$<?= escape((string) $preset) ?></div>
              <div class="dash-amount-chip-btc">≈ <?= escape($presetBtc) ?> BTC</div>
            </div>
            <?php endforeach; ?>
          </div>
          <div class="dash-form-group">
            <label class="dash-form-label" for="dash-buy-amount">Custom amount (USD)</label>
            <div class="dash-input-suffix-wrap">
              <input class="dash-form-input" id="dash-buy-amount" name="buy_amount_usd" type="number" min="50" step="0.01" value="100" style="padding-left:24px;" required>
              <span class="dash-input-suffix" style="left:12px;right:auto;">$</span>
            </div>
          </div>
          <button type="submit" class="dash-btn dash-btn-primary dash-btn-full">Continue to payment</button>
        </form>
      </div>

    </div>
  </div>

  <!-- MARKET CARD -->
  <div class="dash-card dash-market-card">
    <div class="dash-market-header">
      <div>
        <div class="dash-market-eyebrow">Market</div>
        <div class="dash-market-price"><?= $liveRate !== null ? escape(format_usd($rateUsd)) : 'Unavailable' ?></div>
        <div class="dash-market-change">
          <?= $liveRate !== null ? '▼ ' . escape($priceChangeText) . ' ' . escape($priceChangeDirectionText) : 'Waiting for live BTC price feed' ?>
        </div>
      </div>
      <div>
        <div class="dash-market-updated" style="text-align:right;margin-bottom:8px;">Live</div>
        <div class="dash-time-tabs" role="tablist" aria-label="Bitcoin price time range">
          <?php foreach (array_keys($priceRangeSeries) as $rangeKey): ?>
          <button type="button" class="dash-time-tab<?= $rangeKey === $activePriceRange ? ' active' : '' ?>" data-dash-range="<?= escape($rangeKey) ?>"><?= escape($rangeKey) ?></button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="dash-chart-area">
      <div class="dash-chart-svg-wrap" id="dash-chart-shell">
        <svg class="dash-chart-svg" viewBox="0 0 100 100" preserveAspectRatio="none">
          <defs>
            <linearGradient id="dashChartGrad" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.25"/>
              <stop offset="100%" stop-color="#f59e0b" stop-opacity="0"/>
            </linearGradient>
          </defs>
          <path id="dash-chart-area" d="M 0 100 L <?= escape($priceChartPath) ?> L 100 100 Z" fill="url(#dashChartGrad)"/>
          <polyline id="dash-chart-line" points="<?= escape($priceChartPath) ?>" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="dash-chart-stats">
        <div class="dash-chart-stat">
          <div class="dash-chart-stat-label">Low</div>
          <div class="dash-chart-stat-val low" id="dash-chart-min"><?= escape(format_usd($priceMin)) ?></div>
        </div>
        <div class="dash-chart-stat">
          <div class="dash-chart-stat-label">Current</div>
          <div class="dash-chart-stat-val current" id="dash-chart-current"><?= escape(format_usd($priceCurrent)) ?></div>
        </div>
        <div class="dash-chart-stat">
          <div class="dash-chart-stat-label">High</div>
          <div class="dash-chart-stat-val high" id="dash-chart-max"><?= escape(format_usd($priceMax)) ?></div>
        </div>
      </div>
    </div>

    <div class="dash-flow-section">
      <div class="dash-flow-eyebrow">Flow</div>
      <div class="dash-flow-title">Inflow vs outflow</div>
      <div class="dash-flow-bar-wrap">
        <div class="dash-flow-bar">
          <div class="dash-flow-bar-fill" style="width:100%"></div>
        </div>
        <div class="dash-flow-bar-labels">
          <span>Inflow <?= escape((string) $inflowPercent) ?>%</span>
          <span>Outflow <?= escape((string) $outflowPercent) ?>%</span>
        </div>
      </div>
      <div class="dash-flow-detail">
        <div>
          <div class="dash-flow-item-label">Total inflow</div>
          <div class="dash-flow-item-btc"><?= escape(number_format($inflowBtc, 8, '.', '')) ?> BTC</div>
          <div class="dash-flow-item-usd"><?= $liveRate !== null ? escape(format_usd($inflowBtc * $rateUsd)) : '' ?></div>
        </div>
        <div>
          <div class="dash-flow-item-label">Total outflow</div>
          <div class="dash-flow-item-btc"><?= escape(number_format($outflowBtc, 8, '.', '')) ?> BTC</div>
          <div class="dash-flow-item-usd"><?= $liveRate !== null ? escape(format_usd($outflowBtc * $rateUsd)) : '' ?></div>
        </div>
      </div>
    </div>
  </div>

</div>

<!-- BOTTOM GRID: Activity + Operational -->
<div class="dash-bottom-grid">

  <!-- ACTIVITY -->
  <div class="dash-card">
    <div class="dash-activity-header">
      <div>
        <div class="dash-activity-eyebrow">Activity</div>
        <div class="dash-activity-title">Recent activity</div>
      </div>
      <div class="dash-activity-controls">
        <div class="dash-search-wrap">
          <svg class="dash-search-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
          <form method="get" action="dashboard.php#activity" style="margin:0;padding:0;display:inline;">
            <input class="dash-search-input" id="dash-activity-search" name="q" type="search" placeholder="Search transactions…" value="<?= escape($searchQuery) ?>">
          </form>
        </div>
        <div style="position:relative;">
          <button class="dash-export-btn" id="dash-export-btn">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Export ▾
          </button>
          <div class="dash-export-menu" id="dash-export-menu">
            <a href="<?= escape($csvExportUrl) ?>">Download CSV</a>
            <a href="<?= escape($pdfExportUrl) ?>">Download PDF</a>
          </div>
        </div>
      </div>
    </div>
    <table class="dash-activity-table">
      <thead>
        <tr class="dash-activity-thead">
          <th>Reference</th>
          <th>Status</th>
          <th style="text-align:right;">Amount</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($transactions === []): ?>
        <tr class="dash-activity-row">
          <td colspan="3" style="text-align:center;padding:40px 24px;color:var(--dash-text-tertiary);">
            No transactions yet. Send, receive, or buy Bitcoin to get started.
          </td>
        </tr>
        <?php endif; ?>
        <?php foreach ($displayTransactions as $transaction): ?>
        <?php $amount = (float) $transaction['amount_btc']; ?>
        <tr class="dash-activity-row" data-tx-id="<?= escape((string) $transaction['id']) ?>">
          <td>
            <div class="dash-tx-ref-cell">
              <div class="dash-tx-icon" style="background:<?= $amount >= 0 ? '#2563eb' : '#dc2626' ?>;">
                <?= $amount >= 0 ? 'R' : 'S' ?>
              </div>
              <div>
                <div class="dash-tx-name"><?= escape($transaction['label']) ?></div>
                <div class="dash-tx-addr"><?= escape($transaction['recipient_address']) ?></div>
              </div>
            </div>
          </td>
          <td>
            <span class="dash-status-badge <?= $transaction['status'] === 'Confirmed' ? 'dash-status-confirmed' : ($transaction['status'] === 'Pending' ? 'dash-status-pending' : 'dash-status-other') ?>"><?= escape($transaction['status']) ?></span>
            <div class="dash-tx-date" data-local-datetime="<?= escape($transaction['created_at']) ?>"><?= escape($transaction['created_at']) ?></div>
          </td>
          <td>
            <div class="dash-tx-amount <?= $amount >= 0 ? 'positive' : 'negative' ?>"><?= $amount >= 0 ? '+' : '−' ?><?= escape(number_format(abs($amount), 8, '.', '')) ?> BTC</div>
            <div class="dash-tx-usd"><?= $liveRate !== null ? escape(format_usd(abs($amount) * $rateUsd)) : '' ?></div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="dash-activity-footer">
      <span class="dash-activity-count"><?= escape($activitySectionNote) ?></span>
      <a href="transactions.php" class="dash-view-all-link">View all transactions →</a>
    </div>
  </div>

  <!-- OPERATIONAL OVERVIEW -->
  <div class="dash-card">
    <div class="dash-ops-header">
      <div class="dash-ops-eyebrow">Wallet status</div>
      <div class="dash-ops-title">Operational overview</div>
    </div>
    <div class="dash-ops-grid">
      <div class="dash-ops-item">
        <div class="dash-ops-item-label">Security status</div>
        <div class="dash-security-badge <?= escape($securityStatusClass) ?>"><?= $pendingTransactions > 0 ? '⚠' : '✓' ?> <?= escape($securityStatusText) ?></div>
        <div class="dash-ops-item-desc"><?= escape($securityStatusNote) ?></div>
      </div>
      <div class="dash-ops-item">
        <div class="dash-ops-item-label">Security score</div>
        <div class="dash-score-bar"><div class="dash-score-fill" style="width:<?= escape((string) $securityScore) ?>%"></div></div>
        <div class="dash-score-label"><?= escape((string) $securityScore) ?>% - <?= escape((string) $securityChecks) ?> of 4 protections active</div>
      </div>
      <div class="dash-ops-item">
        <div class="dash-ops-item-label">Last login / device</div>
        <div class="dash-ops-item-title">Session active</div>
        <div class="dash-ops-item-desc" id="dash-device-info"><?= escape($deviceLabel) ?></div>
      </div>
      <div class="dash-ops-item">
        <div class="dash-ops-item-label">Pending transfer alerts</div>
        <div class="dash-ops-item-title" style="color:var(--dash-orange);"><?= escape((string) $pendingTransactions) ?> flagged</div>
        <div class="dash-ops-item-desc"><?= escape(format_btc($pendingBtc)) ?> awaiting clearance.</div>
      </div>
      <div class="dash-ops-item">
        <div class="dash-ops-item-label">Latest activity</div>
        <div class="dash-ops-item-title">Most recent entry</div>
        <div class="dash-ops-item-desc"<?= $latestActivityAt !== null ? ' data-local-datetime="' . escape($latestActivityAt) . '"' : '' ?>><?= escape($latestActivityText) ?></div>
      </div>
      <div class="dash-ops-item">
        <div class="dash-ops-item-label">Pricing feed</div>
        <div class="dash-ops-item-title" style="color:var(--dash-green);"><?= escape($pricingStatusText) ?></div>
        <div class="dash-ops-item-desc"><?= escape($pricingStatusNote) ?></div>
      </div>
    </div>
    <div class="dash-available-strip">
      <div>
        <div class="dash-available-label">Available to send</div>
        <div class="dash-available-usd" data-dash-sensitive><?= escape($availableUsd) ?></div>
      </div>
      <div class="dash-available-right">
        <div class="dash-available-btc" data-dash-sensitive><?= escape(number_format($availableBtc, 8, '.', '')) ?> BTC</div>
        <a href="<?= escape($accountUrl) ?>#security-settings">Spending limits →</a>
      </div>
    </div>
  </div>

</div>

<script>
window.walletConfig = {
  btcRate: <?= json_encode($rateUsd, JSON_THROW_ON_ERROR) ?>,
  walletAddress: <?= json_encode($settings['wallet_address'], JSON_THROW_ON_ERROR) ?>,
  balanceBtc: <?= json_encode($btcBalance, JSON_THROW_ON_ERROR) ?>,
  priceRanges: <?= json_encode($priceRangeSeries, JSON_THROW_ON_ERROR) ?>,
  initialPriceRange: <?= json_encode($activePriceRange, JSON_THROW_ON_ERROR) ?>
};
document.querySelectorAll('[data-tx-id]').forEach(function (row) {
  row.addEventListener('click', function () {
    location.href = 'transaction.php?id=' + row.getAttribute('data-tx-id');
  });
});
</script>
<?php require __DIR__ . '/lib/footer.php'; ?>
