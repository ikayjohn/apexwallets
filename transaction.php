<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

require_auth();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    redirect_with_flash('Invalid transaction ID.', 'error', 'dashboard.php');
}

$pdo = wallet_pdo();
$stmt = $pdo->prepare('SELECT * FROM transactions WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$tx = $stmt->fetch();

if (!$tx) {
    redirect_with_flash('Transaction not found.', 'error', 'dashboard.php');
}

$settings = fetch_wallet_settings($pdo);
$rateUsd = (float) $settings['btc_usd_rate'];
$amt = (float) $tx['amount_btc'];
$absAmt = abs($amt);
$usdValue = $absAmt * $rateUsd;

$layout = 'dash';
$title = 'Transaction #' . $tx['id'] . ' - Apex Wallets';
$description = 'Transaction details for your Apex wallet.';
$extraStyles = '.tx-detail-shell{padding-top:0}.tx-detail-page{max-width:640px;margin:0 auto;padding:32px 24px 64px}.tx-detail-back{font-size:.85rem;color:var(--blue);text-decoration:none;display:inline-block;margin-bottom:20px}.tx-detail-back:hover{text-decoration:underline}.tx-detail-card{background:var(--surface);border:1px solid var(--line);border-radius:20px;padding:32px}.tx-detail-top{display:flex;align-items:center;gap:14px;margin-bottom:24px}.tx-detail-icon{width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1rem;font-weight:700;color:#fff;flex-shrink:0}.tx-detail-type{font-size:1.2rem;font-weight:700;letter-spacing:-0.3px}.tx-detail-status{font-size:.8rem;color:var(--muted);margin-top:2px}.tx-detail-amount{font-size:1.6rem;font-weight:700;letter-spacing:-0.5px;margin-bottom:4px}.tx-detail-amount.positive{color:#16a34a}.tx-detail-amount.negative{color:#dc2626}.tx-detail-usd{font-size:.9rem;color:var(--muted);margin-bottom:28px}.tx-detail-grid{display:grid;gap:16px}.tx-detail-row{display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--line);font-size:.9rem}.tx-detail-row:last-child{border-bottom:0}.tx-detail-label{color:var(--muted)}.tx-detail-value{font-weight:500;text-align:right;max-width:60%;word-break:break-all}.tx-detail-value a{color:var(--blue);text-decoration:none}.tx-detail-value a:hover{text-decoration:underline}.status-badge-detail{display:inline-block;padding:3px 12px;border-radius:999px;font-size:.82rem;font-weight:500}.status-confirmed{background:#dcfce7;color:#15803d}.status-pending{background:#fef3c7;color:#b45309}.status-other{background:#f1f5f9;color:#475569}';
require __DIR__ . '/lib/header.php';
?>
<div class="tx-detail-page">
  <a href="javascript:history.back()" class="tx-detail-back">&larr; Back</a>

  <div class="tx-detail-card">
    <div class="tx-detail-top">
      <div class="tx-detail-icon" style="background:<?= $amt >= 0 ? '#2563eb' : '#dc2626' ?>;">
        <?= $amt >= 0 ? 'R' : 'S' ?>
      </div>
      <div>
        <div class="tx-detail-type"><?= $amt >= 0 ? 'Received' : 'Sent' ?> Bitcoin</div>
        <div class="tx-detail-status">
          <span class="status-badge-detail <?= $tx['status'] === 'Confirmed' ? 'status-confirmed' : ($tx['status'] === 'Pending' ? 'status-pending' : 'status-other') ?>"><?= escape($tx['status']) ?></span>
        </div>
      </div>
    </div>

    <div class="tx-detail-amount <?= $amt >= 0 ? 'positive' : 'negative' ?>">
      <?= $amt >= 0 ? '+' : '−' ?><?= escape(number_format($absAmt, 8, '.', '')) ?> BTC
    </div>
    <div class="tx-detail-usd"><?= escape(format_usd($usdValue)) ?> USD</div>

    <div class="tx-detail-grid">
      <div class="tx-detail-row">
        <span class="tx-detail-label">Transaction ID</span>
        <span class="tx-detail-value">#<?= escape((string) $tx['id']) ?></span>
      </div>
      <div class="tx-detail-row">
        <span class="tx-detail-label">Reference</span>
        <span class="tx-detail-value"><?= escape($tx['label']) ?></span>
      </div>
      <div class="tx-detail-row">
        <span class="tx-detail-label"><?= $amt >= 0 ? 'From' : 'To' ?></span>
        <span class="tx-detail-value" style="font-size:0.82rem;"><?= escape($tx['recipient_address']) ?></span>
      </div>
      <div class="tx-detail-row">
        <span class="tx-detail-label">Date</span>
        <span class="tx-detail-value" data-local-datetime="<?= escape($tx['created_at']) ?>"><?= escape($tx['created_at']) ?></span>
      </div>
      <div class="tx-detail-row">
        <span class="tx-detail-label">Network</span>
        <span class="tx-detail-value">Bitcoin</span>
      </div>
    </div>
  </div>
</div>

<script>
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
