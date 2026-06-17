<?php

declare(strict_types=1);

$layout = 'home';
$title = 'Apex Wallets';
$description = 'Apex Wallets is a Bitcoin-first wallet experience for secure digital control, live BTC pricing, and clearer transfer review.';
require __DIR__ . '/lib/header.php';
?>

<!-- Hero -->
<section class="hero-section">
  <div class="hero-bg-grid"></div>
  <div class="hero-glow-1"></div>
  <div class="hero-glow-2"></div>
  <div class="home-container">
    <div class="hero-grid">

      <div>
        <div class="hero-badge">
          <div class="hero-badge-dot">B</div>
          Non-custodial - Open access - Zero fees to start
        </div>
        <h1 class="hero-title">Your Bitcoin.<br><em>Under your control.</em></h1>
        <p class="hero-sub">Apex is the online Bitcoin wallet that keeps you in charge - live pricing, instant transfers, and full transparency. No banks. No middlemen. No compromise.</p>
        <div class="hero-actions">
          <a href="signup.php" class="button button-primary">Create free wallet</a>
          <a href="#how" class="button button-secondary">See how it works</a>
        </div>
        <div class="hero-trust">
          <div class="hero-trust-item"><i data-lucide="check" style="width:14px;height:14px;color:var(--green)"></i> Free to create</div>
          <div class="hero-trust-item"><i data-lucide="check" style="width:14px;height:14px;color:var(--green)"></i> KYC verification</div>
          <div class="hero-trust-item"><i data-lucide="check" style="width:14px;height:14px;color:var(--green)"></i> Your keys, always</div>
        </div>
      </div>

      <div class="hero-widget">
        <div class="widget-glow"></div>
        <div class="wallet-card">
          <div class="wcard-top">
            <div class="wcard-header">
              <div class="wcard-logo">
                <span class="wcard-logo-dot">A</span>
                Apex Wallets
              </div>
              <div class="wcard-status">Live</div>
            </div>
            <div class="wcard-label">Total balance</div>
            <div class="wcard-balance-btc" id="live-btc">1.28453192 <span>BTC</span></div>
            <div class="wcard-balance-usd" id="live-usd">$84,576.63 USD</div>
          </div>
          <div class="wcard-body">
            <div class="price-row">
              <div>
                <div class="price-label">Bitcoin price</div>
                <div class="price-val" id="live-price">$65,842.37</div>
              </div>
              <div class="price-change down" id="live-change">&#x25BC; $1,407 today</div>
            </div>
            <div class="sparkline-wrap">
              <svg viewBox="0 0 300 40" preserveAspectRatio="none">
                <defs>
                  <linearGradient id="spk" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#f7931a" stop-opacity="0.3"/>
                    <stop offset="100%" stop-color="#f7931a" stop-opacity="0"/>
                  </linearGradient>
                </defs>
                <path d="M0,20 C25,18 40,10 60,14 C80,18 100,8 125,12 C150,16 165,22 190,18 C215,14 235,26 260,22 C275,20 290,28 300,32 L300,40 L0,40Z" fill="url(#spk)"/>
                <path d="M0,20 C25,18 40,10 60,14 C80,18 100,8 125,12 C150,16 165,22 190,18 C215,14 235,26 260,22 C275,20 290,28 300,32" fill="none" stroke="#f7931a" stroke-width="1.5" stroke-linecap="round"/>
              </svg>
            </div>
            <div class="wcard-actions">
              <div class="wcard-action"><span class="wcard-action-icon">&#8593;</span> Send</div>
              <div class="wcard-action"><span class="wcard-action-icon">&#8595;</span> Receive</div>
              <div class="wcard-action"><span class="wcard-action-icon">+</span> Buy</div>
            </div>
          </div>
        </div>
        <div class="float-notif">
          <div class="float-notif-icon"><i data-lucide="check" style="width:16px;height:16px;color:var(--green)"></i></div>
          <div>
            <div class="float-notif-label">Transfer confirmed</div>
            <div class="float-notif-val">+0.62500000 BTC</div>
          </div>
        </div>
        <div class="float-shield">
          <div class="shield-icon" style="width:30px;height:30px;border-radius:50%;background:rgba(22,82,240,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--blue);"><i data-lucide="shield" style="width:14px;height:14px"></i></div>
          Keys encrypted &amp; secure
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Trust Strip -->
<div class="trust-strip-home">
  <div class="home-container">
    <div class="trust-strip-inner">
      <div class="trust-stat">
        <span class="trust-stat-num">100K+</span>
        <span class="trust-stat-label">Active wallets</span>
      </div>
      <div class="trust-divider"></div>
      <div class="trust-stat">
        <span class="trust-stat-num">$0</span>
        <span class="trust-stat-label">Lost to security breaches</span>
      </div>
      <div class="trust-divider"></div>
      <div class="trust-stat">
        <span class="trust-stat-num">256-bit</span>
        <span class="trust-stat-label">End-to-end encryption</span>
      </div>
      <div class="trust-divider"></div>
      <div class="trust-stat">
        <span class="trust-stat-num">Non-custodial</span>
        <span class="trust-stat-label">You hold your keys</span>
      </div>
      <div class="trust-divider"></div>
      <div class="trust-stat">
        <span class="trust-stat-num">60 sec</span>
        <span class="trust-stat-label">Setup time</span>
      </div>
    </div>
  </div>
</div>

<!-- Features -->
<section class="home-section features-section" id="features">
  <div class="home-container">
    <div class="section-intro">
      <div class="eyebrow-ref">Built different</div>
      <h2 class="section-h2">Every feature earns its place</h2>
      <p class="section-sub">No bloat. No upsells hiding behind features. Just the tools you need to hold, send, and receive Bitcoin with confidence.</p>
    </div>
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon-box feature-icon-blue"><i data-lucide="key"></i></div>
        <div class="feature-title">Non-custodial by default</div>
        <p class="feature-desc">Your private keys are encrypted on your device. We never see them, hold them, or touch them. Not once, not ever.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon-box feature-icon-green"><i data-lucide="zap"></i></div>
        <div class="feature-title">Instant send &amp; receive</div>
        <p class="feature-desc">Paste an address or scan a QR code. Enter your amount. Done. Bitcoin moves as fast as the network allows - no extra steps.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon-box feature-icon-amber"><i data-lucide="bar-chart-3"></i></div>
        <div class="feature-title">Live market data</div>
        <p class="feature-desc">Real-time BTC price, inflow/outflow tracking, and USD equivalents on every transaction. Know exactly where you stand.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon-box feature-icon-blue"><i data-lucide="shield"></i></div>
        <div class="feature-title">Two-factor authentication</div>
        <p class="feature-desc">Lock every login behind a second factor. Even if your password is compromised, your wallet stays sealed.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon-box feature-icon-green"><i data-lucide="bell"></i></div>
        <div class="feature-title">Transfer alerts</div>
        <p class="feature-desc">Get notified the moment a transaction is broadcast, confirmed, or flagged. Browser and email alerts, fully configurable.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon-box feature-icon-amber"><i data-lucide="clipboard-list"></i></div>
        <div class="feature-title">Full activity history</div>
        <p class="feature-desc">Every transaction, timestamped and searchable. Export to CSV or PDF for tax reporting - no third-party tools needed.</p>
      </div>
    </div>
  </div>
</section>

<!-- How It Works -->
<section class="home-section" id="how">
  <div class="home-container">
    <div class="section-intro">
      <div class="eyebrow-ref">Simple to start</div>
      <h2 class="section-h2">Up and running in under a minute</h2>
      <p class="section-sub">Create your wallet in seconds. Optional KYC when you need higher limits.</p>
    </div>
    <div class="how-grid">
      <div class="how-step">
        <div class="how-num active">1</div>
        <div class="how-title">Create your wallet</div>
        <p class="how-desc">Sign up with email and a strong password. Your encrypted wallet is generated instantly - no verification required.</p>
      </div>
      <div class="how-step">
        <div class="how-num">2</div>
        <div class="how-title">Save your recovery phrase</div>
        <p class="how-desc">Write down your 12-word recovery phrase and store it somewhere safe. This is your lifeline if you ever lose access.</p>
      </div>
      <div class="how-step">
        <div class="how-num">3</div>
        <div class="how-title">Send, receive, hold</div>
        <p class="how-desc">Add Bitcoin and start transacting. Send to any Bitcoin address worldwide, anytime - 24/7, no approval needed.</p>
      </div>
    </div>
  </div>
</section>

<!-- Security -->
<section class="home-section security-section" id="security">
  <div class="home-container">
    <div class="security-grid">
      <div class="security-visual" style="position:relative">
        <div class="sec-panel">
          <div class="sec-panel-header">
            <div class="sec-dots">
              <div class="sec-dot sec-dot-r"></div>
              <div class="sec-dot sec-dot-y"></div>
              <div class="sec-dot sec-dot-g"></div>
            </div>
            Wallet security status
          </div>
          <div class="sec-panel-body">
            <div class="sec-row">
              <div class="sec-row-left">
                <span class="sec-row-icon"><i data-lucide="lock"></i></span>
                <div>
                  <div class="sec-row-label">End-to-end encryption</div>
                  <div class="sec-row-sub">256-bit AES - client side</div>
                </div>
              </div>
              <div class="sec-badge sec-badge-on">Active</div>
            </div>
            <div class="sec-row">
              <div class="sec-row-left">
                <span class="sec-row-icon"><i data-lucide="smartphone"></i></span>
                <div>
                  <div class="sec-row-label">Two-factor authentication</div>
                  <div class="sec-row-sub">App + email verification</div>
                </div>
              </div>
              <div class="sec-badge sec-badge-on">Active</div>
            </div>
            <div class="sec-row">
              <div class="sec-row-left">
                <span class="sec-row-icon"><i data-lucide="timer"></i></span>
                <div>
                  <div class="sec-row-label">Session timeout</div>
                  <div class="sec-row-sub">Auto-lock after 15 min idle</div>
                </div>
              </div>
              <div class="sec-badge sec-badge-on">Active</div>
            </div>
            <div class="sec-row">
              <div class="sec-row-left">
                <span class="sec-row-icon"><i data-lucide="bell"></i></span>
                <div>
                  <div class="sec-row-label">Transfer alerts</div>
                  <div class="sec-row-sub">Enable to complete protection</div>
                </div>
              </div>
              <div class="sec-badge sec-badge-warn">Enable</div>
            </div>
          </div>
        </div>
        <div class="score-ring">
          <div class="score-card">
            <div class="score-num">75%</div>
            <div class="score-bar"><div class="score-fill"></div></div>
            <div class="score-label">Security score</div>
          </div>
        </div>
      </div>
      <div>
        <div class="eyebrow-ref">Security first</div>
        <h2 class="section-h2">We build for the worst case so you never see it</h2>
        <p style="font-size:16px;color:var(--muted);line-height:1.7;margin-bottom:32px;">Apex was designed by asking: what if someone steals the device? What if the password leaks? What if we go offline? Every answer became a feature.</p>
        <ul class="security-list">
          <li><span class="sec-check"><i data-lucide="check"></i></span> Private keys encrypted on your device - we can never access them</li>
          <li><span class="sec-check"><i data-lucide="check"></i></span> Zero-knowledge architecture - your data, invisible to us</li>
          <li><span class="sec-check"><i data-lucide="check"></i></span> 2FA blocks unauthorised logins even with your password</li>
          <li><span class="sec-check"><i data-lucide="check"></i></span> Spending limits cap how much can leave in a single session</li>
          <li><span class="sec-check"><i data-lucide="check"></i></span> Recovery phrase means your Bitcoin survives any device loss</li>
          <li><span class="sec-check"><i data-lucide="check"></i></span> Regular third-party security audits, results published openly</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="home-section">
  <div class="home-container">
    <div class="section-intro">
      <div class="eyebrow-ref">What holders say</div>
      <h2 class="section-h2">Trusted by people who take Bitcoin seriously</h2>
    </div>
    <div class="testimonials-grid">
      <div class="testi-card">
        <div class="testi-stars"><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i></div>
        <p class="testi-text">"I tried four wallets before Apex. This is the first one I actually understood on day one. The dashboard just makes sense."</p>
        <div class="testi-author">
          <div class="testi-avatar" style="background:var(--blue);">A</div>
          <div>
            <div class="testi-name">Amira T.</div>
            <div class="testi-handle">Dubai, UAE</div>
          </div>
        </div>
      </div>
      <div class="testi-card">
        <div class="testi-stars"><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i></div>
        <p class="testi-text">"Clean interface, fast transactions, and I never feel like my funds are at risk. The non-custodial setup was the selling point for me."</p>
        <div class="testi-author">
          <div class="testi-avatar" style="background:var(--green);">J</div>
          <div>
            <div class="testi-name">James R.</div>
            <div class="testi-handle">London, UK</div>
          </div>
        </div>
      </div>
      <div class="testi-card">
        <div class="testi-stars"><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i><i data-lucide="star" style="width:13px;height:13px;fill:var(--accent);stroke:var(--accent)"></i></div>
        <p class="testi-text">"The spending limits and alert features give me peace of mind I didn't know I was missing. Finally a wallet built for security."</p>
        <div class="testi-author">
          <div class="testi-avatar" style="background:#7c3aed;">L</div>
          <div>
            <div class="testi-name">Lena M.</div>
            <div class="testi-handle">Toronto, Canada</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="home-section faq-section" id="faq">
  <div class="home-container">
    <div class="section-intro">
      <div class="eyebrow-ref">FAQ</div>
      <h2 class="section-h2">Straight answers</h2>
    </div>
    <div class="faq-grid">
      <div class="faq-item">
        <div class="faq-q">Can Apex access my Bitcoin?</div>
        <p class="faq-a">No. Apex is non-custodial. Your private keys are encrypted on your device and we never hold them. We have no ability to move, freeze, or access your funds.</p>
      </div>
      <div class="faq-item">
        <div class="faq-q">What if I forget my password?</div>
        <p class="faq-a">Your 12-word recovery phrase is your backup. As long as you've saved it securely, you can restore full wallet access at any time on any device.</p>
      </div>
      <div class="faq-item">
        <div class="faq-q">Is Apex free to use?</div>
        <p class="faq-a">Creating and holding a wallet is completely free. Standard Bitcoin network fees apply when sending - those go to miners, not us.</p>
      </div>
      <div class="faq-item">
        <div class="faq-q">What happens if Apex shuts down?</div>
        <p class="faq-a">Your wallet and funds remain entirely yours. Import your recovery phrase into any compatible Bitcoin wallet and continue as normal - you're never dependent on us.</p>
      </div>
      <div class="faq-item">
        <div class="faq-q">Is my personal data collected?</div>
        <p class="faq-a">Apex Wallets offers optional identity verification for users who want higher spending limits and priority support. Verification is handled securely and your data is never shared with third parties.</p>
      </div>
      <div class="faq-item">
        <div class="faq-q">Does Apex work on mobile?</div>
        <p class="faq-a">Yes - Apex is fully responsive and works on any browser, phone, tablet, or desktop. A dedicated mobile app is currently in development.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="home-section cta-section">
  <div class="cta-glow"></div>
  <div class="home-container">
    <div class="cta-inner">
      <div class="eyebrow-ref" style="justify-content:center;">Get started</div>
      <h2 class="cta-h2">Stop trusting.<br>Start owning.</h2>
      <p class="cta-sub">Bitcoin was built to remove the need for trust. Your wallet should too.</p>
      <div class="cta-actions">
        <a href="signup.php" class="button button-primary">Create your free wallet</a>
        <a href="#features" class="button button-secondary">Explore features</a>
      </div>
      <p class="cta-note">Free to start - KYC available - Your keys, always</p>
    </div>
  </div>
</section>

<script>
lucide.createIcons();

var nav = document.getElementById('nav');
window.addEventListener('scroll', function () {
  nav.classList.toggle('scrolled', window.scrollY > 20);
});

var prices = [65842, 65798, 65910, 65756, 65889, 65654, 65923, 65801];
var priceIdx = 0;
var btcHeld = 1.28453192;

function tickPrice() {
  priceIdx = (priceIdx + 1) % prices.length;
  var p = prices[priceIdx];
  var change = p - 67250;
  var usd = (btcHeld * p).toFixed(2);

  var priceEl = document.getElementById('live-price');
  var changeEl = document.getElementById('live-change');
  var usdEl = document.getElementById('live-usd');

  if (priceEl) priceEl.textContent = '$' + p.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2});
  if (changeEl) {
    var isDown = change < 0;
    changeEl.innerHTML = (isDown ? '\u25BC $' : '\u25B2 $') + Math.abs(change).toLocaleString();
    changeEl.className = 'price-change ' + (isDown ? 'down' : 'up');
  }
  if (usdEl) usdEl.textContent = '$' + parseFloat(usd).toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2}) + ' USD';
}
setInterval(tickPrice, 3200);

document.querySelectorAll('a[href^="#"]').forEach(function (a) {
  a.addEventListener('click', function (e) {
    var target = document.querySelector(a.getAttribute('href'));
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});

var observer = new IntersectionObserver(function (entries) {
  entries.forEach(function (entry) {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      entry.target.style.transform = 'translateY(0)';
    }
  });
}, { threshold: 0.1 });

document.querySelectorAll('.feature-card, .how-step, .testi-card, .faq-item').forEach(function (el) {
  el.style.opacity = '0';
  el.style.transform = 'translateY(20px)';
  el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
  observer.observe(el);
});
</script>
<?php require __DIR__ . '/lib/footer.php'; ?>
