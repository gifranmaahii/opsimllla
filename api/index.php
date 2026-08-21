<?php
/**
 * Vercel entry point / router
 * Semua request non-asset diarahkan ke sini,
 * lalu diteruskan ke file PHP yang sesuai.
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = trim($uri, '/');

// Default ke halaman home
if ($uri === '') {
    $uri = 'views/home.php';
}

// Keamanan dasar: target harus berada di dalam root project
$root   = realpath(__DIR__ . '/..');
$target = realpath($root . '/' . $uri);

if ($target && strpos($target, $root) === 0 && is_file($target)) {
    // Pastikan relative path di file PHP bekerja dari root project
    chdir($root);
    include $target;
} else {
    http_response_code(404);
    echo '<h1>404 Not Found</h1>';
}
