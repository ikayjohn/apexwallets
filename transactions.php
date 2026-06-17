<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

require_auth();

$pdo = wallet_pdo();
$settings = fetch_wallet_settings($pdo);
$searchQuery = normalize_search_query($_GET['q'] ?? '');
$transactions = fetch_transactions($pdo, $searchQuery, 500);
$total = count($transactions);
$liveRate = null;

try {
    $liveRate = fetch_live_btc_usd_rate();
} catch (Throwable $e) {}

$rateUsd = $liveRate['rate'] ?? 0.0;
$csrfToken = csrf_token();

$balanceBtc = (float) $settings['balance_btc'];
$pendingBtc = (float) $settings['pending_btc'];

$layout = 'dash';
$title = 'All Transactions - Apex Wallets';
$description = 'Complete transaction history for your Apex wallet.';
$activeNav = 'transactions';
$extraStyles = '.tx-shell{padding-top:0}.tx-page{max-width:960px;margin:0 auto;padding:32px 24px 64px}.tx-header{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:24px}.tx-header h1{font-size:1.5rem;font-weight:700;letter-spacing:-0.3px;margin:0}.tx-header p{color:var(--muted);font-size:.9rem;margin:4px 0 0}.tx-controls{display:flex;align-items:center;gap:12px}.tx-search-wrap{position:relative}.tx-search-icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--muted);pointer-events:none}.tx-search-input{padding:8px 12px 8px 34px;border:1px solid var(--line);border-radius:999px;font-size:.84rem;background:var(--bg);width:220px;outline:none}.tx-search-input:focus{border-color:var(--blue)}.tx-back{font-size:.85rem;color:var(--blue);text-decoration:none}.tx-back:hover{text-decoration:underline}.tx-table{width:100%;border-collapse:collapse}.tx-table thead th{text-align:left;font-size:.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);padding:12px 16px;border-bottom:1px solid var(--line)}.tx-table tbody tr{border-bottom:1px solid var(--line);cursor:pointer}.tx-table tbody tr:hover{background:var(--surface-alt)}.tx-table td{padding:14px 16px;font-size:.9rem}.tx-ref-cell{display:flex;align-items:center;gap:12px}.tx-icon{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;color:#fff;flex-shrink:0}.tx-name{font-weight:600;margin-bottom:2px}.tx-addr{font-size:.8rem;color:var(--muted);word-break:break-all}.tx-date{font-size:.8rem;color:var(--muted);margin-top:2px}.tx-amount{font-weight:600;text-align:right}.tx-amount.positive{color:#16a34a}.tx-amount.negative{color:#dc2626}.tx-usd{font-size:.8rem;color:var(--muted);text-align:right}.status-badge{display:inline-block;padding:3px 10px;border-radius:999px;font-size:.78rem;font-weight:500}.status-confirmed{background:#dcfce7;color:#15803d}.status-pending{background:#fef3c7;color:#b45309}.status-other{background:#f1f5f9;color:#475569}.tx-empty{text-align:center;padding:60px 24px;color:var(--muted)}.tx-empty h2{font-size:1.2rem;font-weight:600;margin:0 0 8px;color:var(--text)}.tx-pagination{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:24px}.tx-count{font-size:.85rem;color:var(--muted)}';
require __DIR__ . '/lib/header.php';
?>
<div class="tx-page">
  <div class="tx-header">
    <div>
      <a href="dashboard.php" class="tx-back">&larr; Back to Dashboard</a>
      <h1>All Transactions</h1>
      <p><?= $searchQuery !== '' ? 'Matching ' . $total . ' entries' : $total . ' total transactions' ?></p>
    </div>
    <div class="tx-controls">
      <div class="tx-search-wrap">
        <svg class="tx-search-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <form method="get" action="transactions.php" style="margin:0;padding:0;display:inline;">
          <input class="tx-search-input" name="q" type="search" placeholder="Search transactions…" value="<?= escape($searchQuery) ?>">
        </form>
      </div>
    </div>
  </div>

  <?php if ($transactions === []): ?>
    <div class="tx-empty">
      <h2>No transactions found</h2>
      <p>Send, receive, or buy Bitcoin to get started.</p>
      <a href="dashboard.php" class="button button-primary" style="display:inline-block;margin-top:16px;">Go to Dashboard</a>
    </div>
  <?php else: ?>
    <table class="tx-table">
      <thead>
        <tr>
          <th>Reference</th>
          <th>Status</th>
          <th style="text-align:right;">Amount</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($transactions as $tx): ?>
        <?php $amt = (float) $tx['amount_btc']; ?>
        <tr data-tx-id="<?= escape((string) $tx['id']) ?>">
          <td>
            <div class="tx-ref-cell">
              <div class="tx-icon" style="background:<?= $amt >= 0 ? '#2563eb' : '#dc2626' ?>;">
                <?= $amt >= 0 ? 'R' : 'S' ?>
              </div>
              <div>
                <div class="tx-name"><?= escape($tx['label']) ?></div>
                <div class="tx-addr"><?= escape($tx['recipient_address']) ?></div>
              </div>
            </div>
          </td>
          <td>
            <span class="status-badge <?= $tx['status'] === 'Confirmed' ? 'status-confirmed' : ($tx['status'] === 'Pending' ? 'status-pending' : 'status-other') ?>"><?= escape($tx['status']) ?></span>
            <div class="tx-date" data-local-datetime="<?= escape($tx['created_at']) ?>"><?= escape($tx['created_at']) ?></div>
          </td>
          <td>
            <div class="tx-amount <?= $amt >= 0 ? 'positive' : 'negative' ?>"><?= $amt >= 0 ? '+' : '&minus;' ?><?= escape(number_format(abs($amt), 8, '.', '')) ?> BTC</div>
            <div class="tx-usd"><?= $rateUsd > 0 ? escape(format_usd(abs($amt) * $rateUsd)) : '' ?></div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="tx-pagination">
      <span class="tx-count">Showing all <?= $total ?> transaction<?= $total === 1 ? '' : 's' ?></span>
    </div>
  <?php endif; ?>
</div>

<script>
document.querySelectorAll('[data-tx-id]').forEach(function (row) {
  row.addEventListener('click', function () {
    location.href = 'transaction.php?id=' + row.getAttribute('data-tx-id');
  });
});
document.querySelectorAll('[data-local-datetime]').forEach(function (el) {
  var raw = el.getAttribute('data-local-datetime') || '';
  var normalized = raw.includes('T') ? raw : raw.replace(' ', 'T');
  var d = new Date(normalized);
  if (!isNaN(d.getTime())) {
    el.textContent = new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' }).format(d);
  }
});
</script>
<?php require __DIR__ . '/lib/footer.php'; ?>
