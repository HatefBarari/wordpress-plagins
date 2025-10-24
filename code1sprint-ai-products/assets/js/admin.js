/**
 * Admin JavaScript for AI Products
 * 
 * @package Code1Sprint_AI_Products
 */

jQuery(document).ready(function($) {
    // Initialize charts when page loads
    initCharts();
    
    // Initialize export buttons
    initExportButtons();
    
    // Clear cache button
    $('#clear-cache').on('click', function() {
        var button = $(this);
        var originalText = button.text();
        
        button.prop('disabled', true).text('<?php _e('Clearing...', 'code1sprint-ai-products'); ?>');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'ai_products_clear_cache',
                nonce: '<?php echo wp_create_nonce('ai_products_clear_cache'); ?>'
            },
            success: function(response) {
                if (response.success) {
                    alert('<?php _e('Cache cleared successfully!', 'code1sprint-ai-products'); ?>');
                    location.reload();
                } else {
                    alert('<?php _e('Error clearing cache.', 'code1sprint-ai-products'); ?>');
                }
            },
            error: function() {
                alert('<?php _e('Error clearing cache.', 'code1sprint-ai-products'); ?>');
            },
            complete: function() {
                button.prop('disabled', false).text(originalText);
            }
        });
    });
    
    // Test API button
    $('#test-api').on('click', function() {
        var button = $(this);
        var originalText = button.text();
        
        button.prop('disabled', true).text('<?php _e('Testing...', 'code1sprint-ai-products'); ?>');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'ai_products_test_api',
                nonce: '<?php echo wp_create_nonce('ai_products_test_api'); ?>'
            },
            success: function(response) {
                if (response.success) {
                    alert('<?php _e('API connection successful!', 'code1sprint-ai-products'); ?>');
                } else {
                    alert('<?php _e('API connection failed: ', 'code1sprint-ai-products'); ?>' + response.data);
                }
            },
            error: function() {
                alert('<?php _e('Error testing API connection.', 'code1sprint-ai-products'); ?>');
            },
            complete: function() {
                button.prop('disabled', false).text(originalText);
            }
        });
    });
    
    // Import product button
    $('.code1sprint_ai_product_import_product').on('click', function() {
        var button = $(this);
        var productId = button.data('product-id');
        var productTitle = button.data('product-title');
        
        if (!confirm('<?php _e('Are you sure you want to import this product to WooCommerce?', 'code1sprint-ai-products'); ?>')) {
            return;
        }
        
        // Show loading overlay
        $('#ai-products-loading').show();
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'ai_products_import_product',
                product_id: productId,
                nonce: '<?php echo wp_create_nonce('ai_products_import_product'); ?>'
            },
            success: function(response) {
                if (response.success) {
                    alert('<?php _e('Product imported successfully!', 'code1sprint-ai-products'); ?>');
                    location.reload();
                } else {
                    alert('<?php _e('Error importing product: ', 'code1sprint-ai-products'); ?>' + response.data);
                }
            },
            error: function() {
                alert('<?php _e('Error importing product.', 'code1sprint-ai-products'); ?>');
            },
            complete: function() {
                $('#ai-products-loading').hide();
            }
        });
    });
    
    // View product button
    $('.code1sprint_ai_product_view_product').on('click', function() {
        var button = $(this);
        var productId = button.data('product-id');
        
        // This would typically open the WooCommerce product edit page
        // For now, we'll just show an alert
        alert('<?php _e('Opening product in WooCommerce...', 'code1sprint-ai-products'); ?>');
    });
});

/**
 * Initialize Chart.js charts
 */
function initCharts() {
    if (typeof Chart !== 'undefined' && salesData && revenueData) {
        // Sales Chart
        var salesCtx = document.getElementById('salesChart');
        if (salesCtx) {
            new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: salesData.map(function(item) { return item.date; }),
                    datasets: [{
                        label: 'Sales',
                        data: salesData.map(function(item) { return item.sales; }),
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#667eea',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    elements: {
                        point: {
                            hoverBackgroundColor: '#667eea'
                        }
                    }
                }
            });
        }
        
        // Revenue Chart
        var revenueCtx = document.getElementById('revenueChart');
        if (revenueCtx) {
            new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: revenueData.map(function(item) { return item.date; }),
                    datasets: [{
                        label: 'Revenue',
                        data: revenueData.map(function(item) { return item.revenue; }),
                        backgroundColor: 'rgba(102, 126, 234, 0.8)',
                        borderColor: '#667eea',
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return '$' + value.toFixed(2);
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    }
}

/**
 * Initialize export buttons
 */
function initExportButtons() {
    // Export CSV button
    $('#export-csv').on('click', function() {
        var button = $(this);
        var originalText = button.text();
        
        button.prop('disabled', true).text('<?php _e('Exporting...', 'code1sprint-ai-products'); ?>');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'ai_products_export_data',
                format: 'csv',
                nonce: '<?php echo wp_create_nonce('ai_products_admin_nonce'); ?>'
            },
            success: function(response) {
                if (response.success) {
                    // Create download link
                    var link = document.createElement('a');
                    link.href = response.data.download_url;
                    link.download = response.data.filename;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                } else {
                    alert('<?php _e('Error exporting data.', 'code1sprint-ai-products'); ?>');
                }
            },
            error: function() {
                alert('<?php _e('Error exporting data.', 'code1sprint-ai-products'); ?>');
            },
            complete: function() {
                button.prop('disabled', false).text(originalText);
            }
        });
    });
    
    // Refresh analytics button
    $('#refresh-analytics').on('click', function() {
        var button = $(this);
        var originalText = button.text();
        
        button.prop('disabled', true).text('<?php _e('Refreshing...', 'code1sprint-ai-products'); ?>');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'ai_products_refresh_analytics',
                nonce: '<?php echo wp_create_nonce('ai_products_admin_nonce'); ?>'
            },
            success: function(response) {
                if (response.success) {
                    alert('<?php _e('Analytics data refreshed!', 'code1sprint-ai-products'); ?>');
                    location.reload();
                } else {
                    alert('<?php _e('Error refreshing analytics.', 'code1sprint-ai-products'); ?>');
                }
            },
            error: function() {
                alert('<?php _e('Error refreshing analytics.', 'code1sprint-ai-products'); ?>');
            },
            complete: function() {
                button.prop('disabled', false).text(originalText);
            }
        });
    });
}