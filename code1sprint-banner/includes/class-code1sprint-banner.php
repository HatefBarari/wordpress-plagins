<?php

if (! defined('CODE1SPRINT_BANNER_PLUGIN_DIR')) {
    define('CODE1SPRINT_BANNER_PLUGIN_DIR', plugin_dir_path(dirname(__FILE__)));
}

/**
 * The core plugin class
 */
if (! defined('CODE1SPRINT_BANNER_VERSION')) {
    define('CODE1SPRINT_BANNER_VERSION', '1.0.0');
}

class Code1Sprint_Banner
{
    protected $loader;
    protected $plugin_name;
    protected $version;
    protected $db;

    public function __construct()
    {
        $this->plugin_name = 'code1sprint-banner';
        $this->version = CODE1SPRINT_BANNER_VERSION;

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    private function load_dependencies()
    {
        require_once CODE1SPRINT_BANNER_PLUGIN_DIR . 'includes/class-code1sprint-banner-db.php';
        require_once CODE1SPRINT_BANNER_PLUGIN_DIR . 'includes/class-code1sprint-banner-loader.php';
        require_once CODE1SPRINT_BANNER_PLUGIN_DIR . 'admin/class-code1sprint-banner-admin.php';
        require_once CODE1SPRINT_BANNER_PLUGIN_DIR . 'public/class-code1sprint-banner-public.php';

        $this->loader = new Code1Sprint_Banner_Loader();
        $this->db = new Code1Sprint_Banner_DB();
    }

    private function set_locale()
    {
        add_action('plugins_loaded', function () {
            load_plugin_textdomain(
                'code1sprint-banner',
                false,
                dirname(dirname(plugin_basename(__FILE__))) . '/languages/'
            );
        });
    }

    private function define_admin_hooks()
    {
        $plugin_admin = new Code1Sprint_Banner_Admin($this->get_plugin_name(), $this->get_version(), $this->db);

        // Admin menu
        $this->loader->add_action('admin_menu', $plugin_admin, 'add_plugin_admin_menu');

        // Admin assets
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');

        // Ajax handlers
        $this->loader->add_action('wp_ajax_code1sprint_save_banner', $plugin_admin, 'save_banner');
        $this->loader->add_action('wp_ajax_code1sprint_delete_banner', $plugin_admin, 'delete_banner');
        $this->loader->add_action('wp_ajax_code1sprint_get_banner_stats', $plugin_admin, 'get_banner_stats');

        // Gutenberg block
        $this->loader->add_action('init', $plugin_admin, 'register_gutenberg_block');
    }

    private function define_public_hooks()
    {
        $plugin_public = new Code1Sprint_Banner_Public($this->get_plugin_name(), $this->get_version(), $this->db);

        // Public assets
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_styles');
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_scripts');

        // Display hooks
        // Render banners in the footer and during the body open for header/top banners.
        $this->loader->add_action('wp_footer', $plugin_public, 'display_banners');
        // wp_head outputs inside the <head> element which is not suitable for fixed banners.
        // Use wp_body_open (available in modern themes) so banners are rendered inside the <body>.
        $this->loader->add_action('wp_body_open', $plugin_public, 'display_header_banners');
        // Fallback: some themes don't call wp_body_open(); ensure top banners still render by
        // registering the header display on wp_footer as a fallback. The public class will
        // guard against duplicate rendering if wp_body_open() is present.
        $this->loader->add_action('wp_footer', $plugin_public, 'display_header_banners');

        // Ajax handlers
        $this->loader->add_action('wp_ajax_code1sprint_banner_click', $plugin_public, 'track_banner_click');
        $this->loader->add_action('wp_ajax_nopriv_code1sprint_banner_click', $plugin_public, 'track_banner_click');

        // Shortcode
        add_shortcode('code1sprint_banner', array($plugin_public, 'banner_shortcode'));
    }

    public function run()
    {
        $this->loader->run();
    }

    public function get_plugin_name()
    {
        return $this->plugin_name;
    }

    public function get_version()
    {
        return $this->version;
    }
}
