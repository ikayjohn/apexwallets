<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$layout = 'public';
$title = 'Apex Wallets - Compliance';
$description = 'Apex Wallets compliance information - regulatory approach, KYC policy, and legal framework.';
$bodyClass = 'legal-shell';
$extraStyles = '.legal-shell{padding-top:0}.legal-hero{padding:64px 0 40px;text-align:center;border-bottom:1px solid var(--line)}.legal-hero h1{font-size:36px;font-weight:700;letter-spacing:-0.5px;margin:0 0 8px}.legal-hero p{color:var(--muted);font-size:.95rem;margin:0}.legal-content{padding:48px 0 64px;max-width:720px;margin:0 auto}.legal-content h2{font-size:1.25rem;font-weight:600;margin:32px 0 10px}.legal-content h2:first-child{margin-top:0}.legal-content p{color:var(--muted);line-height:1.7;font-size:.95rem;margin:0 0 14px}.legal-content ul{color:var(--muted);line-height:1.7;font-size:.95rem;padding-left:20px;margin:0 0 14px}.legal-content strong{color:var(--text)}.legal-content .updated{font-size:.85rem;color:var(--muted);margin-bottom:32px}';
require __DIR__ . '/lib/header.php';
?>
<main>
  <section class="legal-hero">
    <h1>Compliance</h1>
    <p>Our regulatory approach and legal framework.</p>
  </section>

  <div class="legal-content">
    <p class="updated">Last updated: June 2026</p>

    <h2>Our approach to regulation</h2>
    <p>Apex operates as a non-custodial software interface provider. Because we never hold, control, or custody user funds, our platform falls outside the scope of traditional money transmission and financial services regulation in most jurisdictions.</p>
    <p>We are committed to operating transparently and cooperating with regulatory authorities where applicable law requires.</p>

    <h2>KYC policy</h2>
    <p>Apex Wallets offers optional Know Your Customer (KYC) verification for users who want higher spending limits and priority support. As a non-custodial interface, we facilitate compliance while respecting user privacy. Verified accounts benefit from enhanced transfer caps and priority service.</p>
    <p>We require only an email address for account creation, consistent with our privacy-focused approach.</p>

    <h2>Anti-money laundering (AML)</h2>
    <p>While Apex is not a financial institution, we take AML concerns seriously. We reserve the right to:</p>
    <ul>
      <li>Suspend accounts that show signs of suspicious activity</li>
      <li>Cooperate with law enforcement in investigations</li>
      <li>Block access from jurisdictions subject to sanctions</li>
    </ul>

    <h2>Tax reporting</h2>
    <p>Apex does not provide tax reporting or withholding services. Users are solely responsible for understanding and complying with their tax obligations related to Bitcoin transactions in their jurisdiction. We provide transaction export tools to assist with record-keeping.</p>

    <h2>Jurisdictional restrictions</h2>
    <p>Apex may restrict access from jurisdictions where cryptocurrency wallets are prohibited or where legal requirements would require us to compromise non-custodial principles. Users are responsible for ensuring their use of Apex complies with local laws.</p>

    <h2>Data protection</h2>
    <p>We comply with applicable data protection regulations including GDPR where relevant. See our <a href="privacy.php">Privacy Policy</a> for details on how we handle personal data.</p>

    <h2>Contact</h2>
    <p>For compliance-related inquiries, contact us through our <a href="contact.php">Contact</a> page.</p>
  </div>
</main>
<?php require __DIR__ . '/lib/footer.php'; ?>
