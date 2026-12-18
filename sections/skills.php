<?php
/**
 * Skills Section
 */
$skillsHeading = getSetting('skills_heading', 'What I work with.');
$db = getDb();
$skillRows = $db->query("SELECT * FROM skills WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
?>
    <section id="skills">
      <h2><?= e($skillsHeading) ?></h2>
      <dl>
        <?php foreach ($skillRows as $row): ?>
          <?php
            $tags = array_filter(array_map('trim', explode(',', $row['items'])), 'strlen');
          ?>
          <dt><?= e($row['category']) ?></dt><dd><?php foreach ($tags as $tag): ?><span><?= e($tag) ?></span><?php endforeach; ?></dd>
        <?php endforeach; ?>
      </dl>
    </section>
