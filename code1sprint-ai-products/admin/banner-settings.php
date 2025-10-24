<?php
/**
 * Banner Settings Page
 * 
 * Settings page for product banner configuration
 * 
 * @package Code1Sprint_AI_Products
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Banner settings page
 */
function ai_products_banner_settings_page() {
    // Handle form submission
    if (isset($_POST['ai_products_banner_settings'])) {
        ai_products_save_banner_settings();
    }
    
    // Get current settings
    $banner_enabled = get_option('ai_products_banner_enabled', false);
    $banner_limit = get_option('ai_products_banner_limit', 5);
    $banner_auto_play = get_option('ai_products_banner_auto_play', true);
    $banner_show_price = get_option('ai_products_banner_show_price', true);
    $banner_show_rating = get_option('ai_products_banner_show_rating', true);
    $banner_show_add_to_cart = get_option('ai_products_banner_show_add_to_cart', true);
    $banner_style = get_option('ai_products_banner_style', 'carousel');
    $banner_items_per_view = get_option('ai_products_banner_items_per_view', 3);
    $banner_autoplay_delay = get_option('ai_products_banner_autoplay_delay', 3000);
    
    ?>
    <div class="wrap code1sprint_ai_product_admin">
        <h1><?php _e('Banner Settings', 'code1sprint-ai-products'); ?></h1>
        
        <div class="code1sprint_ai_product_settings_card">
            <form method="post" action="">
            <?php wp_nonce_field('ai_products_banner_settings', 'ai_products_banner_nonce'); ?>
            <input type="hidden" name="ai_products_banner_settings" value="1">
            
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="banner_enabled"><?php _e('Enable Banner', 'code1sprint-ai-products'); ?></label>
                    </th>
                    <td>
                        <input type="checkbox" id="banner_enabled" name="banner_enabled" value="1" 
                               <?php checked($banner_enabled, 1); ?>>
                        <label for="banner_enabled"><?php _e('Enable product banner on frontend', 'code1sprint-ai-products'); ?></label>
                        <p class="description"><?php _e('When enabled, the [ai_products_banner] shortcode will display products.', 'code1sprint-ai-products'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="banner_limit"><?php _e('Number of Products', 'code1sprint-ai-products'); ?></label>
                    </th>
                    <td>
                        <input type="number" id="banner_limit" name="banner_limit" 
                               value="<?php echo esc_attr($banner_limit); ?>" 
                               min="1" max="20" class="small-text">
                        <p class="description"><?php _e('Maximum number of products to display in the banner.', 'code1sprint-ai-products'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="banner_style"><?php _e('Display Style', 'code1sprint-ai-products'); ?></label>
                    </th>
                    <td>
                        <select id="banner_style" name="banner_style">
                            <option value="carousel" <?php selected($banner_style, 'carousel'); ?>><?php _e('Carousel', 'code1sprint-ai-products'); ?></option>
                            <option value="grid" <?php selected($banner_style, 'grid'); ?>><?php _e('Grid', 'code1sprint-ai-products'); ?></option>
                            <option value="list" <?php selected($banner_style, 'list'); ?>><?php _e('List', 'code1sprint-ai-products'); ?></option>
                        </select>
                        <p class="description"><?php _e('Choose how products are displayed in the banner.', 'code1sprint-ai-products'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="banner_items_per_view"><?php _e('Items Per View', 'code1sprint-ai-products'); ?></label>
                    </th>
                    <td>
                        <input type="number" id="banner_items_per_view" name="banner_items_per_view" 
                               value="<?php echo esc_attr($banner_items_per_view); ?>" 
                               min="1" max="6" class="small-text">
                        <p class="description"><?php _e('Number of products visible at once (for carousel and grid styles).', 'code1sprint-ai-products'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="banner_auto_play"><?php _e('Auto Play', 'code1sprint-ai-products'); ?></label>
                    </th>
                    <td>
                        <input type="checkbox" id="banner_auto_play" name="banner_auto_play" value="1" 
                               <?php checked($banner_auto_play, 1); ?>>
                        <label for="banner_auto_play"><?php _e('Enable auto-play for carousel', 'code1sprint-ai-products'); ?></label>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="banner_autoplay_delay"><?php _e('Auto Play Delay', 'code1sprint-ai-products'); ?></label>
                    </th>
                    <td>
                        <input type="number" id="banner_autoplay_delay" name="banner_autoplay_delay" 
                               value="<?php echo esc_attr($banner_autoplay_delay); ?>" 
                               min="1000" max="10000" step="500" class="small-text">
                        <span class="description"><?php _e('milliseconds', 'code1sprint-ai-products'); ?></span>
                        <p class="description"><?php _e('Delay between auto-play transitions.', 'code1sprint-ai-products'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="banner_show_price"><?php _e('Show Price', 'code1sprint-ai-products'); ?></label>
                    </th>
                    <td>
                        <input type="checkbox" id="banner_show_price" name="banner_show_price" value="1" 
                               <?php checked($banner_show_price, 1); ?>>
                        <label for="banner_show_price"><?php _e('Display product prices', 'code1sprint-ai-products'); ?></label>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="banner_show_rating"><?php _e('Show Rating', 'code1sprint-ai-products'); ?></label>
                    </th>
                    <td>
                        <input type="checkbox" id="banner_show_rating" name="banner_show_rating" value="1" 
                               <?php checked($banner_show_rating, 1); ?>>
                        <label for="banner_show_rating"><?php _e('Display product ratings', 'code1sprint-ai-products'); ?></label>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="banner_show_add_to_cart"><?php _e('Show Add to Cart', 'code1sprint-ai-products'); ?></label>
                    </th>
                    <td>
                        <input type="checkbox" id="banner_show_add_to_cart" name="banner_show_add_to_cart" value="1" 
                               <?php checked($banner_show_add_to_cart, 1); ?>>
                        <label for="banner_show_add_to_cart"><?php _e('Display add to cart buttons', 'code1sprint-ai-products'); ?></label>
                    </td>
                </tr>
            </table>
            
            <?php submit_button(__('Save Settings', 'code1sprint-ai-products')); ?>
            </form>
        </div>
        
        <!-- Shortcode Usage -->
        <div class="code1sprint_ai_product_shortcode_info">
            <h2><?php _e('Shortcode Usage', 'code1sprint-ai-products'); ?></h2>
            <p><?php _e('Use the following shortcode to display the product banner on any page or post:', 'code1sprint-ai-products'); ?></p>
            
            <div class="code1sprint_ai_product_shortcode_examples">
                <h3><?php _e('Basic Usage', 'code1sprint-ai-products'); ?></h3>
                <code>[ai_products_banner]</code>
                
                <h3><?php _e('With Custom Parameters', 'code1sprint-ai-products'); ?></h3>
                <code>[ai_products_banner limit="10" category="electronics" show_price="true"]</code>
                
                <h3><?php _e('Available Parameters', 'code1sprint-ai-products'); ?></h3>
                <ul>
                    <li><strong>limit</strong> - <?php _e('Number of products to display (default: 5)', 'code1sprint-ai-products'); ?></li>
                    <li><strong>category</strong> - <?php _e('Filter by category name', 'code1sprint-ai-products'); ?></li>
                    <li><strong>show_price</strong> - <?php _e('Show/hide prices (true/false)', 'code1sprint-ai-products'); ?></li>
                </ul>
            </div>
        </div>
        
        <!-- Preview -->
        <div class="ai-products-preview">
            <h2><?php _e('Preview', 'code1sprint-ai-products'); ?></h2>
            <p><?php _e('Here\'s how your banner will look with current settings:', 'code1sprint-ai-products'); ?></p>
            
            <div class="preview-container">
                <?php
                // Get preview products
                $api_handler = new AI_Products_API_Handler();
                $preview_products = $api_handler->get_products(array(
                    'limit' => min($banner_limit, 6),
                    'sort' => 'desc'
                ));
                
                if (!empty($preview_products)) {
                    echo do_shortcode('[ai_products_banner limit="' . $banner_limit . '"]');
                } else {
                    echo '<p>' . __('No products available for preview. Please check your API settings.', 'code1sprint-ai-products') . '</p>';
                }
                ?>
            </div>
        </div>
        
        <!-- CSS Customization -->
        <div class="ai-products-css-customization">
            <h2><?php _e('CSS Customization', 'code1sprint-ai-products'); ?></h2>
            <p><?php _e('You can customize the banner appearance by adding CSS to your theme\'s style.css file:', 'code1sprint-ai-products'); ?></p>
            
            <textarea readonly class="css-example" rows="10" cols="80">/* AI Products Banner Styles */
.ai-products-banner {
    margin: 20px 0;
}

.ai-products-banner .product-item {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    margin: 10px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.ai-products-banner .product-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 4px;
    margin-bottom: 10px;
}

.ai-products-banner .product-title {
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 10px;
    color: #333;
}

.ai-products-banner .product-price {
    font-size: 18px;
    color: #e74c3c;
    font-weight: bold;
    margin-bottom: 10px;
}

.ai-products-banner .product-rating {
    color: #f39c12;
    margin-bottom: 10px;
}

.ai-products-banner .add-to-cart-btn {
    background: #3498db;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.ai-products-banner .add-to-cart-btn:hover {
    background: #2980b9;
}</textarea>
        </div>
    </div>
    
    <style>
    .ai-products-shortcode-info,
    .ai-products-preview,
    .ai-products-css-customization {
        background: #fff;
        border: 1px solid #ccd0d4;
        border-radius: 4px;
        padding: 20px;
        margin: 20px 0;
    }
    
    .shortcode-examples code {
        background: #f1f1f1;
        padding: 5px 10px;
        border-radius: 3px;
        font-family: monospace;
        display: block;
        margin: 10px 0;
    }
    
    .css-example {
        width: 100%;
        font-family: monospace;
        font-size: 12px;
        background: #f8f8f8;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    
    .preview-container {
        border: 1px solid #ddd;
        padding: 20px;
        background: #f9f9f9;
        border-radius: 4px;
    }
    </style>
    <?php
}

/**
 * Save banner settings
 */
function ai_products_save_banner_settings() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['ai_products_banner_nonce'], 'ai_products_banner_settings')) {
        wp_die('Security check failed');
    }
    
    // Save settings
    update_option('ai_products_banner_enabled', isset($_POST['banner_enabled']) ? 1 : 0);
    update_option('ai_products_banner_limit', intval($_POST['banner_limit']));
    update_option('ai_products_banner_auto_play', isset($_POST['banner_auto_play']) ? 1 : 0);
    update_option('ai_products_banner_show_price', isset($_POST['banner_show_price']) ? 1 : 0);
    update_option('ai_products_banner_show_rating', isset($_POST['banner_show_rating']) ? 1 : 0);
    update_option('ai_products_banner_show_add_to_cart', isset($_POST['banner_show_add_to_cart']) ? 1 : 0);
    update_option('ai_products_banner_style', sanitize_text_field($_POST['banner_style']));
    update_option('ai_products_banner_items_per_view', intval($_POST['banner_items_per_view']));
    update_option('ai_products_banner_autoplay_delay', intval($_POST['banner_autoplay_delay']));
    
    // Show success message
    add_action('admin_notices', function() {
        echo '<div class="notice notice-success is-dismissible"><p>' . __('Banner settings saved successfully!', 'code1sprint-ai-products') . '</p></div>';
    });
}
