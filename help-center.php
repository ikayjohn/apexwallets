<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$layout = 'public';
$title = 'Apex Wallets - Help Center';
$description = 'Help Center for Apex Wallets - get answers to common questions and learn how to use your wallet.';
$bodyClass = 'legal-shell';
$extraStyles = '.legal-shell{padding-top:0}.legal-hero{padding:64px 0 40px;text-align:center;border-bottom:1px solid var(--line)}.legal-hero h1{font-size:36px;font-weight:700;letter-spacing:-0.5px;margin:0 0 8px}.legal-hero p{color:var(--muted);font-size:.95rem;margin:0}.legal-content{padding:48px 0 64px;max-width:720px;margin:0 auto}.legal-content h2{font-size:1.25rem;font-weight:600;margin:32px 0 10px}.legal-content h2:first-child{margin-top:0}.legal-content p{color:var(--muted);line-height:1.7;font-size:.95rem;margin:0 0 14px}.legal-content ul{color:var(--muted);line-height:1.7;font-size:.95rem;padding-left:20px;margin:0 0 14px}.legal-content strong{color:var(--text)}.help-card{background:var(--surface);border:1px solid var(--line);border-radius:16px;padding:24px;margin:24px 0}.help-card h3{font-size:1rem;font-weight:600;margin:0 0 8px}.help-card p{margin:0;font-size:.9rem;color:var(--muted);line-height:1.6}';
require __DIR__ . '/lib/header.php';
?>
<main>
  <section class="legal-hero">
    <h1>Help Center</h1>
    <p>Find answers and learn how to use Apex Wallets.</p>
  </section>

  <section class="legal-content">
    <h2>Getting Started</h2>

    <div class="help-card">
      <h3>Creating a wallet</h3>
      <p>Visit the signup page, enter your email and a strong password. Your wallet is generated instantly. Save your recovery phrase somewhere safe - it's the only way to restore access if you lose your password.</p>
    </div>

    <div class="help-card">
      <h3>Sending Bitcoin</h3>
      <p>From your dashboard, use the Send panel. Enter the recipient's Bitcoin address and the amount. Review the network fee before confirming. Transactions are broadcast to the Bitcoin network and typically confirm within 10-30 minutes.</p>
    </div>

    <div class="help-card">
      <h3>Receiving Bitcoin</h3>
      <p>Navigate to the Receive panel on your dashboard. Your wallet address is displayed as text and as a QR code. Share this address with the sender. Funds appear in your balance once the transaction has one confirmation.</p>
    </div>

    <h2>Account Management</h2>

    <div class="help-card">
      <h3>Changing your password</h3>
      <p>Go to Account Settings and use the password change form. You'll need your current password. Your recovery phrase remains valid regardless of password changes.</p>
    </div>

    <div class="help-card">
      <h3>Security settings</h3>
      <p>From your account page, you can configure spending limits, enable email alerts, and manage browser notifications. We recommend enabling all available security features.</p>
    </div>

    <div class="help-card">
      <h3>KYC verification</h3>
      <p>Identity verification is optional. Submit your ID documents from the Identity Verification page in your account menu. Verified accounts get higher spending limits and priority support.</p>
    </div>

    <h2>Troubleshooting</h2>

    <div class="help-card">
      <h3>Transaction stuck or unconfirmed</h3>
      <p>Bitcoin transactions require network confirmations. If your transaction is taking longer than expected, it may be due to network congestion. You cannot cancel a broadcast transaction from any wallet.</p>
    </div>

    <div class="help-card">
      <h3>Forgot your password</h3>
      <p>Use your 12-word recovery phrase to restore access. If you've lost both your password and recovery phrase, your wallet cannot be recovered due to our non-custodial architecture.</p>
    </div>

    <div class="help-card">
      <h3>Contact support</h3>
      <p>If you can't find what you're looking for, reach out through our <a href="contact.php">Contact page</a>.</p>
    </div>
  </section>
</main>
<?php require __DIR__ . '/lib/footer.php'; ?>
