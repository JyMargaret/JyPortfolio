<?php
$pageTitle = 'Manage Hero Links';
require_once __DIR__ . '/admin_header.php';

$db = getDb();

if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM social_links WHERE id = ?")->execute([(int)$_GET['delete']]);
    setFlash('admin', 'Link deleted successfully!');
    header('Location: social.php');
    exit;
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id     = (int)$_GET['id'];
    if ($action === 'move_up' && moveRecordOrder($db, 'social_links', $id, 'up')) {
        setFlash('admin', 'Link moved up!');
    } elseif ($action === 'move_down' && moveRecordOrder($db, 'social_links', $id, 'down')) {
        setFlash('admin', 'Link moved down!');
    }
    header('Location: social.php');
    exit;
}

$editItem = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM social_links WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editItem = $stmt->fetch();
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $platform  = trim($_POST['platform'] ?? '');
    $url       = trim($_POST['url'] ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $isActive  = isset($_POST['is_active']) ? 1 : 0;

    if (!empty($_POST['link_id'])) {
        $stmt = $db->prepare("UPDATE social_links SET platform = ?, url = ?, sort_order = ?, is_active = ? WHERE id = ?");
        $stmt->execute([$platform, $url, $sortOrder, $isActive, (int)$_POST['link_id']]);
        setFlash('admin', 'Link updated successfully!');
    } else {
        $stmt = $db->prepare("INSERT INTO social_links (platform, url, sort_order, is_active) VALUES (?, ?, ?, ?)");
        $stmt->execute([$platform, $url, $sortOrder, $isActive]);
        setFlash('admin', 'New link added successfully!');
    }

    header('Location: social.php');
    exit;
}

$links = $db->query("SELECT * FROM social_links ORDER BY sort_order ASC, id ASC")->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Manage Hero Social Links</h1>
        <p class="page-subtitle">Add, edit, or reorder the social link buttons shown in your hero section (GitHub, LinkedIn, etc.).</p>
    </div>
    <?php if ($editItem): ?>
        <a href="social.php" class="btn btn-secondary">+ Add New Link Instead</a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-title"><?= $editItem ? 'Edit Link: ' . e($editItem['platform']) : 'Add New Social Link' ?></div>

    <form action="social.php" method="POST">
        <?php if ($editItem): ?>
            <input type="hidden" name="link_id" value="<?= (int)$editItem['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label for="platform">Button Label / Platform</label>
                <input type="text" id="platform" name="platform" class="form-control" placeholder="e.g. GitHub, LinkedIn" value="<?= e($editItem['platform'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="url">Profile URL</label>
                <input type="url" id="url" name="url" class="form-control" placeholder="https://..." value="<?= e($editItem['url'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="sort_order">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="<?= (int)($editItem['sort_order'] ?? (count($links) + 1)) ?>">
            </div>

            <div class="form-group">
                <label style="margin-bottom: 12px;">Visibility Status</label>
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" <?= (!$editItem || $editItem['is_active']) ? 'checked' : '' ?>>
                    <span>Display this button in Hero</span>
                </label>
            </div>
        </div>

        <div>
            <button type="submit" class="btn btn-primary"><?= $editItem ? 'Update Link' : 'Add Link' ?></button>
            <?php if ($editItem): ?>
                <a href="social.php" class="btn btn-secondary" style="margin-left: 10px;">Cancel Edit</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-title">Hero Links List (Arrangable)</div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Label</th>
                    <th>URL</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($links as $l): ?>
                    <tr>
                        <td style="text-align: center; font-weight: 600;"><?= (int)$l['sort_order'] ?></td>
                        <td><strong><?= e($l['platform']) ?></strong></td>
                        <td><a href="<?= e($l['url']) ?>" target="_blank" style="color: var(--primary); text-decoration: none;"><?= e($l['url']) ?></a></td>
                        <td><?= $l['is_active'] ? '<span class="badge badge-active">Active</span>' : '<span class="badge badge-inactive">Hidden</span>' ?></td>
                        <td style="text-align: right;">
                            <div class="order-controls">
                                <a href="social.php?action=move_up&id=<?= (int)$l['id'] ?>" class="order-btn" title="Move Up">▲</a>
                                <a href="social.php?action=move_down&id=<?= (int)$l['id'] ?>" class="order-btn" title="Move Down">▼</a>
                                <a href="social.php?edit=<?= (int)$l['id'] ?>" class="btn btn-secondary btn-sm" style="margin-left: 6px;">Edit</a>
                                <a href="social.php?delete=<?= (int)$l['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('Delete this social link?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
