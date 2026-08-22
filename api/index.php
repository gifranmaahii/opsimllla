<?php
/**
 * Vercel entry point / router
 * Semua request non-asset diarahkan ke sini,
 * lalu diteruskan ke file PHP yang sesuai.
 * Trigger deploy: fresh build.
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = trim($uri, '/');

// Shortcut: beberapa URL XAMPP sering diakses tanpa folder views/ atau auth/
$shortcuts = [
    'login.php'      => 'views/login.php',
    'home.php'       => 'views/home.php',
    'portal.php'     => 'views/portal.php',
];

if (isset($shortcuts[$uri])) {
    $uri = $shortcuts[$uri];
}

// Default ke halaman home
if ($uri === '') {
    $uri = 'views/home.php';
}

// Keamanan dasar: target harus berada di dalam root project
$root   = realpath(__DIR__ . '/..');
$target = realpath($root . '/' . $uri);

if ($target && strpos($target, $root) === 0 && is_file($target)) {
    // Ubah working directory ke folder file target, supaya relative include
    // seperti ../config/page.php bekerja sama seperti di XAMPP.
    chdir(dirname($target));
    include $target;
} else {
    http_response_code(404);
    echo '<h1>404 Not Found</h1>';
}
