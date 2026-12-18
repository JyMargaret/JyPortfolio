<?php
/**
 * Hero Section
 */
$heroName        = getSetting('hero_name', "Jaymie Margaret\nTuble");
$heroRole        = getSetting('hero_role', 'Web and database developer');
$heroLead        = getSetting('hero_lead', 'Computer Science student at Western Mindanao State University. I turn everyday paperwork, bookings and grade sheets into systems people can use.');
$heroCtaText     = getSetting('hero_cta_text', 'See my projects');
$heroResumeLabel = getSetting('hero_resume_label', 'Download resume');
$heroResumeFile  = getSetting('hero_resume_file', 'resume.docx');
$heroImage       = getSetting('hero_image', 'profile.png');
$heroImageAlt    = getSetting('hero_image_alt', 'Portrait of Jaymie Margaret Tuble');

$db = getDb();
$socialLinks = $db->query("SELECT * FROM social_links WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
?>
  <div class="band" id="top"><div class="wrap">
    <section class="hero">
      <div>
        <h1><?= nl2br(e($heroName)) ?></h1>
        <p class="role"><?= e($heroRole) ?></p>
        <p class="lead"><?= e($heroLead) ?></p>
        <div class="actions">
          <a class="btn primary" href="#projects"><?= e($heroCtaText) ?></a>
          <?php if ($heroResumeFile !== ''): ?>
            <a class="btn" href="<?= e(assetUrl($heroResumeFile)) ?>" download><?= e($heroResumeLabel) ?></a>
          <?php endif; ?>
          <?php foreach ($socialLinks as $social): ?>
            <a class="btn" href="<?= e($social['url']) ?>" target="_blank" rel="noopener"><?= e($social['platform']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <figure>
        <img src="<?= e(assetUrl($heroImage)) ?>" alt="<?= e($heroImageAlt) ?>" width="320" height="320">
      </figure>
    </section>
  </div></div>
