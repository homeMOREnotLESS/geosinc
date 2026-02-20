<?php
require_once __DIR__ . '/config.php';

function get_threads($neighborhood_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT t.*, u.username FROM threads t LEFT JOIN users u ON t.created_by = u.id WHERE neighborhood_id = ? ORDER BY created_at DESC');
    $stmt->execute([$neighborhood_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function create_thread($neighborhood_id, $title, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO threads (neighborhood_id, title, created_by, created_at) VALUES (?, ?, ?, NOW())');
    $stmt->execute([$neighborhood_id, $title, $user_id]);
    return $pdo->lastInsertId();
}

function get_thread($thread_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT t.*, u.username FROM threads t LEFT JOIN users u ON t.created_by = u.id WHERE t.id = ?');
    $stmt->execute([$thread_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function get_posts($thread_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT p.*, u.username FROM posts p LEFT JOIN users u ON p.user_id = u.id WHERE thread_id = ? ORDER BY created_at ASC');
    $stmt->execute([$thread_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function add_post($thread_id, $user_id, $body) {
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO posts (thread_id, user_id, body, created_at) VALUES (?, ?, ?, NOW())');
    $stmt->execute([$thread_id, $user_id, $body]);
    return $pdo->lastInsertId();
}
