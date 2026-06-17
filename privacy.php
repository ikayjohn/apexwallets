<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$layout = 'public';
$title = 'Apex Wallets - Privacy Policy';
$description = 'Apex Wallets Privacy Policy - how we collect, use, and protect your personal data.';
$bodyClass = 'legal-shell';
$extraStyles = '.legal-shell{padding-top:0}.legal-hero{padding:64px 0 40px;text-align:center;border-bottom:1px solid var(--line)}.legal-hero h1{font-size:36px;font-weight:700;letter-spacing:-0.5px;margin:0 0 8px}.legal-hero p{color:var(--muted);font-size:.95rem;margin:0}.legal-content{padding:48px 0 64px;max-width:720px;margin:0 auto}.legal-content h2{font-size:1.25rem;font-weight:600;margin:32px 0 10px}.legal-content h2:first-child{margin-top:0}.legal-content p{color:var(--muted);line-height:1.7;font-size:.95rem;margin:0 0 14px}.legal-content ul{color:var(--muted);line-height:1.7;font-size:.95rem;padding-left:20px;margin:0 0 14px}.legal-content strong{color:var(--text)}.legal-content .updated{font-size:.85rem;color:var(--muted);margin-bottom:32px}';
require __DIR__ . '/lib/header.php';
?>
<main>
  <section class="legal-hero">
    <h1>Privacy Policy</h1>
    <p>How Apex Wallets handles your personal data.</p>
  </section>

  <div class="legal-content">
    <p class="updated">Last updated: June 2026</p>

    <h2>Information we collect</h2>
    <p>We collect only the minimum information needed to provide wallet services:</p>
    <ul>
      <li><strong>Email address</strong> - used for account creation and alert notifications</li>
      <li><strong>Encrypted wallet data</strong> - your wallet settings and preferences, stored in encrypted form</li>
      <li><strong>Usage data</strong> - anonymous session metrics to improve performance and reliability</li>
    </ul>
    <p>We never collect KYC documentation, identity verification materials, or your Bitcoin private keys.</p>

    <h2>How we use your information</h2>
    <ul>
      <li>To operate and maintain your wallet account</li>
      <li>To send you transaction alerts you have opted into</li>
      <li>To improve platform performance and user experience</li>
      <li>To comply with applicable legal obligations</li>
    </ul>

    <h2>Data storage and security</h2>
    <p>Your wallet data is encrypted before transmission using 256-bit AES encryption. We store no readable private keys on our servers. Our databases are secured with industry-standard access controls and encryption at rest.</p>

    <h2>Data sharing</h2>
    <p>We do not sell, rent, or trade your personal data. We do not share your data with third parties except:</p>
    <ul>
      <li>When required by law or valid legal process</li>
      <li>With service providers who help operate our infrastructure (subject to confidentiality agreements)</li>
    </ul>

    <h2>Your rights</h2>
    <p>You may request access to, correction of, or deletion of your personal data at any time by contacting us. Since Apex is non-custodial, your wallet data is inherently portable - you can export your recovery phrase and move to any compatible wallet.</p>

    <h2>Cookies</h2>
    <p>We use essential cookies for session management and security. No tracking cookies or third-party analytics cookies are used. See our <a href="cookies.php">Cookie Notice</a> for details.</p>

    <h2>Contact</h2>
    <p>For privacy-related inquiries, contact us through our <a href="contact.php">Contact</a> page.</p>
  </div>
</main>
<?php require __DIR__ . '/lib/footer.php'; ?>
