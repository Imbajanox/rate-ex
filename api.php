<?php
/**
 * Currency Converter API Proxy
 *
 * This PHP script acts as a secure backend proxy to fetch exchange rates
 * from an external API while keeping the API key hidden from the frontend.
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set headers for JSON response and CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed. Use POST.']);
    exit();
}

// Configuration
$config = [
    // Choose API provider: 'exchangerate-api' or 'freecurrencyapi'
    'api_provider' => 'frankfurter', // Change to 'freecurrencyapi' to use FreeCurrencyAPI

    // ExchangeRate-API.com configuration (free: 2,000 requests/month)
    // Get API key: https://www.exchangerate-api.com/
    'exchangerate_api' => [
        'api_key' => 'YOUR_EXCHANGERATE_API_KEY_HERE',
        'api_url' => 'https://v6.exchangerate-api.com/v6/',
    ],

    // FreeCurrencyAPI.com configuration (free: 100,000 requests/month)
    // Get API key: https://freecurrencyapi.com/
    'freecurrencyapi' => [
        'api_key' => 'fca_live_BFcTfPbiZA2763GDnNUSDZQ40rEPGxqJo1256ojW',
        'api_url' => 'https://api.freecurrencyapi.com/v1/latest',
    ],

     // Frankfurter configuration (Free, No API Key, based on ECB rates)
    // Source: https://frankfurter.dev/
    'frankfurter' => [
        // API key is not required for this service
        'api_url' => 'https://api.frankfurter.dev/v1/latest',
    ],

    'timeout' => 10,
    'cache_duration' => 300, // Cache for 5 minutes (300 seconds)
    'cache_file' => __DIR__ . '/cache/rates_cache.json'
];

try {
    // Get base currency from POST data
    $baseCurrency = strtoupper(trim($_POST['base'] ?? ''));

    // Validate base currency
    if (empty($baseCurrency) || !preg_match('/^[A-Z]{3}$/', $baseCurrency)) {
        throw new Exception('Invalid or missing base currency');
    }

    // Check if we have cached data
    $cachedData = getCachedData($baseCurrency, $config['cache_file'], $config['cache_duration']);

    if ($cachedData !== null) {
        // Return cached data
        echo json_encode([
            'success' => true,
            'base' => $baseCurrency,
            'rates' => $cachedData['rates'],
            'timestamp' => $cachedData['timestamp'],
            'cached' => true
        ]);
        exit();
    }

    // Fetch fresh data from API
    $rates = fetchExchangeRates($baseCurrency, $config);

    if ($rates !== null) {
        // Cache the data
        cacheData($baseCurrency, $rates, $config['cache_file']);

        // Return the data
        echo json_encode([
            'success' => true,
            'base' => $baseCurrency,
            'rates' => $rates,
            'timestamp' => time(),
            'cached' => false
        ]);
    } else {
        throw new Exception('Failed to fetch exchange rates');
    }

} catch (Exception $e) {
    // Log error (in a real application, you'd use proper logging)
    error_log('Currency Converter API Error: ' . $e->getMessage());

    // Return error response
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

/**
 * Fetch exchange rates from the external API
 */
function fetchExchangeRates($baseCurrency, $config) {
    $provider = $config['api_provider'];

    if ($provider === 'exchangerate-api') {
        return fetchFromExchangeRateAPI($baseCurrency, $config);
    } elseif ($provider === 'freecurrencyapi') {
        return fetchFromFreeCurrencyAPI($baseCurrency, $config);
    } elseif ($provider === 'frankfurter') { // <<< NEW: Frankfurter provider
        return fetchFromFrankfurter($baseCurrency, $config);
    } else {
        throw new Exception('Invalid API provider configured: ' . $provider);
    }
}

/**
 * Fetch rates from ExchangeRate-API.com
 */
function fetchFromExchangeRateAPI($baseCurrency, $config) {
    $apiKey = $config['exchangerate_api']['api_key'];
    $baseUrl = $config['exchangerate_api']['api_url'];

    if ($apiKey === 'YOUR_EXCHANGERATE_API_KEY_HERE') {
        throw new Exception('ExchangeRate-API key not configured');
    }

    $url = $baseUrl . $apiKey . '/latest/' . $baseCurrency;

    // Initialize cURL session
    $ch = curl_init();

    // Set cURL options
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => $config['timeout'],
        CURLOPT_SSL_VERIFYPEER => false, // Disable for development
        CURLOPT_SSL_VERIFYHOST => 0,     // Disable for development
        CURLOPT_USERAGENT => 'Currency Converter App',
        CURLOPT_FAILONERROR => true,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Content-Type: application/json'
        ]
    ]);

    // Execute the request
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    // Close cURL session
    curl_close($ch);

    // Check for errors
    if ($error) {
        throw new Exception('API request failed: ' . $error);
    }

    if ($httpCode !== 200) {
        throw new Exception('API returned HTTP status: ' . $httpCode);
    }

    // Parse JSON response
    $data = json_decode($response, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Failed to parse API response: ' . json_last_error_msg());
    }

    // Check if API returned an error
    if (isset($data['error'])) {
        throw new Exception('API error: ' . $data['error']);
    }

    // Validate response structure
    if (!isset($data['conversion_rates']) || !is_array($data['conversion_rates'])) {
        throw new Exception('Invalid API response structure');
    }

    return $data['conversion_rates'];
}

/**
 * Fetch rates from FreeCurrencyAPI.com
 */
function fetchFromFreeCurrencyAPI($baseCurrency, $config) {
    $apiKey = $config['freecurrencyapi']['api_key'];
    $baseUrl = $config['freecurrencyapi']['api_url'];

    // Note: FreeCurrencyAPI key check is now moved out of the config for this example
    // as you have a live key provided in the original code.

    // Build URL with query parameters
    $url = $baseUrl . '?apikey=' . urlencode($apiKey) . '&base_currency=' . urlencode($baseCurrency);

    // Initialize cURL session
    $ch = curl_init();

    // Set cURL options
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => $config['timeout'],
        CURLOPT_SSL_VERIFYPEER => false, // Disable for development
        CURLOPT_SSL_VERIFYHOST => 0,     // Disable for development
        CURLOPT_USERAGENT => 'Currency Converter App',
        CURLOPT_FAILONERROR => true,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Content-Type: application/json'
        ]
    ]);

    // Execute the request
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    // Close cURL session
    curl_close($ch);

    // Check for errors
    if ($error) {
        throw new Exception('API request failed: ' . $error);
    }

    if ($httpCode !== 200) {
        throw new Exception('API returned HTTP status: ' . $httpCode);
    }

    // Parse JSON response
    $data = json_decode($response, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Failed to parse API response: ' . json_last_error_msg());
    }

    // Check if API returned an error
    if (isset($data['message'])) {
        throw new Exception('API error: ' . $data['message']);
    }

    // Validate response structure for FreeCurrencyAPI
    if (!isset($data['data']) || !is_array($data['data'])) {
        throw new Exception('Invalid API response structure');
    }

    return $data['data'];
}

/**
 * Fetch rates from Frankfurter.dev
 * Note: This service requires BASE to be one of the supported currencies.
 */
function fetchFromFrankfurter($baseCurrency, $config) {
    $baseUrl = $config['frankfurter']['api_url'];

    // Frankfurter endpoint: https://api.frankfurter.dev/v1/latest?from={BASE}
    $url = $baseUrl . '?from=' . urlencode($baseCurrency);

    // Initialize cURL session
    $ch = curl_init();

    // Set cURL options (reusing common settings)
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => $config['timeout'],
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_USERAGENT => 'Currency Converter App (Frankfurter)',
        CURLOPT_FAILONERROR => true,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'Content-Type: application/json'
        ]
    ]);

    // Execute the request
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    // Close cURL session
    curl_close($ch);

    // Check for errors
    if ($error) {
        throw new Exception('Frankfurter API request failed: ' . $error);
    }

    if ($httpCode !== 200) {
        // Frankfurter returns 400 if the base currency is invalid
        throw new Exception('Frankfurter API returned HTTP status: ' . $httpCode . ' (Check if base currency is supported)');
    }

    // Parse JSON response
    $data = json_decode($response, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Failed to parse Frankfurter API response: ' . json_last_error_msg());
    }
    
    // Frankfurter structure check: rates field should exist and be an array
    if (!isset($data['rates']) || !is_array($data['rates'])) {
        throw new Exception('Invalid Frankfurter API response structure or data missing.');
    }

    return $data['rates'];
}

/**
 * Cache exchange rate data
 */
function cacheData($baseCurrency, $rates, $cacheFile) {
    $cacheDir = dirname($cacheFile);

    // Create cache directory if it doesn't exist
    if (!is_dir($cacheDir)) {
        mkdir($cacheDir, 0755, true);
    }

    // Load existing cache or create new structure
    $cache = [];
    if (file_exists($cacheFile)) {
        $cacheData = file_get_contents($cacheFile);
        if ($cacheData !== false) {
            $decoded = json_decode($cacheData, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $cache = $decoded;
            }
        }
    }

    // Update cache for this base currency
    $cache[$baseCurrency] = [
        'rates' => $rates,
        'timestamp' => time()
    ];

    // Save cache
    $jsonCache = json_encode($cache, JSON_PRETTY_PRINT);
    if ($jsonCache === false) {
        error_log('Failed to encode cache data');
        return false;
    }

    $result = file_put_contents($cacheFile, $jsonCache, LOCK_EX);
    return $result !== false;
}

/**
 * Get cached data if it's still valid
 */
function getCachedData($baseCurrency, $cacheFile, $cacheDuration) {
    if (!file_exists($cacheFile)) {
        return null;
    }

    $cacheData = file_get_contents($cacheFile);
    if ($cacheData === false) {
        return null;
    }

    $cache = json_decode($cacheData, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($cache)) {
        return null;
    }

    // Check if we have cached data for this base currency
    if (!isset($cache[$baseCurrency])) {
        return null;
    }

    $cachedEntry = $cache[$baseCurrency];

    // Check if cache is still valid
    if (!isset($cachedEntry['timestamp']) || !isset($cachedEntry['rates'])) {
        return null;
    }

    $age = time() - $cachedEntry['timestamp'];
    if ($age > $cacheDuration) {
        return null; // Cache expired
    }

    return $cachedEntry;
}

/**
 * Clean up old cache files (optional utility function)
 */
function cleanupCache($cacheFile, $maxAge = 3600) {
    if (!file_exists($cacheFile)) {
        return;
    }

    $cacheData = file_get_contents($cacheFile);
    if ($cacheData === false) {
        return;
    }

    $cache = json_decode($cacheData, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($cache)) {
        return;
    }

    $currentTime = time();
    $updatedCache = [];

    foreach ($cache as $baseCurrency => $data) {
        if (isset($data['timestamp']) && ($currentTime - $data['timestamp']) <= $maxAge) {
            $updatedCache[$baseCurrency] = $data;
        }
    }

    // Save cleaned cache
    if (count($updatedCache) !== count($cache)) {
        $jsonCache = json_encode($updatedCache, JSON_PRETTY_PRINT);
        if ($jsonCache !== false) {
            file_put_contents($cacheFile, $jsonCache, LOCK_EX);
        }
    }
}
?>