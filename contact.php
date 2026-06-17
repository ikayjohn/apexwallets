<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$sent = false;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    if ($name === '' || $email === '' || $message === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $sent = true;
    }
}

$layout = 'public';
$title = 'Apex Wallets - Contact';
$description = 'Get in touch with the Apex Wallets team.';
$bodyClass = 'legal-shell';
$extraStyles = '.legal-shell{padding-top:0}.legal-hero{padding:64px 0 40px;text-align:center;border-bottom:1px solid var(--line)}.legal-hero h1{font-size:36px;font-weight:700;letter-spacing:-0.5px;margin:0 0 8px}.legal-hero p{color:var(--muted);font-size:.95rem;margin:0}.legal-content{padding:48px 0 64px;max-width:720px;margin:0 auto}.legal-content h2{font-size:1.25rem;font-weight:600;margin:32px 0 10px}.legal-content h2:first-child{margin-top:0}.legal-content p{color:var(--muted);line-height:1.7;font-size:.95rem;margin:0 0 14px}.contact-form{display:flex;flex-direction:column;gap:16px;margin-top:24px}.contact-form label{font-size:.85rem;font-weight:600}.contact-form input,.contact-form textarea{width:100%;padding:10px 14px;border:1px solid var(--line);border-radius:10px;font-size:.95rem;background:var(--bg);outline:none;transition:border-color .15s}.contact-form input:focus,.contact-form textarea:focus{border-color:var(--blue)}.contact-form textarea{min-height:140px;resize:vertical}.contact-form .button{align-self:flex-start}.contact-card{background:var(--surface);border:1px solid var(--line);border-radius:16px;padding:24px;margin:24px 0}.contact-card h3{font-size:1rem;font-weight:600;margin:0 0 4px}.contact-card p{margin:0;font-size:.9rem}';
require __DIR__ . '/lib/header.php';
?>
<main>
  <section class="legal-hero">
    <h1>Contact us</h1>
    <p>We'd love to hear from you.</p>
  </section>

  <section class="legal-content">
    <div class="contact-card">
      <h3>Email</h3>
      <p>support@apexwallets.com</p>
    </div>

    <div class="contact-card">
      <h3>Response time</h3>
      <p>We aim to respond within 24 hours during business days.</p>
    </div>

    <?php if ($sent): ?>
      <div class="flash flash-success">Thanks for reaching out. We'll get back to you as soon as possible.</div>
    <?php endif; ?>

    <?php if ($error !== null): ?>
      <div class="flash flash-error"><?= escape($error) ?></div>
    <?php endif; ?>

    <form class="contact-form" method="post">
      <div>
        <label for="name">Your name</label>
        <input id="name" name="name" type="text" placeholder="John Deaux" required>
      </div>
      <div>
        <label for="email">Your email</label>
        <input id="email" name="email" type="email" placeholder="you@example.com" required>
      </div>
      <div>
        <label for="message">Message</label>
        <textarea id="message" name="message" placeholder="How can we help?" required></textarea>
      </div>
      <button type="submit" class="button button-primary">Send message</button>
    </form>
  </section>
</main>
<?php require __DIR__ . '/lib/footer.php'; ?>
