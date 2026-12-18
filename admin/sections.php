<?php
$pageTitle = 'Arrange & Manage Sections';
require_once __DIR__ . '/admin_header.php';

$db = getDb();

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id     = (int)$_GET['id'];

    if ($action === 'move_up') {
        if (moveRecordOrder($db, 'portfolio_sections', $id, 'up')) {
            setFlash('admin', 'Section moved up!');
        }
    } elseif ($action === 'move_down') {
        if (moveRecordOrder($db, 'portfolio_sections', $id, 'down')) {
            setFlash('admin', 'Section moved down!');
        }
    } elseif ($action === 'toggle') {
        $stmt = $db->prepare("UPDATE portfolio_sections SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('admin', 'Section visibility updated!');
    }

    header('Location: sections.php');
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['update_sections'])) {
    $titles    = $_POST['title'] ?? [];
    $navLabels = $_POST['nav_label'] ?? [];
    $orders    = $_POST['sort_order'] ?? [];
    $actives   = $_POST['is_active'] ?? [];

    $updateStmt = $db->prepare("UPDATE portfolio_sections SET title = ?, nav_label = ?, sort_order = ?, is_active = ? WHERE id = ?");

    foreach ($orders as $secId => $orderVal) {
        $secId     = (int)$secId;
        $titleVal  = trim($titles[$secId] ?? '');
        $navVal    = trim($navLabels[$secId] ?? '');
        $orderInt  = (int)$orderVal;
        $activeVal = isset($actives[$secId]) ? 1 : 0;

        $updateStmt->execute([$titleVal, $navVal, $orderInt, $activeVal, $secId]);
    }

    setFlash('admin', 'Sections updated and reordered successfully!');
    header('Location: sections.php');
    exit;
}

$sections = $db->query("SELECT * FROM portfolio_sections ORDER BY sort_order ASC, id ASC")->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Arrange &amp; Toggle Portfolio Sections</h1>
        <p class="page-subtitle">Reorder sections on your homepage, update top nav labels, or hide sections.</p>
    </div>
</div>

<div class="card">
    <div class="card-title">Homepage Section Layout</div>

    <form action="sections.php" method="POST">
        <input type="hidden" name="update_sections" value="1">

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Order</th>
                        <th>Section Key</th>
                        <th>Admin Label</th>
                        <th>Top Nav Label</th>
                        <th>Visible</th>
                        <th style="text-align: right;">Move / Arrange</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sections as $sec): ?>
                        <tr>
                            <td>
                                <input type="number" name="sort_order[<?= (int)$sec['id'] ?>]" value="<?= (int)$sec['sort_order'] ?>" class="form-control" style="width: 70px; padding: 6px 8px; text-align: center;">
                            </td>
                            <td><code><?= e($sec['section_key']) ?></code></td>
                            <td>
                                <input type="text" name="title[<?= (int)$sec['id'] ?>]" value="<?= e($sec['title']) ?>" class="form-control" style="max-width: 220px; padding: 6px 10px;">
                            </td>
                            <td>
                                <input type="text" name="nav_label[<?= (int)$sec['id'] ?>]" value="<?= e($sec['nav_label']) ?>" class="form-control" style="max-width: 150px; padding: 6px 10px;" placeholder="<?= $sec['section_key'] === 'hero' ? '(none)' : 'Nav text' ?>">
                            </td>
                            <td>
                                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; margin: 0;">
                                    <input type="checkbox" name="is_active[<?= (int)$sec['id'] ?>]" value="1" <?= $sec['is_active'] ? 'checked' : '' ?>>
                                    <span><?= $sec['is_active'] ? '<span class="badge badge-active">Visible</span>' : '<span class="badge badge-inactive">Hidden</span>' ?></span>
                                </label>
                            </td>
                            <td style="text-align: right;">
                                <div class="order-controls">
                                    <a href="sections.php?action=move_up&id=<?= (int)$sec['id'] ?>" class="order-btn" title="Move Up">▲</a>
                                    <a href="sections.php?action=move_down&id=<?= (int)$sec['id'] ?>" class="order-btn" title="Move Down">▼</a>
                                    <a href="sections.php?action=toggle&id=<?= (int)$sec['id'] ?>" class="btn btn-secondary btn-sm" style="margin-left: 8px;">
                                        <?= $sec['is_active'] ? 'Hide' : 'Show' ?>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 24px;">
            <button type="submit" class="btn btn-primary">Save Section Arrangement</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
