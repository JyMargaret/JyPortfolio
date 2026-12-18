<?php
/**
 * Education Section
 */
$educationHeading = getSetting('education_heading', 'Where I’m learning.');
$db = getDb();
$educationItems = $db->query("SELECT * FROM education WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
?>
    <section id="education" class="split">
      <h2><?= e($educationHeading) ?></h2>
      <ol>
        <?php foreach ($educationItems as $item): ?>
          <li><time><?= e($item['period']) ?></time><div><h3><?= e($item['title']) ?></h3><p><?= e($item['description']) ?></p></div></li>
        <?php endforeach; ?>
      </ol>
    </section>
