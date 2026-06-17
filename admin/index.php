<?php

declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';
require_admin();

$pdo = wallet_pdo();
$stats = fetch_admin_stats($pdo);
$flash = pull_flash();
$users = fetch_all_users($pdo);
$kycList = fetch_all_kyc_submissions($pdo, 'pending');
$recentTx = $pdo->query('SELECT id, label, amount_btc, status, created_at FROM transactions ORDER BY created_at DESC LIMIT 8')->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Apex Wallets</title>
  <link rel="stylesheet" href="../assets/fonts/inter/inter.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="adm-body">
<div class="adm-shell">
  <div class="adm-topbar">
    <h1>Apex Admin</h1>
    <div class="adm-topbar-nav">
      <a href="index.php" class="active">Dashboard</a>
      <a href="users.php">Users</a>
      <a href="kyc.php">KYC</a>
      <a href="../transactions.php">Transactions</a>
    </div>
    <div class="adm-topbar-right">
      <span><?= escape(current_admin_email()) ?></span>
      <a href="logout.php">Sign out</a>
    </div>
  </div>
  <div class="adm-page">
    <h2>Dashboard</h2>
    <p>Platform overview and key metrics.</p>

    <?php if ($flash !== null): ?>
      <div class="adm-flash adm-flash-<?= escape($flash['type']) ?>"><?= escape($flash['message']) ?></div>
    <?php endif; ?>

    <div class="adm-stats">
      <div class="adm-stat">
        <div class="adm-stat-label">Total users</div>
        <div class="adm-stat-num"><?= escape((string) $stats['total_users']) ?></div>
      </div>
      <div class="adm-stat">
        <div class="adm-stat-label">Pending KYC</div>
        <div class="adm-stat-num amber"><?= escape((string) $stats['pending_kyc']) ?></div>
      </div>
      <div class="adm-stat">
        <div class="adm-stat-label">Verified KYC</div>
        <div class="adm-stat-num green"><?= escape((string) $stats['verified_kyc']) ?></div>
      </div>
      <div class="adm-stat">
        <div class="adm-stat-label">Transactions</div>
        <div class="adm-stat-num"><?= escape((string) $stats['total_transactions']) ?></div>
      </div>
      <div class="adm-stat">
        <div class="adm-stat-label">Pending tx</div>
        <div class="adm-stat-num amber"><?= escape((string) $stats['pending_transactions']) ?></div>
      </div>
      <div class="adm-stat">
        <div class="adm-stat-label">BTC received</div>
        <div class="adm-stat-num green"><?= escape(number_format($stats['total_received_btc'], 4)) ?></div>
      </div>
      <div class="adm-stat">
        <div class="adm-stat-label">BTC sent</div>
        <div class="adm-stat-num red"><?= escape(number_format($stats['total_sent_btc'], 4)) ?></div>
      </div>
    </div>

    <?php if ($kycList !== []): ?>
    <div class="adm-card">
      <div class="adm-flex">
        <h3>Pending KYC Reviews (<?= count($kycList) ?>)</h3>
        <a href="kyc.php" class="adm-btn adm-btn-sm">View all</a>
      </div>
      <table class="adm-table">
        <thead>
          <tr><th>User</th><th>Name</th><th>Submitted</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php foreach (array_slice($kycList, 0, 6) as $k): ?>
          <tr>
            <td><?= escape($k['email']) ?></td>
            <td><?= escape($k['full_name']) ?></td>
            <td><?= escape(date('j M Y', strtotime((string) $k['submitted_at']))) ?></td>
            <td><a href="kyc-review.php?id=<?= (int) $k['id'] ?>" class="adm-btn adm-btn-sm">Review</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>

    <div class="adm-card">
      <div class="adm-flex">
        <h3>Recent Users</h3>
        <a href="users.php" class="adm-btn adm-btn-sm">View all</a>
      </div>
      <table class="adm-table">
        <thead>
          <tr><th>Email</th><th>Name</th><th>Joined</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php foreach (array_slice($users, 0, 6) as $u): ?>
          <tr>
            <td><?= escape($u['email']) ?></td>
            <td><?= escape($u['name'] ?: '-') ?></td>
            <td><?= escape(date('j M Y', strtotime((string) $u['created_at']))) ?></td>
            <td><a href="user-view.php?id=<?= (int) $u['id'] ?>" class="adm-btn adm-btn-sm">View</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="adm-card">
      <div class="adm-flex">
        <h3>Recent Transactions</h3>
        <a href="../transactions.php" class="adm-btn adm-btn-sm">View all</a>
      </div>
      <table class="adm-table">
        <thead>
          <tr><th>Label</th><th>Amount</th><th>Status</th><th>Date</th></tr>
        </thead>
        <tbody>
          <?php foreach ($recentTx as $tx): ?>
          <tr>
            <td><?= escape($tx['label']) ?></td>
            <td style="font-weight:600;color:<?= (float)$tx['amount_btc'] >= 0 ? '#16a34a' : '#dc2626' ?>;"><?= escape(number_format(abs((float)$tx['amount_btc']), 8)) ?> BTC</td>
            <td>
              <span class="adm-badge <?= $tx['status'] === 'Confirmed' ? 'adm-badge-green' : ($tx['status'] === 'Pending' ? 'adm-badge-amber' : 'adm-badge-gray') ?>"><?= escape($tx['status']) ?></span>
            </td>
            <td><?= escape(date('j M Y', strtotime((string) $tx['created_at']))) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
