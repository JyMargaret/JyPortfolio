<?php
$pageTitle = 'Messages Inbox';
require_once __DIR__ . '/admin_header.php';

$db = getDb();

if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM contact_messages WHERE id = ?")->execute([(int)$_GET['delete']]);
    setFlash('admin', 'Message deleted successfully!');
    header('Location: messages.php');
    exit;
}

if (isset($_GET['toggle_read'])) {
    $db->prepare("UPDATE contact_messages SET is_read = CASE WHEN is_read = 1 THEN 0 ELSE 1 END WHERE id = ?")->execute([(int)$_GET['toggle_read']]);
    header('Location: messages.php');
    exit;
}

$viewMsg = null;
if (isset($_GET['view'])) {
    $viewId = (int)$_GET['view'];
    $stmt = $db->prepare("SELECT * FROM contact_messages WHERE id = ?");
    $stmt->execute([$viewId]);
    $viewMsg = $stmt->fetch();
    if ($viewMsg && $viewMsg['is_read'] == 0) {
        $db->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?")->execute([$viewId]);
        $viewMsg['is_read'] = 1;
    }
}

$messages = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Contact Messages Inbox</h1>
        <p class="page-subtitle">Messages submitted through the Contact form on your portfolio.</p>
    </div>
</div>

<?php if ($viewMsg): ?>
    <div class="card" style="border-left: 4px solid var(--primary);">
        <div class="card-title" style="margin-bottom: 8px;">
            <span>Message from <?= e($viewMsg['name']) ?></span>
            <a href="messages.php" class="btn btn-secondary btn-sm">← Back to Inbox</a>
        </div>
        <div style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 18px;">
            <strong>Email:</strong> <a href="mailto:<?= e($viewMsg['email']) ?>" style="color: var(--primary); text-decoration: none;"><?= e($viewMsg['email']) ?></a> &bull;
            <strong>Sent:</strong> <?= date('F j, Y - g:i A', strtotime($viewMsg['created_at'])) ?>
        </div>
        <div style="background: var(--bg-dark); padding: 18px; border-radius: 10px; line-height: 1.7; font-size: 0.95rem; white-space: pre-wrap; margin-bottom: 18px; border: 1px solid var(--border-color);"><?= e($viewMsg['message']) ?></div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="mailto:<?= e($viewMsg['email']) ?>?subject=Re:%20Portfolio%20Inquiry" class="btn btn-primary btn-sm">Reply via Email</a>
            <a href="messages.php?toggle_read=<?= (int)$viewMsg['id'] ?>" class="btn btn-secondary btn-sm">Mark as Unread</a>
            <a href="messages.php?delete=<?= (int)$viewMsg['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('Delete this message permanently?')">Delete Message</a>
        </div>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-title">All Inquiries (<?= count($messages) ?>)</div>

    <?php if (empty($messages)): ?>
        <p style="color: var(--text-secondary); padding: 14px 0;">Your inbox is empty. No messages have been submitted yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 70px;">Status</th>
                        <th>Sender</th>
                        <th>Email</th>
                        <th>Message Preview</th>
                        <th>Date Received</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                        <tr style="<?= $msg['is_read'] == 0 ? 'background-color: rgba(255, 143, 163, 0.05); font-weight: 500;' : '' ?>">
                            <td>
                                <?php if ($msg['is_read'] == 0): ?>
                                    <span class="badge badge-active">New</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Read</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($msg['name']) ?></td>
                            <td><a href="mailto:<?= e($msg['email']) ?>" style="color: var(--primary); text-decoration: none;"><?= e($msg['email']) ?></a></td>
                            <td style="max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= e($msg['message']) ?></td>
                            <td style="font-size: 0.8rem; color: var(--text-secondary);"><?= date('M d, Y h:i A', strtotime($msg['created_at'])) ?></td>
                            <td style="text-align: right;">
                                <a href="messages.php?view=<?= (int)$msg['id'] ?>" class="btn btn-secondary btn-sm">View</a>
                                <a href="messages.php?toggle_read=<?= (int)$msg['id'] ?>" class="btn btn-secondary btn-sm"><?= $msg['is_read'] ? 'Mark Unread' : 'Mark Read' ?></a>
                                <a href="messages.php?delete=<?= (int)$msg['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('Delete this message?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
