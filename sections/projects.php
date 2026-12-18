<?php
/**
 * Projects Section
 */
$projectsHeading = getSetting('projects_heading', 'Things I’ve built.');
$db = getDb();
$projects = $db->query("SELECT * FROM projects WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
?>
    <section id="projects">
      <h2><?= e($projectsHeading) ?></h2>
      <div id="filters" aria-label="Filter projects by language"></div>
      <p id="status" role="status"<?= count($projects) > 0 ? ' hidden' : '' ?>><?= count($projects) === 0 ? 'No public projects yet.' : '' ?></p>
      <div id="project-list">
        <?php foreach ($projects as $project): ?>
          <?php
            $lang = trim($project['language'] ?? '') ?: 'Other';
            $hasImage = trim((string)($project['image'] ?? '')) !== '';
          ?>
          <article class="project" data-lang="<?= e($lang) ?>">
            <div class="cover<?= $hasImage ? ' has-image' : '' ?>" aria-hidden="true">
              <?php if ($hasImage): ?>
                <img src="<?= e(assetUrl($project['image'])) ?>" alt="<?= e($project['title']) ?>">
              <?php else: ?>
                <?= e(projectInitials($project['title'])) ?>
              <?php endif; ?>
            </div>
            <h3><?= e($project['title']) ?></h3>
            <p><?= e($project['description']) ?></p>
            <div class="meta">
              <?php if (trim((string)($project['tech_stack'] ?? '')) !== ''): ?>
                <span><?= e($project['tech_stack']) ?></span>
              <?php endif; ?>
              <?php if (trim((string)($project['updated_label'] ?? '')) !== ''): ?>
                <span>Updated <?= e($project['updated_label']) ?></span>
              <?php endif; ?>
              <?php if (trim((string)($project['code_url'] ?? '')) !== ''): ?>
                <a href="<?= e($project['code_url']) ?>" target="_blank" rel="noopener">View code</a>
              <?php endif; ?>
              <?php if (preg_match('/^https?:\/\//i', (string)($project['live_url'] ?? ''))): ?>
                <a href="<?= e($project['live_url']) ?>" target="_blank" rel="noopener">Live demo</a>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
