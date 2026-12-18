<?php
/**
 * About Section
 */
$aboutHeading = getSetting('about_heading', 'From problem to working system.');
$aboutBio     = getSetting('about_bio', "I’m a BSCS student based in Zamboanga City who enjoys solving problems with clean code and careful database design.\n\nMy projects so far cover car wash operations, academic grading and life expectancy prediction.");
$paragraphs   = preg_split('/\r?\n\s*\r?\n/', trim($aboutBio));
?>
    <section id="about" class="split">
      <h2><?= e($aboutHeading) ?></h2>
      <div>
        <?php foreach ($paragraphs as $para): ?>
          <?php if (trim($para) !== ''): ?>
            <p><?= nl2br(e(trim($para))) ?></p>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </section>
