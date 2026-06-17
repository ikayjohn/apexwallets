<?php

declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';
require_admin();

$pdo = wallet_pdo();
$flash = pull_flash();
$userId = (int) ($_GET['id'] ?? 0);
$user = fetch_user_by_id($pdo, $userId);

if ($user === null) {
    redirect_with_flash('User not found.', 'error', 'users.php');
}

$kyc = fetch_kyc_status($pdo, $userId);
$txStmt = $pdo->prepare('SELECT id, label, amount_btc, status, created_at FROM transactions WHERE label LIKE :email OR recipient_address IN (SELECT wallet_address FROM wallet_settings WHERE id = 1) ORDER BY created_at DESC LIMIT 20');
$txStmt->execute(['email' => '%' . $user['email'] . '%']);
$transactions = $txStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf_token($_POST['csrf_token'] ?? null);

        $action = $_POST['admin_action'] ?? '';

        if ($action === 'update_user') {
            $newPassword = $_POST['new_password'] ?? '';
            update_user_data($pdo, $userId, $_POST['name'] ?? '', $newPassword);
            redirect_with_flash('User updated successfully.', 'success', 'user-view.php?id=' . $userId);
        }

        if ($action === 'delete_user') {
            delete_user_account($pdo, $userId);
            redirect_with_flash('User account deleted.', 'success', 'users.php');
        }
    } catch (Throwable $e) {
        $flash = ['message' => $e->getMessage(), 'type' => 'error'];
        $csrfToken = csrf_token();
    }
}

$csrfToken = csrf_token();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User #<?= $userId ?> - Apex Admin</title>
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
    <a href="users.php" style="font-size:13px;color:var(--blue);text-decoration:none;margin-bottom:16px;display:inline-block;">&larr; Back to users</a>
    <h2>User #<?= $userId ?></h2>
    <p><?= escape($user['email']) ?></p>

    <?php if ($flash !== null): ?>
      <div class="adm-flash adm-flash-<?= escape($flash['type']) ?>"><?= escape($flash['message']) ?></div>
    <?php endif; ?>

    <div class="adm-card">
      <h3>User Details</h3>
      <div class="adm-detail-grid">
        <div class="adm-detail-item">
          <div class="label">Email</div>
          <div class="value"><?= escape($user['email']) ?></div>
        </div>
        <div class="adm-detail-item">
          <div class="label">Name</div>
          <div class="value"><?= escape($user['name'] ?: '-') ?></div>
        </div>
        <div class="adm-detail-item">
          <div class="label">Role</div>
          <div class="value"><?= (int)$user['is_admin'] ? 'Admin' : 'User' ?></div>
        </div>
        <div class="adm-detail-item">
          <div class="label">Joined</div>
          <div class="value"><?= escape(date('j F Y, H:i', strtotime((string) $user['created_at']))) ?></div>
        </div>
      </div>
    </div>

    <div class="adm-card">
      <h3>Edit User</h3>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= escape($csrfToken) ?>">
        <input type="hidden" name="admin_action" value="update_user">
        <div class="adm-detail-grid">
          <div class="adm-form-group">
            <label for="name">Display name</label>
            <input id="name" name="name" value="<?= escape($user['name']) ?>">
          </div>
          <div class="adm-form-group">
            <label for="new_password">New password (leave blank to keep)</label>
            <input id="new_password" name="new_password" type="password" placeholder="Min 8 characters" minlength="8">
          </div>
        </div>
        <button type="submit" class="adm-btn adm-btn-primary">Update user</button>
      </form>
    </div>

    <div class="adm-card">
      <h3>KYC Status</h3>
      <div class="adm-detail-grid">
        <div class="adm-detail-item">
          <div class="label">Status</div>
          <div class="value">
            <span class="adm-badge <?= $kyc['status'] === 'verified' ? 'adm-badge-green' : ($kyc['status'] === 'pending' ? 'adm-badge-amber' : ($kyc['status'] === 'rejected' ? 'adm-badge-red' : 'adm-badge-gray')) ?>"><?= escape($kyc['status']) ?></span>
          </div>
        </div>
        <?php if ($kyc['full_name'] !== ''): ?>
        <div class="adm-detail-item">
          <div class="label">Full name</div>
          <div class="value"><?= escape($kyc['full_name']) ?></div>
        </div>
        <div class="adm-detail-item">
          <div class="label">Date of birth</div>
          <div class="value"><?= escape($kyc['date_of_birth'] ?? '-') ?></div>
        </div>
        <?php endif; ?>
      </div>
      <?php if ($kyc['status'] !== 'not_submitted' && $kyc['status'] !== ''): ?>
      <a href="kyc-review.php?id=<?= (int) $kyc['id'] ?>" class="adm-btn adm-btn-sm" style="margin-top:12px;">View KYC details</a>
      <?php endif; ?>
    </div>

    <?php if ($transactions !== []): ?>
    <div class="adm-card">
      <h3>User Transactions (<?= count($transactions) ?>)</h3>
      <table class="adm-table">
        <thead>
          <tr><th>Label</th><th>Amount</th><th>Status</th><th>Date</th></tr>
        </thead>
        <tbody>
          <?php foreach ($transactions as $tx): ?>
          <tr>
            <td><?= escape($tx['label']) ?></td>
            <td style="font-weight:600;color:<?= (float)$tx['amount_btc'] >= 0 ? '#16a34a' : '#dc2626' ?>;"><?= escape(number_format(abs((float)$tx['amount_btc']), 8)) ?> BTC</td>
            <td><span class="adm-badge <?= $tx['status'] === 'Confirmed' ? 'adm-badge-green' : ($tx['status'] === 'Pending' ? 'adm-badge-amber' : 'adm-badge-gray') ?>"><?= escape($tx['status']) ?></span></td>
            <td><?= escape(date('j M Y', strtotime((string) $tx['created_at']))) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>

    <div class="adm-card" style="border-color:#fee2e2;">
      <h3 style="color:#dc2626;">Danger Zone</h3>
      <p style="margin-bottom:12px;">Permanently delete this user account and all associated KYC data. This action cannot be undone.</p>
      <form method="post" onsubmit="return confirm('Delete this user permanently? This cannot be undone.');">
        <input type="hidden" name="csrf_token" value="<?= escape($csrfToken) ?>">
        <input type="hidden" name="admin_action" value="delete_user">
        <button type="submit" class="adm-btn adm-btn-red">Delete user</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
