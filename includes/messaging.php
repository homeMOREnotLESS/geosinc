<?php
require_once __DIR__ . '/config.php';

function send_message($from_id, $to_id, $subject, $body) {
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO messages (from_user, to_user, subject, body, created_at) VALUES (?, ?, ?, ?, NOW())');
    $stmt->execute([$from_id, $to_id, $subject, $body]);
    return $pdo->lastInsertId();
}

function get_inbox($user_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT m.*, u.username AS from_username FROM messages m JOIN users u ON m.from_user = u.id WHERE to_user = ? ORDER BY created_at DESC');
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_outbox($user_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT m.*, u.username AS to_username FROM messages m JOIN users u ON m.to_user = u.id WHERE from_user = ? ORDER BY created_at DESC');
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function mark_read($message_id) {
    global $pdo;
    $stmt = $pdo->prepare('UPDATE messages SET read_at = NOW() WHERE id = ?');
    $stmt->execute([$message_id]);
}

function get_message($message_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM messages WHERE id = ? AND (to_user = ? OR from_user = ?)');
    $stmt->execute([$message_id, $user_id, $user_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
