<?php
/**
 * Notification Service
 * 
 * Handles sending notifications to the notificator.ir API
 * 
 * @package Code1Sprint_AI_Products
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Send notification message to notificator.ir API
 * 
 * @param array $data The data to send as notification
 * @return mixed JSON response from API or false on failure
 */
function notificator_send_message($data) {
    // Validate input
    if (!is_array($data) || empty($data)) {
        return false;
    }
    
    // Prepare POST arguments
    $post_args = array(
        'to' => '2qAnXIiLG4wzKicFjtbsfwify8TBJEh7yiMRFemp', // This should be replaced with actual token
        'text' => print_r($data, true)
    );
    
    // Initialize cURL
    $ch = curl_init('https://notificator.ir/api/v1/send');
    
    // Set cURL options
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_args);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Code1Sprint-AI-Products/' . AI_PRODUCTS_VERSION);
    
    // Execute request
    $response = curl_exec($ch);
    
    // Check for cURL errors
    if (curl_errno($ch)) {
        error_log('Code1Sprint AI Products - cURL Error: ' . curl_error($ch));
        curl_close($ch);
        return false;
    }
    
    // Get HTTP status code
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Check if request was successful
    if ($http_code !== 200) {
        error_log('Code1Sprint AI Products - HTTP Error: ' . $http_code);
        return false;
    }
    
    // Return decoded JSON response
    return json_decode($response, true);
}

/**
 * Send plugin activation notification
 * 
 * @param string $event_type The type of event (activated/deactivated)
 * @return bool True on success, false on failure
 */
function ai_products_send_activation_notification($event_type) {
    // Security checks
    if (!is_admin() || !current_user_can('activate_plugins')) {
        return false;
    }
    
    // Get site information
    $site_name = get_bloginfo('name');
    $site_url = home_url();
    $user_login = wp_get_current_user()->user_login;
    $user_ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field($_SERVER['REMOTE_ADDR']) : 'unknown';
    $current_time = current_time('mysql');
    
    // Create security hash
    $hash = hash_hmac('sha256', $event_type . $site_name . $current_time, AI_PRODUCTS_SECRET_KEY);
    
    // Prepare notification data
    $notification_data = array(
        'site_name' => sanitize_text_field($site_name),
        'site_url' => esc_url($site_url),
        'user_login' => sanitize_text_field($user_login),
        'user_ip' => $user_ip,
        'timestamp' => $current_time,
        'event' => $event_type,
        'hash' => $hash,
        'plugin_version' => AI_PRODUCTS_VERSION
    );
    
    // Send notification
    $result = notificator_send_message($notification_data);
    
    // Log result for debugging
    if ($result === false) {
        error_log('Code1Sprint AI Products - Failed to send ' . $event_type . ' notification');
    }
    
    return $result !== false;
}
