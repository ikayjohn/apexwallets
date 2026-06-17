<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$layout = 'public';
$title = 'Apex Wallets - Cookie Notice';
$description = 'Apex Wallets Cookie Notice - how we use cookies and similar technologies.';
$bodyClass = 'legal-shell';
$extraStyles = '.legal-shell{padding-top:0}.legal-hero{padding:64px 0 40px;text-align:center;border-bottom:1px solid var(--line)}.legal-hero h1{font-size:36px;font-weight:700;letter-spacing:-0.5px;margin:0 0 8px}.legal-hero p{color:var(--muted);font-size:.95rem;margin:0}.legal-content{padding:48px 0 64px;max-width:720px;margin:0 auto}.legal-content h2{font-size:1.25rem;font-weight:600;margin:32px 0 10px}.legal-content h2:first-child{margin-top:0}.legal-content p{color:var(--muted);line-height:1.7;font-size:.95rem;margin:0 0 14px}.legal-content ul{color:var(--muted);line-height:1.7;font-size:.95rem;padding-left:20px;margin:0 0 14px}.legal-content strong{color:var(--text)}.legal-content .updated{font-size:.85rem;color:var(--muted);margin-bottom:32px}.legal-content table{width:100%;border-collapse:collapse;margin:0 0 14px;font-size:.9rem}.legal-content th,.legal-content td{border:1px solid var(--line);padding:10px 14px;text-align:left}.legal-content th{background:var(--surface-alt);font-weight:600}.legal-content td{color:var(--muted)}';
require __DIR__ . '/lib/header.php';
?>
<main>
  <section class="legal-hero">
    <h1>Cookie Notice</h1>
    <p>How Apex Wallets uses cookies and similar technologies.</p>
  </section>

  <div class="legal-content">
    <p class="updated">Last updated: June 2026</p>

    <h2>What are cookies?</h2>
    <p>Cookies are small text files stored on your device by your web browser. They help websites remember your preferences and enable core functionality.</p>

    <h2>Cookies we use</h2>
    <p>Apex uses only essential cookies required for platform operation and security. We do not use tracking cookies, advertising cookies, or third-party analytics cookies.</p>

    <table>
      <thead>
        <tr>
          <th>Cookie</th>
          <th>Purpose</th>
          <th>Duration</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><strong>session</strong></td>
          <td>Maintains your login session and authenticates requests</td>
          <td>Session (deleted on browser close)</td>
        </tr>
        <tr>
          <td><strong>csrf_token</strong></td>
          <td>Prevents cross-site request forgery attacks</td>
          <td>Session (deleted on browser close)</td>
        </tr>
        <tr>
          <td><strong>preferences</strong></td>
          <td>Stores your UI preferences (e.g., balance visibility)</td>
          <td>30 days</td>
        </tr>
      </tbody>
    </table>

    <h2>Managing cookies</h2>
    <p>Most browsers allow you to control cookies through browser settings. However, disabling essential cookies will prevent Apex from functioning correctly. You can configure cookie preferences in your browser's privacy settings:</p>
    <ul>
      <li>Chrome: Settings &gt; Privacy and security &gt; Cookies</li>
      <li>Firefox: Preferences &gt; Privacy &amp; Security &gt; Cookies</li>
      <li>Safari: Preferences &gt; Privacy &gt; Cookies</li>
      <li>Edge: Settings &gt; Cookies and site permissions</li>
    </ul>

    <h2>Local storage</h2>
    <p>In addition to cookies, Apex uses browser local storage to cache certain UI data for improved performance. This data never includes private keys or sensitive wallet information and is never shared with third parties.</p>

    <h2>Changes to this notice</h2>
    <p>We may update this Cookie Notice occasionally. Changes will be posted on this page with an updated revision date.</p>

    <h2>Contact</h2>
    <p>For questions about our use of cookies, contact us through our <a href="contact.php">Contact</a> page or review our <a href="privacy.php">Privacy Policy</a>.</p>
  </div>
</main>
<?php require __DIR__ . '/lib/footer.php'; ?>
