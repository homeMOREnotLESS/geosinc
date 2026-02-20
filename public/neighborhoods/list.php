<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/neighborhood.php';

$neighborhoods = get_all_neighborhoods();
?>
<div class="container mt-5">
    <h2>Neighborhoods</h2>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/neighborhoods/create" class="btn btn-primary mb-3">Create New Neighborhood</a>
    <?php endif; ?>
    <ul class="list-group">
        <?php foreach ($neighborhoods as $n): ?>
            <li class="list-group-item">
                <a href="/pages/<?php echo htmlspecialchars($n['slug']); ?>"><?php echo htmlspecialchars($n['name']); ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>