<?php
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Main Content -->
<main class="enterprise-main">
    <!-- Markets Hero Section -->
    <section class="hero-section markets-hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title">
                    Live Market Data
                    <span class="highlight">Real-Time Rates</span>
                </h1>
                <p class="hero-description">
                    Comprehensive market data and real-time currency exchange rates for informed trading decisions. Access institutional-grade pricing and market insights.
                </p>
            </div>

            <div class="live-indicator">
                <span class="live-dot"></span>
                <span>Live Market Data</span>
            </div>
        </div>
    </section>

    <!-- Market Overview -->
    <section class="market-overview">
        <div class="converter-container">
            <div class="overview-header">
                <h2 class="section-title">Market Overview</h2>
                <div class="time-filters">
                    <button class="time-filter active">1D</button>
                    <button class="time-filter">1W</button>
                    <button class="time-filter">1M</button>
                    <button class="time-filter">3M</button>
                    <button class="time-filter">1Y</button>
                </div>
            </div>

            <!-- Major Currency Pairs -->
            <div class="market-grid">
                <div class="major-pairs-section">
                    <h3>Major Currency Pairs</h3>
                    <div class="pairs-grid" id="pairs-grid">
                        <div class="loading-state">
                            <i class="fas fa-spinner fa-spin"></i>
                            <span>Loading market data...</span>
                        </div>
                    </div>
                </div>

                <!-- Market Indicators -->
                <div class="market-sidebar">
                    <div class="market-section">
                        <h3>Market Indicators</h3>
                        <div class="indicator-list">
                            <div class="indicator-item">
                                <div class="indicator-info">
                                    <span class="indicator-name">Volatility Index</span>
                                    <span class="indicator-desc">VIX</span>
                                </div>
                                <span class="indicator-value">14.52</span>
                            </div>
                            <div class="indicator-item">
                                <div class="indicator-info">
                                    <span class="indicator-name">Risk Appetite</span>
                                    <span class="indicator-desc">RSI</span>
                                </div>
                                <span class="indicator-value">62.8</span>
                            </div>
                            <div class="indicator-item">
                                <div class="indicator-info">
                                    <span class="indicator-name">Market Cap</span>
                                    <span class="indicator-desc">Global Forex</span>
                                </div>
                                <span class="indicator-value">$7.5T</span>
                            </div>
                            <div class="indicator-item">
                                <div class="indicator-info">
                                    <span class="indicator-name">24h Volume</span>
                                    <span class="indicator-desc">Total</span>
                                </div>
                                <span class="indicator-value">$6.8T</span>
                            </div>
                        </div>
                    </div>

                    <div class="market-section">
                        <h3>Market Sentiment</h3>
                        <div class="sentiment-overview">
                            <div class="sentiment-meters">
                                <div class="sentiment-meter">
                                    <span class="sentiment-label">Risk On</span>
                                    <div class="sentiment-bar">
                                        <div class="sentiment-fill" style="width: 68%;"></div>
                                    </div>
                                    <span class="sentiment-value">68%</span>
                                </div>
                                <div class="sentiment-meter">
                                    <span class="sentiment-label">Risk Off</span>
                                    <div class="sentiment-bar">
                                        <div class="sentiment-fill" style="width: 32%; background: var(--accent-color);"></div>
                                    </div>
                                    <span class="sentiment-value">32%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="market-section">
                        <h3>Quick Actions</h3>
                        <div class="quick-actions">
                            <button class="action-btn primary">
                                <i class="fas fa-chart-line"></i>
                                Advanced Chart
                            </button>
                            <button class="action-btn secondary">
                                <i class="fas fa-download"></i>
                                Export Data
                            </button>
                            <button class="action-btn secondary">
                                <i class="fas fa-bell"></i>
                                Set Alerts
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Market News -->
            <div class="market-news-section">
                <h2 class="section-title">Market News & Analysis</h2>
                <div class="news-grid">
                    <article class="news-card">
                        <div class="news-category">Economic</div>
                        <h4 class="news-title">Fed Signals Potential Rate Pause in Next Meeting</h4>
                        <p class="news-summary">Federal Reserve officials suggest holding interest rates steady amid mixed economic indicators and inflation concerns...</p>
                        <div class="news-meta">
                            <span class="news-time">2 hours ago</span>
                            <span class="news-impact high">High Impact</span>
                        </div>
                    </article>

                    <article class="news-card">
                        <div class="news-category">Geopolitical</div>
                        <h4 class="news-title">Eurozone Manufacturing PMI Exceeds Expectations</h4>
                        <p class="news-summary">Latest manufacturing data shows unexpected strength in key European economies, boosting euro sentiment...</p>
                        <div class="news-meta">
                            <span class="news-time">4 hours ago</span>
                            <span class="news-impact medium">Medium Impact</span>
                        </div>
                    </article>

                    <article class="news-card">
                        <div class="news-category">Central Banks</div>
                        <h4 class="news-title">Bank of Japan Maintains Ultra-Low Rate Policy</h4>
                        <p class="news-summary">BOJ continues with accommodative monetary stance despite global inflation pressures...</p>
                        <div class="news-meta">
                            <span class="news-time">6 hours ago</span>
                            <span class="news-impact medium">Medium Impact</span>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>

<!-- Markets Page Specific CSS -->
<style>
.markets-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    min-height: 300px;
}

.live-indicator {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.3);
    padding: 0.75rem 1.5rem;
    border-radius: 2rem;
    color: #10b981;
    font-weight: 600;
}

.live-dot {
    width: 8px;
    height: 8px;
    background: #10b981;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

.market-overview {
    padding: 4rem 0;
    background: var(--bg-secondary);
}

.overview-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.section-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--gray-900);
}

.time-filters {
    display: flex;
    gap: 0.5rem;
}

.time-filter {
    padding: 0.5rem 1rem;
    border: 1px solid var(--gray-300);
    background: var(--bg-primary);
    border-radius: 0.5rem;
    font-weight: 500;
    color: var(--gray-600);
    cursor: pointer;
    transition: all var(--transition-base);
}

.time-filter.active,
.time-filter:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.market-grid {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 2rem;
}

.major-pairs-section h3,
.market-section h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 1rem;
}

.pairs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1rem;
}

.pair-card {
    background: var(--bg-primary);
    border: 1px solid var(--gray-200);
    border-radius: 1rem;
    padding: 1.5rem;
    transition: all var(--transition-base);
}

.pair-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.pair-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.pair-name {
    font-weight: 700;
    color: var(--gray-900);
    font-size: 1.1rem;
}

.pair-description {
    color: var(--gray-500);
    font-size: 0.875rem;
}

.pair-currency {
    font-size: 1.5rem;
}

.pair-rate {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.rate-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-900);
}

.change-value {
    font-weight: 600;
    padding: 0.25rem 0.5rem;
    border-radius: 0.375rem;
    font-size: 0.875rem;
}

.change-value.positive {
    background: rgba(22, 163, 74, 0.1);
    color: var(--success-color);
}

.change-value.negative {
    background: rgba(220, 38, 38, 0.1);
    color: var(--accent-color);
}

.market-section {
    background: var(--bg-primary);
    border: 1px solid var(--gray-200);
    border-radius: 1rem;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.indicator-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.indicator-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem;
    background: var(--bg-secondary);
    border-radius: 0.5rem;
}

.indicator-name {
    font-weight: 600;
    color: var(--gray-900);
    display: block;
}

.indicator-desc {
    font-size: 0.75rem;
    color: var(--gray-500);
}

.indicator-value {
    font-weight: 700;
    color: var(--primary-color);
}

.sentiment-meters {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.sentiment-meter {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.sentiment-label {
    font-weight: 500;
    min-width: 60px;
}

.sentiment-bar {
    flex: 1;
    height: 8px;
    background: var(--gray-200);
    border-radius: 4px;
    overflow: hidden;
}

.sentiment-fill {
    height: 100%;
    background: var(--success-color);
    transition: width 0.5s ease;
}

.sentiment-value {
    font-weight: 600;
    min-width: 40px;
    text-align: right;
}

.quick-actions {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.action-btn {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border: none;
    border-radius: 0.5rem;
    font-weight: 500;
    cursor: pointer;
    transition: all var(--transition-base);
}

.action-btn.primary {
    background: var(--primary-color);
    color: white;
}

.action-btn.secondary {
    background: var(--bg-secondary);
    border: 1px solid var(--gray-300);
    color: var(--gray-700);
}

.action-btn:hover {
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.market-news-section {
    padding: 4rem 0;
    background: var(--bg-primary);
}

.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
}

.news-card {
    background: var(--bg-secondary);
    border: 1px solid var(--gray-200);
    border-radius: 1rem;
    padding: 1.5rem;
    transition: all var(--transition-base);
}

.news-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.news-category {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    background: var(--primary-color);
    color: white;
    border-radius: 1rem;
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.news-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.75rem;
    line-height: 1.4;
}

.news-summary {
    color: var(--gray-600);
    line-height: 1.6;
    margin-bottom: 1rem;
}

.news-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.news-time {
    color: var(--gray-500);
    font-size: 0.875rem;
}

.news-impact {
    padding: 0.25rem 0.5rem;
    border-radius: 0.375rem;
    font-size: 0.75rem;
    font-weight: 600;
}

.news-impact.high {
    background: rgba(220, 38, 38, 0.1);
    color: var(--accent-color);
}

.news-impact.medium {
    background: rgba(245, 158, 11, 0.1);
    color: var(--warning-color);
}

@media (max-width: 1024px) {
    .market-grid {
        grid-template-columns: 1fr;
    }

    .overview-header {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
    }
}
</style>