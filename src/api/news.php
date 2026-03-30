<?php
declare(strict_types=1);

set_time_limit(300); // Increase timeout for slower connections/serial fetching

require_once __DIR__ . '/../helpers.php';

// Get filter parameters
$categoryFilter = $_GET['category'] ?? '';
$sourceFilter = $_GET['source'] ?? '';
$searchQuery = $_GET['q'] ?? '';

$cached = hn_cache_get('news');
$articles = [];
$lastRefresh = '';

if ($cached) {
    $articles = $cached['articles'];
    $lastRefresh = $cached['last_refresh'];
} else {
    // Fetch fresh data
    $sources = hn_sources();
    $all = [];
    
    // Use parallel fetching with curl_multi for speed if available
    if (function_exists('curl_multi_init')) {
        $multiHandle = curl_multi_init();
        $curlHandles = [];
        
        foreach ($sources as $i => $source) {
            $ch = curl_init($source['url']);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT => 8,
                CURLOPT_USERAGENT => 'HackyNewsBot/1.0 (+https://example.local)',
                CURLOPT_ENCODING => '',
                CURLOPT_SSL_VERIFYPEER => false,
            ]);
            curl_multi_add_handle($multiHandle, $ch);
            $curlHandles[$i] = $ch;
        }
        
        // Execute all requests
        do {
            $status = curl_multi_exec($multiHandle, $active);
            if ($active) {
                curl_multi_select($multiHandle);
            }
        } while ($active && $status === CURLM_OK);
        
        // Collect results
        foreach ($curlHandles as $i => $ch) {
            $xml = curl_multi_getcontent($ch);
            $error = curl_errno($ch);
            curl_multi_remove_handle($multiHandle, $ch);
            curl_close($ch);
            
            if ($error === 0 && $xml) {
                $items = hn_parse_rss($xml, $sources[$i]);
                $all = array_merge($all, $items);
            }
        }
        
        curl_multi_close($multiHandle);
    } else {
        // Fallback: Serial fetching using file_get_contents
        // Optimization: Only fetch high-trust sources to prevent timeout
        $sources = array_filter($sources, fn($s) => hn_get_trust($s['name']) >= 7);
        
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: HackyNewsBot/1.0 (+https://example.local)\r\n",
                'timeout' => 2.5
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ]
        ]);

        foreach ($sources as $source) {
            // Suppress warnings for network errors
            $xml = @file_get_contents($source['url'], false, $context);
            if ($xml !== false) {
                $items = hn_parse_rss($xml, $source);
                $all = array_merge($all, $items);
            }
        }
    }
    
    usort($all, fn($a, $b) => ($b['timestamp'] ?? 0) <=> ($a['timestamp'] ?? 0));
    
    // Remove duplicate articles (same title from different sources)
    $all = hn_deduplicate_articles($all);
    
    $lastRefresh = date('H:i');
    
    $payload = [
        'articles' => $all,
        'last_refresh' => $lastRefresh,
    ];
    
    hn_cache_set('news', $payload);
    $articles = $all;
}

// Apply filters
if ($categoryFilter) {
    $articles = array_filter($articles, fn($a) => ($a['category'] ?? '') === $categoryFilter);
}

if ($sourceFilter) {
    $articles = array_filter($articles, fn($a) => ($a['source'] ?? '') === $sourceFilter);
}

if ($searchQuery) {
    $articles = hn_search_articles($articles, $searchQuery);
}

// Re-index array
$articles = array_values($articles);

// Get available categories and sources for filters
$categories = hn_categories();
$sourcesDef = hn_sources(); // Get full source definitions with icons
$sourcesDefMap = [];
foreach ($sourcesDef as $s) {
    $sourcesDefMap[$s['name']] = $s;
}

$sources = [];
$sourceCounts = [];
$categoryCounts = [];

$cachedFull = hn_cache_get('news');
$fullArticles = $cachedFull['articles'] ?? [];

foreach ($fullArticles as $a) {
    $src = $a['source'] ?? '';
    $cat = $a['category'] ?? '';
    if ($src) {
        $sourceCounts[$src] = ($sourceCounts[$src] ?? 0) + 1;
        if (!isset($sources[$src])) {
            $def = $sourcesDefMap[$src] ?? [];
            $sources[$src] = [
                'name' => $src,
                'color' => $a['source_color'] ?? '#6366f1',
                'category' => $cat,
                'icon' => $def['icon'] ?? null,
            ];
        }
    }
    if ($cat) {
        $categoryCounts[$cat] = ($categoryCounts[$cat] ?? 0) + 1;
    }
}

hn_json([
    'articles' => $articles,
    'count' => count($articles),
    'total' => count($fullArticles),
    'last_refresh' => $lastRefresh,
    'categories' => $categories,
    'category_counts' => $categoryCounts,
    'sources' => array_values($sources),
    'source_counts' => $sourceCounts,
    'filters' => [
        'category' => $categoryFilter,
        'source' => $sourceFilter,
        'search' => $searchQuery,
    ],
]);
