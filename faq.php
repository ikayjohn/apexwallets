<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$layout = 'public';
$title = 'Apex Wallets - FAQ';
$description = 'Frequently asked questions about Apex Wallets.';
$bodyClass = 'legal-shell';
$extraStyles = '.legal-shell{padding-top:0}.legal-hero{padding:64px 0 40px;text-align:center;border-bottom:1px solid var(--line)}.legal-hero h1{font-size:36px;font-weight:700;letter-spacing:-0.5px;margin:0 0 8px}.legal-hero p{color:var(--muted);font-size:.95rem;margin:0}.legal-content{padding:48px 0 64px;max-width:720px;margin:0 auto}.legal-content h2{font-size:1.25rem;font-weight:600;margin:32px 0 10px}.legal-content h2:first-child{margin-top:0}.legal-content p{color:var(--muted);line-height:1.7;font-size:.95rem;margin:0 0 14px}.legal-content strong{color:var(--text)}.faq-card{background:var(--surface);border:1px solid var(--line);border-radius:16px;padding:24px;margin:24px 0}.faq-card:first-child{margin-top:0}.faq-card h3{font-size:1rem;font-weight:600;margin:0 0 8px}.faq-card p{margin:0;font-size:.9rem;color:var(--muted);line-height:1.6}';
require __DIR__ . '/lib/header.php';
?>
<main>
  <section class="legal-hero">
    <h1>Frequently Asked Questions</h1>
    <p>Common questions about Apex Wallets.</p>
  </section>

  <section class="legal-content">
    <div class="faq-card">
      <h3>Is Apex Wallets free?</h3>
      <p>Yes. Creating and holding a wallet is completely free. The only costs are Bitcoin network fees when you send transactions. Those fees go to miners, not to Apex.</p>
    </div>

    <div class="faq-card">
      <h3>Do you hold my private keys?</h3>
      <p>No. Apex is non-custodial. Your private keys are encrypted on your device before they reach our servers. We never see, hold, or have any ability to move your funds.</p>
    </div>

    <div class="faq-card">
      <h3>What happens if I lose my password?</h3>
      <p>Your 12-word recovery phrase is the only way to restore access. Without it, we cannot recover your wallet due to our non-custodial design. Store your recovery phrase securely offline.</p>
    </div>

    <div class="faq-card">
      <h3>Do I need to complete KYC?</h3>
      <p>No. KYC is optional and available for users who want higher spending limits and priority support. You can create and use a wallet with just an email address.</p>
    </div>

    <div class="faq-card">
      <h3>What is a recovery phrase?</h3>
      <p>A recovery phrase (also called a seed phrase) is a set of 12 words that can restore your wallet on any compatible device. Write it down and store it somewhere safe. Never share it with anyone.</p>
    </div>

    <div class="faq-card">
      <h3>How long do Bitcoin transactions take?</h3>
      <p>Transactions typically confirm within 10-30 minutes, but this varies with network congestion and the fee paid. You can track the status from your transaction history.</p>
    </div>

    <div class="faq-card">
      <h3>Can I cancel a transaction?</h3>
      <p>Once a Bitcoin transaction is broadcast to the network, it cannot be cancelled or reversed. Always verify the recipient address and amount before confirming.</p>
    </div>

    <div class="faq-card">
      <h3>Is Apex available on mobile?</h3>
      <p>Apex is fully responsive and works in any mobile browser. A dedicated mobile app is in development.</p>
    </div>
  </section>
</main>
<?php require __DIR__ . '/lib/footer.php'; ?>
