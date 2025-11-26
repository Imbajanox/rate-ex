# API Provider Switch Guide

This guide shows you how to switch between different API providers for the currency converter.

## Quick Switch Steps

### Switch to FreeCurrencyAPI (Recommended)

1. Open `api.php`
2. Change the provider:
   ```php
   'api_provider' => 'freecurrencyapi', // Change from 'exchangerate-api'
   ```
3. Add your FreeCurrencyAPI key:
   ```php
   'freecurrencyapi' => [
       'api_key' => 'your_freecurrencyapi_key_here', // Replace this
   ],
   ```

### Switch to ExchangeRate-API

1. Open `api.php`
2. Change the provider:
   ```php
   'api_provider' => 'exchangerate-api', // Change from 'freecurrencyapi'
   ```
3. Add your ExchangeRate-API key:
   ```php
   'exchangerate_api' => [
       'api_key' => 'your_exchangerate_api_key_here', // Replace this
   ],
   ```

## API Provider Comparison

| Feature | ExchangeRate-API | FreeCurrencyAPI (Recommended) |
|---------|------------------|------------------------------|
| **Free Tier** | 2,000 requests/month | 100,000 requests/month |
| **Currencies** | 170+ | 150+ |
| **Update Frequency** | Hourly | Multiple times per day |
| **API Stability** | Very stable | Very stable |
| **Setup Difficulty** | Easy | Easy |

## Configuration Example

```php
// Choose your provider
'api_provider' => 'freecurrencyapi', // or 'exchangerate-api'

// Configure both (you can have both ready)
'exchangerate_api' => [
    'api_key' => 'your_exchangerate_api_key_here',
    'api_url' => 'https://v6.exchangerate-api.com/v6/',
],

'freecurrencyapi' => [
    'api_key' => 'your_freecurrencyapi_key_here',
    'api_url' => 'https://api.freecurrencyapi.com/v1/latest',
],
```

## Testing Your Setup

1. Configure your chosen provider
2. Visit the application in your browser
3. Try converting between currencies
4. Check for error messages

### Common Error Messages

- `"ExchangeRate-API key not configured"` - Add your ExchangeRate-API key
- `"FreeCurrencyAPI key not configured"` - Add your FreeCurrencyAPI key
- `"API request failed"` - Check your internet connection and API key
- `"API returned HTTP status: 401"` - Your API key is invalid

## API Key Setup Links

- **[ExchangeRate-API.com](https://www.exchangerate-api.com/)** - Get your free key
- **[FreeCurrencyAPI.com](https://freecurrencyapi.com/)** - Get your free key (recommended)

## Caching Notes

- Both providers use the same caching system (5 minutes)
- Cache files are stored in `/cache/rates_cache.json`
- Switching providers will create new cache entries
- Cache reduces API calls and improves performance

## Production Tips

1. **Use FreeCurrencyAPI** - Much higher free tier limits
2. **Monitor usage** - Check your API dashboard monthly
3. **Consider paid tiers** if you exceed limits
4. **Keep your API keys secure** - Never commit them to git
5. **Use HTTPS** in production for secure API calls

## Fallback Option

You can implement a simple fallback by catching exceptions and trying the other provider:

```php
try {
    $rates = fetchExchangeRates($baseCurrency, $config);
} catch (Exception $e) {
    // Try the other provider as fallback
    $config['api_provider'] = ($config['api_provider'] === 'exchangerate-api')
        ? 'freecurrencyapi'
        : 'exchangerate-api';
    $rates = fetchExchangeRates($baseCurrency, $config);
}
```

*(Note: This fallback logic is not implemented by default, but you can add it if needed)*