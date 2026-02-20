<?php
require_once __DIR__ . '/config.php';

function get_page($neighborhood_id, $slug) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT pages.*, users.username AS author FROM pages LEFT JOIN users ON pages.created_by = users.id WHERE neighborhood_id = ? AND slug = ?');
    $stmt->execute([$neighborhood_id, $slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function create_page($neighborhood_id, $slug, $title, $content, $user_id) {
    global $pdo;
    // check for existing
    $stmt = $pdo->prepare('SELECT id FROM pages WHERE neighborhood_id = ? AND slug = ?');
    $stmt->execute([$neighborhood_id, $slug]);
    if ($stmt->fetch()) {
        throw new Exception('Page slug already exists in this neighborhood.');
    }
    $stmt = $pdo->prepare('INSERT INTO pages (neighborhood_id, slug, title, content, created_by, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
    $stmt->execute([$neighborhood_id, $slug, $title, $content, $user_id]);
    return $pdo->lastInsertId();
}

function update_page($page_id, $title, $content) {
    global $pdo;
    $stmt = $pdo->prepare('UPDATE pages SET title = ?, content = ?, updated_at = NOW() WHERE id = ?');
    $stmt->execute([$title, $content, $page_id]);
}

function record_hit($page_id, $ip = null) {
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO page_hits (page_id, hit_time, ip_address) VALUES (?, NOW(), ?)');
    $stmt->execute([$page_id, $ip]);
}

function get_hit_count($page_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM page_hits WHERE page_id = ?');
    $stmt->execute([$page_id]);
    return $stmt->fetchColumn();
}
