<?php
/**
 * WooCommerce Importer
 * 
 * Handles importing products to WooCommerce
 * 
 * @package Code1Sprint_AI_Products
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * WooCommerce Importer Class
 */
class AI_Products_WooCommerce_Importer {
    
    /**
     * Import a product to WooCommerce
     * 
     * @param array $product_data Product data from API
     * @return int|false Product ID on success, false on failure
     */
    public function import_product($product_data) {
        // Check if WooCommerce is active
        if (!class_exists('WooCommerce')) {
            return new WP_Error('woocommerce_not_active', __('WooCommerce is not active.', 'code1sprint-ai-products'));
        }
        
        // Validate product data
        if (empty($product_data['title']) || empty($product_data['price'])) {
            return new WP_Error('invalid_product_data', __('Invalid product data provided.', 'code1sprint-ai-products'));
        }
        
        // Check if product already exists
        $existing_product = $this->find_existing_product($product_data);
        if ($existing_product) {
            return $existing_product;
        }
        
        // Create new product
        $product_id = $this->create_woocommerce_product($product_data);
        
        if (is_wp_error($product_id)) {
            return $product_id;
        }
        
        // Log the import
        $this->log_import($product_id, $product_data);
        
        return $product_id;
    }
    
    /**
     * Find existing product by title or external ID
     * 
     * @param array $product_data Product data
     * @return int|false Product ID if found, false otherwise
     */
    private function find_existing_product($product_data) {
        global $wpdb;
        
        // Search by external ID first
        if (!empty($product_data['id'])) {
            $product_id = $wpdb->get_var($wpdb->prepare(
                "SELECT post_id FROM {$wpdb->postmeta} 
                WHERE meta_key = '_ai_products_external_id' 
                AND meta_value = %s",
                $product_data['id']
            ));
            
            if ($product_id) {
                return intval($product_id);
            }
        }
        
        // Search by title
        $existing = get_page_by_title($product_data['title'], OBJECT, 'product');
        if ($existing) {
            return $existing->ID;
        }
        
        return false;
    }
    
    /**
     * Create WooCommerce product
     * 
     * @param array $product_data Product data
     * @return int|WP_Error Product ID or error
     */
    private function create_woocommerce_product($product_data) {
        // Create product post
        $product_args = array(
            'post_title' => $product_data['title'],
            'post_content' => $product_data['description'],
            'post_excerpt' => wp_trim_words($product_data['description'], 20),
            'post_status' => 'publish',
            'post_type' => 'product',
            'meta_input' => array(
                '_ai_products_external_id' => $product_data['id'],
                '_ai_products_imported_at' => current_time('mysql'),
                '_ai_products_original_data' => maybe_serialize($product_data['original_data'])
            )
        );
        
        $product_id = wp_insert_post($product_args);
        
        if (is_wp_error($product_id)) {
            return $product_id;
        }
        
        // Set product type
        wp_set_object_terms($product_id, 'simple', 'product_type');
        
        // Set product data
        $product = wc_get_product($product_id);
        if (!$product) {
            wp_delete_post($product_id, true);
            return new WP_Error('product_creation_failed', __('Failed to create product object.', 'code1sprint-ai-products'));
        }
        
        // Set basic product data
        $product->set_regular_price($product_data['price']);
        $product->set_sale_price('');
        $product->set_manage_stock(false);
        $product->set_stock_status('instock');
        $product->set_catalog_visibility('visible');
        $product->set_featured(false);
        
        // Set product category
        if (!empty($product_data['category'])) {
            $this->set_product_category($product_id, $product_data['category']);
        }
        
        // Set product image
        if (!empty($product_data['image'])) {
            $this->set_product_image($product_id, $product_data['image']);
        }
        
        // Set product rating
        if (!empty($product_data['rating']['rate']) && !empty($product_data['rating']['count'])) {
            $this->set_product_rating($product_id, $product_data['rating']);
        }
        
        // Save product
        $product->save();
        
        return $product_id;
    }
    
    /**
     * Set product category
     * 
     * @param int $product_id Product ID
     * @param string $category_name Category name
     */
    private function set_product_category($product_id, $category_name) {
        // Check if category exists
        $category = get_term_by('name', $category_name, 'product_cat');
        
        if (!$category) {
            // Create category
            $category_result = wp_insert_term($category_name, 'product_cat');
            if (!is_wp_error($category_result)) {
                $category_id = $category_result['term_id'];
            } else {
                return;
            }
        } else {
            $category_id = $category->term_id;
        }
        
        // Assign category to product
        wp_set_object_terms($product_id, $category_id, 'product_cat');
    }
    
    /**
     * Set product image
     * 
     * @param int $product_id Product ID
     * @param string $image_url Image URL
     */
    private function set_product_image($product_id, $image_url) {
        // Download image
        $image_id = $this->download_image($image_url, $product_id);
        
        if ($image_id) {
            set_post_thumbnail($product_id, $image_id);
        }
    }
    
    /**
     * Download image from URL
     * 
     * @param string $url Image URL
     * @param int $product_id Product ID
     * @return int|false Attachment ID or false
     */
    private function download_image($url, $product_id) {
        require_once(ABSPATH . 'wp-admin/includes/media.php');
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        
        $attachment_id = media_sideload_image($url, $product_id, '', 'id');
        
        if (is_wp_error($attachment_id)) {
            error_log('Code1Sprint AI Products - Image download error: ' . $attachment_id->get_error_message());
            return false;
        }
        
        return $attachment_id;
    }
    
    /**
     * Set product rating
     * 
     * @param int $product_id Product ID
     * @param array $rating_data Rating data
     */
    private function set_product_rating($product_id, $rating_data) {
        $rating = floatval($rating_data['rate']);
        $count = intval($rating_data['count']);
        
        if ($rating > 0 && $count > 0) {
            update_post_meta($product_id, '_wc_average_rating', $rating);
            update_post_meta($product_id, '_wc_rating_count', $count);
            update_post_meta($product_id, '_wc_review_count', $count);
        }
    }
    
    /**
     * Log product import
     * 
     * @param int $product_id Product ID
     * @param array $product_data Original product data
     */
    private function log_import($product_id, $product_data) {
        $log_data = array(
            'product_id' => $product_id,
            'external_id' => $product_data['id'],
            'title' => $product_data['title'],
            'imported_at' => current_time('mysql'),
            'imported_by' => get_current_user_id()
        );
        
        // Store in options for tracking
        $imports = get_option('ai_products_imported_products', array());
        $imports[] = $log_data;
        update_option('ai_products_imported_products', $imports);
    }
    
    /**
     * Get imported products
     * 
     * @return array Array of imported products
     */
    public function get_imported_products() {
        return get_option('ai_products_imported_products', array());
    }
    
    /**
     * Check if product is imported
     * 
     * @param int $external_id External product ID
     * @return int|false Product ID if imported, false otherwise
     */
    public function is_product_imported($external_id) {
        global $wpdb;
        
        $product_id = $wpdb->get_var($wpdb->prepare(
            "SELECT post_id FROM {$wpdb->postmeta} 
            WHERE meta_key = '_ai_products_external_id' 
            AND meta_value = %s",
            $external_id
        ));
        
        return $product_id ? intval($product_id) : false;
    }
    
    /**
     * Delete imported product
     * 
     * @param int $external_id External product ID
     * @return bool True on success
     */
    public function delete_imported_product($external_id) {
        $product_id = $this->is_product_imported($external_id);
        
        if (!$product_id) {
            return false;
        }
        
        // Delete the product
        $result = wp_delete_post($product_id, true);
        
        if ($result) {
            // Remove from import log
            $imports = get_option('ai_products_imported_products', array());
            $imports = array_filter($imports, function($import) use ($external_id) {
                return $import['external_id'] != $external_id;
            });
            update_option('ai_products_imported_products', $imports);
        }
        
        return $result !== false;
    }
}
