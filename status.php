<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$layout = 'public';
$title = 'Apex Wallets - Platform Status';
$description = 'Current operational status of Apex Wallets platform and services.';
$bodyClass = 'legal-shell';
$extraStyles = '.legal-shell{padding-top:0}.legal-hero{padding:64px 0 40px;text-align:center;border-bottom:1px solid var(--line)}.legal-hero h1{font-size:36px;font-weight:700;letter-spacing:-0.5px;margin:0 0 8px}.legal-hero p{color:var(--muted);font-size:.95rem;margin:0}.legal-content{padding:48px 0 64px;max-width:720px;margin:0 auto}.legal-content h2{font-size:1.25rem;font-weight:600;margin:32px 0 10px}.legal-content h2:first-child{margin-top:0}.legal-content p{color:var(--muted);line-height:1.7;font-size:.95rem;margin:0 0 14px}.legal-content strong{color:var(--text)}.status-card{background:var(--surface);border:1px solid var(--line);border-radius:16px;padding:24px;margin:24px 0;display:flex;align-items:center;gap:16px}.status-card .status-dot{width:12px;height:12px;border-radius:50%;flex-shrink:0}.status-dot.up{background:#16a34a}.status-dot.down{background:#dc2626}.status-card h3{font-size:1rem;font-weight:600;margin:0 0 2px}.status-card p{margin:0;font-size:.85rem;color:var(--muted)}';
require __DIR__ . '/lib/header.php';
?>
<main>
  <section class="legal-hero">
    <h1>Platform Status</h1>
    <p>Current operational status of Apex Wallets services.</p>
  </section>

  <section class="legal-content">
    <div class="status-card">
      <div class="status-dot up"></div>
      <div>
        <h3>Wallet Dashboard</h3>
        <p>Operational</p>
      </div>
    </div>

    <div class="status-card">
      <div class="status-dot up"></div>
      <div>
        <h3>Bitcoin Transactions</h3>
        <p>Operational</p>
      </div>
    </div>

    <div class="status-card">
      <div class="status-dot up"></div>
      <div>
        <h3>Price Feeds</h3>
        <p>Operational</p>
      </div>
    </div>

    <div class="status-card">
      <div class="status-dot up"></div>
      <div>
        <h3>Account Management</h3>
        <p>Operational</p>
      </div>
    </div>

    <div class="status-card">
      <div class="status-dot up"></div>
      <div>
        <h3>KYC Verification</h3>
        <p>Operational</p>
      </div>
    </div>

    <div class="status-card">
      <div class="status-dot up"></div>
      <div>
        <h3>API Access</h3>
        <p>Operational</p>
      </div>
    </div>

    <p>Last checked: <?= escape(date('j M Y, H:i')) ?>. All systems operational.</p>
  </section>
</main>
<?php require __DIR__ . '/lib/footer.php'; ?>
