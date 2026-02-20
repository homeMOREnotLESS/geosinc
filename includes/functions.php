<?php
// Common utility functions used by the site

/**
 * Simple sanitizer for URL segments or user input used in routing
 */
function sanitize($value) {
    return preg_replace('/[^a-zA-Z0-9\-_]/', '', $value);
}

/**
 * Redirect helper
 */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Additional helpers like authentication checks will go here
