<?php
require_once __DIR__ . '/config.php';

function get_comments($page_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT c.*, u.username FROM comments c LEFT JOIN users u ON c.user_id = u.id WHERE page_id = ? ORDER BY created_at ASC');
    $stmt->execute([$page_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function add_comment($page_id, $message, $user_id = null, $parent_id = null) {
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO comments (page_id, user_id, parent_id, message, created_at) VALUES (?, ?, ?, ?, NOW())');
    $stmt->execute([$page_id, $user_id, $parent_id, $message]);
    return $pdo->lastInsertId();
}

function count_likes($page_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM likes WHERE page_id = ?');
    $stmt->execute([$page_id]);
    return $stmt->fetchColumn();
}

function like_page($page_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare('INSERT IGNORE INTO likes (page_id, user_id, created_at) VALUES (?, ?, NOW())');
    $stmt->execute([$page_id, $user_id]);
}

function unlike_page($page_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare('DELETE FROM likes WHERE page_id = ? AND user_id = ?');
    $stmt->execute([$page_id, $user_id]);
}

function user_liked($page_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT 1 FROM likes WHERE page_id = ? AND user_id = ?');
    $stmt->execute([$page_id, $user_id]);
    return (bool)$stmt->fetchColumn();
}
