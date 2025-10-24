<?php

/**
 * The admin-specific functionality of the plugin
 */
class Code1Sprint_Banner_Admin
{
    private $plugin_name;
    private $version;
    private $db;

    public function __construct($plugin_name, $version, $db)
    {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
        $this->db = $db;
    }

    /**
     * Register the stylesheets for the admin area
     */
    public function enqueue_styles()
    {
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_style('jquery-ui-datepicker');
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/code1sprint-banner-admin.css', array(), $this->version, 'all');
        // Persian datepicker for Jalali calendar
        wp_enqueue_style('persianDatepicker', plugin_dir_url(__FILE__) . 'css/persian-datepicker.min.css');
    }

    /**
     * Register the JavaScript for the admin area
     */
    public function enqueue_scripts()
    {
        wp_enqueue_media();
        wp_enqueue_script('wp-color-picker');
        wp_enqueue_script('jquery-ui-datepicker');
        wp_enqueue_script('persianDatepicker', plugin_dir_url(__FILE__) . 'js/persian-datepicker.min.js', array('jquery'), $this->version, true);
        wp_enqueue_script('chartjs', plugin_dir_url(__FILE__) . 'js/chart.min.js', array(), '3.7.0', true);

        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/code1sprint-banner-admin.js', array('jquery', 'wp-color-picker', 'jquery-ui-datepicker', 'persianDatepicker', 'chartjs'), $this->version, true);

        wp_localize_script($this->plugin_name, 'code1sprintBanner', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('code1sprint_banner_nonce'),
            'allowed_types' => array('image/jpeg', 'image/png', 'image/gif'),
            'i18n' => array(
                'save_success' => __('Banner saved successfully', 'code1sprint-banner'),
                'save_error' => __('Error saving banner', 'code1sprint-banner'),
                'delete_confirm' => __('Are you sure you want to delete this banner?', 'code1sprint-banner'),
                'delete_success' => __('Banner deleted successfully', 'code1sprint-banner'),
                'delete_error' => __('Error deleting banner', 'code1sprint-banner'),
                'upload_title' => __('Choose Image', 'code1sprint-banner'),
                'upload_button' => __('Use This Image', 'code1sprint-banner'),
                'invalid_file' => __('Please select a valid image file (JPEG, PNG, or GIF)', 'code1sprint-banner')
            )
        ));
    }

    /**
     * Add plugin admin menu
     */
    public function add_plugin_admin_menu()
    {
        add_menu_page(
            __('Banners', 'code1sprint-banner'),
            __('Banners', 'code1sprint-banner'),
            'manage_options',
            'code1sprint-banner',
            array($this, 'display_plugin_admin_page'),
            'dashicons-flag',
            30
        );

        add_submenu_page(
            'code1sprint-banner',
            __('Add New Banner', 'code1sprint-banner'),
            __('Add New', 'code1sprint-banner'),
            'manage_options',
            'code1sprint-banner-new',
            array($this, 'display_add_new_page')
        );

        add_submenu_page(
            'code1sprint-banner',
            __('Settings', 'code1sprint-banner'),
            __('Settings', 'code1sprint-banner'),
            'manage_options',
            'code1sprint-banner-settings',
            array($this, 'display_settings_page')
        );
    }

    /**
     * Register Gutenberg block
     */
    public function register_gutenberg_block()
    {
        if (!function_exists('register_block_type')) {
            return;
        }

        wp_register_script(
            'code1sprint-banner-block',
            plugin_dir_url(__FILE__) . 'js/blocks/banner-block.js',
            array('wp-blocks', 'wp-element', 'wp-components', 'wp-editor')
        );

        register_block_type('code1sprint-banner/banner', array(
            'editor_script' => 'code1sprint-banner-block',
            'render_callback' => array($this, 'render_banner_block')
        ));
    }

    /**
     * Display the plugin admin page
     */
    public function display_plugin_admin_page()
    {
        $banners = $this->db->get_banners(array('limit' => -1));
        include plugin_dir_path(__FILE__) . 'partials/admin-display.php';
    }

    /**
     * Display add/edit banner page
     */
    public function display_add_new_page()
    {
        $banner = null;
        if (isset($_GET['id'])) {
            $banner = $this->db->get_banner(intval($_GET['id']));
        }
        include plugin_dir_path(__FILE__) . 'partials/banner-edit.php';
    }

    /**
     * Display settings page
     */
    public function display_settings_page()
    {
        $settings = $this->db->get_settings();
        include plugin_dir_path(__FILE__) . 'partials/settings.php';
    }

    /**
     * Ajax handler for saving banner
     */
    public function save_banner()
    {
        check_ajax_referer('code1sprint_banner_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        $data = $_POST;
        unset($data['action'], $data['nonce']);

        // Handle page restrictions
        if (isset($data['page_restriction'])) {
            $data['page_restriction'] = json_encode(array_map('intval', $data['page_restriction']));
        }

        $result = $this->db->save_banner($data);

        if (is_wp_error($result)) {
            wp_send_json_error($result->get_error_message());
        } else {
            wp_send_json_success($result);
        }
    }

    /**
     * Ajax handler for deleting banner
     */
    public function delete_banner()
    {
        check_ajax_referer('code1sprint_banner_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        $banner_id = intval($_POST['id']);
        $result = $this->db->delete_banner($banner_id);

        if ($result) {
            wp_send_json_success();
        } else {
            wp_send_json_error();
        }
    }

    /**
     * Ajax handler for getting banner stats
     */
    public function get_banner_stats()
    {
        check_ajax_referer('code1sprint_banner_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        $banner_id = intval($_POST['id']);
        $days = isset($_POST['days']) ? intval($_POST['days']) : 30;

        $stats = $this->db->get_banner_stats($banner_id, $days);
        wp_send_json_success($stats);
    }

    /**
     * Render Gutenberg block
     */
    public function render_banner_block($attributes)
    {
        if (empty($attributes['id'])) {
            return '';
        }

        $banner = $this->db->get_banner($attributes['id']);
        if (!$banner || $banner->status !== 'published') {
            return '';
        }

        ob_start();
        include plugin_dir_path(__FILE__) . 'partials/banner-template.php';
        return ob_get_clean();
    }
}
