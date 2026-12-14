<?php
/**
 * Ada County CrimeMapper proxy with file cache
 * Drop this next to boise_map.html
 * Requires a writable cache/ directory (or the script will try to create it)
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=300'); // browser cache 5 min

$cacheDir  = __DIR__ . '/cache';
$cacheFile = $cacheDir . '/crime_recent.geojson';
$maxAge    = 6 * 3600; // 6 hours

// Serve fresh cache if available
if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $maxAge) {
    readfile($cacheFile);
    exit;
}

// Build query (most recent 500)
$params = [
    'f'                  => 'geojson',
    'where'              => '1=1',
    'outFields'          => 'AGENCY,CATEGORY,Case_Number,Crime_Against_Category,NIBRDesc,ReportedDate,Status,Address,City',
    'returnGeometry'     => 'true',
    'outSR'              => '4326',
    'resultRecordCount'  => 500,
    'orderByFields'      => 'ReportedDate DESC',
];
$url = 'https://gisprodapi.adacounty.id.gov/arcgis/rest/services/CrimeMapper/Public_Crime/MapServer/1/query?' . http_build_query($params);

$json = false;
if (function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_USERAGENT      => 'BoiseCrimeProxy/1.0',
        CURLOPT_FOLLOWLOCATION => true,
    ]);
    $json = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($code !== 200) $json = false;
} else {
    $ctx = stream_context_create(['http' => ['timeout' => 30, 'user_agent' => 'BoiseCrimeProxy/1.0']]);
    $json = @file_get_contents($url, false, $ctx);
}

if ($json && strlen($json) > 100) {
    if (!is_dir($cacheDir)) @mkdir($cacheDir, 0755, true);
    @file_put_contents($cacheFile, $json);
    echo $json;
    exit;
}

// Fallback to any existing cache, even if stale
if (file_exists($cacheFile)) {
    readfile($cacheFile);
    exit;
}

// Last resort
echo '{"type":"FeatureCollection","features":[]}';
