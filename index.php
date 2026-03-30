<?php
// Simple front controller for Newinky
// Routes: "/" renders SPA shell, "/api/*" for API endpoints

require_once __DIR__ . '/src/helpers.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// API Routes
if (str_starts_with($path, '/api/news')) {
    require __DIR__ . '/src/api/news.php';
    exit;
}

if (str_starts_with($path, '/api/article')) {
    require __DIR__ . '/src/api/article.php';
    exit;
}

if (str_starts_with($path, '/api/clear-cache')) {
    require __DIR__ . '/src/api/clear-cache.php';
    exit;
}

if (str_starts_with($path, '/api/charts')) {
    require __DIR__ . '/src/api/charts.php';
    exit;
}

if (str_starts_with($path, '/api/rankings')) {
    require __DIR__ . '/src/api/rankings.php';
    exit;
}

if (str_starts_with($path, '/api/categories')) {
    hn_json([
        'categories' => hn_categories(),
    ]);
    exit;
}

if (str_starts_with($path, '/api/sources')) {
    $sources = hn_sources();
    $grouped = [];
    foreach ($sources as $s) {
        $cat = $s['category'] ?? 'domaci';
        if (!isset($grouped[$cat])) {
            $grouped[$cat] = [];
        }
        $grouped[$cat][] = $s;
    }
    hn_json([
        'sources' => $sources,
        'by_category' => $grouped,
    ]);
    exit;
}

// Static files (CSS, JS, images)
if (preg_match('/^\/assets\//', $path)) {
    return false; // Let PHP built-in server handle static files
}

// PWA manifest
if ($path === '/manifest.json') {
    header('Content-Type: application/manifest+json');
    readfile(__DIR__ . '/manifest.json');
    exit;
}

// Fallback: render SPA shell
readfile(__DIR__ . '/templates/index.html');
