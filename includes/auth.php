<?php
require_once __DIR__ . '/config.php';

/**
 * Register a new user.
 * Throws exception if username or email already exists.
 * Returns new user id on success.
 */
function register_user($username, $password, $email) {
    global $pdo;

    // check uniqueness
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        throw new Exception('Username or email already taken.');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, email, created_at) VALUES (?, ?, ?, NOW())');
    $stmt->execute([$username, $hash, $email]);
    return $pdo->lastInsertId();
}

/**
 * Attempt to log a user in by username and password.
 * Returns user row on success, false otherwise.
 */
function login_user($username, $password) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password_hash'])) {
        return $user;
    }
    return false;
}

/**
 * Retrieve a user by ID.
 */
function get_user_by_id($id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT id, username, email, created_at FROM users WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
