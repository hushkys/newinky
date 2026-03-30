<?php
// Music Charts API - Fast static data + RSS feeds
require_once __DIR__ . '/../helpers.php';

// Cache for 10 minutes (charts don't change that fast)
const CHARTS_CACHE_TTL = 600;

/**
 * Get cached or fetch charts data
 */
function hn_charts_cache_get(string $key): ?array
{
    $file = HN_CACHE_DIR . '/charts_' . $key . '.json';
    if (!file_exists($file)) {
        return null;
    }
    $age = time() - filemtime($file);
    if ($age > CHARTS_CACHE_TTL) {
        return null;
    }
    $content = file_get_contents($file);
    return $content ? json_decode($content, true) : null;
}

function hn_charts_cache_set(string $key, array $data): void
{
    if (!is_dir(HN_CACHE_DIR)) {
        mkdir(HN_CACHE_DIR, 0775, true);
    }
    file_put_contents(HN_CACHE_DIR . '/charts_' . $key . '.json', json_encode($data, JSON_UNESCAPED_UNICODE));
}

/**
 * Fetch iTunes RSS charts (very fast, reliable)
 */
function hn_get_itunes_charts(string $country = 'cz', int $limit = 30): array
{
    $cacheKey = "itunes_{$country}_{$limit}";
    $cached = hn_charts_cache_get($cacheKey);
    if ($cached) {
        return $cached;
    }
    
    // iTunes RSS is super fast
    $url = "https://itunes.apple.com/{$country}/rss/topsongs/limit={$limit}/json";
    $response = hn_fetch($url, 5);
    
    if (!$response) {
        return [];
    }
    
    $data = json_decode($response, true);
    $entries = $data['feed']['entry'] ?? [];
    
    $tracks = [];
    foreach ($entries as $i => $entry) {
        $tracks[] = [
            'position' => $i + 1,
            'name' => $entry['im:name']['label'] ?? '',
            'artist' => $entry['im:artist']['label'] ?? '',
            'album' => $entry['im:collection']['im:name']['label'] ?? '',
            'image' => str_replace('55x55', '200x200', $entry['im:image'][2]['label'] ?? ''),
            'url' => $entry['link']['attributes']['href'] ?? '',
            'preview' => $entry['link'][1]['attributes']['href'] ?? null,
        ];
    }
    
    hn_charts_cache_set($cacheKey, $tracks);
    return $tracks;
}

/**
 * Get top albums from iTunes
 */
function hn_get_itunes_albums(string $country = 'cz', int $limit = 20): array
{
    $cacheKey = "albums_{$country}_{$limit}";
    $cached = hn_charts_cache_get($cacheKey);
    if ($cached) {
        return $cached;
    }
    
    $url = "https://itunes.apple.com/{$country}/rss/topalbums/limit={$limit}/json";
    $response = hn_fetch($url, 5);
    
    if (!$response) {
        return [];
    }
    
    $data = json_decode($response, true);
    $entries = $data['feed']['entry'] ?? [];
    
    $albums = [];
    foreach ($entries as $i => $entry) {
        $albums[] = [
            'position' => $i + 1,
            'name' => $entry['im:name']['label'] ?? '',
            'artist' => $entry['im:artist']['label'] ?? '',
            'image' => str_replace('55x55', '200x200', $entry['im:image'][2]['label'] ?? ''),
            'url' => $entry['link']['attributes']['href'] ?? '',
            'price' => $entry['im:price']['label'] ?? '',
        ];
    }
    
    hn_charts_cache_set($cacheKey, $albums);
    return $albums;
}

// Available countries
const CHART_COUNTRIES = [
    'cz' => 'Česko',
    'us' => 'USA',
    'gb' => 'UK',
    'de' => 'Německo',
    'sk' => 'Slovensko',
    'pl' => 'Polsko',
];

// Available genres (iTunes genre IDs)
const MUSIC_GENRES = [
    'all' => ['name' => 'Všechny', 'color' => '#6366f1'],
    'pop' => ['name' => 'Pop', 'color' => '#ec4899'],
    'rock' => ['name' => 'Rock', 'color' => '#dc2626'],
    'hip-hop' => ['name' => 'Hip-Hop/Rap', 'color' => '#1e293b'],
    'electronic' => ['name' => 'Electronic', 'color' => '#6366f1'],
    'alternative' => ['name' => 'Alternative', 'color' => '#f59e0b'],
    'r-b-soul' => ['name' => 'R&B/Soul', 'color' => '#f97316'],
    'country' => ['name' => 'Country', 'color' => '#84cc16'],
    'latin' => ['name' => 'Latin', 'color' => '#ef4444'],
    'classical' => ['name' => 'Classical', 'color' => '#8b5cf6'],
];

// Handle API request
$type = $_GET['type'] ?? 'tracks';
$country = $_GET['country'] ?? 'cz';
$limit = min((int)($_GET['limit'] ?? 30), 50);

// Validate country
if (!isset(CHART_COUNTRIES[$country])) {
    $country = 'cz';
}

$result = [];

switch ($type) {
    case 'tracks':
        $result = [
            'type' => 'top_tracks',
            'country' => $country,
            'country_name' => CHART_COUNTRIES[$country],
            'tracks' => hn_get_itunes_charts($country, $limit),
            'updated' => date('H:i'),
        ];
        break;
        
    case 'albums':
        $result = [
            'type' => 'top_albums',
            'country' => $country,
            'country_name' => CHART_COUNTRIES[$country],
            'albums' => hn_get_itunes_albums($country, $limit),
            'updated' => date('H:i'),
        ];
        break;
        
    case 'countries':
        $result = [
            'type' => 'countries',
            'countries' => CHART_COUNTRIES,
        ];
        break;
        
    case 'genres':
        $result = [
            'type' => 'genres',
            'genres' => MUSIC_GENRES,
        ];
        break;
        
    default:
        $result = ['error' => 'Invalid type'];
}

hn_json($result);
