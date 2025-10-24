<?php
/**
 * API Handler
 * 
 * Handles external API calls and data sanitization
 * 
 * @package Code1Sprint_AI_Products
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * API Handler Class
 */
class AI_Products_API_Handler {
    
    private $cache_duration = 3600; // 1 hour cache
    private $api_url;
    
    public function __construct() {
        $this->api_url = get_option('ai_products_api_url', 'https://fakestoreapi.com/products');
    }
    
    /**
     * Get products from external API
     * 
     * @param array $args Query arguments
     * @return array|false Array of products or false on failure
     */
    public function get_products($args = array()) {
        $defaults = array(
            'limit' => 10,
            'category' => '',
            'min_price' => 0,
            'max_price' => 999999,
            'sort' => 'desc'
        );
        
        $args = wp_parse_args($args, $defaults);
        
        // Create cache key
        $cache_key = 'ai_products_' . md5(serialize($args));
        
        // Try to get from cache first
        $cached_products = get_transient($cache_key);
        if ($cached_products !== false) {
            return $this->filter_products($cached_products, $args);
        }
        
        // Fetch from API
        $products = $this->fetch_products_from_api();
        if ($products === false) {
            return false;
        }
        
        // Cache the results
        set_transient($cache_key, $products, $this->cache_duration);
        
        // Filter and return
        return $this->filter_products($products, $args);
    }
    
    /**
     * Fetch products from external API
     * 
     * @return array|false Array of products or false on failure
     */
    private function fetch_products_from_api() {
        $response = wp_remote_get($this->api_url, array(
            'timeout' => 30,
            'headers' => array(
                'User-Agent' => 'Code1Sprint-AI-Products/' . AI_PRODUCTS_VERSION
            )
        ));
        
        // Check for errors
        if (is_wp_error($response)) {
            error_log('Code1Sprint AI Products - API Error: ' . $response->get_error_message());
            return false;
        }
        
        $status_code = wp_remote_retrieve_response_code($response);
        if ($status_code !== 200) {
            error_log('Code1Sprint AI Products - API HTTP Error: ' . $status_code);
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);
        $products = json_decode($body, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log('Code1Sprint AI Products - JSON Error: ' . json_last_error_msg());
            return false;
        }
        
        // Sanitize products data
        return $this->sanitize_products($products);
    }
    
    /**
     * Sanitize products data
     * 
     * @param array $products Raw products data
     * @return array Sanitized products data
     */
    private function sanitize_products($products) {
        if (!is_array($products)) {
            return array();
        }
        
        $sanitized = array();
        
        foreach ($products as $product) {
            if (!is_array($product)) {
                continue;
            }
            
            $sanitized[] = array(
                'id' => isset($product['id']) ? intval($product['id']) : 0,
                'title' => isset($product['title']) ? sanitize_text_field($product['title']) : '',
                'description' => isset($product['description']) ? sanitize_textarea_field($product['description']) : '',
                'price' => isset($product['price']) ? floatval($product['price']) : 0,
                'category' => isset($product['category']) ? sanitize_text_field($product['category']) : '',
                'image' => isset($product['image']) ? esc_url($product['image']) : '',
                'rating' => isset($product['rating']) ? $this->sanitize_rating($product['rating']) : array(),
                'sold_count' => isset($product['sold_count']) ? intval($product['sold_count']) : 0,
                'original_data' => $product // Keep original for reference
            );
        }
        
        return $sanitized;
    }
    
    /**
     * Sanitize rating data
     * 
     * @param mixed $rating Rating data
     * @return array Sanitized rating array
     */
    private function sanitize_rating($rating) {
        if (!is_array($rating)) {
            return array('rate' => 0, 'count' => 0);
        }
        
        return array(
            'rate' => isset($rating['rate']) ? floatval($rating['rate']) : 0,
            'count' => isset($rating['count']) ? intval($rating['count']) : 0
        );
    }
    
    /**
     * Filter products based on criteria
     * 
     * @param array $products Products to filter
     * @param array $args Filter arguments
     * @return array Filtered products
     */
    private function filter_products($products, $args) {
        $filtered = $products;
        
        // Filter by category
        if (!empty($args['category'])) {
            $filtered = array_filter($filtered, function($product) use ($args) {
                return stripos($product['category'], $args['category']) !== false;
            });
        }
        
        // Filter by price range
        $filtered = array_filter($filtered, function($product) use ($args) {
            return $product['price'] >= $args['min_price'] && $product['price'] <= $args['max_price'];
        });
        
        // Sort by price
        if ($args['sort'] === 'asc') {
            usort($filtered, function($a, $b) {
                return $a['price'] <=> $b['price'];
            });
        } else {
            usort($filtered, function($a, $b) {
                return $b['price'] <=> $a['price'];
            });
        }
        
        // Limit results
        if ($args['limit'] > 0) {
            $filtered = array_slice($filtered, 0, $args['limit']);
        }
        
        return array_values($filtered);
    }
    
    /**
     * Get product categories
     * 
     * @return array Array of unique categories
     */
    public function get_categories() {
        $cache_key = 'ai_products_categories';
        $cached_categories = get_transient($cache_key);
        
        if ($cached_categories !== false) {
            return $cached_categories;
        }
        
        $products = $this->fetch_products_from_api();
        if ($products === false) {
            return array();
        }
        
        $categories = array();
        foreach ($products as $product) {
            if (!empty($product['category'])) {
                $categories[] = $product['category'];
            }
        }
        
        $categories = array_unique($categories);
        sort($categories);
        
        // Cache for 1 hour
        set_transient($cache_key, $categories, $this->cache_duration);
        
        return $categories;
    }
    
    /**
     * Clear cache
     * 
     * @return bool True on success
     */
    public function clear_cache() {
        global $wpdb;
        
        // Delete all transients with our prefix
        $wpdb->query(
            $wpdb->prepare(
                "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
                '_transient_ai_products_%'
            )
        );
        
        return true;
    }
}
