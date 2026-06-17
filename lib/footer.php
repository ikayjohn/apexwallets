<?php

declare(strict_types=1);

$layout = $layout ?? 'public';

if (!function_exists('escape')) {
    function escape($v): string {
        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    }
}

if ($layout === 'public'): ?>
  <footer class="site-footer">
    <div class="footer-grid">
      <section>
        <h4>Apex Wallets</h4>
        <p>The secure Bitcoin wallet with live pricing, instant transfers, and full transaction records.</p>
      </section>
      <section>
        <h4>Wallet</h4>
        <a href="dashboard.php">Dashboard</a>
        <a href="dashboard.php#send-panel">Send Bitcoin</a>
        <a href="dashboard.php#receive-panel">Receive Bitcoin</a>
        <a href="transactions.php">Recent activity</a>
        <a href="dashboard.php#security">Wallet status</a>
      </section>
      <section>
        <h4>Company</h4>
        <a href="about.php">About Apex Wallets</a>
        <a href="security.php">Security</a>
        <a href="fees.php">Fees</a>
        <a href="contact.php">Contact</a>
      </section>
      <section>
        <h4>Resources</h4>
        <a href="help-center.php">Help Center</a>
        <a href="faq.php">FAQ</a>
        <a href="api.php">API Access</a>
        <a href="status.php">Platform Status</a>
      </section>
      <section>
        <h4>Legal</h4>
        <a href="privacy.php">Privacy Policy</a>
        <a href="terms.php">Terms of Use</a>
        <a href="compliance.php">Compliance</a>
        <a href="cookies.php">Cookie Notice</a>
      </section>
    </div>
    <div class="footer-bar">
      <span>&copy; <?= escape(date('Y')) ?> Apex Wallets. All rights reserved.</span>
      <div class="footer-legal">
        <a href="privacy.php">Privacy Policy</a>
        <a href="terms.php">Terms of Use</a>
        <a href="compliance.php">Compliance</a>
        <a href="cookies.php">Cookie Notice</a>
      </div>
    </div>
  </footer>
</div>
</body>
</html>

<?php elseif ($layout === 'auth'): ?>
  <footer class="site-footer auth-footer">
    <div class="footer-bar">
      <span>&copy; <?= escape(date('Y')) ?> Apex Wallets. All rights reserved.</span>
    </div>
  </footer>
</div>
</body>
</html>

<?php elseif ($layout === 'account'): ?>
  <footer class="site-footer">
    <div class="footer-grid">
      <section>
        <h4>Apex Wallets</h4>
        <p>Review your security settings, manage limits, and control how you hear from us.</p>
      </section>
      <section>
        <h4>Wallet</h4>
        <a href="dashboard.php#send-panel">Send Bitcoin</a>
        <a href="dashboard.php#receive-panel">Receive Bitcoin</a>
        <a href="transactions.php">Recent activity</a>
        <a href="dashboard.php#security">Wallet status</a>
      </section>
      <section>
        <h4>Company</h4>
        <a href="about.php">About Apex Wallets</a>
        <a href="security.php">Security</a>
        <a href="fees.php">Fees</a>
        <a href="contact.php">Contact</a>
      </section>
      <section>
        <h4>Resources</h4>
        <a href="help-center.php">Help Center</a>
        <a href="faq.php">FAQ</a>
        <a href="api.php">API Access</a>
        <a href="status.php">Platform Status</a>
      </section>
      <section>
        <h4>Legal</h4>
        <a href="privacy.php">Privacy Policy</a>
        <a href="terms.php">Terms of Use</a>
        <a href="compliance.php">Compliance</a>
        <a href="cookies.php">Cookie Notice</a>
      </section>
    </div>
    <div class="footer-bar">
      <span>&copy; <?= escape(date('Y')) ?> Apex Wallets. All rights reserved.</span>
      <div class="footer-legal">
        <a href="privacy.php">Privacy Policy</a>
        <a href="terms.php">Terms of Use</a>
        <a href="compliance.php">Compliance</a>
        <a href="cookies.php">Cookie Notice</a>
      </div>
    </div>
  </footer>
</div>
</body>
</html>

<?php elseif ($layout === 'dash'): ?>
  </div><!-- /dash-page -->
  <footer class="dash-footer">
    <div class="dash-footer-inner">
      <div class="dash-footer-grid">
        <div>
          <div class="dash-footer-brand-name">Apex Wallets</div>
          <div class="dash-footer-brand-desc">The secure Bitcoin wallet with live pricing, instant transfers, and full transaction records.</div>
        </div>
        <div class="dash-footer-col">
          <div class="dash-footer-col-title">Wallet</div>
          <a href="dashboard.php#send-panel">Send Bitcoin</a>
          <a href="dashboard.php#receive-panel">Receive Bitcoin</a>
          <a href="dashboard.php#buy-panel">Buy Bitcoin</a>
          <a href="transactions.php">Recent activity</a>
          <a href="dashboard.php#security">Wallet status</a>
        </div>
        <div class="dash-footer-col">
          <div class="dash-footer-col-title">Company</div>
          <a href="about.php">About Apex Wallets</a>
          <a href="security.php">Security</a>
          <a href="fees.php">Fees</a>
          <a href="contact.php">Contact</a>
        </div>
        <div class="dash-footer-col">
          <div class="dash-footer-col-title">Resources</div>
          <a href="help-center.php">Help Center</a>
          <a href="faq.php">FAQ</a>
          <a href="status.php">Platform Status</a>
          <a href="api.php">API Access</a>
        </div>
        <div class="dash-footer-col">
          <div class="dash-footer-col-title">Legal</div>
          <a href="privacy.php">Privacy Policy</a>
          <a href="terms.php">Terms of Use</a>
          <a href="compliance.php">Compliance</a>
          <a href="cookies.php">Cookie Notice</a>
        </div>
      </div>
      <div class="dash-footer-bottom">
        <div class="dash-footer-copy">&copy; <?= escape(date('Y')) ?> Apex Wallets. All rights reserved.</div>
        <div class="dash-footer-legal">
          <a href="privacy.php">Privacy Policy</a>
          <a href="terms.php">Terms of Use</a>
          <a href="compliance.php">Compliance</a>
          <a href="cookies.php">Cookie Notice</a>
        </div>
      </div>
    </div>
  </footer>
  <script src="assets/vendor/qrcode.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>

<?php elseif ($layout === 'home'): ?>
<footer class="footer-home">
  <div class="home-container">
    <div class="footer-home-grid">
      <div>
        <div class="footer-brand-row">
          <img src="assets/media/logo-icon.png" alt="Apex Wallets logo" class="footer-brand-logo">
          <span class="footer-brand-name">Apex Wallets</span>
        </div>
        <p class="footer-brand-desc">The secure Bitcoin wallet with live pricing, instant transfers, and full transaction records.</p>
      </div>
      <div class="footer-col">
        <div class="footer-col-title">Wallet</div>
        <a href="dashboard.php">Send Bitcoin</a>
        <a href="dashboard.php">Receive Bitcoin</a>
        <a href="dashboard.php">Buy Bitcoin</a>
        <a href="dashboard.php">Transaction history</a>
        <a href="dashboard.php">Wallet status</a>
      </div>
      <div class="footer-col">
        <div class="footer-col-title">Company</div>
        <a href="about.php">About Apex</a>
        <a href="security.php">Security</a>
        <a href="fees.php">Fees</a>
        <a href="contact.php">Contact</a>
      </div>
      <div class="footer-col">
        <div class="footer-col-title">Resources</div>
        <a href="help-center.php">Help Center</a>
        <a href="faq.php">FAQ</a>
        <a href="status.php">Platform Status</a>
        <a href="api.php">API Access</a>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="footer-copy">&copy; <?= date('Y') ?> Apex Wallets. All rights reserved.</div>
      <div class="footer-legal">
        <a href="privacy.php">Privacy Policy</a>
        <a href="terms.php">Terms of Use</a>
        <a href="compliance.php">Compliance</a>
        <a href="cookies.php">Cookie Notice</a>
      </div>
    </div>
  </div>
</footer>
</body>
</html>
<?php endif; ?>
