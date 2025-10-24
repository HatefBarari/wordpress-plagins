<?php
/**
 * Plugin Name: Code1Sprint AI Products
 * Plugin URI: https://code1sprint.com
 * Description: A WordPress plugin for managing AI products with WooCommerce integration and notification system.
 * Version: 1.0.0
 * Author: Code1Sprint
 * License: GPL v2 or later
 * Text Domain: code1sprint-ai-products
 * Domain Path: /languages
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('AI_PRODUCTS_VERSION', '1.0.0');
define('AI_PRODUCTS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AI_PRODUCTS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AI_PRODUCTS_SECRET_KEY', 'ai_products_secret_key_2024_secure_random_string');

// Include required files
require_once AI_PRODUCTS_PLUGIN_DIR . 'services/notification.php';
require_once AI_PRODUCTS_PLUGIN_DIR . 'includes/api-handler.php';
require_once AI_PRODUCTS_PLUGIN_DIR . 'includes/importer.php';

// Include admin files only in admin area
if (is_admin()) {
    require_once AI_PRODUCTS_PLUGIN_DIR . 'admin/admin-page.php';
    require_once AI_PRODUCTS_PLUGIN_DIR . 'admin/banner-settings.php';
    require_once AI_PRODUCTS_PLUGIN_DIR . 'admin/analytics.php';
}

/**
 * Main plugin class
 */
class Code1Sprint_AI_Products {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));
        
        // Register shortcode
        add_shortcode('ai_products_banner', array($this, 'render_products_banner'));
        
        // Track product views
        add_action('wp_ajax_track_product_view', array($this, 'track_product_view'));
        add_action('wp_ajax_nopriv_track_product_view', array($this, 'track_product_view'));
        
        // Add dashboard widget
        add_action('wp_dashboard_setup', array($this, 'add_dashboard_widget'));
    }
    
    public function init() {
        // Load text domain for translations
        load_plugin_textdomain('code1sprint-ai-products', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    public function enqueue_scripts() {
        wp_enqueue_style('ai-products-style', AI_PRODUCTS_PLUGIN_URL . 'assets/css/style.css', array(), AI_PRODUCTS_VERSION);
        wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js', array(), '8.0.0', true);
        wp_enqueue_script('ai-products-script', AI_PRODUCTS_PLUGIN_URL . 'assets/js/script.js', array('jquery', 'swiper-js'), AI_PRODUCTS_VERSION, true);
    }
    
    public function admin_enqueue_scripts($hook) {
        if (strpos($hook, 'ai-products') !== false) {
            wp_enqueue_style('ai-products-admin-style', AI_PRODUCTS_PLUGIN_URL . 'assets/css/admin.css', array(), AI_PRODUCTS_VERSION);
            wp_enqueue_script('ai-products-admin-script', AI_PRODUCTS_PLUGIN_URL . 'assets/js/admin.js', array('jquery'), AI_PRODUCTS_VERSION, true);
            
            // Enqueue Chart.js for analytics page
            if (strpos($hook, 'ai-products-analytics') !== false) {
                wp_enqueue_script('chart-js', 'https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js', array(), '3.9.1', true);
            }
            
            // Localize script for AJAX
            wp_localize_script('ai-products-admin-script', 'aiProductsAdmin', array(
                'ajaxurl' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('ai_products_admin_nonce')
            ));
        }
    }
    
    public function render_products_banner($atts) {
        $atts = shortcode_atts(array(
            'limit' => 5,
            'category' => '',
            'show_price' => 'true'
        ), $atts);
        
        // Check if banner is enabled
        $banner_enabled = get_option('ai_products_banner_enabled', false);
        if (!$banner_enabled) {
            return '';
        }
        
        $api_handler = new AI_Products_API_Handler();
        $products = $api_handler->get_products(array(
            'limit' => intval($atts['limit']),
            'category' => sanitize_text_field($atts['category'])
        ));
        
        if (empty($products)) {
            return '<p>' . __('No products available.', 'code1sprint-ai-products') . '</p>';
        }
        
        ob_start();
        include AI_PRODUCTS_PLUGIN_DIR . 'templates/products-banner.php';
        return ob_get_clean();
    }
    
    /**
     * Track product view
     */
    public function track_product_view() {
        $product_id = intval($_POST['product_id']);
        
        if (!$product_id) {
            wp_send_json_error('Invalid product ID');
        }
        
        // Get current view count
        $current_views = get_post_meta($product_id, '_ai_products_views', true);
        $new_views = $current_views ? $current_views + 1 : 1;
        
        // Update view count
        update_post_meta($product_id, '_ai_products_views', $new_views);
        
        wp_send_json_success(array('views' => $new_views));
    }
    
    /**
     * Add dashboard widget
     */
    public function add_dashboard_widget() {
        wp_add_dashboard_widget(
            'ai_products_dashboard_widget',
            __('AI Products Overview', 'code1sprint-ai-products'),
            array($this, 'dashboard_widget_content')
        );
    }
    
    /**
     * Dashboard widget content
     */
    public function dashboard_widget_content() {
        $analytics = new AI_Products_Analytics();
        $stats = $analytics->get_overview_stats();
        $top_products = $analytics->get_top_products(5);
        
        ?>
        <div class="ai-products-dashboard-widget">
            <div class="dashboard-stats">
                <div class="stat-item">
                    <span class="stat-number"><?php echo number_format($stats['total_imported_products']); ?></span>
                    <span class="stat-label"><?php _e('Products', 'code1sprint-ai-products'); ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo number_format($stats['total_sales']); ?></span>
                    <span class="stat-label"><?php _e('Sales', 'code1sprint-ai-products'); ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">$<?php echo number_format($stats['total_revenue'], 2); ?></span>
                    <span class="stat-label"><?php _e('Revenue', 'code1sprint-ai-products'); ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo number_format($stats['conversion_rate'], 1); ?>%</span>
                    <span class="stat-label"><?php _e('Conversion', 'code1sprint-ai-products'); ?></span>
                </div>
            </div>
            
            <div class="dashboard-actions">
                <a href="<?php echo admin_url('admin.php?page=ai-products'); ?>" class="button button-primary">
                    <?php _e('Manage Products', 'code1sprint-ai-products'); ?>
                </a>
                <a href="<?php echo admin_url('admin.php?page=ai-products-analytics'); ?>" class="button">
                    <?php _e('View Analytics', 'code1sprint-ai-products'); ?>
                </a>
            </div>
            
            <?php if (!empty($top_products)): ?>
                <div class="top-products">
                    <h4><?php _e('Top Products', 'code1sprint-ai-products'); ?></h4>
                    <ul>
                        <?php foreach ($top_products as $product): ?>
                            <li>
                                <span class="product-name"><?php echo esc_html($product->title); ?></span>
                                <span class="product-sales"><?php echo number_format($product->sales_count); ?> <?php _e('sales', 'code1sprint-ai-products'); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
        
        <style>
        .ai-products-dashboard-widget .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .ai-products-dashboard-widget .stat-item {
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        
        .ai-products-dashboard-widget .stat-number {
            display: block;
            font-size: 24px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .ai-products-dashboard-widget .stat-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .ai-products-dashboard-widget .dashboard-actions {
            margin-bottom: 20px;
            text-align: center;
        }
        
        .ai-products-dashboard-widget .dashboard-actions .button {
            margin: 0 5px;
        }
        
        .ai-products-dashboard-widget .top-products h4 {
            margin: 0 0 10px 0;
            color: #2c3e50;
        }
        
        .ai-products-dashboard-widget .top-products ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .ai-products-dashboard-widget .top-products li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .ai-products-dashboard-widget .top-products li:last-child {
            border-bottom: none;
        }
        
        .ai-products-dashboard-widget .product-name {
            font-weight: 500;
            color: #2c3e50;
        }
        
        .ai-products-dashboard-widget .product-sales {
            font-size: 12px;
            color: #6c757d;
            background: #e9ecef;
            padding: 2px 8px;
            border-radius: 12px;
        }
        </style>
        <?php
    }
}

/**
 * Plugin activation hook
 */
function ai_products_activate() {
    // Security checks
    if (!is_admin() || !current_user_can('activate_plugins')) {
        return;
    }
    
    // Send activation notification
    $site_name = get_bloginfo('name');
    $site_url = home_url();
    $user_login = wp_get_current_user()->user_login;
    $user_ip = sanitize_text_field($_SERVER['REMOTE_ADDR']);
    $current_time = current_time('mysql');
    $event = 'plugin_activated';
    
    // Create security hash
    $hash = hash_hmac('sha256', $event . $site_name . $current_time, AI_PRODUCTS_SECRET_KEY);
    
    $notification_data = array(
        'site_name' => sanitize_text_field($site_name),
        'site_url' => esc_url($site_url),
        'user_login' => sanitize_text_field($user_login),
        'user_ip' => $user_ip,
        'timestamp' => $current_time,
        'event' => $event,
        'hash' => $hash
    );
    
    // Send notification
    notificator_send_message($notification_data);
    
    // Set default options
    add_option('ai_products_banner_enabled', false);
    add_option('ai_products_banner_limit', 5);
    add_option('ai_products_api_url', 'https://fakestoreapi.com/products');
}

/**
 * Plugin deactivation hook
 */
function ai_products_deactivate() {
    // Security checks
    if (!is_admin() || !current_user_can('activate_plugins')) {
        return;
    }
    
    // Send deactivation notification
    $site_name = get_bloginfo('name');
    $site_url = home_url();
    $user_login = wp_get_current_user()->user_login;
    $user_ip = sanitize_text_field($_SERVER['REMOTE_ADDR']);
    $current_time = current_time('mysql');
    $event = 'plugin_deactivated';
    
    // Create security hash
    $hash = hash_hmac('sha256', $event . $site_name . $current_time, AI_PRODUCTS_SECRET_KEY);
    
    $notification_data = array(
        'site_name' => sanitize_text_field($site_name),
        'site_url' => esc_url($site_url),
        'user_login' => sanitize_text_field($user_login),
        'user_ip' => $user_ip,
        'timestamp' => $current_time,
        'event' => $event,
        'hash' => $hash
    );
    
    // Send notification
    notificator_send_message($notification_data);
}

// Register activation and deactivation hooks
register_activation_hook(__FILE__, 'ai_products_activate');
register_deactivation_hook(__FILE__, 'ai_products_deactivate');

// Initialize the plugin
new Code1Sprint_AI_Products();

// AJAX Handlers
add_action('wp_ajax_ai_products_export_data', 'ai_products_ajax_export_data');
add_action('wp_ajax_ai_products_refresh_analytics', 'ai_products_ajax_refresh_analytics');

/**
 * AJAX: Export data
 */
function ai_products_ajax_export_data() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'ai_products_admin_nonce')) {
        wp_die('Security check failed');
    }
    
    $format = sanitize_text_field($_POST['format']);
    $analytics = new AI_Products_Analytics();
    
    if ($format === 'csv') {
        $filename = 'ai-products-analytics-' . date('Y-m-d-H-i-s') . '.csv';
        $filepath = wp_upload_dir()['basedir'] . '/' . $filename;
        
        $data = $analytics->get_export_data();
        
        $file = fopen($filepath, 'w');
        fputcsv($file, array('Date', 'Product', 'Category', 'Sales', 'Revenue', 'Views', 'Conversion Rate'));
        
        foreach ($data as $row) {
            fputcsv($file, $row);
        }
        
        fclose($file);
        
        wp_send_json_success(array(
            'download_url' => wp_upload_dir()['baseurl'] . '/' . $filename,
            'filename' => $filename
        ));
    } else {
        wp_send_json_error('Unsupported format');
    }
}

/**
 * AJAX: Refresh analytics
 */
function ai_products_ajax_refresh_analytics() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'ai_products_admin_nonce')) {
        wp_die('Security check failed');
    }
    
    // Clear analytics cache
    delete_transient('ai_products_analytics_cache');
    
    wp_send_json_success('Analytics data refreshed');
}
