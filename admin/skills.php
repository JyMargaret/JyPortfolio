<?php
$pageTitle = 'Manage Skills';
require_once __DIR__ . '/admin_header.php';

$db = getDb();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM skills WHERE id = ?")->execute([$id]);
    setFlash('admin', 'Skill category deleted successfully!');
    header('Location: skills.php');
    exit;
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id     = (int)$_GET['id'];
    if ($action === 'move_up' && moveRecordOrder($db, 'skills', $id, 'up')) {
        setFlash('admin', 'Skill category moved up!');
    } elseif ($action === 'move_down' && moveRecordOrder($db, 'skills', $id, 'down')) {
        setFlash('admin', 'Skill category moved down!');
    }
    header('Location: skills.php');
    exit;
}

$editItem = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editItem = $stmt->fetch();
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $category  = trim($_POST['category'] ?? '');
    $items     = trim($_POST['items'] ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $isActive  = isset($_POST['is_active']) ? 1 : 0;

    if (!empty($_POST['skill_id'])) {
        $stmt = $db->prepare("UPDATE skills SET category = ?, items = ?, sort_order = ?, is_active = ? WHERE id = ?");
        $stmt->execute([$category, $items, $sortOrder, $isActive, (int)$_POST['skill_id']]);
        setFlash('admin', 'Skill category updated successfully!');
    } else {
        $stmt = $db->prepare("INSERT INTO skills (category, items, sort_order, is_active) VALUES (?, ?, ?, ?)");
        $stmt->execute([$category, $items, $sortOrder, $isActive]);
        setFlash('admin', 'New skill category added successfully!');
    }

    header('Location: skills.php');
    exit;
}

$skills = $db->query("SELECT * FROM skills ORDER BY sort_order ASC, id ASC")->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Manage Skills &amp; Tools</h1>
        <p class="page-subtitle">Add, edit, or reorder your skill categories and comma-separated tags.</p>
    </div>
    <?php if ($editItem): ?>
        <a href="skills.php" class="btn btn-secondary">+ Add New Category Instead</a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-title"><?= $editItem ? 'Edit Category: ' . e($editItem['category']) : 'Add Skill Category' ?></div>

    <form action="skills.php" method="POST">
        <?php if ($editItem): ?>
            <input type="hidden" name="skill_id" value="<?= (int)$editItem['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label for="category">Category Name</label>
                <input type="text" id="category" name="category" class="form-control" placeholder="e.g. Languages, Web, Databases" value="<?= e($editItem['category'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="sort_order">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="<?= (int)($editItem['sort_order'] ?? (count($skills) + 1)) ?>">
            </div>

            <div class="form-group full-width">
                <label for="items">Skills / Tools (comma-separated)</label>
                <input type="text" id="items" name="items" class="form-control" placeholder="e.g. PHP, Java, C++, JavaScript, Kotlin" value="<?= e($editItem['items'] ?? '') ?>" required>
            </div>

            <div class="form-group full-width">
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" <?= (!$editItem || $editItem['is_active']) ? 'checked' : '' ?>>
                    <span>Display this category on portfolio</span>
                </label>
            </div>
        </div>

        <div>
            <button type="submit" class="btn btn-primary"><?= $editItem ? 'Update Category' : 'Add Skill Category' ?></button>
            <?php if ($editItem): ?>
                <a href="skills.php" class="btn btn-secondary" style="margin-left: 10px;">Cancel Edit</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-title">Current Skill Categories (Arrangable)</div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Category</th>
                    <th>Items</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($skills as $s): ?>
                    <?php $tags = array_filter(array_map('trim', explode(',', $s['items'])), 'strlen'); ?>
                    <tr>
                        <td style="text-align: center; font-weight: 600;"><?= (int)$s['sort_order'] ?></td>
                        <td><strong><?= e($s['category']) ?></strong></td>
                        <td>
                            <div class="pill-list">
                                <?php foreach ($tags as $tag): ?>
                                    <span class="pill-tag"><?= e($tag) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </td>
                        <td><?= $s['is_active'] ? '<span class="badge badge-active">Active</span>' : '<span class="badge badge-inactive">Hidden</span>' ?></td>
                        <td style="text-align: right;">
                            <div class="order-controls">
                                <a href="skills.php?action=move_up&id=<?= (int)$s['id'] ?>" class="order-btn" title="Move Up">▲</a>
                                <a href="skills.php?action=move_down&id=<?= (int)$s['id'] ?>" class="order-btn" title="Move Down">▼</a>
                                <a href="skills.php?edit=<?= (int)$s['id'] ?>" class="btn btn-secondary btn-sm" style="margin-left: 6px;">Edit</a>
                                <a href="skills.php?delete=<?= (int)$s['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('Delete this skill category?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
