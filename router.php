<?php
/**
 * Router for PHP's built-in development server.
 * Handles WordPress URL rewriting + wp-admin directory routing.
 */

$uri  = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$file = __DIR__ . $uri;

// Directories with an index.php (e.g. /wp-admin/) must not fall through to the front-end.
if ($uri !== '/' && is_dir($file)) {
    $index = rtrim($file, '/\\') . DIRECTORY_SEPARATOR . 'index.php';
    if (is_file($index)) {
        // Let the built-in server execute the directory index natively.
        return false;
    }
}

// Static / existing PHP assets: let PHP's built-in server handle them directly
if ($uri !== '/' && is_file($file)) {
    return false;
}

// Everything else (pretty permalinks, virtual pages) → WordPress
include __DIR__ . '/index.php';
