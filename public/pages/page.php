<?php
// this file expects $neighborhood and optional $slug defined earlier
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/neighborhood.php';
require_once __DIR__ . '/../../includes/page.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/comments.php';

// bring PDO into scope where needed
global $pdo;

$neigh = get_neighborhood_by_slug($neighborhood);
if (!$neigh) {
    http_response_code(404);
    echo '<div class="container mt-5"><h1>Neighborhood not found</h1></div>';
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

$pageData = null;
if ($slug) {
    $pageData = get_page($neigh['id'], $slug);
}

// handle POST for creating/editing, likes, comments, and uploads
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    // like/unlike
    if (isset($_POST['like_action']) && $pageData) {
        if ($_POST['like_action'] === 'like') {
            like_page($pageData['id'], $_SESSION['user_id']);
        } else {
            unlike_page($pageData['id'], $_SESSION['user_id']);
        }
        redirect("/pages/{$neighborhood}/{$slug}");
    }

    // comment
    if (isset($_POST['comment_submit']) && $pageData) {
        $cmsg = trim($_POST['comment_message'] ?? '');
        if ($cmsg !== '') {
            add_comment($pageData['id'], $cmsg, $_SESSION['user_id']);
        }
        redirect("/pages/{$neighborhood}/{$slug}");
    }

    // file upload
    if (isset($_FILES['upload_file']) && $pageData && $_SESSION['user_id'] === $pageData['created_by']) {
        try {
            require_once __DIR__ . '/../../includes/uploads.php';
            save_upload($_SESSION['user_id'], $neigh['id'], $pageData['id'], $_FILES['upload_file']);
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
        redirect("/pages/{$neighborhood}/{$slug}");
    }

    $action = $_POST['action'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $content = $_POST['content'] ?? '';
    try {
        if ($action === 'create') {
            create_page($neigh['id'], sanitize($_POST['slug']), $title, $content, $_SESSION['user_id']);
            redirect("/pages/{$neighborhood}/" . sanitize($_POST['slug']));
        } elseif ($action === 'edit' && $pageData) {
            update_page($pageData['id'], $title, $content);
            $pageData = get_page($neigh['id'], $slug); // reload
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<div class="container mt-5">
    <h2>Neighborhood: <?php echo htmlspecialchars($neigh['name']); ?></h2>
    
    <?php if ($slug && $pageData): ?>
        <?php
        // record a hit for analytics
        record_hit($pageData['id'], $_SERVER['REMOTE_ADDR'] ?? null);
        $hits = get_hit_count($pageData['id']);
        ?>
        <h3><?php echo htmlspecialchars($pageData['title'] ?? $slug); ?></h3>
        <p>By: <?php echo htmlspecialchars($pageData['author'] ?? 'unknown'); ?> | Hits: <?php echo htmlspecialchars($hits); ?></p>
        <div><?php echo nl2br(htmlspecialchars($pageData['content'])); ?></div>
        <?php
        // comments/likes support
        require_once __DIR__ . '/../../includes/comments.php';
        $comments = get_comments($pageData['id']);
        $likeCount = count_likes($pageData['id']);
        $userLike = isset($_SESSION['user_id']) ? user_liked($pageData['id'], $_SESSION['user_id']) : false;
        ?>
        <p>
            Likes: <?php echo htmlspecialchars($likeCount); ?>
            <?php if (isset($_SESSION['user_id'])): ?>
                <form method="post" class="d-inline">
                    <input type="hidden" name="like_action" value="<?php echo $userLike ? 'unlike' : 'like'; ?>">
                    <button type="submit" class="btn btn-sm <?php echo $userLike ? 'btn-outline-danger' : 'btn-outline-primary'; ?>">
                        <?php echo $userLike ? 'Unlike' : 'Like'; ?>
                    </button>
                </form>
            <?php endif; ?>
            <!-- simple share links -->
            <span class="ms-3">
                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode((isset($_SERVER['HTTPS'])?"https":"http")."://".
                    $_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Tweet</a>
                <a href="javascript:window.prompt('Copy this page URL', window.location.href)" class="btn btn-sm btn-outline-secondary">Copy Link</a>
            </span>
        </p>
        <hr>
        <h4>Comments</h4>
        <?php if (!empty($comments)): ?>
            <ul class="list-group mb-3">
                <?php foreach ($comments as $c): ?>
                    <li class="list-group-item">
                        <strong><?php echo htmlspecialchars($c['username'] ?? 'Anonymous'); ?></strong> said:<br>
                        <?php echo nl2br(htmlspecialchars($c['message'])); ?>
                        <small class="text-muted d-block"><?php echo htmlspecialchars($c['created_at']); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No comments yet.</p>
        <?php endif; ?>

        <?php if (isset($_SESSION['user_id'])): ?>
            <form method="post" class="mb-4">
                <input type="hidden" name="comment_submit" value="1">
                <div class="mb-3">
                    <label for="comment_message" class="form-label">Your comment</label>
                    <textarea class="form-control" id="comment_message" name="comment_message" rows="3" required></textarea>
                </div>
                <button class="btn btn-secondary" type="submit">Post Comment</button>
            </form>
        <?php else: ?>
            <p><a href="/login">Log in</a> to leave a comment or like this page.</p>
        <?php endif; ?>
        <!-- guestbook section -->
        <?php
        require_once __DIR__ . '/../../includes/guestbook.php';
        $entries = get_guestbook_entries($pageData['id']);
        ?>
        <hr>
        <h4>Guestbook</h4>
        <?php if (!empty($entries)): ?>
            <ul class="list-group mb-3">
                <?php foreach ($entries as $entry): ?>
                    <li class="list-group-item">
                        <strong><?php echo htmlspecialchars($entry['username'] ?? $entry['name']); ?></strong> said:<br>
                        <?php echo nl2br(htmlspecialchars($entry['message'])); ?>
                        <small class="text-muted d-block"><?php echo htmlspecialchars($entry['created_at']); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No entries yet.</p>
        <?php endif; ?>
        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guestbook_submit']) && isset($pageData)):
            $gbName = trim($_POST['gb_name'] ?? '');
            $gbMsg = trim($_POST['gb_message'] ?? '');
            if ($gbName !== '' && $gbMsg !== '') {
                add_guestbook_entry($pageData['id'], $gbName, $gbMsg, $_SESSION['user_id'] ?? null);
                redirect("/pages/{$neighborhood}/{$slug}");
            }
        endif; ?>
        <form method="post" class="mb-5">
            <input type="hidden" name="guestbook_submit" value="1">
            <div class="mb-3">
                <label for="gb_name" class="form-label">Name</label>
                <input type="text" class="form-control" id="gb_name" name="gb_name" required>
            </div>
            <div class="mb-3">
                <label for="gb_message" class="form-label">Message</label>
                <textarea class="form-control" id="gb_message" name="gb_message" rows="3" required></textarea>
            </div>
            <button class="btn btn-secondary" type="submit">Sign Guestbook</button>
        </form>
        <?php
        // attachments visible to everyone
        require_once __DIR__ . '/../../includes/uploads.php';
        $uploads = get_uploads($pageData['id']);
        ?>
        <hr>
        <h4>Attachments</h4>
        <?php if (!empty($uploads)): ?>
            <ul class="list-group mb-3">
                <?php foreach ($uploads as $up): ?>
                    <li class="list-group-item">
                        <?php if (strpos($up['mime_type'], 'image/') === 0): ?>
                            <img src="/uploads/<?php echo htmlspecialchars($up['stored_path']); ?>" class="img-fluid mb-2" alt="<?php echo htmlspecialchars($up['original_name']); ?>">
                        <?php endif; ?>
                        <a href="/uploads/<?php echo htmlspecialchars($up['stored_path']); ?>" target="_blank"><?php echo htmlspecialchars($up['original_name']); ?></a>
                        <small class="text-muted float-end"><?php echo htmlspecialchars($up['created_at']); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No attachments yet.</p>
        <?php endif; ?>
        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] === $pageData['created_by']): ?>
            <form method="post" enctype="multipart/form-data" class="mb-4">
                <div class="mb-3">
                    <label for="upload_file" class="form-label">Upload File</label>
                    <input type="file" class="form-control" id="upload_file" name="upload_file" required>
                </div>
                <button class="btn btn-secondary" type="submit">Upload</button>
            </form>

            <hr>
            <h4>Edit Page</h4>
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
            <form method="post">
                <input type="hidden" name="action" value="edit">
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($pageData['title']); ?>">
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea class="form-control" id="content" name="content" rows="8"><?php echo htmlspecialchars($pageData['content']); ?></textarea>
                </div>
                <button class="btn btn-primary" type="submit">Save Changes</button>
            </form>
        <?php endif; ?>
    <?php elseif ($slug && !$pageData): ?>
        <p>Page not found.</p>
        <?php if (isset($_SESSION['user_id'])): ?>
            <hr>
            <h4>Create This Page</h4>
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
            <form method="post">
                <input type="hidden" name="action" value="create">
                <?php if ($slug === 'new'): ?>
                    <div class="mb-3">
                        <label for="slug" class="form-label">Page Slug</label>
                        <input type="text" class="form-control" id="slug" name="slug" value="" required>
                        <div class="form-text">Lowercase letters, numbers, hyphens/underscores only.</div>
                    </div>
                <?php else: ?>
                    <input type="hidden" name="slug" value="<?php echo htmlspecialchars($slug); ?>">
                <?php endif; ?>
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title">
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea class="form-control" id="content" name="content" rows="8"></textarea>
                </div>
                <button class="btn btn-primary" type="submit">Create Page</button>
            </form>
        <?php endif; ?>
    <?php else: ?>
        <?php
        // list pages in this neighborhood
        $stmt = $pdo->prepare('SELECT slug, title FROM pages WHERE neighborhood_id = ? ORDER BY slug');
        $stmt->execute([$neigh['id']]);
        $pages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <h4>Pages in this neighborhood</h4>
        <ul class="list-group">
        <?php foreach ($pages as $p): ?>
            <li class="list-group-item">
                <a href="/pages/<?php echo htmlspecialchars($neigh['slug']); ?>/<?php echo htmlspecialchars($p['slug']); ?>"><?php echo htmlspecialchars($p['title'] ?: $p['slug']); ?></a>
            </li>
        <?php endforeach; ?>
        </ul>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/pages/<?php echo htmlspecialchars($neigh['slug']); ?>/new" class="btn btn-primary mt-3">Create New Page</a>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>