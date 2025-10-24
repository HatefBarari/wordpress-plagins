<?php
/**
 * Admin Page
 * 
 * Main admin page for managing AI products
 * 
 * @package Code1Sprint_AI_Products
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add admin menu
 */
add_action('admin_menu', 'ai_products_add_admin_menu');

function ai_products_add_admin_menu() {
    add_menu_page(
        __('AI Products', 'code1sprint-ai-products'),
        __('AI Products', 'code1sprint-ai-products'),
        'manage_options',
        'ai-products',
        'ai_products_admin_page',
        'dashicons-products',
        30
    );
    
    add_submenu_page(
        'ai-products',
        __('All Products', 'code1sprint-ai-products'),
        __('All Products', 'code1sprint-ai-products'),
        'manage_options',
        'ai-products',
        'ai_products_admin_page'
    );
    
    add_submenu_page(
        'ai-products',
        __('Banner Settings', 'code1sprint-ai-products'),
        __('Banner Settings', 'code1sprint-ai-products'),
        'manage_options',
        'ai-products-banner',
        'ai_products_banner_settings_page'
    );
}

/**
 * Main admin page
 */
function ai_products_admin_page() {
    // Handle AJAX requests
    if (wp_doing_ajax()) {
        ai_products_handle_ajax_requests();
        return;
    }
    
    // Handle form submissions
    if (isset($_POST['ai_products_action'])) {
        ai_products_handle_form_submissions();
    }
    
    // Get current page and filters
    $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
    $per_page = 20;
    $filters = array(
        'category' => isset($_GET['category']) ? sanitize_text_field($_GET['category']) : '',
        'min_price' => isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0,
        'max_price' => isset($_GET['max_price']) ? floatval($_GET['max_price']) : 999999,
        'sort' => isset($_GET['sort']) ? sanitize_text_field($_GET['sort']) : 'desc'
    );
    
    // Get API handler
    $api_handler = new AI_Products_API_Handler();
    $importer = new AI_Products_WooCommerce_Importer();
    
    // Get products
    $products = $api_handler->get_products(array_merge($filters, array(
        'limit' => $per_page,
        'offset' => ($current_page - 1) * $per_page
    )));
    
    // Get categories for filter
    $categories = $api_handler->get_categories();
    
    // Get imported products
    $imported_products = $importer->get_imported_products();
    $imported_external_ids = array_column($imported_products, 'external_id');
    
    ?>
    <div class="wrap code1sprint_ai_product_admin">
        <h1><?php _e('AI Products Management', 'code1sprint-ai-products'); ?></h1>
        
        <!-- API Settings -->
        <div class="code1sprint_ai_product_settings_card">
            <h2><?php _e('API Settings', 'code1sprint-ai-products'); ?></h2>
            <form method="post" action="">
                <?php wp_nonce_field('ai_products_api_settings', 'ai_products_nonce'); ?>
                <input type="hidden" name="ai_products_action" value="update_api_settings">
                
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="api_url"><?php _e('API URL', 'code1sprint-ai-products'); ?></label>
                        </th>
                        <td>
                            <input type="url" id="api_url" name="api_url" 
                                   value="<?php echo esc_attr(get_option('ai_products_api_url', 'https://fakestoreapi.com/products')); ?>" 
                                   class="regular-text" required>
                            <p class="description"><?php _e('Enter the API URL to fetch products from.', 'code1sprint-ai-products'); ?></p>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(__('Update API Settings', 'code1sprint-ai-products')); ?>
            </form>
            
            <div class="code1sprint_ai_product_actions">
                <button type="button" id="clear-cache" class="button"><?php _e('Clear Cache', 'code1sprint-ai-products'); ?></button>
                <button type="button" id="test-api" class="button button-secondary"><?php _e('Test API Connection', 'code1sprint-ai-products'); ?></button>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="code1sprint_ai_product_filters">
            <h2><?php _e('Filter Products', 'code1sprint-ai-products'); ?></h2>
            <form method="get" action="">
                <input type="hidden" name="page" value="ai-products">
                
                <div class="code1sprint_ai_product_filter_row">
                    <div class="code1sprint_ai_product_filter_group">
                        <label for="category"><?php _e('Category:', 'code1sprint-ai-products'); ?></label>
                        <select id="category" name="category">
                            <option value=""><?php _e('All Categories', 'code1sprint-ai-products'); ?></option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo esc_attr($category); ?>" 
                                        <?php selected($filters['category'], $category); ?>>
                                    <?php echo esc_html($category); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="code1sprint_ai_product_filter_group">
                        <label for="min_price"><?php _e('Min Price:', 'code1sprint-ai-products'); ?></label>
                        <input type="number" id="min_price" name="min_price" 
                               value="<?php echo esc_attr($filters['min_price']); ?>" 
                               step="0.01" min="0">
                    </div>
                    
                    <div class="code1sprint_ai_product_filter_group">
                        <label for="max_price"><?php _e('Max Price:', 'code1sprint-ai-products'); ?></label>
                        <input type="number" id="max_price" name="max_price" 
                               value="<?php echo esc_attr($filters['max_price']); ?>" 
                               step="0.01" min="0">
                    </div>
                    
                    <div class="code1sprint_ai_product_filter_group">
                        <label for="sort"><?php _e('Sort by Price:', 'code1sprint-ai-products'); ?></label>
                        <select id="sort" name="sort">
                            <option value="desc" <?php selected($filters['sort'], 'desc'); ?>><?php _e('High to Low', 'code1sprint-ai-products'); ?></option>
                            <option value="asc" <?php selected($filters['sort'], 'asc'); ?>><?php _e('Low to High', 'code1sprint-ai-products'); ?></option>
                        </select>
                    </div>
                    
                    <div class="code1sprint_ai_product_filter_group">
                        <?php submit_button(__('Filter', 'code1sprint-ai-products'), 'primary', 'filter_products', false); ?>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Products Table -->
        <div class="code1sprint_ai_product_table_container">
            <h2><?php _e('Products', 'code1sprint-ai-products'); ?></h2>
            
            <?php if (empty($products)): ?>
                <p><?php _e('No products found. Please check your API settings and try again.', 'code1sprint-ai-products'); ?></p>
            <?php else: ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php _e('Image', 'code1sprint-ai-products'); ?></th>
                            <th><?php _e('Title', 'code1sprint-ai-products'); ?></th>
                            <th><?php _e('Category', 'code1sprint-ai-products'); ?></th>
                            <th><?php _e('Price', 'code1sprint-ai-products'); ?></th>
                            <th><?php _e('Rating', 'code1sprint-ai-products'); ?></th>
                            <th><?php _e('Status', 'code1sprint-ai-products'); ?></th>
                            <th><?php _e('Actions', 'code1sprint-ai-products'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($product['image'])): ?>
                                        <img src="<?php echo esc_url($product['image']); ?>" 
                                             alt="<?php echo esc_attr($product['title']); ?>" 
                                             class="code1sprint_ai_product_image"
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="code1sprint_ai_product_no_image"><?php _e('No Image', 'code1sprint-ai-products'); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo esc_html($product['title']); ?></strong>
                                    <?php if (!empty($product['description'])): ?>
                                        <br><small><?php echo esc_html(wp_trim_words($product['description'], 10)); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo esc_html($product['category']); ?></td>
                                <td>$<?php echo number_format($product['price'], 2); ?></td>
                                <td>
                                    <?php if (!empty($product['rating']['rate'])): ?>
                                        <div class="code1sprint_ai_product_rating">
                                            <span class="code1sprint_ai_product_stars"><?php echo str_repeat('★', floor($product['rating']['rate'])); ?></span>
                                            <span class="code1sprint_ai_product_rate"><?php echo number_format($product['rating']['rate'], 1); ?></span>
                                            <span class="code1sprint_ai_product_count">(<?php echo intval($product['rating']['count']); ?>)</span>
                                        </div>
                                    <?php else: ?>
                                        <span class="code1sprint_ai_product_no_rating"><?php _e('No Rating', 'code1sprint-ai-products'); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (in_array($product['id'], $imported_external_ids)): ?>
                                        <span class="code1sprint_ai_product_status code1sprint_ai_product_status_imported"><?php _e('Imported', 'code1sprint-ai-products'); ?></span>
                                    <?php else: ?>
                                        <span class="code1sprint_ai_product_status code1sprint_ai_product_status_not_imported"><?php _e('Not Imported', 'code1sprint-ai-products'); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (in_array($product['id'], $imported_external_ids)): ?>
                                        <button type="button" class="button button-secondary code1sprint_ai_product_view_product" 
                                                data-product-id="<?php echo esc_attr($product['id']); ?>">
                                            <?php _e('View in WooCommerce', 'code1sprint-ai-products'); ?>
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="button button-primary code1sprint_ai_product_import_product" 
                                                data-product-id="<?php echo esc_attr($product['id']); ?>"
                                                data-product-title="<?php echo esc_attr($product['title']); ?>">
                                            <?php _e('Add to Store', 'code1sprint-ai-products'); ?>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <!-- Imported Products Summary -->
        <div class="code1sprint_ai_product_summary">
            <h3><?php _e('Import Summary', 'code1sprint-ai-products'); ?></h3>
            <p>
                <?php 
                $imported_count = count($imported_products);
                printf(
                    _n('You have imported %d product to your WooCommerce store.', 'You have imported %d products to your WooCommerce store.', $imported_count, 'code1sprint-ai-products'),
                    $imported_count
                );
                ?>
            </p>
        </div>
    </div>
    
    <!-- Loading overlay -->
    <div id="ai-products-loading" class="code1sprint_ai_product_loading_overlay" style="display: none;">
        <div class="spinner is-active"></div>
        <p><?php _e('Processing...', 'code1sprint-ai-products'); ?></p>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        // Import product
        $('.code1sprint_ai_product_import_product').on('click', function() {
            var button = $(this);
            var productId = button.data('product-id');
            var productTitle = button.data('product-title');
            
            if (!confirm('<?php _e('Are you sure you want to import this product to WooCommerce?', 'code1sprint-ai-products'); ?>')) {
                return;
            }
            
            $('#ai-products-loading').show();
            button.prop('disabled', true);
            
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'ai_products_import_product',
                    product_id: productId,
                    nonce: '<?php echo wp_create_nonce('ai_products_import'); ?>'
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + response.data);
                    }
                },
                error: function() {
                    alert('<?php _e('An error occurred while importing the product.', 'code1sprint-ai-products'); ?>');
                },
                complete: function() {
                    $('#ai-products-loading').hide();
                    button.prop('disabled', false);
                }
            });
        });
        
        // Clear cache
        $('#clear-cache').on('click', function() {
            var button = $(this);
            button.prop('disabled', true);
            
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
                        alert('Error: ' + response.data);
                    }
                },
                complete: function() {
                    button.prop('disabled', false);
                }
            });
        });
        
        // Test API
        $('#test-api').on('click', function() {
            var button = $(this);
            button.prop('disabled', true);
            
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
                        alert('Error: ' + response.data);
                    }
                },
                complete: function() {
                    button.prop('disabled', false);
                }
            });
        });
    });
    </script>
    <?php
}

/**
 * Handle AJAX requests
 */
function ai_products_handle_ajax_requests() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], $_POST['action'])) {
        wp_die('Security check failed');
    }
    
    switch ($_POST['action']) {
        case 'ai_products_import_product':
            ai_products_ajax_import_product();
            break;
        case 'ai_products_clear_cache':
            ai_products_ajax_clear_cache();
            break;
        case 'ai_products_test_api':
            ai_products_ajax_test_api();
            break;
    }
}

/**
 * AJAX: Import product
 */
function ai_products_ajax_import_product() {
    $product_id = intval($_POST['product_id']);
    
    if (!$product_id) {
        wp_send_json_error('Invalid product ID');
    }
    
    $api_handler = new AI_Products_API_Handler();
    $importer = new AI_Products_WooCommerce_Importer();
    
    // Get product data
    $products = $api_handler->get_products(array('limit' => 1000));
    $product_data = null;
    
    foreach ($products as $product) {
        if ($product['id'] == $product_id) {
            $product_data = $product;
            break;
        }
    }
    
    if (!$product_data) {
        wp_send_json_error('Product not found');
    }
    
    // Import product
    $result = $importer->import_product($product_data);
    
    if (is_wp_error($result)) {
        wp_send_json_error($result->get_error_message());
    } else {
        wp_send_json_success('Product imported successfully');
    }
}

/**
 * AJAX: Clear cache
 */
function ai_products_ajax_clear_cache() {
    $api_handler = new AI_Products_API_Handler();
    $result = $api_handler->clear_cache();
    
    if ($result) {
        wp_send_json_success('Cache cleared successfully');
    } else {
        wp_send_json_error('Failed to clear cache');
    }
}

/**
 * AJAX: Test API
 */
function ai_products_ajax_test_api() {
    $api_handler = new AI_Products_API_Handler();
    $products = $api_handler->get_products(array('limit' => 1));
    
    if ($products !== false) {
        wp_send_json_success('API connection successful');
    } else {
        wp_send_json_error('API connection failed');
    }
}

/**
 * Handle form submissions
 */
function ai_products_handle_form_submissions() {
    if (!wp_verify_nonce($_POST['ai_products_nonce'], 'ai_products_api_settings')) {
        wp_die('Security check failed');
    }
    
    if ($_POST['ai_products_action'] === 'update_api_settings') {
        $api_url = esc_url_raw($_POST['api_url']);
        update_option('ai_products_api_url', $api_url);
        
        // Clear cache after updating API URL
        $api_handler = new AI_Products_API_Handler();
        $api_handler->clear_cache();
        
        add_action('admin_notices', function() {
            echo '<div class="notice notice-success is-dismissible"><p>' . __('API settings updated successfully!', 'code1sprint-ai-products') . '</p></div>';
        });
    }
}
