/**
 * Enterprise Currency Converter
 * Professional currency conversion application with real-time exchange rates
 */

class EnterpriseCurrencyConverter {
    constructor() {
        // Check if converter elements exist on the page
        if (!this.checkConverterExists()) {
            console.log('Currency converter elements not found - skipping initialization');
            return;
        }

        this.initializeElements();
        this.attachEventListeners();
        this.exchangeRates = null;
        this.lastUpdated = null;
        this.marketData = null;
    }

    checkConverterExists() {
        // Check if key converter elements exist
        return document.getElementById('amount') &&
               document.getElementById('from-currency') &&
               document.getElementById('to-currency') &&
               document.getElementById('convert-btn');
    }

    initializeElements() {
        // Input elements
        this.amountInput = document.getElementById('amount');
        this.fromCurrency = document.getElementById('from-currency');
        this.toCurrency = document.getElementById('to-currency');
        this.currencySuffix = document.getElementById('currency-suffix');

        // Button elements
        this.convertBtn = document.getElementById('convert-btn');
        this.swapBtn = document.getElementById('swap-currencies');

        // Display elements
        this.resultContainer = document.getElementById('result-container');
        this.fromResult = document.getElementById('from-result');
        this.toResult = document.getElementById('to-result');
        this.exchangeRateDisplay = document.getElementById('exchange-rate');
        this.lastUpdatedDisplay = document.getElementById('last-updated');

        // Status elements
        this.loading = document.getElementById('loading');
        this.errorMessage = document.getElementById('error-message');
        this.errorText = document.getElementById('error-text');

        // Enterprise elements
        this.statusIndicator = document.querySelector('.status-indicator');
        this.statusText = document.querySelector('.status-text');
        this.flagIcons = document.querySelectorAll('.flag-icon');
    }

    attachEventListeners() {
        // Only attach listeners if elements exist
        if (!this.convertBtn || !this.swapBtn || !this.amountInput) {
            return;
        }

        this.convertBtn.addEventListener('click', () => this.convertCurrency());
        this.swapBtn.addEventListener('click', () => this.swapCurrencies());

        // Allow Enter key to convert
        if (this.amountInput) {
            this.amountInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    this.convertCurrency();
                }
            });

            // Clear error message when user starts typing
            this.amountInput.addEventListener('input', () => {
                this.hideError();
            });
        }

        // Auto-convert when currency selection changes
        if (this.fromCurrency) {
            this.fromCurrency.addEventListener('change', () => {
                this.updateFlagIcon('from');
                this.updateCurrencySuffix();
                if (this.resultContainer && this.resultContainer.classList.contains('hidden') === false) {
                    this.convertCurrency();
                }
            });
        }

        if (this.toCurrency) {
            this.toCurrency.addEventListener('change', () => {
                this.updateFlagIcon('to');
                if (this.resultContainer && this.resultContainer.classList.contains('hidden') === false) {
                    this.convertCurrency();
                }
            });
        }

        // Update flag icons and currency suffix on load
        this.updateAllFlagIcons();
        this.updateCurrencySuffix();

        // Add enterprise button interactions
        this.addEnterpriseInteractions();
    }

    addEnterpriseInteractions() {
        // Add ripple effect to buttons
        const buttons = document.querySelectorAll('.btn-primary, .btn-secondary, .swap-button');
        buttons.forEach(button => {
            button.addEventListener('click', (e) => {
                this.createRippleEffect(e, button);
            });
        });

        // Add hover effects for cards
        const cards = document.querySelectorAll('.enterprise-card, .info-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-2px)';
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
            });
        });
    }

    createRippleEffect(event, button) {
        const ripple = document.createElement('span');
        ripple.classList.add('ripple');

        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;

        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';

        button.appendChild(ripple);

        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    updateFlagIcon(type) {
        const currencySelect = type === 'from' ? this.fromCurrency : this.toCurrency;

        if (!currencySelect) {
            return;
        }

        const currency = currencySelect.value;

        const flagIcon = type === 'from'
            ? document.querySelector('[data-currency="USD"]') // From flag
            : document.querySelector('[data-currency="EUR"]'); // To flag

        if (flagIcon) {
            const flag = this.getCountryFlag(currency);
            flagIcon.textContent = flag;
            flagIcon.dataset.currency = currency;
        }
    }

    updateAllFlagIcons() {
        this.updateFlagIcon('from');
        this.updateFlagIcon('to');
    }

    updateCurrencySuffix() {
        if (this.currencySuffix && this.fromCurrency) {
            this.currencySuffix.textContent = this.fromCurrency.value;
        }
    }

    getCountryFlag(currencyCode) {
        const flags = {
            'USD': '🇺🇸',
            'EUR': '🇪🇺',
            'GBP': '🇬🇧',
            'JPY': '🇯🇵',
            'AUD': '🇦🇺',
            'CAD': '🇨🇦',
            'CHF': '🇨🇭',
            'CNY': '🇨🇳',
            'INR': '🇮🇳',
            'MXN': '🇲🇽',
            'SGD': '🇸🇬',
            'HKD': '🇭🇰',
            'SEK': '🇸🇪',
            'NOK': '🇳🇴',
            'NZD': '🇳🇿',
            'ZAR': '🇿🇦'
        };
        return flags[currencyCode] || '🏳️';
    }

    async convertCurrency() {
        const amount = parseFloat(this.amountInput.value);
        const from = this.fromCurrency.value;
        const to = this.toCurrency.value;

        // Validation
        if (isNaN(amount) || amount <= 0) {
            this.showError('Please enter a valid amount greater than 0');
            return;
        }

        if (from === to) {
            this.showError('Please select different currencies for conversion');
            return;
        }

        try {
            this.showLoading();
            this.updateStatus('fetching', 'Fetching rates...');
            this.hideError();

            // Fetch exchange rates from PHP backend
            const rates = await this.fetchExchangeRates(from);

            if (!rates || !rates[to]) {
                throw new Error(`Exchange rate not available for ${to}`);
            }

            const result = amount * rates[to];
            const exchangeRate = rates[to];

            this.displayResult(result, amount, from, to, exchangeRate);
            this.updateStatus('online', 'Live Market');

        } catch (error) {
            console.error('Conversion error:', error);
            this.showError('Unable to fetch exchange rates. Please try again later.');
            this.updateStatus('offline', 'Service Unavailable');
        } finally {
            this.hideLoading();
        }
    }

    async fetchExchangeRates(baseCurrency) {
        try {
            const response = await fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `base=${encodeURIComponent(baseCurrency)}`
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.error) {
                throw new Error(data.error);
            }

            if (!data.rates) {
                throw new Error('Invalid response format from server');
            }

            this.exchangeRates = data.rates;
            this.lastUpdated = new Date();

            return data.rates;

        } catch (error) {
            console.error('API fetch error:', error);
            throw error;
        }
    }

    displayResult(result, originalAmount, fromCurrency, toCurrency, exchangeRate) {
        // Format the result with appropriate decimal places
        const formattedResult = this.formatCurrency(result, toCurrency);
        const formattedOriginal = this.formatCurrency(originalAmount, fromCurrency);
        const formattedExchangeRate = `1 ${fromCurrency} = ${this.formatCurrency(exchangeRate, toCurrency)}`;

        // Update the display
        this.fromResult.textContent = `${formattedOriginal} ${fromCurrency}`;
        this.toResult.textContent = `${formattedResult} ${toCurrency}`;
        this.exchangeRateDisplay.textContent = formattedExchangeRate;

        // Update last updated time
        if (this.lastUpdated) {
            const timeString = this.lastUpdated.toLocaleString('en-US', {
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            this.lastUpdatedDisplay.textContent = `Market rates as of ${timeString}`;
        }

        // Show result container with animation
        this.resultContainer.classList.remove('hidden');

        // Add animation class
        this.resultContainer.style.animation = 'none';
        this.resultContainer.offsetHeight; // Trigger reflow
        this.resultContainer.style.animation = 'slideInUp 0.4s ease-out';

        // Scroll to results
        this.resultContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    formatCurrency(amount, currency) {
        // Determine appropriate decimal places based on currency
        const currenciesWithFewerDecimals = ['JPY', 'KRW', 'VND', 'CLP', 'HUF'];
        const currenciesWithThreeDecimals = ['BHD', 'IQD', 'JOD', 'KWD', 'LYD', 'OMR', 'TND'];

        let decimals = 2; // default

        if (currenciesWithFewerDecimals.includes(currency)) {
            decimals = 0;
        } else if (currenciesWithThreeDecimals.includes(currency)) {
            decimals = 3;
        }

        // Format the number
        const formattedNumber = amount.toFixed(decimals);

        // Add thousand separators
        const parts = formattedNumber.split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');

        return parts.join('.');
    }

    swapCurrencies() {
        const fromValue = this.fromCurrency.value;
        const toValue = this.toCurrency.value;

        this.fromCurrency.value = toValue;
        this.toCurrency.value = fromValue;

        // Update flag icons and currency suffix
        this.updateAllFlagIcons();
        this.updateCurrencySuffix();

        // If there's already a result, re-calculate with swapped currencies
        if (this.resultContainer.classList.contains('hidden') === false) {
            this.convertCurrency();
        }

        // Add animation to swap button
        this.swapBtn.style.transform = 'rotate(360deg)';
        setTimeout(() => {
            this.swapBtn.style.transform = '';
        }, 300);
    }

    updateStatus(type, text) {
        if (this.statusIndicator && this.statusText) {
            this.statusIndicator.className = 'status-indicator';

            switch(type) {
                case 'online':
                    this.statusIndicator.classList.add('online');
                    break;
                case 'offline':
                    this.statusIndicator.style.background = 'var(--accent-color)';
                    break;
                case 'fetching':
                    this.statusIndicator.style.background = 'var(--warning-color)';
                    break;
            }

            this.statusText.textContent = text;
        }
    }

    showLoading() {
        this.loading.classList.remove('hidden');
        this.convertBtn.disabled = true;
        this.convertBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Calculating...';
    }

    hideLoading() {
        this.loading.classList.add('hidden');
        this.convertBtn.disabled = false;
        this.convertBtn.innerHTML = '<i class="fas fa-calculator"></i> Calculate Exchange';
    }

    showError(message) {
        if (this.errorText) {
            this.errorText.textContent = message;
        }
        this.errorMessage.classList.remove('hidden');
        this.resultContainer.classList.add('hidden');

        // Animate error appearance
        this.errorMessage.style.animation = 'slideInUp 0.3s ease-out';
    }

    hideError() {
        if (this.errorMessage) {
            this.errorMessage.classList.add('hidden');
        }
    }

    // Utility method to validate currency code
    isValidCurrencyCode(code) {
        const validCodes = [
            'USD', 'EUR', 'GBP', 'JPY', 'AUD', 'CAD', 'CHF', 'CNY', 'INR', 'MXN',
            'SGD', 'HKD', 'SEK', 'NOK', 'NZD', 'ZAR', 'BRL', 'RUB', 'ZAR', 'TRY',
            'PLN', 'THB', 'IDR', 'HUF', 'CZK', 'ILS', 'CLP', 'PHP', 'AED', 'COP',
            'SAR', 'MYR', 'RON', 'AFN', 'ALL', 'AMD', 'ANG', 'AOA', 'ARS', 'AWG',
            'AZN', 'BAM', 'BBD', 'BDT', 'BGN', 'BHD', 'BIF', 'BMD', 'BND', 'BOB',
            'BOV', 'BRL', 'BSD', 'BTN', 'BWP', 'BYN', 'BZD', 'CDF', 'CHE', 'CHW',
            'CLF', 'CNH', 'CUC', 'CUP', 'CVE', 'DJF', 'DKK', 'DOP', 'DZD', 'EGP',
            'ERN', 'ETB', 'FJD', 'FKP', 'GEL', 'GGP', 'GHS', 'GIP', 'GMD', 'GNF',
            'GTQ', 'GYD', 'HKD', 'HNL', 'HRK', 'HTG', 'IMP', 'IQD', 'IRR', 'ISK',
            'JEP', 'JMD', 'JOD', 'KES', 'KGS', 'KHR', 'KMF', 'KPW', 'KWD', 'KYD',
            'KZT', 'LAK', 'LBP', 'LKR', 'LRD', 'LSL', 'LYD', 'MAD', 'MDL', 'MGA',
            'MKD', 'MMK', 'MNT', 'MOP', 'MRU', 'MUR', 'MVR', 'MWK', 'MXN', 'MXV',
            'MYR', 'MZN', 'NAD', 'NGN', 'NIO', 'NOK', 'NPR', 'OMR', 'PAB', 'PEN',
            'PGK', 'PKR', 'PLN', 'PYG', 'QAR', 'RON', 'RSD', 'RUB', 'RWF', 'SAR',
            'SBD', 'SCR', 'SDG', 'SEK', 'SGD', 'SHP', 'SLE', 'SLL', 'SOS', 'SRD',
            'SSP', 'STN', 'SVC', 'SYP', 'SZL', 'THB', 'TJS', 'TMT', 'TND', 'TOP',
            'TRY', 'TTD', 'TWD', 'TZS', 'UAH', 'UGX', 'USN', 'UYI', 'UYU', 'UYW',
            'UZS', 'VED', 'VES', 'VND', 'VUV', 'WST', 'XAF', 'XAG', 'XAU', 'XBA',
            'XBB', 'XBC', 'XBD', 'XCD', 'XDR', 'XOF', 'XPD', 'XPF', 'XPT', 'XSU',
            'XTS', 'XUA', 'XXX', 'YER', 'ZMW', 'ZWL'
        ];
        return validCodes.includes(code.toUpperCase());
    }

    // Method to refresh exchange rates
    async refreshRates() {
        try {
            this.showLoading();
            this.updateStatus('fetching', 'Refreshing rates...');
            const currentBase = this.fromCurrency.value;
            await this.fetchExchangeRates(currentBase);
            this.hideError();
            this.updateStatus('online', 'Live Market');
        } catch (error) {
            this.showError('Failed to refresh exchange rates');
            this.updateStatus('offline', 'Service Unavailable');
        } finally {
            this.hideLoading();
        }
    }

    // Simulate live market data updates
    startMarketSimulation() {
        // Only start simulation if this is a converter page
        if (!this.checkConverterExists()) {
            return;
        }

        setInterval(() => {
            this.updateMarketData();
        }, 30000); // Update every 30 seconds
    }

    updateMarketData() {
        const marketItems = document.querySelectorAll('.market-item');
        marketItems.forEach(item => {
            const pairElement = item.querySelector('.market-pair');
            const rateElement = item.querySelector('.market-rate');
            const changeElement = item.querySelector('.market-change');

            if (pairElement && rateElement && changeElement) {
                // Simulate small price changes
                const currentRate = parseFloat(rateElement.textContent);
                const change = (Math.random() - 0.5) * 0.01; // Random change between -0.5% and 0.5%
                const newRate = currentRate * (1 + change);

                rateElement.textContent = newRate.toFixed(4);

                const changePercent = (change * 100).toFixed(2);
                changeElement.textContent = change >= 0 ? `+${changePercent}%` : `${changePercent}%`;
                changeElement.className = change >= 0 ? 'market-change positive' : 'market-change negative';
            }
        });
    }
}

// Initialize the enterprise converter when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const converter = new EnterpriseCurrencyConverter();

    // Only store and use converter if it was properly initialized
    if (converter.checkConverterExists && converter.checkConverterExists()) {
        // Store converter instance globally
        window.enterpriseConverter = converter;

        // Start market simulation for demo purposes
        converter.startMarketSimulation();

        // Add some console info for debugging
        console.log('Enterprise Currency Converter initialized successfully');
        console.log('Features: Real-time rates, Professional UI, Enterprise security');

        // Optional: Auto-convert on page load with default values
        // Uncomment the line below if you want automatic conversion on page load
        // setTimeout(() => converter.convertCurrency(), 1000);
    } else {
        console.log('Not on converter page - skipping currency converter initialization');
    }
});

// Handle page visibility changes to potentially refresh data when tab becomes active
document.addEventListener('visibilitychange', () => {
    if (!document.hidden && window.enterpriseConverter) {
        // Optionally refresh rates when user returns to the tab
        // const lastUpdate = window.enterpriseConverter.lastUpdated;
        // if (!lastUpdate || Date.now() - lastUpdate.getTime() > 5 * 60 * 1000) {
        //     // Refresh if data is older than 5 minutes
        // }
    }
});

// Add some CSS for ripple effect
const style = document.createElement('style');
style.textContent = `
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple-animation 0.6s ease-out;
        pointer-events: none;
    }

    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }

    button {
        position: relative;
        overflow: hidden;
    }
`;
document.head.appendChild(style);