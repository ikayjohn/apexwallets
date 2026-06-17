<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

require_auth();

$error = null;
$success = null;
$pdo = wallet_pdo();
$userId = (int) $_SESSION['user_id'];
$kyc = fetch_kyc_status($pdo, $userId);

function handle_kyc_upload(string $fieldName, int $userId, string $prefix): string
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }

    $file = $_FILES[$fieldName];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed for ' . str_replace('_', ' ', $fieldName) . '.');
    }

    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];
    if (!in_array($file['type'], $allowed, true)) {
        throw new RuntimeException('Only JPG, PNG, WebP, and PDF files are accepted for ' . str_replace('_', ' ', $fieldName) . '.');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('File size must be under 5 MB for ' . str_replace('_', ' ', $fieldName) . '.');
    }

    $ext = match ($file['type']) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf',
        default => 'bin',
    };

    $dir = __DIR__ . '/uploads/kyc';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $filename = $prefix . '_' . $userId . '_' . time() . '.' . $ext;
    $dest = $dir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Could not save uploaded file.');
    }

    return 'uploads/kyc/' . $filename;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        submit_kyc($pdo, $userId, $_POST);
        $frontPath = handle_kyc_upload('id_front', $userId, 'front');
        $backPath = handle_kyc_upload('id_back', $userId, 'back');

        $updates = [];
        $params = ['user_id' => $userId];
        if ($frontPath !== '') { $updates[] = 'id_front_path = :front'; $params['front'] = $frontPath; }
        if ($backPath !== '') { $updates[] = 'id_back_path = :back'; $params['back'] = $backPath; }

        if ($updates !== []) {
            $stmt = $pdo->prepare('UPDATE kyc SET ' . implode(', ', $updates) . ' WHERE user_id = :user_id');
            $stmt->execute($params);
        }

        $success = 'Your identity information has been submitted for review.';
        $kyc = fetch_kyc_status($pdo, $userId);
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$statusLabels = [
    'not_submitted' => 'Not submitted',
    'pending' => 'Under review',
    'verified' => 'Verified',
    'rejected' => 'Rejected',
];
$statusClasses = [
    'not_submitted' => 'status-other',
    'pending' => 'status-pending',
    'verified' => 'status-confirmed',
    'rejected' => 'status-other',
];

$layout = 'dash';
$title = 'Identity Verification - Apex Wallets';
$description = 'Complete identity verification for your Apex wallet.';
$extraStyles = '.kyc-shell{padding-top:0}.kyc-page{max-width:640px;margin:0 auto;padding:32px 24px 64px}.kyc-back{font-size:.85rem;color:var(--blue);text-decoration:none;display:inline-block;margin-bottom:20px}.kyc-back:hover{text-decoration:underline}.kyc-card{background:var(--surface);border:1px solid var(--line);border-radius:20px;padding:32px}.kyc-card h1{font-size:1.5rem;font-weight:700;letter-spacing:-0.3px;margin:0 0 6px}.kyc-card .kyc-sub{color:var(--muted);font-size:.9rem;margin:0 0 24px}.kyc-status-bar{display:flex;align-items:center;gap:12px;padding:14px 18px;border-radius:12px;margin-bottom:24px;font-size:.9rem}.kyc-status-bar.verified{background:#dcfce7;color:#15803d}.kyc-status-bar.pending{background:#fef3c7;color:#b45309}.kyc-status-bar.not_submitted{background:#f1f5f9;color:#475569}.kyc-status-bar.rejected{background:#fee2e2;color:#dc2626}.kyc-form{display:flex;flex-direction:column;gap:16px}.kyc-form label{font-size:.85rem;font-weight:600}.kyc-form input,.kyc-form select,.kyc-form textarea{width:100%;padding:10px 14px;border:1px solid var(--line);border-radius:10px;font-size:.95rem;background:var(--bg);outline:none;transition:border-color .15s}.kyc-form input:focus,.kyc-form select:focus,.kyc-form textarea:focus{border-color:var(--blue)}.kyc-form textarea{min-height:80px;resize:vertical}.kyc-form .button{align-self:flex-start}.kyc-verified-info{text-align:center;padding:20px 0}.kyc-verified-info .kyc-icon{font-size:2rem;margin-bottom:8px}';
require __DIR__ . '/lib/header.php';
?>
<div class="kyc-page">
  <a href="account.php" class="kyc-back">&larr; Back to Account</a>

  <div class="kyc-card">
    <h1>Identity Verification</h1>
    <p class="kyc-sub">Complete KYC to unlock higher spending limits and priority support.</p>

    <?php if ($kyc['status'] === 'verified'): ?>
      <div class="kyc-status-bar verified">Your identity has been verified.</div>
      <div class="kyc-verified-info">
        <div class="kyc-icon">&#10003;</div>
        <p style="color:var(--muted);font-size:0.9rem;">Verified on <?= escape(date('j M Y', strtotime($kyc['verified_at']))) ?></p>
      </div>
    <?php elseif ($kyc['status'] === 'pending'): ?>
      <div class="kyc-status-bar pending">Your information is under review. We will notify you once verified.</div>
    <?php elseif ($kyc['status'] === 'rejected'): ?>
      <div class="kyc-status-bar rejected">Your submission was not approved. Please resubmit with correct information.</div>
    <?php endif; ?>

    <?php if ($error !== null): ?>
      <div class="flash flash-error"><?= escape($error) ?></div>
    <?php endif; ?>
    <?php if ($success !== null): ?>
      <div class="flash flash-success"><?= escape($success) ?></div>
    <?php endif; ?>

    <?php if ($kyc['status'] !== 'verified'): ?>
    <form class="kyc-form" method="post" enctype="multipart/form-data">
      <div>
        <label for="full_name">Full legal name</label>
        <input id="full_name" name="full_name" type="text" placeholder="John Deaux" value="<?= escape($kyc['full_name'] ?: current_user_name()) ?>" required>
      </div>
      <div>
        <label for="date_of_birth">Date of birth</label>
        <input id="date_of_birth" name="date_of_birth" type="date" value="<?= escape($kyc['date_of_birth'] ?? '') ?>" required>
      </div>
      <div>
        <label for="address">Residential address</label>
        <textarea id="address" name="address" placeholder="Street, city, postal code, country" required><?= escape($kyc['address'] ?? '') ?></textarea>
      </div>
      <div>
        <label for="id_type">ID type</label>
        <select id="id_type" name="id_type" required>
          <option value="">Select ID type</option>
          <option value="passport"<?= $kyc['id_type'] === 'passport' ? ' selected' : '' ?>>Passport</option>
          <option value="drivers_license"<?= $kyc['id_type'] === 'drivers_license' ? ' selected' : '' ?>>Driver's License</option>
          <option value="national_id"<?= $kyc['id_type'] === 'national_id' ? ' selected' : '' ?>>National ID</option>
        </select>
      </div>
      <div>
        <label for="id_number">ID number</label>
        <input id="id_number" name="id_number" type="text" placeholder="ID document number" value="<?= escape($kyc['id_number'] ?? '') ?>" required>
      </div>

      <div class="kyc-uploads-section">
        <p class="kyc-uploads-label">Upload ID documents</p>

        <div>
          <label for="id_front">Front of ID</label>
          <input id="id_front" name="id_front" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf">
          <?php if (!empty($kyc['id_front_path'])): ?>
            <div><a href="<?= escape($kyc['id_front_path']) ?>" target="_blank" class="kyc-file-link">View uploaded file</a></div>
          <?php endif; ?>
        </div>

        <div>
          <label for="id_back">Back of ID</label>
          <input id="id_back" name="id_back" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf">
          <?php if (!empty($kyc['id_back_path'])): ?>
            <div><a href="<?= escape($kyc['id_back_path']) ?>" target="_blank" class="kyc-file-link">View uploaded file</a></div>
          <?php endif; ?>
        </div>
      </div>

      <button type="submit" class="button button-primary"><?= $kyc['status'] === 'not_submitted' ? 'Submit for review' : 'Resubmit for review' ?></button>
    </form>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/lib/footer.php'; ?>
