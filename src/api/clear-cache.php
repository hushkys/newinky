<?php
// Simple cache clear utility
// Usage: /api/clear-cache.php?key=secret123

declare(strict_types=1);

$secret = $_GET['key'] ?? '';
if ($secret !== 'clearcache2026') {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

$cacheDir = __DIR__ . '/../../cache';
$deleted = 0;

if (is_dir($cacheDir)) {
    $files = glob($cacheDir . '/*.json');
    foreach ($files as $file) {
        if (unlink($file)) {
            $deleted++;
        }
    }
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['deleted' => $deleted, 'message' => "Deleted $deleted cache files"]);
