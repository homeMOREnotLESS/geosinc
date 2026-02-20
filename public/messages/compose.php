<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/messaging.php';

if (!isset($_SESSION['user_id'])) {
    redirect('/login');
}

$errors = [];
$to = '';
$subject = '';
$body = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to = trim($_POST['to'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $body = trim($_POST['body'] ?? '');
    if ($to === '' || $subject === '' || $body === '') {
        $errors[] = 'All fields are required.';
    } else {
        // look up recipient id
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$to]);
        $recipient = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$recipient) {
            $errors[] = 'Recipient not found.';
        } else {
            send_message($_SESSION['user_id'], $recipient['id'], $subject, $body);
            redirect('/messages/inbox');
        }
    }
}
?>
<div class="container mt-5">
    <h2>Compose Message</h2>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label for="to" class="form-label">To (username)</label>
            <input type="text" class="form-control" id="to" name="to" value="<?php echo htmlspecialchars($to); ?>" required>
        </div>
        <div class="mb-3">
            <label for="subject" class="form-label">Subject</label>
            <input type="text" class="form-control" id="subject" name="subject" value="<?php echo htmlspecialchars($subject); ?>" required>
        </div>
        <div class="mb-3">
            <label for="body" class="form-label">Message</label>
            <textarea class="form-control" id="body" name="body" rows="6" required><?php echo htmlspecialchars($body); ?></textarea>
        </div>
        <button class="btn btn-primary" type="submit">Send</button>
    </form>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>