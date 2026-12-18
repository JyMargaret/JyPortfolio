<?php
$pageTitle = 'Manage Projects';
require_once __DIR__ . '/admin_header.php';

$db = getDb();

if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM projects WHERE id = ?")->execute([(int)$_GET['delete']]);
    setFlash('admin', 'Project deleted successfully!');
    header('Location: projects.php');
    exit;
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id     = (int)$_GET['id'];
    if ($action === 'move_up' && moveRecordOrder($db, 'projects', $id, 'up')) {
        setFlash('admin', 'Project moved up!');
    } elseif ($action === 'move_down' && moveRecordOrder($db, 'projects', $id, 'down')) {
        setFlash('admin', 'Project moved down!');
    }
    header('Location: projects.php');
    exit;
}

$editItem = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editItem = $stmt->fetch();
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $title        = trim($_POST['title'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $language     = trim($_POST['language'] ?? 'Other') ?: 'Other';
    $techStack    = trim($_POST['tech_stack'] ?? '');
    $updatedLabel = trim($_POST['updated_label'] ?? '');
    $codeUrl      = trim($_POST['code_url'] ?? '');
    $liveUrl      = trim($_POST['live_url'] ?? '');
    $sortOrder    = (int)($_POST['sort_order'] ?? 0);
    $isActive     = isset($_POST['is_active']) ? 1 : 0;
    $imagePath    = isset($_POST['clear_image']) ? '' : trim($_POST['image_path'] ?? '');

    if (!empty($_FILES['project_image_file']['name'])) {
        $uploaded = uploadImage($_FILES['project_image_file'], 'assets/uploads/');
        if ($uploaded) {
            $imagePath = $uploaded;
        } else {
            setFlash('admin', 'Image upload failed. Please choose a valid JPG, PNG, GIF, SVG, or WebP file.', 'error');
            $redirect = !empty($_POST['project_id']) ? 'projects.php?edit=' . (int)$_POST['project_id'] : 'projects.php';
            header('Location: ' . $redirect);
            exit;
        }
    }

    if (strlen($imagePath) > 250) {
        ensureTextColumn($db, 'projects', 'image');
    }

    if (!empty($_POST['project_id'])) {
        $stmt = $db->prepare("UPDATE projects SET title = ?, description = ?, language = ?, tech_stack = ?, updated_label = ?, code_url = ?, live_url = ?, image = ?, sort_order = ?, is_active = ? WHERE id = ?");
        $stmt->execute([$title, $description, $language, $techStack, $updatedLabel, $codeUrl, $liveUrl, $imagePath, $sortOrder, $isActive, (int)$_POST['project_id']]);
        setFlash('admin', 'Project updated successfully!');
    } else {
        $stmt = $db->prepare("INSERT INTO projects (title, description, language, tech_stack, updated_label, code_url, live_url, image, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $language, $techStack, $updatedLabel, $codeUrl, $liveUrl, $imagePath, $sortOrder, $isActive]);
        setFlash('admin', 'New project added successfully!');
    }

    header('Location: projects.php');
    exit;
}

$projects = $db->query("SELECT * FROM projects ORDER BY sort_order ASC, id ASC")->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Manage Projects</h1>
        <p class="page-subtitle">Add, edit, filter-tag, or reorder projects displayed in the portfolio grid.</p>
    </div>
    <?php if ($editItem): ?>
        <a href="projects.php" class="btn btn-secondary">+ Add New Project Instead</a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-title"><?= $editItem ? 'Edit Project: ' . e($editItem['title']) : 'Add New Project' ?></div>

    <form action="projects.php" method="POST" enctype="multipart/form-data">
        <?php if ($editItem): ?>
            <input type="hidden" name="project_id" value="<?= (int)$editItem['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label for="title">Project Title</label>
                <input type="text" id="title" name="title" class="form-control" placeholder="e.g. SmartWash Car Wash Management System" value="<?= e($editItem['title'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="language">Filter Language Tag</label>
                <input type="text" id="language" name="language" class="form-control" placeholder="e.g. PHP, Python, JavaScript" value="<?= e($editItem['language'] ?? 'PHP') ?>" required>
            </div>

            <div class="form-group">
                <label for="tech_stack">Tech Stack Label</label>
                <input type="text" id="tech_stack" name="tech_stack" class="form-control" placeholder="e.g. PHP (Laravel), MySQL" value="<?= e($editItem['tech_stack'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="updated_label">Updated Date Label</label>
                <input type="text" id="updated_label" name="updated_label" class="form-control" placeholder="e.g. Mar 2026" value="<?= e($editItem['updated_label'] ?? date('M Y')) ?>">
            </div>

            <div class="form-group">
                <label for="code_url">Repository / Code URL</label>
                <input type="url" id="code_url" name="code_url" class="form-control" placeholder="https://github.com/..." value="<?= e($editItem['code_url'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="live_url">Live Demo URL (optional)</label>
                <input type="url" id="live_url" name="live_url" class="form-control" placeholder="https://..." value="<?= e($editItem['live_url'] ?? '') ?>">
            </div>

            <div class="form-group full-width">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Brief summary of the system and features..." required><?= e($editItem['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="project_image_file">Optional Cover Image (leave empty for monogram cover)</label>
                <input type="file" id="project_image_file" name="project_image_file" class="form-control" accept="image/*">
                <input type="hidden" name="image_path" value="<?= e($editItem['image'] ?? '') ?>">
                <div class="file-preview">
                    <?php if (!empty($editItem['image'])): ?>
                        <img src="<?= e(assetUrl($editItem['image'], '../')) ?>" alt="Preview" class="preview-thumb">
                    <?php endif; ?>
                    <span style="font-size: 0.84rem; color: var(--text-secondary);">
                        <?= !empty($editItem['image']) ? 'Custom cover image set.' : 'Using monogram initials cover (default UI).' ?>
                    </span>
                </div>
                <?php if (!empty($editItem['image'])): ?>
                    <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; margin-top: 8px;">
                        <input type="checkbox" name="clear_image" value="1">
                        <span>Remove custom image and use monogram cover</span>
                    </label>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="sort_order">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="<?= (int)($editItem['sort_order'] ?? (count($projects) + 1)) ?>">
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; margin-top: 16px;">
                    <input type="checkbox" name="is_active" value="1" <?= (!$editItem || $editItem['is_active']) ? 'checked' : '' ?>>
                    <span>Display this project on portfolio</span>
                </label>
            </div>
        </div>

        <div>
            <button type="submit" class="btn btn-primary"><?= $editItem ? 'Update Project' : 'Add Project' ?></button>
            <?php if ($editItem): ?>
                <a href="projects.php" class="btn btn-secondary" style="margin-left: 10px;">Cancel Edit</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-title">Projects List (Arrangeable)</div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Title &amp; Description</th>
                    <th>Language</th>
                    <th>Links</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $p): ?>
                    <tr>
                        <td style="text-align: center; font-weight: 600;"><?= (int)$p['sort_order'] ?></td>
                        <td>
                            <strong><?= e($p['title']) ?></strong>
                            <p style="font-size: 0.83rem; color: var(--text-secondary); margin-top: 3px;"><?= e($p['description']) ?></p>
                        </td>
                        <td><span class="pill-tag"><?= e($p['language']) ?></span></td>
                        <td style="font-size: 0.84rem;">
                            <?php if (!empty($p['code_url'])): ?>
                                <a href="<?= e($p['code_url']) ?>" target="_blank" style="color: var(--primary); text-decoration: none;">View code</a>
                            <?php endif; ?>
                            <?php if (!empty($p['live_url'])): ?>
                                <br><a href="<?= e($p['live_url']) ?>" target="_blank" style="color: var(--primary); text-decoration: none;">Live demo</a>
                            <?php endif; ?>
                        </td>
                        <td><?= $p['is_active'] ? '<span class="badge badge-active">Active</span>' : '<span class="badge badge-inactive">Hidden</span>' ?></td>
                        <td style="text-align: right;">
                            <div class="order-controls">
                                <a href="projects.php?action=move_up&id=<?= (int)$p['id'] ?>" class="order-btn" title="Move Up">▲</a>
                                <a href="projects.php?action=move_down&id=<?= (int)$p['id'] ?>" class="order-btn" title="Move Down">▼</a>
                                <a href="projects.php?edit=<?= (int)$p['id'] ?>" class="btn btn-secondary btn-sm" style="margin-left: 6px;">Edit</a>
                                <a href="projects.php?delete=<?= (int)$p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('Delete this project?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
