<?php
// Front controller for the geosinc site
// Load configuration and helper functions
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Start session for user authentication
session_start();

// Basic routing based on REQUEST_URI
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = array_values(array_filter(explode('/', $path)));

// Default landing page
if (empty($segments)) {
    include __DIR__ . '/pages/home.php';
    exit;
}

// handle /pages/{neighborhood}/{slug}
if ($segments[0] === 'pages' && isset($segments[1])) {
    $neighborhood = sanitize($segments[1]);
    $slug = isset($segments[2]) ? sanitize($segments[2]) : null;
    // dispatch to page handler
    include __DIR__ . '/pages/page.php';
    exit;
}

// neighborhoods listing/creation/manage
if ($segments[0] === 'neighborhoods') {
    // /neighborhoods or /neighborhoods/create
    if (isset($segments[1]) && $segments[1] === 'create') {
        include __DIR__ . '/neighborhoods/create.php';
        exit;
    } else {
        include __DIR__ . '/neighborhoods/list.php';
        exit;
    }
}

// messaging routes
if ($segments[0] === 'messages') {
    // /messages/inbox, /messages/compose, /messages/view/{id}
    if (isset($segments[1]) && $segments[1] === 'inbox') {
        include __DIR__ . '/messages/inbox.php';
        exit;
    }
    if (isset($segments[1]) && $segments[1] === 'outbox') {
        include __DIR__ . '/messages/outbox.php';
        exit;
    }
    if (isset($segments[1]) && $segments[1] === 'compose') {
        include __DIR__ . '/messages/compose.php';
        exit;
    }
    if (isset($segments[1]) && $segments[1] === 'view' && isset($segments[2])) {
        include __DIR__ . '/messages/view.php';
        exit;
    }
}

// forum routes
if ($segments[0] === 'forum') {
    // /forum/{neighborhood} list, /forum/{neighborhood}/thread/{id}
    if (isset($segments[1])) {
        $_neigh_slug = sanitize($segments[1]);
        if (!isset($segments[2])) {
            include __DIR__ . '/forum/list.php';
            exit;
        }
        if ($segments[2] === 'thread' && isset($segments[3])) {
            include __DIR__ . '/forum/thread.php';
            exit;
        }
        if ($segments[2] === 'create') {
            include __DIR__ . '/forum/create.php';
            exit;
        }
    }
}

// other routes: login, register, account, etc.
if ($segments[0] === 'login') {
    include __DIR__ . '/auth/login.php';
    exit;
}

if ($segments[0] === 'register') {
    include __DIR__ . '/auth/register.php';
    exit;
}

if ($segments[0] === 'logout') {
    include __DIR__ . '/logout.php';
    exit;
}

if ($segments[0] === 'account') {
    include __DIR__ . '/account.php';
    exit;
}

// 404
http_response_code(404);
include __DIR__ . '/pages/404.php';
