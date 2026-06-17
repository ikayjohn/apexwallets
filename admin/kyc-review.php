<?php

declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';
require_admin();

$pdo = wallet_pdo();
$flash = pull_flash();
$kycId = (int) ($_GET['id'] ?? 0);
$submission = fetch_kyc_submission($pdo, $kycId);

if ($submission === null) {
    redirect_with_flash('KYC submission not found.', 'error', 'kyc.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf_token($_POST['csrf_token'] ?? null);
        $newStatus = $_POST['status'] ?? '';

        if (!in_array($newStatus, ['verified', 'rejected', 'pending'], true)) {
            throw new RuntimeException('Invalid status.');
        }

        update_kyc_status($pdo, $kycId, $newStatus);
        redirect_with_flash('KYC status updated to ' . $newStatus . '.', 'success', 'kyc-review.php?id=' . $kycId);
    } catch (Throwable $e) {
        $flash = ['message' => $e->getMessage(), 'type' => 'error'];
    }
}

$csrfToken = csrf_token();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KYC Review #<?= $kycId ?> - Apex Admin</title>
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
    <a href="kyc.php" style="font-size:13px;color:var(--blue);text-decoration:none;margin-bottom:16px;display:inline-block;">&larr; Back to KYC list</a>
    <h2>KYC Review #<?= $kycId ?></h2>
    <p>Review identity verification for <?= escape($submission['email']) ?>.</p>

    <?php if ($flash !== null): ?>
      <div class="adm-flash adm-flash-<?= escape($flash['type']) ?>"><?= escape($flash['message']) ?></div>
    <?php endif; ?>

    <div class="adm-card">
      <h3>Identity Information</h3>
      <div class="adm-detail-grid">
        <div class="adm-detail-item">
          <div class="label">User email</div>
          <div class="value"><?= escape($submission['email']) ?></div>
        </div>
        <div class="adm-detail-item">
          <div class="label">User name</div>
          <div class="value"><?= escape($submission['user_name'] ?: '-') ?></div>
        </div>
        <div class="adm-detail-item">
          <div class="label">Full name</div>
          <div class="value"><?= escape($submission['full_name'] ?: '-') ?></div>
        </div>
        <div class="adm-detail-item">
          <div class="label">Date of birth</div>
          <div class="value"><?= escape($submission['date_of_birth'] ?? '-') ?></div>
        </div>
        <div class="adm-detail-item">
          <div class="label">Address</div>
          <div class="value"><?= escape($submission['address'] ?: '-') ?></div>
        </div>
        <div class="adm-detail-item">
          <div class="label">ID type</div>
          <div class="value"><?= escape(str_replace('_', ' ', (string) $submission['id_type'])) ?></div>
        </div>
        <div class="adm-detail-item">
          <div class="label">ID number</div>
          <div class="value"><?= escape($submission['id_number']) ?></div>
        </div>
        <div class="adm-detail-item">
          <div class="label">Status</div>
          <div class="value">
            <span class="adm-badge <?= $submission['status'] === 'verified' ? 'adm-badge-green' : ($submission['status'] === 'pending' ? 'adm-badge-amber' : ($submission['status'] === 'rejected' ? 'adm-badge-red' : 'adm-badge-gray')) ?>"><?= escape($submission['status']) ?></span>
          </div>
        </div>
        <div class="adm-detail-item">
          <div class="label">Submitted</div>
          <div class="value"><?= $submission['submitted_at'] ? escape(date('j F Y, H:i', strtotime($submission['submitted_at']))) : '-' ?></div>
        </div>
        <div class="adm-detail-item">
          <div class="label">Verified at</div>
          <div class="value"><?= $submission['verified_at'] ? escape(date('j F Y, H:i', strtotime($submission['verified_at']))) : '-' ?></div>
        </div>
      </div>
    </div>

    <div class="adm-card">
      <h3>Documents</h3>
      <div class="adm-detail-grid">
        <?php if ($submission['id_front_path']): ?>
        <div class="adm-detail-item">
          <div class="label">ID front</div>
          <div class="value"><a href="../<?= escape($submission['id_front_path']) ?>" target="_blank" class="adm-btn adm-btn-sm">View document</a></div>
        </div>
        <?php endif; ?>
        <?php if ($submission['id_back_path']): ?>
        <div class="adm-detail-item">
          <div class="label">ID back</div>
          <div class="value"><a href="../<?= escape($submission['id_back_path']) ?>" target="_blank" class="adm-btn adm-btn-sm">View document</a></div>
        </div>
        <?php endif; ?>
        <?php if ($submission['selfie_path']): ?>
        <div class="adm-detail-item">
          <div class="label">Selfie</div>
          <div class="value"><a href="../<?= escape($submission['selfie_path']) ?>" target="_blank" class="adm-btn adm-btn-sm">View document</a></div>
        </div>
        <?php endif; ?>
        <?php if (!$submission['id_front_path'] && !$submission['id_back_path'] && !$submission['selfie_path']): ?>
        <div class="adm-detail-item">
          <div class="value" style="color:var(--muted);">No documents uploaded.</div>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="adm-card">
      <h3>Update Status</h3>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= escape($csrfToken) ?>">
        <div class="adm-flex">
          <select name="status" style="padding:8px 12px;border:1px solid var(--line);border-radius:8px;font-size:13.5px;">
            <option value="pending"<?= $submission['status'] === 'pending' ? ' selected' : '' ?>>Pending</option>
            <option value="verified"<?= $submission['status'] === 'verified' ? ' selected' : '' ?>>Verified</option>
            <option value="rejected"<?= $submission['status'] === 'rejected' ? ' selected' : '' ?>>Rejected</option>
          </select>
          <button type="submit" class="adm-btn adm-btn-primary">Update status</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
