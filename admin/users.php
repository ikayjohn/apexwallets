<?php

declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';
require_admin();

$pdo = wallet_pdo();
$flash = pull_flash();
$users = fetch_all_users($pdo);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Management - Apex Admin</title>
  <link rel="stylesheet" href="../assets/fonts/inter/inter.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="adm-body">
<div class="adm-shell">
  <div class="adm-topbar">
    <h1>Apex Admin</h1>
    <div class="adm-topbar-nav">
      <a href="index.php">Dashboard</a>
      <a href="users.php" class="active">Users</a>
      <a href="kyc.php">KYC</a>
      <a href="../transactions.php">Transactions</a>
    </div>
    <div class="adm-topbar-right">
      <span><?= escape(current_admin_email()) ?></span>
      <a href="logout.php">Sign out</a>
    </div>
  </div>
  <div class="adm-page">
    <h2>User Management</h2>
    <p>View and manage all registered users.</p>

    <?php if ($flash !== null): ?>
      <div class="adm-flash adm-flash-<?= escape($flash['type']) ?>"><?= escape($flash['message']) ?></div>
    <?php endif; ?>

    <table class="adm-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Email</th>
          <th>Name</th>
          <th>Role</th>
          <th>Joined</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td><?= (int) $u['id'] ?></td>
          <td><?= escape($u['email']) ?></td>
          <td><?= escape($u['name'] ?: '-') ?></td>
          <td>
            <span class="adm-badge <?= (int)$u['is_admin'] ? 'adm-badge-blue' : 'adm-badge-gray' ?>"><?= (int)$u['is_admin'] ? 'Admin' : 'User' ?></span>
          </td>
          <td><?= escape(date('j M Y', strtotime((string) $u['created_at']))) ?></td>
          <td>
            <div class="adm-actions">
              <a href="user-view.php?id=<?= (int) $u['id'] ?>" class="adm-btn adm-btn-sm">View</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if ($users === []): ?>
        <tr><td colspan="6" class="adm-empty">No users registered yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
