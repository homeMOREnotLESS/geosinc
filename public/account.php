<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    redirect('/login');
}
$user = get_user_by_id($_SESSION['user_id']);
?>
<div class="container mt-5">
    <h2>Account Details</h2>
    <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Joined:</strong> <?php echo htmlspecialchars($user['created_at']); ?></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>