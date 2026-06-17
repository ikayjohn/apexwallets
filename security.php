<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$layout = 'public';
$title = 'Apex Wallets - Security';
$description = 'Apex Wallets security approach - non-custodial architecture, encryption standards, and best practices.';
$bodyClass = 'legal-shell';
$extraStyles = '.legal-shell{padding-top:0}.legal-hero{padding:64px 0 40px;text-align:center;border-bottom:1px solid var(--line)}.legal-hero h1{font-size:36px;font-weight:700;letter-spacing:-0.5px;margin:0 0 8px}.legal-hero p{color:var(--muted);font-size:.95rem;margin:0}.legal-content{padding:48px 0 64px;max-width:720px;margin:0 auto}.legal-content h2{font-size:1.25rem;font-weight:600;margin:32px 0 10px}.legal-content h2:first-child{margin-top:0}.legal-content p{color:var(--muted);line-height:1.7;font-size:.95rem;margin:0 0 14px}.legal-content ul{color:var(--muted);line-height:1.7;font-size:.95rem;padding-left:20px;margin:0 0 14px}.legal-content strong{color:var(--text)}';
require __DIR__ . '/lib/header.php';
?>
<main>
  <section class="legal-hero">
    <h1>Security</h1>
    <p>How we protect your funds and data.</p>
  </section>

  <section class="legal-content">
    <h2>Non-Custodial Architecture</h2>
    <p>Apex Wallets is a non-custodial wallet. We never hold your private keys, seed phrases, or funds. Your wallet is generated client-side and encrypted before any data is transmitted. Only you can authorize transactions.</p>

    <h2>Encryption Standards</h2>
    <p>All data in transit is protected by TLS 1.3. Sensitive data is encrypted at rest using AES-256-GCM. Session tokens are generated using cryptographically secure random sources and regenerated on each login.</p>

    <h2>Authentication</h2>
    <p>We use bcrypt (cost factor 12) for password hashing. Session management follows OWASP-recommended practices including secure, HttpOnly cookies and server-side session regeneration on privilege changes.</p>

    <h2>Spending Limits</h2>
    <p>You can set per-transaction and daily spending caps from your account settings. These limits are enforced server-side and cannot be bypassed by modified client code.</p>

    <h2>Alert Monitoring</h2>
    <p>Email and browser alerts notify you of pending transactions and account activity. Alerts are configurable per channel from your account settings page.</p>

    <h2>Best Practices</h2>
    <p>We recommend enabling all available security features: spending limits, email alerts, and browser alerts. Use a strong, unique password and never share your wallet address or seed phrase with untrusted parties.</p>
  </section>
</main>
<?php require __DIR__ . '/lib/footer.php'; ?>
