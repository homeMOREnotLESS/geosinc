<?php
require_once __DIR__ . '/config.php';

function get_all_neighborhoods() {
    global $pdo;
    $stmt = $pdo->query('SELECT id, slug, name FROM neighborhoods ORDER BY name');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function create_neighborhood($slug, $name, $user_id) {
    global $pdo;
    // ensure slug uniqueness
    $stmt = $pdo->prepare('SELECT id FROM neighborhoods WHERE slug = ?');
    $stmt->execute([$slug]);
    if ($stmt->fetch()) {
        throw new Exception('Slug already in use.');
    }
    $stmt = $pdo->prepare('INSERT INTO neighborhoods (slug, name, created_by, created_at) VALUES (?, ?, ?, NOW())');
    $stmt->execute([$slug, $name, $user_id]);
    return $pdo->lastInsertId();
}

function get_neighborhood_by_slug($slug) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM neighborhoods WHERE slug = ?');
    $stmt->execute([$slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
