<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';

// handle POST submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $errors = [];
    if ($username === '' || $password === '') {
        $errors[] = 'Both fields are required.';
    }
    if (empty($errors)) {
        $user = login_user($username, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            redirect('/');
        } else {
            $errors[] = 'Invalid username or password.';
        }
    }
}
?>
<div class="container mt-5">
    <h2>Login</h2>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?>
        </div>
    <?php endif; ?>
    <form method="post" action="/auth/login.php">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($username ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>