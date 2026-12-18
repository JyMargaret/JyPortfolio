<?php
/**
 * Main Site Header
 */
$siteTitle       = getSetting('site_title', 'Jaymie Margaret Tuble | Portfolio');
$siteDescription = getSetting('site_description', 'Computer Science student at Western Mindanao State University, building web applications and database systems.');
$navBrand        = getSetting('nav_brand', 'Jaymie Margaret');

$navAnchors = [
    'about'      => '#about',
    'education'  => '#education',
    'skills'     => '#skills',
    'projects'   => '#projects',
    'experience' => '#experience',
    'contact'    => '#contact',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($siteTitle) ?></title>
  <meta name="description" content="<?= e($siteDescription) ?>">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <nav class="wrap">
      <a class="brand" href="#top"><?= e($navBrand) ?></a>
      <div>
        <?php foreach ($mainSections as $sec): ?>
          <?php if (isset($navAnchors[$sec['section_key']]) && trim((string)$sec['nav_label']) !== ''): ?>
            <a href="<?= e($navAnchors[$sec['section_key']]) ?>"><?= e($sec['nav_label']) ?></a>
          <?php endif; ?>
        <?php endforeach; ?>
        <button id="theme" type="button">Light mode</button>
      </div>
    </nav>
  </header>
