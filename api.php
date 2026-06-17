<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$layout = 'public';
$title = 'Apex Wallets - API Access';
$description = 'Apex Wallets API documentation - integrate and interact programmatically with your wallet.';
$bodyClass = 'legal-shell';
$extraStyles = '.legal-shell{padding-top:0}.legal-hero{padding:64px 0 40px;text-align:center;border-bottom:1px solid var(--line)}.legal-hero h1{font-size:36px;font-weight:700;letter-spacing:-0.5px;margin:0 0 8px}.legal-hero p{color:var(--muted);font-size:.95rem;margin:0}.legal-content{padding:48px 0 64px;max-width:720px;margin:0 auto}.legal-content h2{font-size:1.25rem;font-weight:600;margin:32px 0 10px}.legal-content h2:first-child{margin-top:0}.legal-content p{color:var(--muted);line-height:1.7;font-size:.95rem;margin:0 0 14px}.legal-content ul{color:var(--muted);line-height:1.7;font-size:.95rem;padding-left:20px;margin:0 0 14px}.legal-content strong{color:var(--text)}.api-card{background:var(--surface-alt);border:1px solid var(--line);border-radius:12px;padding:16px 20px;margin:16px 0;font-family:monospace;font-size:.85rem;overflow-x:auto}.api-card code{color:var(--text)}';
require __DIR__ . '/lib/header.php';
?>
<main>
  <section class="legal-hero">
    <h1>API Access</h1>
    <p>Programmatic access to your wallet data.</p>
  </section>

  <section class="legal-content">
    <h2>API Overview</h2>
    <p>Apex Wallets provides a REST API for developers who want to interact with their wallet programmatically. The API currently supports read-only access to transaction data and market information.</p>

    <h2>Authentication</h2>
    <p>API requests require an API key passed as a Bearer token in the Authorization header.</p>

    <div class="api-card">
      <code>Authorization: Bearer YOUR_API_KEY</code>
    </div>

    <h2>Endpoints</h2>

    <h3>GET /api/v1/transactions</h3>
    <p>Returns a list of recent transactions for your wallet.</p>
    <div class="api-card">
      <code>curl -H "Authorization: Bearer YOUR_API_KEY" https://apexwallets.com/api/v1/transactions</code>
    </div>

    <h3>GET /api/v1/price</h3>
    <p>Returns the current BTC/USD exchange rate.</p>
    <div class="api-card">
      <code>curl -H "Authorization: Bearer YOUR_API_KEY" https://apexwallets.com/api/v1/price</code>
    </div>

    <h3>GET /api/v1/wallet</h3>
    <p>Returns basic wallet information including balance and address.</p>
    <div class="api-card">
      <code>curl -H "Authorization: Bearer YOUR_API_KEY" https://apexwallets.com/api/v1/wallet</code>
    </div>

    <h2>Rate Limits</h2>
    <p>API access is rate-limited to 60 requests per minute per API key. If you exceed this limit, you will receive a 429 Too Many Requests response.</p>

    <h2>Getting an API Key</h2>
    <p>API keys are available from your Account Settings page. Each key can be named and revoked independently.</p>

    <h2>Support</h2>
    <p>For API support, contact us through our <a href="contact.php">Contact page</a>.</p>
  </section>
</main>
<?php require __DIR__ . '/lib/footer.php'; ?>
