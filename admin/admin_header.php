<?php
ob_start();
/**
 * Admin Shared Header & Sidebar (No Login Required)
 */
require_once __DIR__ . '/auth_check.php';

$currentPage = basename($_SERVER['PHP_SELF']);
$db = getDb();

$unreadCount = 0;
try {
    $unreadStmt = $db->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0");
    $unreadCount = (int)$unreadStmt->fetchColumn();
} catch (Exception $e) {}

$heroImage = getSetting('hero_image', 'profile.png');
$navBrand  = getSetting('nav_brand', 'Jaymie Margaret');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' - Portfolio Manager' : 'Portfolio Manager' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <img src="<?= e(assetUrl($heroImage, '../')) ?>" alt="Profile" class="sidebar-logo" onerror="this.src='../profile.png'">
            <div class="sidebar-title">
                <?= e($navBrand) ?>
                <span>Content Manager</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-category">Main</div>
            <a href="index.php" class="nav-item <?= $currentPage === 'index.php' ? 'active' : '' ?>">
                <span>Dashboard</span>
            </a>
            <a href="settings.php" class="nav-item <?= $currentPage === 'settings.php' ? 'active' : '' ?>">
                <span>Site &amp; Profile</span>
            </a>
            <a href="sections.php" class="nav-item <?= $currentPage === 'sections.php' ? 'active' : '' ?>">
                <span>Arrange Sections</span>
            </a>

            <div class="nav-category">Portfolio Content</div>
            <a href="skills.php" class="nav-item <?= $currentPage === 'skills.php' ? 'active' : '' ?>">
                <span>Skills</span>
            </a>
            <a href="education.php" class="nav-item <?= $currentPage === 'education.php' ? 'active' : '' ?>">
                <span>Education</span>
            </a>
            <a href="experience.php" class="nav-item <?= $currentPage === 'experience.php' ? 'active' : '' ?>">
                <span>Experience</span>
            </a>
            <a href="projects.php" class="nav-item <?= $currentPage === 'projects.php' ? 'active' : '' ?>">
                <span>Projects</span>
            </a>
            <a href="social.php" class="nav-item <?= $currentPage === 'social.php' ? 'active' : '' ?>">
                <span>Hero Links</span>
            </a>

            <div class="nav-category">Inquiries</div>
            <a href="messages.php" class="nav-item <?= $currentPage === 'messages.php' ? 'active' : '' ?>">
                <span>Messages</span>
                <?php if ($unreadCount > 0): ?>
                    <span class="nav-badge"><?= $unreadCount ?></span>
                <?php endif; ?>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="../index.php" target="_blank" class="btn-view-site" style="justify-content: center;">
                <span>View Live Site</span> ↗
            </a>
            <a href="logout.php" class="btn-view-site" style="justify-content: center;">
                <span>Sign Out</span>
            </a>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <span style="font-weight: 600; color: var(--text-secondary);">Portfolio Manager &bull; <span style="color: var(--primary);">Signed in as <?= e($adminUsername) ?></span></span>
            </div>
            <div class="topbar-right">
                <a href="../api.php?resource=all" target="_blank" class="btn-view-site">JSON API ↗</a>
                <a href="../index.php" target="_blank" class="btn-view-site">View Live Site ↗</a>
                <a href="logout.php" class="btn-view-site">Sign Out</a>
            </div>
        </header>

        <div class="admin-container">
            <?php
                $adminFlash = getFlash('admin');
                if ($adminFlash):
            ?>
                <div class="alert alert-<?= $adminFlash['type'] === 'error' ? 'danger' : 'success' ?>">
                    <span><?= e($adminFlash['message']) ?></span>
                </div>
            <?php endif; ?>
