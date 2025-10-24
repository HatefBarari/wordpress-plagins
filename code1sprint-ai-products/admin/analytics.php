<?php
/**
 * Analytics Dashboard
 * 
 * Analytics and statistics for AI Products
 * 
 * @package Code1Sprint_AI_Products
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add analytics submenu
 */
add_action('admin_menu', 'ai_products_add_analytics_menu');

function ai_products_add_analytics_menu() {
    add_submenu_page(
        'ai-products',
        __('Analytics', 'code1sprint-ai-products'),
        __('Analytics', 'code1sprint-ai-products'),
        'manage_options',
        'ai-products-analytics',
        'ai_products_analytics_page'
    );
}

/**
 * Analytics page content
 */
function ai_products_analytics_page() {
    $analytics = new AI_Products_Analytics();
    $stats = $analytics->get_overview_stats();
    $top_products = $analytics->get_top_products(10);
    $product_performance = $analytics->get_product_performance();
    $category_performance = $analytics->get_category_performance();
    $sales_data = $analytics->get_sales_data();
    $revenue_data = $analytics->get_revenue_data();
    ?>
    <div class="wrap">
        <div class="code1sprint_ai_product_analytics">
            <div class="code1sprint_ai_product_analytics_title">
                <h1><span class="dashicons dashicons-chart-bar"></span><?php _e('AI Products Analytics', 'code1sprint-ai-products'); ?></h1>
            </div>
            
            <!-- Overview Cards -->
            <div class="code1sprint_ai_product_analytics_overview">
                <div class="code1sprint_ai_product_stat_card code1sprint_ai_product_total_products">
                    <div class="code1sprint_ai_product_stat_icon">
                        <span class="dashicons dashicons-products"></span>
                    </div>
                    <div class="code1sprint_ai_product_stat_content">
                        <h3><?php echo number_format($stats['total_imported_products']); ?></h3>
                        <p><?php _e('Total Products', 'code1sprint-ai-products'); ?></p>
                        <span class="code1sprint_ai_product_stat_change code1sprint_ai_product_stat_change_positive">
                            +<?php echo $stats['products_growth']; ?>%
                        </span>
                    </div>
                </div>
                
                <div class="code1sprint_ai_product_stat_card code1sprint_ai_product_total_sales">
                    <div class="code1sprint_ai_product_stat_icon">
                        <span class="dashicons dashicons-cart"></span>
                    </div>
                    <div class="code1sprint_ai_product_stat_content">
                        <h3><?php echo number_format($stats['total_sales']); ?></h3>
                        <p><?php _e('Total Sales', 'code1sprint-ai-products'); ?></p>
                        <span class="code1sprint_ai_product_stat_change code1sprint_ai_product_stat_change_positive">
                            +<?php echo $stats['sales_growth']; ?>%
                        </span>
                    </div>
                </div>
                
                <div class="code1sprint_ai_product_stat_card code1sprint_ai_product_total_revenue">
                    <div class="code1sprint_ai_product_stat_icon">
                        <span class="dashicons dashicons-money-alt"></span>
                    </div>
                    <div class="code1sprint_ai_product_stat_content">
                        <h3>$<?php echo number_format($stats['total_revenue'], 2); ?></h3>
                        <p><?php _e('Total Revenue', 'code1sprint-ai-products'); ?></p>
                        <span class="code1sprint_ai_product_stat_change code1sprint_ai_product_stat_change_positive">
                            +<?php echo $stats['revenue_growth']; ?>%
                        </span>
                    </div>
                </div>
                
                <div class="code1sprint_ai_product_stat_card code1sprint_ai_product_conversion_rate">
                    <div class="code1sprint_ai_product_stat_icon">
                        <span class="dashicons dashicons-chart-line"></span>
                    </div>
                    <div class="code1sprint_ai_product_stat_content">
                        <h3><?php echo number_format($stats['conversion_rate'], 1); ?>%</h3>
                        <p><?php _e('Conversion Rate', 'code1sprint-ai-products'); ?></p>
                        <span class="code1sprint_ai_product_stat_change code1sprint_ai_product_stat_change_positive">
                            +<?php echo $stats['conversion_growth']; ?>%
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Charts Section -->
            <div class="code1sprint_ai_product_analytics_charts">
                <div class="code1sprint_ai_product_chart_container">
                    <h3><?php _e('Sales Trend', 'code1sprint-ai-products'); ?></h3>
                    <canvas id="salesChart" width="400" height="200"></canvas>
                </div>
                
                <div class="code1sprint_ai_product_chart_container">
                    <h3><?php _e('Revenue Trend', 'code1sprint-ai-products'); ?></h3>
                    <canvas id="revenueChart" width="400" height="200"></canvas>
                </div>
            </div>
            
            <!-- Top Products Section -->
            <div class="code1sprint_ai_product_analytics_section">
                <h2><?php _e('Top Performing Products', 'code1sprint-ai-products'); ?></h2>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php _e('Product', 'code1sprint-ai-products'); ?></th>
                            <th><?php _e('Category', 'code1sprint-ai-products'); ?></th>
                            <th><?php _e('Sales', 'code1sprint-ai-products'); ?></th>
                            <th><?php _e('Revenue', 'code1sprint-ai-products'); ?></th>
                            <th><?php _e('Views', 'code1sprint-ai-products'); ?></th>
                            <th><?php _e('Conversion Rate', 'code1sprint-ai-products'); ?></th>
                            <th><?php _e('Status', 'code1sprint-ai-products'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top_products as $product): ?>
                            <tr>
                                <td>
                                    <div class="code1sprint_ai_product_info">
                                        <?php if (!empty($product->thumbnail)): ?>
                                            <img src="<?php echo esc_url($product->thumbnail); ?>" 
                                                 alt="<?php echo esc_attr($product->title); ?>" 
                                                 class="code1sprint_ai_product_thumb">
                                        <?php endif; ?>
                                        <div class="code1sprint_ai_product_details">
                                            <strong><?php echo esc_html($product->title); ?></strong>
                                            <small><?php echo esc_html($product->description); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo esc_html($product->category); ?></td>
                                <td><?php echo number_format($product->sales_count); ?></td>
                                <td>$<?php echo number_format($product->revenue, 2); ?></td>
                                <td><?php echo number_format($product->views); ?></td>
                                <td>
                                    <div class="code1sprint_ai_product_conversion_bar">
                                        <div class="code1sprint_ai_product_conversion_fill" 
                                             style="width: <?php echo min(100, $product->conversion_rate); ?>%"></div>
                                        <div class="code1sprint_ai_product_conversion_text">
                                            <?php echo number_format($product->conversion_rate, 1); ?>%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="code1sprint_ai_product_status_badge code1sprint_ai_product_status_badge_<?php echo esc_attr($product->status); ?>">
                                        <?php echo esc_html(ucfirst($product->status)); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Category Performance Section -->
            <div class="code1sprint_ai_product_analytics_section">
                <h2><?php _e('Category Performance', 'code1sprint-ai-products'); ?></h2>
                <div class="code1sprint_ai_product_category_stats">
                    <?php foreach ($category_performance as $category): ?>
                        <div class="code1sprint_ai_product_category_card">
                            <h4><?php echo esc_html($category->category); ?></h4>
                            <div class="code1sprint_ai_product_category_metrics">
                                <div class="code1sprint_ai_product_metric">
                                    <span class="code1sprint_ai_product_metric_value"><?php echo number_format($category->product_count); ?></span>
                                    <span class="code1sprint_ai_product_metric_label"><?php _e('Products', 'code1sprint-ai-products'); ?></span>
                                </div>
                                <div class="code1sprint_ai_product_metric">
                                    <span class="code1sprint_ai_product_metric_value"><?php echo number_format($category->total_sales); ?></span>
                                    <span class="code1sprint_ai_product_metric_label"><?php _e('Sales', 'code1sprint-ai-products'); ?></span>
                                </div>
                                <div class="code1sprint_ai_product_metric">
                                    <span class="code1sprint_ai_product_metric_value">$<?php echo number_format($category->total_revenue, 2); ?></span>
                                    <span class="code1sprint_ai_product_metric_label"><?php _e('Revenue', 'code1sprint-ai-products'); ?></span>
                                </div>
                            </div>
                            <div class="code1sprint_ai_product_category_progress">
                                <div class="code1sprint_ai_product_progress_bar">
                                    <div class="code1sprint_ai_product_progress_fill" 
                                         style="width: <?php echo min(100, ($category->total_revenue / max(1, $stats['total_revenue'])) * 100); ?>%"></div>
                                </div>
                                <div class="code1sprint_ai_product_progress_text">
                                    <?php echo number_format(($category->total_revenue / max(1, $stats['total_revenue'])) * 100, 1); ?>% <?php _e('of total revenue', 'code1sprint-ai-products'); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Export Section -->
            <div class="code1sprint_ai_product_analytics_export">
                <h2><?php _e('Export Data', 'code1sprint-ai-products'); ?></h2>
                <p><?php _e('Export your analytics data for further analysis or reporting.', 'code1sprint-ai-products'); ?></p>
                <div class="code1sprint_ai_product_export_buttons">
                    <button type="button" class="button button-primary" id="export-csv">
                        <span class="dashicons dashicons-download"></span>
                        <?php _e('Export CSV', 'code1sprint-ai-products'); ?>
                    </button>
                    <button type="button" class="button button-secondary" id="refresh-analytics">
                        <span class="dashicons dashicons-update"></span>
                        <?php _e('Refresh Data', 'code1sprint-ai-products'); ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    // Pass data to JavaScript
    var salesData = <?php echo json_encode($sales_data); ?>;
    var revenueData = <?php echo json_encode($revenue_data); ?>;
    </script>
    <?php
}

/**
 * AI Products Analytics Class
 */
class AI_Products_Analytics {
    
    /**
     * Get overview statistics
     */
    public function get_overview_stats() {
        global $wpdb;
        
        // Get cached data if available
        $cached_stats = get_transient('ai_products_analytics_cache');
        if ($cached_stats !== false) {
            return $cached_stats;
        }
        
        // Total imported products
        $total_imported_products = $wpdb->get_var("
            SELECT COUNT(*) 
            FROM {$wpdb->posts} p
            JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            WHERE pm.meta_key = '_ai_products_external_id'
            AND p.post_type = 'product'
            AND p.post_status = 'publish'
        ");
        
        // Total sales
        $total_sales = $wpdb->get_var("
            SELECT COUNT(*) 
            FROM {$wpdb->posts} p
            JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            WHERE pm.meta_key = '_ai_products_external_id'
            AND p.post_type = 'shop_order'
            AND p.post_status IN ('wc-completed', 'wc-processing')
        ");
        
        // Total revenue
        $total_revenue = $wpdb->get_var("
            SELECT COALESCE(SUM(pm2.meta_value), 0)
            FROM {$wpdb->posts} p
            JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            JOIN {$wpdb->postmeta} pm2 ON p.ID = pm2.post_id
            WHERE pm.meta_key = '_ai_products_external_id'
            AND p.post_type = 'shop_order'
            AND p.post_status IN ('wc-completed', 'wc-processing')
            AND pm2.meta_key = '_order_total'
        ");
        
        // Total views
        $total_views = $wpdb->get_var("
            SELECT COALESCE(SUM(pm2.meta_value), 0)
            FROM {$wpdb->posts} p
            JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            JOIN {$wpdb->postmeta} pm2 ON p.ID = pm2.post_id
            WHERE pm.meta_key = '_ai_products_external_id'
            AND p.post_type = 'product'
            AND pm2.meta_key = '_ai_products_views'
        ");
        
        // Conversion rate
        $conversion_rate = 0;
        if ($total_views > 0) {
            $conversion_rate = ($total_sales / $total_views) * 100;
        }
        
        // Growth calculations (simplified - you might want to implement proper date-based calculations)
        $products_growth = 0;
        $sales_growth = 0;
        $revenue_growth = 0;
        $conversion_growth = 0;
        
        $stats = array(
            'total_imported_products' => intval($total_imported_products),
            'total_sales' => intval($total_sales),
            'total_revenue' => floatval($total_revenue),
            'total_views' => intval($total_views),
            'conversion_rate' => round($conversion_rate, 2),
            'products_growth' => $products_growth,
            'sales_growth' => $sales_growth,
            'revenue_growth' => $revenue_growth,
            'conversion_growth' => $conversion_growth
        );
        
        // Cache for 1 hour
        set_transient('ai_products_analytics_cache', $stats, HOUR_IN_SECONDS);
        
        return $stats;
    }
    
    /**
     * Get top products
     */
    public function get_top_products($limit = 10) {
        global $wpdb;
        
        $results = $wpdb->get_results($wpdb->prepare("
            SELECT
                p.ID,
                p.post_title as title,
                p.post_content as description,
                p.post_status as status,
                pm1.meta_value as external_id,
                pm2.meta_value as category,
                pm3.meta_value as thumbnail,
                COALESCE(sales.sales_count, 0) as sales_count,
                COALESCE(sales.revenue, 0) as revenue,
                COALESCE(views.views, 0) as views,
                CASE
                    WHEN COALESCE(views.views, 0) > 0 THEN
                        ROUND((COALESCE(sales.sales_count, 0) / COALESCE(views.views, 0)) * 100, 2)
                    ELSE 0
                END as conversion_rate
            FROM {$wpdb->posts} p
            JOIN {$wpdb->postmeta} pm1 ON p.ID = pm1.post_id AND pm1.meta_key = '_ai_products_external_id'
            LEFT JOIN {$wpdb->postmeta} pm2 ON p.ID = pm2.post_id AND pm2.meta_key = '_ai_products_category'
            LEFT JOIN {$wpdb->postmeta} pm3 ON p.ID = pm3.post_id AND pm3.meta_key = '_thumbnail_id'
            LEFT JOIN (
                SELECT
                    pm.post_id,
                    COUNT(*) as sales_count,
                    SUM(pm2.meta_value) as revenue
                FROM {$wpdb->postmeta} pm
                JOIN {$wpdb->posts} p ON pm.post_id = p.ID
                JOIN {$wpdb->postmeta} pm2 ON p.ID = pm2.post_id
                WHERE pm.meta_key = '_ai_products_external_id'
                AND p.post_type = 'shop_order'
                AND p.post_status IN ('wc-completed', 'wc-processing')
                AND pm2.meta_key = '_order_total'
                GROUP BY pm.post_id
            ) sales ON p.ID = sales.post_id
            LEFT JOIN (
                SELECT
                    pm.post_id,
                    SUM(pm2.meta_value) as views
                FROM {$wpdb->postmeta} pm
                JOIN {$wpdb->posts} p ON pm.post_id = p.ID
                JOIN {$wpdb->postmeta} pm2 ON p.ID = pm2.post_id
                WHERE pm.meta_key = '_ai_products_external_id'
                AND p.post_type = 'product'
                AND pm2.meta_key = '_ai_products_views'
                GROUP BY pm.post_id
            ) views ON p.ID = views.post_id
            WHERE p.post_type = 'product'
            AND p.post_status = 'publish'
            ORDER BY COALESCE(sales.sales_count, 0) DESC, COALESCE(views.views, 0) DESC
            LIMIT %d
        ", $limit));
        
        // Process results to get thumbnail URLs
        foreach ($results as $product) {
            if (!empty($product->thumbnail)) {
                $thumbnail_id = intval($product->thumbnail);
                $thumbnail_url = wp_get_attachment_image_url($thumbnail_id, 'thumbnail');
                $product->thumbnail = $thumbnail_url ? $thumbnail_url : '';
            }
        }
        
        return $results;
    }
    
    /**
     * Get product performance data
     */
    public function get_product_performance() {
        // This would return detailed performance data for each product
        // Implementation depends on your specific needs
        return array();
    }
    
    /**
     * Get category performance
     */
    public function get_category_performance() {
        global $wpdb;
        
        $results = $wpdb->get_results("
            SELECT
                pm2.meta_value as category,
                COUNT(DISTINCT p.ID) as product_count,
                COALESCE(SUM(sales.sales_count), 0) as total_sales,
                COALESCE(SUM(sales.revenue), 0) as total_revenue
            FROM {$wpdb->posts} p
            JOIN {$wpdb->postmeta} pm1 ON p.ID = pm1.post_id AND pm1.meta_key = '_ai_products_external_id'
            LEFT JOIN {$wpdb->postmeta} pm2 ON p.ID = pm2.post_id AND pm2.meta_key = '_ai_products_category'
            LEFT JOIN (
                SELECT
                    pm.post_id,
                    COUNT(*) as sales_count,
                    SUM(pm2.meta_value) as revenue
                FROM {$wpdb->postmeta} pm
                JOIN {$wpdb->posts} p ON pm.post_id = p.ID
                JOIN {$wpdb->postmeta} pm2 ON p.ID = pm2.post_id
                WHERE pm.meta_key = '_ai_products_external_id'
                AND p.post_type = 'shop_order'
                AND p.post_status IN ('wc-completed', 'wc-processing')
                AND pm2.meta_key = '_order_total'
                GROUP BY pm.post_id
            ) sales ON p.ID = sales.post_id
            WHERE p.post_type = 'product'
            AND p.post_status = 'publish'
            AND pm2.meta_value IS NOT NULL
            GROUP BY pm2.meta_value
            ORDER BY total_revenue DESC
        ");
        
        return $results;
    }
    
    /**
     * Get sales data for charts
     */
    public function get_sales_data() {
        global $wpdb;
        
        $results = $wpdb->get_results("
            SELECT
                DATE(p.post_date) as date,
                COUNT(*) as sales
            FROM {$wpdb->posts} p
            JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            WHERE pm.meta_key = '_ai_products_external_id'
            AND p.post_type = 'shop_order'
            AND p.post_status IN ('wc-completed', 'wc-processing')
            AND p.post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY DATE(p.post_date)
            ORDER BY p.post_date ASC
        ");
        
        return $results;
    }
    
    /**
     * Get revenue data for charts
     */
    public function get_revenue_data() {
        global $wpdb;
        
        $results = $wpdb->get_results("
            SELECT
                DATE(p.post_date) as date,
                SUM(pm2.meta_value) as revenue
            FROM {$wpdb->posts} p
            JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            JOIN {$wpdb->postmeta} pm2 ON p.ID = pm2.post_id
            WHERE pm.meta_key = '_ai_products_external_id'
            AND p.post_type = 'shop_order'
            AND p.post_status IN ('wc-completed', 'wc-processing')
            AND pm2.meta_key = '_order_total'
            AND p.post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY DATE(p.post_date)
            ORDER BY p.post_date ASC
        ");
        
        return $results;
    }
    
    /**
     * Get export data
     */
    public function get_export_data() {
        global $wpdb;
        
        $data = $wpdb->get_results("
            SELECT
                p.post_date as date,
                p.post_title as product,
                pm1.meta_value as category,
                COALESCE(sales.sales_count, 0) as sales,
                COALESCE(sales.revenue, 0) as revenue,
                COALESCE(views.views, 0) as views,
                CASE
                    WHEN COALESCE(views.views, 0) > 0 THEN
                        ROUND((COALESCE(sales.sales_count, 0) / COALESCE(views.views, 0)) * 100, 2)
                    ELSE 0
                END as conversion_rate
            FROM {$wpdb->posts} p
            JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            LEFT JOIN {$wpdb->postmeta} pm1 ON p.ID = pm1.post_id AND pm1.meta_key = '_ai_products_category'
            LEFT JOIN (
                SELECT
                    pm.post_id,
                    COUNT(*) as sales_count,
                    SUM(pm2.meta_value) as revenue
                FROM {$wpdb->postmeta} pm
                JOIN {$wpdb->posts} p ON pm.post_id = p.ID
                JOIN {$wpdb->postmeta} pm2 ON p.ID = pm2.post_id
                WHERE pm.meta_key = '_ai_products_external_id'
                AND p.post_type = 'shop_order'
                AND p.post_status IN ('wc-completed', 'wc-processing')
                AND pm2.meta_key = '_order_total'
                GROUP BY pm.post_id
            ) sales ON p.ID = sales.post_id
            LEFT JOIN (
                SELECT
                    pm.post_id,
                    SUM(pm2.meta_value) as views
                FROM {$wpdb->postmeta} pm
                JOIN {$wpdb->posts} p ON pm.post_id = p.ID
                JOIN {$wpdb->postmeta} pm2 ON p.ID = pm2.post_id
                WHERE pm.meta_key = '_ai_products_external_id'
                AND p.post_type = 'product'
                AND pm2.meta_key = '_ai_products_views'
                GROUP BY pm.post_id
            ) views ON p.ID = views.post_id
            WHERE pm.meta_key = '_ai_products_external_id'
            AND p.post_type = 'product'
            ORDER BY p.post_date DESC
        ");
        
        $export_data = array();
        foreach ($data as $row) {
            $export_data[] = array(
                $row->date,
                $row->product,
                $row->category,
                $row->sales,
                $row->revenue,
                $row->views,
                $row->conversion_rate
            );
        }
        
        return $export_data;
    }
}