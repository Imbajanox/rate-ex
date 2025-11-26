<?php
/**
 * Enterprise Header Component
 * Navigation and branding for the FinanceHub platform
 */

$current_page = basename($_SERVER['PHP_SELF']);
// Determine if we're in a subdirectory to fix CSS paths
$is_subdirectory = strpos($_SERVER['PHP_SELF'], '/pages/') !== false;
$assets_path = $is_subdirectory ? '../assets/css/styles.css' : 'assets/css/styles.css';

// Map pages to clean URLs for navigation
$active_nav = [
    'index.php' => 'exchange',
    'markets.php' => 'markets',     // <-- Changed from 'pages/markets.php'
    'analytics.php' => 'analytics', // <-- Changed from 'pages/analytics.php'
    'support.php' => 'support'
][$current_page] ?? 'exchange';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($current_page === 'index.php'): ?>
        <title>Currency Exchange Platform | Enterprise Financial Services</title>
        <meta name="description" content="Professional currency conversion platform with real-time exchange rates for enterprise and business use">
    <?php elseif ($current_page === 'markets.php'): ?>
        <title>Live Market Data | FinanceHub Corporate</title>
        <meta name="description" content="Real-time market data, currency pairs, and financial insights for enterprise clients">
    <?php elseif ($current_page === 'analytics.php'): ?>
        <title>Financial Analytics | FinanceHub Corporate</title>
        <meta name="description" content="Advanced analytics, reporting tools, and market insights for corporate treasury management">
    <?php elseif ($current_page === 'support.php'): ?>
        <title>Customer Support | FinanceHub Corporate</title>
        <meta name="description" content="24/7 enterprise support, documentation, and assistance for corporate clients">
    <?php else: ?>
        <title>FinanceHub Corporate - Enterprise Financial Services</title>
    <?php endif; ?>

    <!-- Enterprise Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Source+Code+Pro:wght@400;500&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Enterprise CSS -->
    <link rel="stylesheet" href="<?php echo $assets_path; ?>">

    <!-- Page-specific CSS -->
    <?php if ($current_page === 'markets.php'): ?>
        <style>
            .market-overview { animation: fadeIn 0.5s ease-out; }
            .chart-container { min-height: 400px; }
        </style>
    <?php elseif ($current_page === 'analytics.php'): ?>
        <style>
            .analytics-dashboard { animation: fadeIn 0.5s ease-out; }
            .metric-card { transition: transform 0.3s ease; }
            .metric-card:hover { transform: translateY(-5px); }
        </style>
    <?php elseif ($current_page === 'support.php'): ?>
        <style>
            .support-section { animation: fadeIn 0.5s ease-out; }
            .contact-form { background: linear-gradient(135deg, #f8fafc, #e2e8f0); }
        </style>
    <?php endif; ?>
</head>
<body>
    <!-- Enterprise Header -->
    <header class="enterprise-header">
        <nav class="top-nav">
            <div class="nav-container">
                <div class="nav-brand">
                    <a href="<?php echo $is_subdirectory ? '../index.php' : 'index.php'; ?>" class="brand-link">
                        <div class="brand-logo">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="brand-text">
                            <span class="brand-name">FinanceHub</span>
                            <span class="brand-tagline">Corporate Exchange</span>
                        </div>
                    </a>
                </div>

                <div class="nav-items">
                    <a href="<?php echo $is_subdirectory ? '../index.php' : 'index.php'; ?>" class="nav-item <?php echo $active_nav === 'exchange' ? 'active' : ''; ?>">
                        <i class="fas fa-exchange-alt"></i>
                        Exchange
                    </a>
                    <a href="<?php echo $is_subdirectory ? '../pages/markets.php' : 'pages/markets.php'; ?>" class="nav-item <?php echo $active_nav === 'markets' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-bar"></i>
                        Markets
                    </a>
                    <a href="<?php echo $is_subdirectory ? '../pages/analytics.php' : 'pages/analytics.php'; ?>" class="nav-item <?php echo $active_nav === 'analytics' ? 'active' : ''; ?>">
                        <i class="fas fa-analytics"></i>
                        Analytics
                    </a>
                    <a href="<?php echo $is_subdirectory ? '../pages/support.php' : 'pages/support.php'; ?>" class="nav-item <?php echo $active_nav === 'support' ? 'active' : ''; ?>">
                        <i class="fas fa-headset"></i>
                        Support
                    </a>
                </div>

                <div class="nav-actions">
                    <button class="user-menu">
                        <i class="fas fa-user-circle"></i>
                        <span>Corporate Account</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
            </div>
        </nav>
    </header>