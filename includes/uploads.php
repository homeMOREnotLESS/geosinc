<?php
require_once __DIR__ . '/config.php';

function save_upload($user_id, $neighborhood_id, $page_id, $file) {
    global $pdo;
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload error: ' . $file['error']);
    }
    // sanitize original filename
    $original = basename($file['name']);
    $ext = pathinfo($original, PATHINFO_EXTENSION);
    $safeName = preg_replace('/[^a-zA-Z0-9\.\-_]/', '_', pathinfo($original, PATHINFO_FILENAME));
    $unique = $safeName . '-' . uniqid() . ($ext ? '.' . $ext : '');

    // determine storage directory
    $neighStmt = $pdo->prepare('SELECT slug FROM neighborhoods WHERE id = ?');
    $neighStmt->execute([$neighborhood_id]);
    $neigh = $neighStmt->fetch(PDO::FETCH_ASSOC);
    $pageStmt = $pdo->prepare('SELECT slug FROM pages WHERE id = ?');
    $pageStmt->execute([$page_id]);
    $page = $pageStmt->fetch(PDO::FETCH_ASSOC);

    if (!$neigh || !$page) {
        throw new Exception('Invalid neighborhood or page');
    }

    $dir = __DIR__ . '/../public/uploads/' . $neigh['slug'] . '/' . $page['slug'];
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $dest = $dir . '/' . $unique;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new Exception('Failed to move uploaded file.');
    }

    $stmt = $pdo->prepare('INSERT INTO uploads (user_id, neighborhood_id, page_id, original_name, stored_path, mime_type, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
    $stmt->execute([$user_id, $neighborhood_id, $page_id, $original, $neigh['slug'] . '/' . $page['slug'] . '/' . $unique, $file['type']]);
    return $pdo->lastInsertId();
}

function get_uploads($page_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM uploads WHERE page_id = ? ORDER BY created_at DESC');
    $stmt->execute([$page_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
