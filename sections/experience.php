<?php
/**
 * Experience Section
 */
$experienceHeading = getSetting('experience_heading', 'Beyond the code.');
$db = getDb();
$experienceItems = $db->query("SELECT * FROM experience WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
?>
    <section id="experience">
      <h2><?= e($experienceHeading) ?></h2>
      <ol>
        <?php foreach ($experienceItems as $item): ?>
          <li><time><?= e($item['period']) ?></time><div><h3><?= e($item['title']) ?></h3><p><?= e($item['description']) ?></p></div></li>
        <?php endforeach; ?>
      </ol>
    </section>
