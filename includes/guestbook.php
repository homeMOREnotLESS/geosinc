<?php
require_once __DIR__ . '/config.php';

function add_guestbook_entry($page_id, $name, $message, $user_id = null) {
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO guestbook_entries (page_id, user_id, name, message, created_at) VALUES (?, ?, ?, ?, NOW())');
    $stmt->execute([$page_id, $user_id, $name, $message]);
    return $pdo->lastInsertId();
}

function get_guestbook_entries($page_id, $limit = 50) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT entries.*, users.username FROM guestbook_entries entries LEFT JOIN users ON entries.user_id = users.id WHERE page_id = ? ORDER BY id DESC LIMIT ?');
    $stmt->bindValue(1, $page_id, PDO::PARAM_INT);
    $stmt->bindValue(2, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
