<?php
$pageTitle = 'Manage Experience';
require_once __DIR__ . '/admin_header.php';

$db = getDb();

if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM experience WHERE id = ?")->execute([(int)$_GET['delete']]);
    setFlash('admin', 'Experience entry deleted successfully!');
    header('Location: experience.php');
    exit;
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id     = (int)$_GET['id'];
    if ($action === 'move_up' && moveRecordOrder($db, 'experience', $id, 'up')) {
        setFlash('admin', 'Experience entry moved up!');
    } elseif ($action === 'move_down' && moveRecordOrder($db, 'experience', $id, 'down')) {
        setFlash('admin', 'Experience entry moved down!');
    }
    header('Location: experience.php');
    exit;
}

$editItem = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM experience WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editItem = $stmt->fetch();
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $period      = trim($_POST['period'] ?? '');
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $sortOrder   = (int)($_POST['sort_order'] ?? 0);
    $isActive    = isset($_POST['is_active']) ? 1 : 0;

    if (!empty($_POST['entry_id'])) {
        $stmt = $db->prepare("UPDATE experience SET period = ?, title = ?, description = ?, sort_order = ?, is_active = ? WHERE id = ?");
        $stmt->execute([$period, $title, $description, $sortOrder, $isActive, (int)$_POST['entry_id']]);
        setFlash('admin', 'Experience entry updated successfully!');
    } else {
        $stmt = $db->prepare("INSERT INTO experience (period, title, description, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$period, $title, $description, $sortOrder, $isActive]);
        setFlash('admin', 'New experience entry added successfully!');
    }

    header('Location: experience.php');
    exit;
}

$entries = $db->query("SELECT * FROM experience ORDER BY sort_order ASC, id ASC")->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Manage Experience</h1>
        <p class="page-subtitle">Add, edit, or reorder internships, leadership roles, and community work.</p>
    </div>
    <?php if ($editItem): ?>
        <a href="experience.php" class="btn btn-secondary">+ Add New Experience Instead</a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-title"><?= $editItem ? 'Edit Entry: ' . e($editItem['title']) : 'Add Experience Entry' ?></div>

    <form action="experience.php" method="POST">
        <?php if ($editItem): ?>
            <input type="hidden" name="entry_id" value="<?= (int)$editItem['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label for="period">Period / Dates</label>
                <input type="text" id="period" name="period" class="form-control" placeholder="e.g. 2024 – 2026, Feb 2024" value="<?= e($editItem['period'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="title">Role &amp; Organization</label>
                <input type="text" id="title" name="title" class="form-control" placeholder="e.g. Intern, Southern City Colleges" value="<?= e($editItem['title'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="sort_order">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="<?= (int)($editItem['sort_order'] ?? (count($entries) + 1)) ?>">
            </div>

            <div class="form-group">
                <label style="margin-bottom: 12px;">Visibility Status</label>
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" <?= (!$editItem || $editItem['is_active']) ? 'checked' : '' ?>>
                    <span>Display on portfolio</span>
                </label>
            </div>

            <div class="form-group full-width">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Brief summary of responsibilities and outcomes..." required><?= e($editItem['description'] ?? '') ?></textarea>
            </div>
        </div>

        <div>
            <button type="submit" class="btn btn-primary"><?= $editItem ? 'Update Entry' : 'Add Experience Entry' ?></button>
            <?php if ($editItem): ?>
                <a href="experience.php" class="btn btn-secondary" style="margin-left: 10px;">Cancel Edit</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-title">Experience Timeline Entries (Arrangable)</div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Period</th>
                    <th>Role &amp; Description</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($entries as $item): ?>
                    <tr>
                        <td style="text-align: center; font-weight: 600;"><?= (int)$item['sort_order'] ?></td>
                        <td><strong style="color: var(--primary);"><?= e($item['period']) ?></strong></td>
                        <td>
                            <strong><?= e($item['title']) ?></strong>
                            <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 3px;"><?= e($item['description']) ?></p>
                        </td>
                        <td><?= $item['is_active'] ? '<span class="badge badge-active">Active</span>' : '<span class="badge badge-inactive">Hidden</span>' ?></td>
                        <td style="text-align: right;">
                            <div class="order-controls">
                                <a href="experience.php?action=move_up&id=<?= (int)$item['id'] ?>" class="order-btn" title="Move Up">▲</a>
                                <a href="experience.php?action=move_down&id=<?= (int)$item['id'] ?>" class="order-btn" title="Move Down">▼</a>
                                <a href="experience.php?edit=<?= (int)$item['id'] ?>" class="btn btn-secondary btn-sm" style="margin-left: 6px;">Edit</a>
                                <a href="experience.php?delete=<?= (int)$item['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('Delete this experience entry?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
