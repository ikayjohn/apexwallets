<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$layout = 'public';
$title = 'Apex Wallets - Terms of Use';
$description = 'Apex Wallets Terms of Use - the terms governing your use of the Apex wallet platform.';
$bodyClass = 'legal-shell';
$extraStyles = '.legal-shell{padding-top:0}.legal-hero{padding:64px 0 40px;text-align:center;border-bottom:1px solid var(--line)}.legal-hero h1{font-size:36px;font-weight:700;letter-spacing:-0.5px;margin:0 0 8px}.legal-hero p{color:var(--muted);font-size:.95rem;margin:0}.legal-content{padding:48px 0 64px;max-width:720px;margin:0 auto}.legal-content h2{font-size:1.25rem;font-weight:600;margin:32px 0 10px}.legal-content h2:first-child{margin-top:0}.legal-content p{color:var(--muted);line-height:1.7;font-size:.95rem;margin:0 0 14px}.legal-content ul{color:var(--muted);line-height:1.7;font-size:.95rem;padding-left:20px;margin:0 0 14px}.legal-content strong{color:var(--text)}.legal-content .updated{font-size:.85rem;color:var(--muted);margin-bottom:32px}';
require __DIR__ . '/lib/header.php';
?>
<main>
  <section class="legal-hero">
    <h1>Terms of Use</h1>
    <p>The terms governing your use of the Apex wallet platform.</p>
  </section>

  <div class="legal-content">
    <p class="updated">Last updated: June 2026</p>

    <h2>Acceptance of terms</h2>
    <p>By accessing or using Apex Wallets, you agree to be bound by these Terms of Use. If you do not agree, do not use the platform.</p>

    <h2>Non-custodial wallet</h2>
    <p>Apex is a non-custodial Bitcoin wallet interface. We provide the software interface for you to interact with the Bitcoin network. You retain full custody and control of your private keys and funds. Apex cannot access, freeze, or transfer your Bitcoin under any circumstances.</p>

    <h2>User responsibilities</h2>
    <ul>
      <li>You are solely responsible for safeguarding your email access, password, and recovery phrase</li>
      <li>You must not use Apex for any illegal activity</li>
      <li>You are responsible for understanding how Bitcoin transactions work, including network fees and confirmation times</li>
      <li>You must comply with all applicable laws in your jurisdiction</li>
    </ul>

    <h2>No financial services</h2>
    <p>Apex does not provide financial advice, investment recommendations, or custodial services. We do not hold your funds, execute trades on your behalf, or provide any regulated financial services.</p>

    <h2>Limitation of liability</h2>
    <p>Apex is provided "as is" without warranty of any kind. To the maximum extent permitted by law, Apex shall not be liable for any loss of Bitcoin, loss of access due to forgotten credentials, or any indirect damages arising from use of the platform. You are solely responsible for backing up your recovery phrase.</p>

    <h2>Service availability</h2>
    <p>We strive to maintain high availability but do not guarantee uninterrupted access. Apex may be temporarily unavailable for maintenance, updates, or due to circumstances beyond our control.</p>

    <h2>Changes to terms</h2>
    <p>We may update these terms at any time. Continued use after changes constitutes acceptance of the new terms. We will notify users of material changes via email or platform notice.</p>

    <h2>Governing law</h2>
    <p>These terms are governed by the laws of the jurisdiction in which Apex operates. Any disputes shall be resolved through binding arbitration.</p>

    <h2>Contact</h2>
    <p>For questions about these terms, contact us through our <a href="contact.php">Contact</a> page.</p>
  </div>
</main>
<?php require __DIR__ . '/lib/footer.php'; ?>
