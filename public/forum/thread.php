<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/neighborhood.php';
require_once __DIR__ . '/../../includes/forum.php';

$parts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
$slug = $parts[1] ?? null;
$threadId = isset($parts[3]) ? intval($parts[3]) : null;
$neigh = $slug ? get_neighborhood_by_slug($slug) : null;
if (!$neigh || !$threadId) {
    http_response_code(404);
    echo '<div class="container mt-5"><h1>Not found</h1></div>';
    require __DIR__ . '/../../includes/footer.php';
    exit;
}

$thread = get_thread($threadId);
if (!$thread) {
    http_response_code(404);
    echo '<div class="container mt-5"><h1>Thread not found</h1></div>';
    require __DIR__ . '/../../includes/footer.php';
    exit;
}

$posts = get_posts($threadId);

// posting reply
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $body = trim($_POST['body'] ?? '');
    if ($body !== '') {
        add_post($threadId, $_SESSION['user_id'], $body);
        redirect("/forum/{$slug}/thread/{$threadId}");
    }
}
?>
<div class="container mt-5">
    <h2><?php echo htmlspecialchars($thread['title']); ?></h2>
    <p>Started by <?php echo htmlspecialchars($thread['username']); ?> at <?php echo htmlspecialchars($thread['created_at']); ?></p>
    <?php if (!empty($posts)): ?>
        <?php foreach ($posts as $p): ?>
            <div class="card mb-2">
                <div class="card-body">
                    <p><?php echo nl2br(htmlspecialchars($p['body'])); ?></p>
                    <small class="text-muted">Posted by <?php echo htmlspecialchars($p['username'] ?? 'Unknown'); ?> at <?php echo htmlspecialchars($p['created_at']); ?></small>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No replies yet.</p>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
        <hr>
        <h4>Reply</h4>
        <form method="post">
            <div class="mb-3">
                <textarea class="form-control" name="body" rows="4" required></textarea>
            </div>
            <button class="btn btn-primary" type="submit">Post Reply</button>
        </form>
    <?php else: ?>
        <p><a href="/login">Log in</a> to reply.</p>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>