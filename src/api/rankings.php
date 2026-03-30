<?php
/**
 * Unified Rankings API - Music, Movies, TV Shows, Netflix
 * Uses iTunes/Apple RSS feeds and Netflix Top 10 API for all data (dynamic, real-time)
 */
declare(strict_types=1);

require_once __DIR__ . '/../helpers.php';

// Cache TTL for rankings (10 minutes)
const RANKINGS_CACHE_TTL = 600;

/**
 * Get cached data or null if expired
 */
function rankings_cache_get(string $key): ?array
{
    $file = HN_CACHE_DIR . '/rankings_' . $key . '.json';
    if (!file_exists($file)) {
        return null;
    }
    $age = time() - filemtime($file);
    if ($age > RANKINGS_CACHE_TTL) {
        return null;
    }
    $content = file_get_contents($file);
    return $content ? json_decode($content, true) : null;
}

function rankings_cache_set(string $key, array $data): void
{
    if (!is_dir(HN_CACHE_DIR)) {
        mkdir(HN_CACHE_DIR, 0775, true);
    }
    file_put_contents(HN_CACHE_DIR . '/rankings_' . $key . '.json', json_encode($data, JSON_UNESCAPED_UNICODE));
}

/**
 * Convert iTunes image URL to higher resolution
 */
function itunes_image_hires(string $url, int $size = 400): string
{
    if (empty($url)) return '';
    // iTunes images have format like 113x170bb.png or 100x100bb.jpg
    // We can replace dimensions to get higher resolution
    return preg_replace('/\d+x\d+bb/', "{$size}x{$size}bb", $url);
}

/**
 * iTunes/Apple Music Charts
 */
function get_music_charts(string $country = 'cz', int $limit = 25): array
{
    $cacheKey = "music_{$country}_{$limit}";
    $cached = rankings_cache_get($cacheKey);
    if ($cached) return $cached;
    
    $url = "https://itunes.apple.com/{$country}/rss/topsongs/limit={$limit}/json";
    $response = hn_fetch($url, 8);
    
    if (!$response) return [];
    
    $data = json_decode($response, true);
    $entries = $data['feed']['entry'] ?? [];
    
    $tracks = [];
    foreach ($entries as $i => $entry) {
        $image = $entry['im:image'][2]['label'] ?? $entry['im:image'][1]['label'] ?? '';
        $tracks[] = [
            'position' => $i + 1,
            'name' => $entry['im:name']['label'] ?? '',
            'artist' => $entry['im:artist']['label'] ?? '',
            'album' => $entry['im:collection']['im:name']['label'] ?? '',
            'image' => itunes_image_hires($image, 300),
            'url' => $entry['link']['attributes']['href'] ?? '',
        ];
    }
    
    if (!empty($tracks)) {
        rankings_cache_set($cacheKey, $tracks);
    }
    return $tracks;
}

/**
 * iTunes Top Movies (dynamic, real-time from Apple)
 */
function get_movie_charts(string $country = 'cz', int $limit = 20): array
{
    $cacheKey = "movies_{$country}_{$limit}";
    $cached = rankings_cache_get($cacheKey);
    if ($cached) return $cached;
    
    $url = "https://itunes.apple.com/{$country}/rss/topmovies/limit={$limit}/json";
    $response = hn_fetch($url, 8);
    
    if (!$response) return [];
    
    $data = json_decode($response, true);
    $entries = $data['feed']['entry'] ?? [];
    
    $movies = [];
    foreach ($entries as $i => $entry) {
        $image = $entry['im:image'][2]['label'] ?? $entry['im:image'][1]['label'] ?? '';
        
        // Extract year from release date if available
        $releaseDate = $entry['im:releaseDate']['attributes']['label'] ?? '';
        $year = '';
        if (preg_match('/\b(19|20)\d{2}\b/', $releaseDate, $m)) {
            $year = $m[0];
        }
        
        // Get genre/category
        $genre = $entry['category']['attributes']['label'] ?? '';
        
        // Get content rating if available
        $rating = $entry['im:contentType']['im:contentType']['attributes']['label'] ?? '';
        
        $movies[] = [
            'position' => $i + 1,
            'name' => $entry['im:name']['label'] ?? '',
            'year' => $year,
            'genre' => $genre,
            'image' => itunes_image_hires($image, 400),
            'url' => $entry['link']['attributes']['href'] ?? '',
            'price' => $entry['im:price']['label'] ?? '',
            'summary' => mb_substr($entry['summary']['label'] ?? '', 0, 200),
        ];
    }
    
    if (!empty($movies)) {
        rankings_cache_set($cacheKey, $movies);
    }
    return $movies;
}

/**
 * iTunes Top TV Seasons (dynamic, real-time from Apple)
 */
function get_tv_charts(string $country = 'us', int $limit = 20): array
{
    // Note: TV seasons feed works best with 'us' - Czech store has limited TV content
    $cacheKey = "tv_{$country}_{$limit}";
    $cached = rankings_cache_get($cacheKey);
    if ($cached) return $cached;
    
    $url = "https://itunes.apple.com/{$country}/rss/toptvseasons/limit={$limit}/json";
    $response = hn_fetch($url, 8);
    
    if (!$response) return [];
    
    $data = json_decode($response, true);
    $entries = $data['feed']['entry'] ?? [];
    
    $shows = [];
    foreach ($entries as $i => $entry) {
        $image = $entry['im:image'][2]['label'] ?? $entry['im:image'][1]['label'] ?? '';
        
        // Parse name - often includes "Season X"
        $fullName = $entry['im:name']['label'] ?? '';
        $name = $fullName;
        $season = '';
        
        // Try to extract show name and season
        if (preg_match('/^(.+?),?\s*(Season|Series|Série|Sezóna)\s*(\d+)/i', $fullName, $m)) {
            $name = trim($m[1], ', ');
            $season = "S{$m[3]}";
        }
        
        // Get genre
        $genre = $entry['category']['attributes']['label'] ?? '';
        
        // Extract year from release date
        $releaseDate = $entry['im:releaseDate']['attributes']['label'] ?? '';
        $year = '';
        if (preg_match('/\b(19|20)\d{2}\b/', $releaseDate, $m)) {
            $year = $m[0];
        }
        
        $shows[] = [
            'position' => $i + 1,
            'name' => $name,
            'full_name' => $fullName,
            'season' => $season,
            'year' => $year,
            'genre' => $genre,
            'image' => itunes_image_hires($image, 400),
            'url' => $entry['link']['attributes']['href'] ?? '',
            'price' => $entry['im:price']['label'] ?? '',
        ];
    }
    
    if (!empty($shows)) {
        rankings_cache_set($cacheKey, $shows);
    }
    return $shows;
}

// Countries for charts
const CHART_COUNTRIES = [
    'cz' => 'Česko',
    'sk' => 'Slovensko', 
    'us' => 'USA',
    'gb' => 'UK',
    'de' => 'Německo',
    'pl' => 'Polsko',
];

/**
 * Netflix Top 10 - Scrapes from Netflix's official top 10 website
 * Data is global/weekly based on hours watched
 */
function get_netflix_charts(string $type = 'films', string $country = 'cz', int $limit = 10): array
{
    $cacheKey = "netflix_{$type}_{$limit}";
    $cached = rankings_cache_get($cacheKey);
    if ($cached) return $cached;
    
    // Netflix Top 10 page - weekly global data
    // type: 'films' or 'tv'
    $url = "https://www.netflix.com/tudum/top10/{$type}";
    
    // Try to use Netflix's public API endpoint
    // This is their weekly top 10 data in JSON format
    $apiUrl = "https://www.netflix.com/tudum/top10/{$type}?lang=cs";
    
    // Fallback: Use hardcoded popular titles with Netflix links
    // Netflix doesn't have a public API, so we use their RSS/embed data where available
    // For now, we'll provide static top picks that update weekly manually
    
    // Try fetching from FlixPatrol which tracks Netflix charts
    $flixPatrolUrl = "https://flixpatrol.com/top10/netflix/czech-republic/";
    $response = hn_fetch($flixPatrolUrl, 8);
    
    $items = [];
    
    if ($response) {
        // Parse FlixPatrol HTML for Netflix top 10
        libxml_use_internal_errors(true);
        $doc = new DOMDocument();
        @$doc->loadHTML('<?xml encoding="utf-8"?>' . $response, LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($doc);
        
        // FlixPatrol structure: table rows with ranking data
        $tableId = $type === 'films' ? '1' : '2';
        $rows = $xpath->query("//div[contains(@class, 'tabular-chart')]//a[contains(@class, 'hover:underline')]");
        
        $position = 1;
        foreach ($rows as $row) {
            if ($position > $limit) break;
            
            /** @var \DOMElement $row */
            $name = trim($row->textContent);
            if (empty($name)) continue;
            
            $href = $row->getAttribute('href');
            
            $items[] = [
                'position' => $position,
                'name' => hn_fix_mojibake($name),
                'url' => $href ? "https://flixpatrol.com{$href}" : '',
                'image' => '',
                'source' => 'Netflix CZ',
                'type' => $type === 'films' ? 'film' : 'serial',
            ];
            $position++;
        }
    }
    
    // If FlixPatrol failed, provide fallback with Netflix search links
    if (empty($items)) {
        // Return empty with a note
        return [];
    }
    
    if (!empty($items)) {
        rankings_cache_set($cacheKey, $items);
    }
    return $items;
}

/**
 * Česká televize - iVysílání TOP pořady
 * Scrapes from Czech TV's iVysilani website
 */
function get_ct_charts(int $limit = 10): array
{
    $cacheKey = "ct_top_{$limit}";
    $cached = rankings_cache_get($cacheKey);
    if ($cached) return $cached;
    
    // ČT iVysílání nejsledovanější
    $url = "https://www.ceskatelevize.cz/ivysilani/ajax/top/";
    $response = hn_fetch($url, 8);
    
    $items = [];
    
    // Fallback: Try the main iVysilani page
    if (!$response) {
        $url = "https://www.ceskatelevize.cz/ivysilani/";
        $response = hn_fetch($url, 8);
    }
    
    if ($response) {
        libxml_use_internal_errors(true);
        $doc = new DOMDocument();
        @$doc->loadHTML('<?xml encoding="utf-8"?>' . $response, LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($doc);
        
        // Try to find popular/top content sections
        $cards = $xpath->query("//article[contains(@class, 'programme')]|//div[contains(@class, 'programme-item')]|//a[contains(@class, 'programme')]");
        
        $position = 1;
        foreach ($cards as $card) {
            if ($position > $limit) break;
            
            $titleNode = $xpath->query(".//h3|.//h4|.//span[contains(@class, 'title')]", $card)->item(0);
            $linkNode = $xpath->query(".//a/@href|./@href", $card)->item(0);
            $imgNode = $xpath->query(".//img/@src|.//img/@data-src", $card)->item(0);
            
            $name = $titleNode ? trim($titleNode->textContent) : '';
            if (empty($name)) continue;
            
            $link = $linkNode ? $linkNode->nodeValue : '';
            $image = $imgNode ? $imgNode->nodeValue : '';
            
            // Make absolute URLs
            if ($link && !str_starts_with($link, 'http')) {
                $link = "https://www.ceskatelevize.cz" . $link;
            }
            if ($image && !str_starts_with($image, 'http')) {
                $image = "https://www.ceskatelevize.cz" . $image;
            }
            
            $items[] = [
                'position' => $position,
                'name' => hn_fix_mojibake($name),
                'url' => $link,
                'image' => $image,
                'source' => 'ČT iVysílání',
            ];
            $position++;
        }
    }
    
    if (!empty($items)) {
        rankings_cache_set($cacheKey, $items);
    }
    return $items;
}

// Handle API request
$type = $_GET['type'] ?? 'music';
$country = $_GET['country'] ?? 'cz';
$limit = min((int)($_GET['limit'] ?? 25), 50);

// Validate country
if (!isset(CHART_COUNTRIES[$country])) {
    $country = 'cz';
}

// For TV, default to US since Czech iTunes has limited TV content
$tvCountry = $country;
if ($type === 'tv' && !in_array($country, ['us', 'gb'])) {
    $tvCountry = 'us';
}

$result = [];

switch ($type) {
    case 'music':
        $result = [
            'type' => 'music',
            'country' => $country,
            'country_name' => CHART_COUNTRIES[$country] ?? $country,
            'items' => get_music_charts($country, $limit),
            'updated' => date('H:i'),
            'source' => 'Apple Music',
        ];
        break;
        
    case 'movies':
        $result = [
            'type' => 'movies',
            'country' => $country,
            'country_name' => CHART_COUNTRIES[$country] ?? $country,
            'items' => get_movie_charts($country, $limit),
            'updated' => date('H:i'),
            'source' => 'iTunes',
            'period' => 'Tento týden',
        ];
        break;
        
    case 'tv':
        $result = [
            'type' => 'tv',
            'country' => $tvCountry,
            'country_name' => CHART_COUNTRIES[$tvCountry] ?? $tvCountry,
            'items' => get_tv_charts($tvCountry, $limit),
            'updated' => date('H:i'),
            'source' => 'iTunes',
            'period' => 'Tento týden',
            'note' => $tvCountry !== $country ? 'TV žebříčky z USA (český iTunes nemá dostatek TV obsahu)' : null,
        ];
        break;
    
    case 'netflix':
    case 'netflix-films':
        $result = [
            'type' => 'netflix-films',
            'country' => 'cz',
            'country_name' => 'Česko',
            'items' => get_netflix_charts('films', 'cz', $limit),
            'updated' => date('H:i'),
            'source' => 'Netflix',
            'period' => 'Tento týden',
        ];
        break;
        
    case 'netflix-tv':
        $result = [
            'type' => 'netflix-tv',
            'country' => 'cz',
            'country_name' => 'Česko',
            'items' => get_netflix_charts('tv', 'cz', $limit),
            'updated' => date('H:i'),
            'source' => 'Netflix',
            'period' => 'Tento týden',
        ];
        break;
        
    case 'ct':
        $result = [
            'type' => 'ct',
            'country' => 'cz',
            'country_name' => 'Česko',
            'items' => get_ct_charts($limit),
            'updated' => date('H:i'),
            'source' => 'ČT iVysílání',
            'period' => 'Nejsledovanější',
        ];
        break;
        
    case 'countries':
        $result = [
            'type' => 'countries',
            'countries' => CHART_COUNTRIES,
        ];
        break;
        
    default:
        $result = ['error' => 'Invalid type. Use: music, movies, tv, netflix, netflix-films, netflix-tv, ct'];
}

hn_json($result);
