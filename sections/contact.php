<?php
/**
 * Contact Section
 */
$contactHeading = getSetting('contact_heading', 'Let’s work together.');
$contactText    = getSetting('contact_text', 'I’m open to internship and OJT opportunities. Email me at');
$contactEmail   = getSetting('contact_email', 'jaymiemargaret21@gmail.com');
$flash          = getFlash('contact');
?>
    <section id="contact">
      <h2><?= e($contactHeading) ?></h2>
      <p><?= e($contactText) ?> <a href="mailto:<?= e($contactEmail) ?>"><?= e($contactEmail) ?></a>.</p>

      <?php if ($flash): ?>
        <div class="form-feedback <?= e($flash['type']) ?>" role="status">
          <?= e($flash['message']) ?>
        </div>
      <?php endif; ?>

      <form class="contact-form" action="index.php#contact" method="post">
        <input type="hidden" name="action" value="send_contact_message">
        <div class="contact-grid">
          <div class="field">
            <label for="contact_name">Name</label>
            <input type="text" id="contact_name" name="name" placeholder="Your name" required>
          </div>
          <div class="field">
            <label for="contact_email">Email</label>
            <input type="email" id="contact_email" name="email" placeholder="you@example.com" required>
          </div>
        </div>
        <div class="field">
          <label for="contact_message">Message</label>
          <textarea id="contact_message" name="message" rows="3" placeholder="Tell me about your project or opportunity..." required></textarea>
        </div>
        <button type="submit" class="btn primary">Send message</button>
      </form>
    </section>
