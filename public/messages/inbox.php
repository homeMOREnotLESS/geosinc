<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/messaging.php';

if (!isset($_SESSION['user_id'])) {
    redirect('/login');
}

$inbox = get_inbox($_SESSION['user_id']);
?>
<div class="container mt-5">
    <h2>Inbox</h2>
    <a href="/messages/compose" class="btn btn-primary mb-3">Compose</a>
    <?php if (empty($inbox)): ?>
        <p>No messages.</p>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($inbox as $msg): ?>
                <li class="list-group-item">
                    <a href="/messages/view/<?php echo htmlspecialchars($msg['id']); ?>">
                        <strong><?php echo htmlspecialchars($msg['subject']); ?></strong>
                    </a>
                    from <?php echo htmlspecialchars($msg['from_username']); ?>
                    <span class="text-muted float-end"><?php echo htmlspecialchars($msg['created_at']); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>