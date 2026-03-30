<?php
declare(strict_types=1);

require_once __DIR__ . '/../helpers.php';

$url = $_GET['url'] ?? '';
if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
    hn_json(['error' => 'Missing or invalid url'], 400);
    return;
}

// Allow forcing refresh with ?refresh=1
$forceRefresh = isset($_GET['refresh']) && $_GET['refresh'] === '1';

$cacheKey = 'article_' . md5($url);
$cached = $forceRefresh ? null : hn_cache_get($cacheKey);
if ($cached && isset($cached['content']) && !empty($cached['content'])) {
    hn_json(['content' => $cached['content']]);
    return;
}

$html = hn_fetch($url, 8);
if (!$html) {
    hn_json(['content' => 'Obsah se nepodařilo načíst.'], 502);
    return;
}

$content = hn_clean_html($html);
hn_cache_set($cacheKey, ['content' => $content]);

hn_json(['content' => $content]);
