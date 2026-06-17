<?php

declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';
require_admin();

$pdo = wallet_pdo();
$flash = pull_flash();
$filter = $_GET['status'] ?? '';
$submissions = fetch_all_kyc_submissions($pdo, $filter !== '' ? $filter : null);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KYC Reviews - Apex Admin</title>
  <link rel="stylesheet" href="../assets/fonts/inter/inter.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="adm-body">
<div class="adm-shell">
  <div class="adm-topbar">
    <h1>Apex Admin</h1>
    <div class="adm-topbar-nav">
      <a href="index.php">Dashboard</a>
      <a href="users.php">Users</a>
      <a href="kyc.php" class="active">KYC</a>
      <a href="../transactions.php">Transactions</a>
    </div>
    <div class="adm-topbar-right">
      <span><?= escape(current_admin_email()) ?></span>
      <a href="logout.php">Sign out</a>
    </div>
  </div>
  <div class="adm-page">
    <h2>KYC Reviews</h2>
    <p>Review and manage identity verification submissions.</p>

    <?php if ($flash !== null): ?>
      <div class="adm-flash adm-flash-<?= escape($flash['type']) ?>"><?= escape($flash['message']) ?></div>
    <?php endif; ?>

    <div class="adm-flex" style="margin-bottom:16px;">
      <div class="adm-actions">
        <a href="kyc.php" class="adm-btn adm-btn-sm<?= $filter === '' ? ' adm-btn-primary' : '' ?>">All</a>
        <a href="kyc.php?status=pending" class="adm-btn adm-btn-sm<?= $filter === 'pending' ? ' adm-btn-primary' : '' ?>">Pending</a>
        <a href="kyc.php?status=verified" class="adm-btn adm-btn-sm<?= $filter === 'verified' ? ' adm-btn-primary' : '' ?>">Verified</a>
        <a href="kyc.php?status=rejected" class="adm-btn adm-btn-sm<?= $filter === 'rejected' ? ' adm-btn-primary' : '' ?>">Rejected</a>
      </div>
    </div>

    <table class="adm-table">
      <thead>
        <tr>
          <th>User</th>
          <th>Full name</th>
          <th>ID type</th>
          <th>Status</th>
          <th>Submitted</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($submissions as $k): ?>
        <tr>
          <td><?= escape($k['email']) ?></td>
          <td><?= escape($k['full_name'] ?: '-') ?></td>
          <td><?= escape(str_replace('_', ' ', $k['id_type'] ?: '-')) ?></td>
          <td>
            <span class="adm-badge <?= $k['status'] === 'verified' ? 'adm-badge-green' : ($k['status'] === 'pending' ? 'adm-badge-amber' : ($k['status'] === 'rejected' ? 'adm-badge-red' : 'adm-badge-gray')) ?>"><?= escape($k['status']) ?></span>
          </td>
          <td><?= $k['submitted_at'] ? escape(date('j M Y', strtotime($k['submitted_at']))) : '-' ?></td>
          <td>
            <div class="adm-actions">
              <a href="kyc-review.php?id=<?= (int) $k['id'] ?>" class="adm-btn adm-btn-sm">Review</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if ($submissions === []): ?>
        <tr><td colspan="6" class="adm-empty">No KYC submissions found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
