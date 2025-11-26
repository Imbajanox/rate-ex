<?php
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Main Content -->
<main class="enterprise-main">
    <!-- Analytics Hero Section -->
    <section class="hero-section analytics-hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title">
                    Financial Analytics
                    <span class="highlight">Data-Driven Insights</span>
                </h1>
                <p class="hero-description">
                    Advanced analytics and reporting tools for corporate treasury management. Track performance, manage risk, and optimize your currency strategy.
                </p>
            </div>

            <div class="analytics-badges">
                <div class="badge">
                    <i class="fas fa-chart-line"></i>
                    <span>Real-time Analytics</span>
                </div>
                <div class="badge">
                    <i class="fas fa-shield-alt"></i>
                    <span>Risk Management</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Analytics Dashboard -->
    <section class="analytics-dashboard">
        <div class="converter-container">
            <!-- Key Metrics Overview -->
            <div class="metrics-overview">
                <h2 class="section-title">Performance Metrics</h2>
                <div class="metrics-grid">
                    <div class="metric-card">
                        <div class="metric-header">
                            <div class="metric-icon revenue">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <div class="metric-trend positive">
                                <i class="fas fa-arrow-up"></i>
                                +12.5%
                            </div>
                        </div>
                        <div class="metric-value">
                            <span class="metric-number">$4.2M</span>
                            <span class="metric-label">Monthly Volume</span>
                        </div>
                        <div class="metric-change">
                            vs last month: $472K increase
                        </div>
                    </div>

                    <div class="metric-card">
                        <div class="metric-header">
                            <div class="metric-icon efficiency">
                                <i class="fas fa-tachometer-alt"></i>
                            </div>
                            <div class="metric-trend positive">
                                <i class="fas fa-arrow-up"></i>
                                +8.3%
                            </div>
                        </div>
                        <div class="metric-value">
                            <span class="metric-number">98.2%</span>
                            <span class="metric-label">Conversion Rate</span>
                        </div>
                        <div class="metric-change">
                            industry average: 94.1%
                        </div>
                    </div>

                    <div class="metric-card">
                        <div class="metric-header">
                            <div class="metric-icon savings">
                                <i class="fas fa-piggy-bank"></i>
                            </div>
                            <div class="metric-trend positive">
                                <i class="fas fa-arrow-up"></i>
                                +18.7%
                            </div>
                        </div>
                        <div class="metric-value">
                            <span class="metric-number">$847K</span>
                            <span class="metric-label">Annual Savings</span>
                        </div>
                        <div class="metric-change">
                            vs traditional banking
                        </div>
                    </div>

                    <div class="metric-card">
                        <div class="metric-header">
                            <div class="metric-icon transactions">
                                <i class="fas fa-exchange-alt"></i>
                            </div>
                            <div class="metric-trend positive">
                                <i class="fas fa-arrow-up"></i>
                                +24.1%
                            </div>
                        </div>
                        <div class="metric-value">
                            <span class="metric-number">15.4K</span>
                            <span class="metric-label">Transactions</span>
                        </div>
                        <div class="metric-change">
                            this quarter
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="charts-section">
                <div class="charts-grid">
                    <!-- Volume Chart -->
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Transaction Volume</h3>
                            <div class="chart-controls">
                                <select class="chart-period">
                                    <option value="week">Last 7 Days</option>
                                    <option value="month" selected>Last 30 Days</option>
                                    <option value="quarter">Last Quarter</option>
                                    <option value="year">Last Year</option>
                                </select>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="volumeChart"></canvas>
                        </div>
                    </div>

                    <!-- Performance Chart -->
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Portfolio Performance</h3>
                            <div class="chart-controls">
                                <button class="export-btn">
                                    <i class="fas fa-download"></i>
                                    Export
                                </button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="performanceChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Currency Distribution -->
                <div class="chart-card full-width">
                    <div class="chart-header">
                        <h3>Currency Distribution</h3>
                        <div class="chart-legend">
                            <div class="legend-item">
                                <span class="legend-color" style="background: #3b82f6;"></span>
                                <span>USD - 42%</span>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color" style="background: #10b981;"></span>
                                <span>EUR - 28%</span>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color" style="background: #f59e0b;"></span>
                                <span>GBP - 18%</span>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color" style="background: #8b5cf6;"></span>
                                <span>Others - 12%</span>
                            </div>
                        </div>
                    </div>
                    <div class="chart-container large">
                        <canvas id="distributionChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Risk Analysis -->
            <div class="risk-analysis-section">
                <h2 class="section-title">Risk Analysis</h2>
                <div class="risk-grid">
                    <div class="risk-card">
                        <h3>Market Risk</h3>
                        <div class="risk-metrics">
                            <div class="risk-metric">
                                <span class="risk-label">VaR (95%)</span>
                                <span class="risk-value moderate">$125,000</span>
                            </div>
                            <div class="risk-metric">
                                <span class="risk-label">Beta Coefficient</span>
                                <span class="risk-value low">0.82</span>
                            </div>
                            <div class="risk-metric">
                                <span class="risk-label">Volatility</span>
                                <span class="risk-value moderate">14.3%</span>
                            </div>
                        </div>
                        <div class="risk-gauge">
                            <div class="gauge-fill moderate"></div>
                            <span class="gauge-label">Moderate Risk</span>
                        </div>
                    </div>

                    <div class="risk-card">
                        <h3>Currency Risk</h3>
                        <div class="risk-metrics">
                            <div class="risk-metric">
                                <span class="risk-label">Exposure</span>
                                <span class="risk-value moderate">23.7%</span>
                            </div>
                            <div class="risk-metric">
                                <span class="risk-label">Hedge Effectiveness</span>
                                <span class="risk-value good">87%</span>
                            </div>
                            <div class="risk-metric">
                                <span class="risk-label">Correlation</span>
                                <span class="risk-value low">0.34</span>
                            </div>
                        </div>
                        <div class="risk-gauge">
                            <div class="gauge-fill low"></div>
                            <span class="gauge-label">Low Risk</span>
                        </div>
                    </div>

                    <div class="risk-card">
                        <h3>Operational Risk</h3>
                        <div class="risk-metrics">
                            <div class="risk-metric">
                                <span class="risk-label">System Uptime</span>
                                <span class="risk-value good">99.97%</span>
                            </div>
                            <div class="risk-metric">
                                <span class="risk-label">Processing Time</span>
                                <span class="risk-value good">1.2s avg</span>
                            </div>
                            <div class="risk-metric">
                                <span class="risk-label">Error Rate</span>
                                <span class="risk-value low">0.03%</span>
                            </div>
                        </div>
                        <div class="risk-gauge">
                            <div class="gauge-fill low"></div>
                            <span class="gauge-label">Low Risk</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Reports -->
            <div class="reports-section">
                <h2 class="section-title">Detailed Reports</h2>
                <div class="reports-grid">
                    <div class="report-card">
                        <div class="report-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h4>Monthly Performance Report</h4>
                        <p>Comprehensive analysis of monthly trading performance, cost savings, and market trends.</p>
                        <div class="report-actions">
                            <button class="report-btn primary">View Report</button>
                            <button class="report-btn secondary">Download PDF</button>
                        </div>
                    </div>

                    <div class="report-card">
                        <div class="report-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <h4>Currency Exposure Analysis</h4>
                        <p>Detailed breakdown of currency exposure, hedging strategies, and risk mitigation measures.</p>
                        <div class="report-actions">
                            <button class="report-btn primary">View Report</button>
                            <button class="report-btn secondary">Download PDF</button>
                        </div>
                    </div>

                    <div class="report-card">
                        <div class="report-icon">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <h4>Cost Analysis</h4>
                        <p>Transaction cost analysis, fee structures, and optimization recommendations for improved efficiency.</p>
                        <div class="report-actions">
                            <button class="report-btn primary">View Report</button>
                            <button class="report-btn secondary">Download PDF</button>
                        </div>
                    </div>

                    <div class="report-card">
                        <div class="report-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h4>Risk Assessment</h4>
                        <p>Comprehensive risk evaluation including market risk, operational risk, and regulatory compliance.</p>
                        <div class="report-actions">
                            <button class="report-btn primary">View Report</button>
                            <button class="report-btn secondary">Download PDF</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>

<!-- Analytics Page Specific CSS -->
<style>
.analytics-hero {
    background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 100%);
    min-height: 300px;
}

.analytics-badges {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
}

.badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 0.75rem 1.5rem;
    border-radius: 2rem;
    color: white;
    font-weight: 500;
}

.analytics-dashboard {
    padding: 4rem 0;
    background: var(--bg-secondary);
}

.metrics-overview {
    margin-bottom: 3rem;
}

.section-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 2rem;
}

.metrics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.metric-card {
    background: var(--bg-primary);
    border: 1px solid var(--gray-200);
    border-radius: 1rem;
    padding: 1.5rem;
    transition: all var(--transition-base);
}

.metric-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.metric-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.metric-icon {
    width: 48px;
    height: 48px;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: white;
}

.metric-icon.revenue {
    background: linear-gradient(135deg, #10b981, #059669);
}

.metric-icon.efficiency {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
}

.metric-icon.savings {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

.metric-icon.transactions {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
}

.metric-trend {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.875rem;
    font-weight: 600;
}

.metric-trend.positive {
    color: var(--success-color);
}

.metric-trend.negative {
    color: var(--accent-color);
}

.metric-value {
    display: flex;
    flex-direction: column;
    margin-bottom: 0.5rem;
}

.metric-number {
    font-size: 2rem;
    font-weight: 700;
    color: var(--gray-900);
    line-height: 1;
}

.metric-label {
    font-size: 0.875rem;
    color: var(--gray-500);
    margin-top: 0.25rem;
}

.metric-change {
    font-size: 0.875rem;
    color: var(--gray-600);
}

.charts-section {
    margin-bottom: 3rem;
}

.charts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 2rem;
    margin-bottom: 2rem;
}

.chart-card {
    background: var(--bg-primary);
    border: 1px solid var(--gray-200);
    border-radius: 1rem;
    padding: 1.5rem;
}

.chart-card.full-width {
    grid-column: 1 / -1;
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.chart-header h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--gray-900);
}

.chart-controls {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.chart-period {
    padding: 0.5rem 1rem;
    border: 1px solid var(--gray-300);
    border-radius: 0.5rem;
    font-size: 0.875rem;
}

.export-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
}

.chart-legend {
    display: flex;
    gap: 1rem;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
}

.legend-color {
    width: 12px;
    height: 12px;
    border-radius: 2px;
}

.chart-container {
    height: 300px;
}

.chart-container.large {
    height: 400px;
}

.risk-analysis-section {
    margin-bottom: 3rem;
}

.risk-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.risk-card {
    background: var(--bg-primary);
    border: 1px solid var(--gray-200);
    border-radius: 1rem;
    padding: 1.5rem;
}

.risk-card h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 1rem;
}

.risk-metrics {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.risk-metric {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.risk-label {
    font-weight: 500;
    color: var(--gray-700);
}

.risk-value {
    font-weight: 600;
}

.risk-value.low {
    color: var(--success-color);
}

.risk-value.moderate {
    color: var(--warning-color);
}

.risk-value.high {
    color: var(--accent-color);
}

.risk-gauge {
    position: relative;
    height: 8px;
    background: var(--gray-200);
    border-radius: 4px;
    overflow: hidden;
    margin-top: 1rem;
}

.gauge-fill {
    height: 100%;
    transition: width 0.5s ease;
}

.gauge-fill.low {
    width: 30%;
    background: var(--success-color);
}

.gauge-fill.moderate {
    width: 60%;
    background: var(--warning-color);
}

.gauge-fill.high {
    width: 85%;
    background: var(--accent-color);
}

.gauge-label {
    position: absolute;
    right: 0;
    top: -25px;
    font-size: 0.875rem;
    font-weight: 600;
}

.reports-section {
    margin-bottom: 2rem;
}

.reports-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
}

.report-card {
    background: var(--bg-primary);
    border: 1px solid var(--gray-200);
    border-radius: 1rem;
    padding: 1.5rem;
    transition: all var(--transition-base);
}

.report-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.report-icon {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

.report-card h4 {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 0.75rem;
}

.report-card p {
    color: var(--gray-600);
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.report-actions {
    display: flex;
    gap: 0.75rem;
}

.report-btn {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all var(--transition-base);
    flex: 1;
}

.report-btn.primary {
    background: var(--primary-color);
    color: white;
}

.report-btn.secondary {
    background: var(--bg-secondary);
    border: 1px solid var(--gray-300);
    color: var(--gray-700);
}

.report-btn:hover {
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

@media (max-width: 768px) {
    .metrics-grid,
    .charts-grid,
    .risk-grid,
    .reports-grid {
        grid-template-columns: 1fr;
    }

    .chart-legend {
        flex-wrap: wrap;
    }

    .analytics-badges {
        flex-direction: column;
    }
}
</style>