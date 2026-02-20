<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/messaging.php';

if (!isset($_SESSION['user_id'])) {
    redirect('/login');
}

$outbox = get_outbox($_SESSION['user_id']);
?>
<div class="container mt-5">
    <h2>Sent Messages</h2>
    <a href="/messages/compose" class="btn btn-primary mb-3">Compose</a>
    <?php if (empty($outbox)): ?>
        <p>No sent messages.</p>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($outbox as $msg): ?>
                <li class="list-group-item">
                    <a href="/messages/view/<?php echo htmlspecialchars($msg['id']); ?>">
                        <strong><?php echo htmlspecialchars($msg['subject']); ?></strong>
                    </a>
                    to <?php echo htmlspecialchars($msg['to_username']); ?>
                    <span class="text-muted float-end"><?php echo htmlspecialchars($msg['created_at']); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>