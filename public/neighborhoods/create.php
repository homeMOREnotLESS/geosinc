<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/neighborhood.php';

if (!isset($_SESSION['user_id'])) {
    redirect('/login');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slug = sanitize($_POST['slug'] ?? '');
    $name = trim($_POST['name'] ?? '');
    if ($slug === '' || $name === '') {
        $errors[] = 'Both slug and name are required.';
    }
    if (empty($errors)) {
        try {
            create_neighborhood($slug, $name, $_SESSION['user_id']);
            redirect('/neighborhoods');
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
}
?>
<div class="container mt-5">
    <h2>Create Neighborhood</h2>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?>
        </div>
    <?php endif; ?>
    <form method="post" action="/neighborhoods/create">
        <div class="mb-3">
            <label for="slug" class="form-label">Slug</label>
            <input type="text" class="form-control" id="slug" name="slug" value="<?php echo htmlspecialchars($slug ?? '') ?>" required>
            <div class="form-text">Lowercase letters, numbers, hyphens/underscores only.</div>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name ?? '') ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Create</button>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>