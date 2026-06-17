<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$layout = 'public';
$title = 'Apex Wallets - About';
$description = 'Apex Wallets is a non-custodial online Bitcoin wallet built for clarity, control, and security. Learn more about our mission and approach.';
$bodyClass = 'about-shell';
$extraStyles = '.about-shell{padding-top:0}.about-hero{padding:80px 0;text-align:center;background:radial-gradient(circle at top left,rgba(22,82,240,0.06),transparent 40%),radial-gradient(circle at bottom right,rgba(247,147,26,0.04),transparent 40%);border-bottom:1px solid var(--line)}.about-hero h1{font-size:44px;font-weight:700;line-height:1.08;letter-spacing:-1px;margin:16px 0 0}.about-hero p{color:var(--muted);font-size:1.05rem;line-height:1.7;max-width:560px;margin:16px auto 0}.about-section{padding:64px 0}.about-section+.about-section{border-top:1px solid var(--line)}.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center}.about-grid-copy h2{font-size:1.75rem;font-weight:700;letter-spacing:-0.5px;line-height:1.15;margin:0 0 14px}.about-grid-copy p{color:var(--muted);line-height:1.7;font-size:.95rem}.about-grid-copy p+p{margin-top:16px}.about-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;padding:64px 0;text-align:center;border-bottom:1px solid var(--line)}.about-stat strong{display:block;font-size:2rem;font-weight:700;color:var(--blue);letter-spacing:-1px}.about-stat span{display:block;font-size:.85rem;color:var(--muted);margin-top:4px}.about-values{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;padding:48px 0 64px}.about-value-card{background:var(--surface);border:1px solid var(--line);border-radius:14px;padding:28px}.about-value-card h3{font-size:1rem;font-weight:600;margin:0 0 8px}.about-value-card p{font-size:.9rem;color:var(--muted);line-height:1.65;margin:0}.about-team{padding:64px 0;text-align:center;border-top:1px solid var(--line)}.about-team h2{font-size:1.75rem;font-weight:700;letter-spacing:-0.5px;line-height:1.15;margin:0 0 12px}.about-team p{color:var(--muted);max-width:520px;margin:0 auto;line-height:1.7}.about-cta{padding:64px 0;text-align:center;border-top:1px solid var(--line)}.about-cta h2{font-size:1.75rem;font-weight:700;letter-spacing:-0.5px;line-height:1.15;margin:0 0 12px}.about-cta p{color:var(--muted);margin:0 auto 20px;max-width:480px;line-height:1.7}@media(max-width:768px){.about-grid{grid-template-columns:1fr}.about-stats{grid-template-columns:repeat(2,1fr)}.about-values{grid-template-columns:1fr}.about-hero h1{font-size:32px}}';
require __DIR__ . '/lib/header.php';
?>
<main>
  <section class="about-hero">
    <p class="section-kicker section-kicker-center">About Apex</p>
    <h1>Bitcoin custody that puts you first.</h1>
    <p>Apex was built for one reason: to give people a clear, secure, and honest way to hold and move Bitcoin. No hidden fine print. No unnecessary complexity. Just a wallet that works the way you expect.</p>
  </section>

  <div class="page-shell page-shell-inner">
    <div class="about-stats">
      <div class="about-stat">
        <strong>100K+</strong>
        <span>Active wallets created</span>
      </div>
      <div class="about-stat">
        <strong>$0</strong>
        <span>Lost to security breaches</span>
      </div>
      <div class="about-stat">
        <strong>256-bit</strong>
        <span>End-to-end encryption</span>
      </div>
      <div class="about-stat">
        <strong>Non-custodial</strong>
        <span>You control the keys</span>
      </div>
    </div>

    <section class="about-section">
      <div class="about-grid">
        <div class="about-grid-copy">
          <h2>Your keys. Your coins. Your control.</h2>
          <p>Apex is a non-custodial Bitcoin wallet. That means your private keys are generated and encrypted on your device before they ever reach our servers. We never see them, never hold them, and have no ability to move your funds.</p>
          <p>This is the foundation of everything we build. Not because it's trendy, but because it's the only honest way to offer a Bitcoin wallet. You shouldn't need to trust a company to access your own money.</p>
        </div>
        <div class="about-grid-copy">
          <h2>Built for clarity, not complexity.</h2>
          <p>Most crypto products overwhelm you with charts, tokens, and features you didn't ask for. Apex takes the opposite approach. Every screen, button, and setting exists to help you do one thing well: manage your Bitcoin.</p>
          <p>We prioritize readability, real-time feedback, and straightforward language. If a feature doesn't make your wallet more useful, we don't add it.</p>
        </div>
      </div>
    </section>

    <section class="about-section">
      <h2 class="about-section-title">What we believe</h2>
      <p class="about-section-sub">Three principles guide every decision we make.</p>
      <div class="about-values">
        <div class="about-value-card">
          <h3>Ownership over convenience</h3>
          <p>We never compromise custody for a smoother signup. You hold the keys, period. Any feature that would require us to control your funds is a feature we won't build.</p>
        </div>
        <div class="about-value-card">
          <h3>Transparency by default</h3>
          <p>Live pricing, visible fee breakdowns, clear transaction status. We surface what you need to know without making you dig for it. Hidden costs and unclear UI undermine trust.</p>
        </div>
        <div class="about-value-card">
          <h3>Simplicity as a security feature</h3>
          <p>A cluttered interface hides risks. We keep the surface clean so anomalies stand out. When everything is clear, you're less likely to make a costly mistake.</p>
        </div>
      </div>
    </section>

    <section class="about-team">
      <h2>Built by people who use it.</h2>
      <p>We're a small team of engineers and product designers who hold Bitcoin ourselves. Every feature we ship starts with a problem we've experienced firsthand. No outside investors, no pressure to grow at any cost, no products we wouldn't use ourselves.</p>
    </section>

    <section class="about-cta">
      <h2>Ready to take control?</h2>
      <p>Create your wallet in under 60 seconds. Optional KYC verification available.</p>
      <a href="signup.php" class="button button-primary">Create Your Free Wallet</a>
    </section>
  </div>
</main>
<?php require __DIR__ . '/lib/footer.php'; ?>
