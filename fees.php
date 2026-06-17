<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$layout = 'public';
$title = 'Apex Wallets - Fees';
$description = 'Apex Wallets fee structure - network fees only, no hidden charges.';
$bodyClass = 'legal-shell';
$extraStyles = '.legal-shell{padding-top:0}.legal-hero{padding:64px 0 40px;text-align:center;border-bottom:1px solid var(--line)}.legal-hero h1{font-size:36px;font-weight:700;letter-spacing:-0.5px;margin:0 0 8px}.legal-hero p{color:var(--muted);font-size:.95rem;margin:0}.legal-content{padding:48px 0 64px;max-width:720px;margin:0 auto}.legal-content h2{font-size:1.25rem;font-weight:600;margin:32px 0 10px}.legal-content h2:first-child{margin-top:0}.legal-content p{color:var(--muted);line-height:1.7;font-size:.95rem;margin:0 0 14px}.legal-content ul{color:var(--muted);line-height:1.7;font-size:.95rem;padding-left:20px;margin:0 0 14px}.legal-content strong{color:var(--text)}.fee-table{width:100%;border-collapse:collapse;margin:16px 0;font-size:.9rem}.fee-table th{text-align:left;font-weight:600;padding:10px 14px;border-bottom:2px solid var(--line);color:var(--text)}.fee-table td{padding:10px 14px;border-bottom:1px solid var(--line);color:var(--muted)}';
require __DIR__ . '/lib/header.php';
?>
<main>
  <section class="legal-hero">
    <h1>Fees</h1>
    <p>Transparent pricing. No hidden fees.</p>
  </section>

  <section class="legal-content">
    <h2>Apex Platform Fee</h2>
    <p>Apex Wallets charges <strong>no platform fee</strong> for sending, receiving, or storing Bitcoin. The wallet is free to use.</p>

    <h2>Network Fees</h2>
    <p>The only cost associated with sending Bitcoin is the network fee paid to Bitcoin miners. This fee is determined by network conditions and transaction size, not by Apex.</p>

    <table class="fee-table">
      <thead>
        <tr>
          <th>Fee type</th>
          <th>Estimated range</th>
          <th>Notes</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><strong>Send</strong></td>
          <td>0.000008 - 0.00015 BTC</td>
          <td>Varies with network congestion</td>
        </tr>
        <tr>
          <td><strong>Receive</strong></td>
          <td>Free</td>
          <td>No charge to receive funds</td>
        </tr>
        <tr>
          <td><strong>Buy (bank transfer)</strong></td>
          <td>1.5%</td>
          <td>Third-party payment processor fee</td>
        </tr>
        <tr>
          <td><strong>Buy (debit card)</strong></td>
          <td>3.5%</td>
          <td>Third-party payment processor fee</td>
        </tr>
      </tbody>
    </table>

    <h2>No Hidden Charges</h2>
    <p>We do not charge account maintenance fees, inactivity fees, or withdrawal fees. The amount you see deducted from your wallet is the amount that reaches the recipient minus the network fee.</p>

    <h2>Fee Estimates</h2>
    <p>Network fee estimates are displayed before you confirm any send transaction. Estimates are based on current network conditions and may differ slightly from the actual fee paid.</p>
  </section>
</main>
<?php require __DIR__ . '/lib/footer.php'; ?>
