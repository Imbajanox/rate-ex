<?php
/**
 * Configuration file for Currency Converter
 *
 * Copy this file to config.php and update with your settings
 */

return [
    // Exchange Rate API Configuration
    'api' => [
        'key' => 'YOUR_EXCHANGERATE_API_KEY_HERE', // Get from https://www.exchangerate-api.com/
        'base_url' => 'https://v6.exchangerate-api.com/v6/',
        'timeout' => 10, // Request timeout in seconds
    ],

    // Cache Configuration
    'cache' => [
        'enabled' => true,
        'duration' => 300, // Cache duration in seconds (5 minutes)
        'directory' => __DIR__ . '/cache/',
        'file' => 'rates_cache.json',
    ],

    // Application Settings
    'app' => [
        'name' => 'Currency Converter',
        'version' => '1.0.0',
        'supported_currencies' => [
            'USD', 'EUR', 'GBP', 'JPY', 'AUD', 'CAD', 'CHF', 'CNY', 'INR', 'MXN',
            'BRL', 'RUB', 'ZAR', 'SGD', 'HKD', 'SEK', 'NOK', 'NZD', 'KRW', 'TRY'
        ],
    ],

    // Security Settings
    'security' => [
        'max_requests_per_minute' => 60,
        'allowed_origins' => ['*'], // For production, specify your domain
    ]
];
?>