<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/neighborhood.php';
require_once __DIR__ . '/../../includes/forum.php';

// determine neighborhood from URL
$parts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
$slug = $parts[1] ?? null;
$neigh = $slug ? get_neighborhood_by_slug($slug) : null;
if (!$neigh) {
    http_response_code(404);
    echo '<div class="container mt-5"><h1>Neighborhood not found</h1></div>';
    require __DIR__ . '/../../includes/footer.php';
    exit;
}

$threads = get_threads($neigh['id']);
?>
<div class="container mt-5">
    <h2>Forum: <?php echo htmlspecialchars($neigh['name']); ?></h2>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/forum/<?php echo htmlspecialchars($slug); ?>/create" class="btn btn-primary mb-3">Start New Thread</a>
    <?php else: ?>
        <p><a href="/login">Log in</a> to participate.</p>
    <?php endif; ?>
    <?php if (empty($threads)): ?>
        <p>No threads yet.</p>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($threads as $t): ?>
                <li class="list-group-item">
                    <a href="/forum/<?php echo htmlspecialchars($slug); ?>/thread/<?php echo htmlspecialchars($t['id']); ?>"><?php echo htmlspecialchars($t['title']); ?></a>
                    <span class="text-muted float-end"><?php echo htmlspecialchars($t['created_at']); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>