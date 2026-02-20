<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/neighborhood.php';
require_once __DIR__ . '/../../includes/forum.php';

if (!isset($_SESSION['user_id'])) {
    redirect('/login');
}

$parts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
$slug = $parts[1] ?? null;
$neigh = $slug ? get_neighborhood_by_slug($slug) : null;
if (!$neigh) {
    http_response_code(404);
    echo '<div class="container mt-5"><h1>Neighborhood not found</h1></div>';
    require __DIR__ . '/../../includes/footer.php';
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    if ($title === '') {
        $errors[] = 'Title is required.';
    } else {
        $threadId = create_thread($neigh['id'], $title, $_SESSION['user_id']);
        redirect("/forum/{$slug}/thread/{$threadId}");
    }
}
?>
<div class="container mt-5">
    <h2>New Thread in <?php echo htmlspecialchars($neigh['name']); ?></h2>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label for="title" class="form-label">Thread Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <button class="btn btn-primary" type="submit">Create Thread</button>
    </form>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>