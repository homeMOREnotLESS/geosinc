<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/messaging.php';

if (!isset($_SESSION['user_id'])) {
    redirect('/login');
}

$message = null;
if (isset($segments) && isset($segments[2]) && $segments[1] === 'view') {
    // this path may not work since segments aren't available here; we'll extract ID differently
}

// fallback grab from REQUEST_URI
$parts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
if (count($parts) >= 3 && $parts[0] === 'messages' && $parts[1] === 'view') {
    $id = intval($parts[2]);
    $message = get_message($id, $_SESSION['user_id']);
    if ($message) {
        if ($message['to_user'] === $_SESSION['user_id']) {
            mark_read($id);
        }
    }
}

if (!$message) {
    http_response_code(404);
    echo '<div class="container mt-5"><h1>Message not found</h1></div>';
    require __DIR__ . '/../../includes/footer.php';
    exit;
}
?>
<div class="container mt-5">
    <h2><?php echo htmlspecialchars($message['subject']); ?></h2>
    <p><strong>From:</strong> <?php echo htmlspecialchars(get_user_by_id($message['from_user'])['username']); ?><br>
       <strong>To:</strong> <?php echo htmlspecialchars(get_user_by_id($message['to_user'])['username']); ?></p>
    <hr>
    <div><?php echo nl2br(htmlspecialchars($message['body'])); ?></div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>