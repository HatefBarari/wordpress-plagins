<?php

/**
 * The public-facing functionality of the plugin
 */
class Code1Sprint_Banner_Public
{
    private $plugin_name;
    private $version;
    private $db;
    private $settings;
    private $rendered_positions;

    public function __construct($plugin_name, $version, $db)
    {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
        $this->db = $db;
        $this->settings = $this->db->get_settings();
        // Track whether header/top banners already rendered this request to avoid duplicates
        $this->rendered_positions = array();
    }

    /**
     * Register the stylesheets for the public-facing side
     */
    public function enqueue_styles()
    {
        wp_enqueue_style(
            $this->plugin_name,
            plugin_dir_url(__FILE__) . 'css/code1sprint-banner-public.css',
            array(),
            $this->version,
            'all'
        );
    }

    /**
     * Register the JavaScript for the public-facing side
     */
    public function enqueue_scripts()
    {
        wp_enqueue_script(
            $this->plugin_name,
            plugin_dir_url(__FILE__) . 'js/code1sprint-banner-public.js',
            array('jquery'),
            $this->version,
            true
        );

        wp_localize_script($this->plugin_name, 'code1sprintBanner', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('code1sprint_banner_nonce')
        ));
    }

    /**
     * Display banners in header position
     */
    public function display_header_banners()
    {
        // Prevent duplicate rendering if already rendered (e.g. both wp_body_open and footer fallback)
        if (in_array('top', $this->rendered_positions, true)) {
            return;
        }
        $this->display_banners_by_position('top');
        $this->rendered_positions[] = 'top';
    }

    /**
     * Display banners in footer
     */
    public function display_banners()
    {
        $positions = array('bottom', 'corner-left-top', 'corner-left-bottom', 'corner-right-top', 'corner-right-bottom');
        foreach ($positions as $position) {
            $this->display_banners_by_position($position);
        }
    }

    /**
     * Display banners for a specific position
     */
    private function display_banners_by_position($position)
    {
        $current_page_id = get_queried_object_id();

        $banners = $this->db->get_banners(array(
            'status' => 'published',
            'position' => $position,
            'page_id' => $current_page_id
        ));

        if (empty($banners)) {
            return;
        }

        // Handle A/B testing or slideshow
        if (count($banners) > 1) {
            $ab_test_enabled = false;
            foreach ($banners as $banner) {
                if ($banner->ab_test_enabled) {
                    $ab_test_enabled = true;
                    break;
                }
            }

            if ($ab_test_enabled) {
                // A/B testing logic
                $selected_banner = $this->get_ab_test_banner($banners);
                $banners = array($selected_banner);
            } else {
                // Prepare for slideshow
                $this->enqueue_slideshow_assets();
            }
        }

        echo '<div class="code1sprint-banner-wrapper code1sprint-banner-' . esc_attr($position) . '">';

        foreach ($banners as $banner) {
            $this->render_banner($banner);
        }

        echo '</div>';
    }

    /**
     * Shortcode handler
     */
    public function banner_shortcode($atts)
    {
        $atts = shortcode_atts(array(
            'id' => 0
        ), $atts, 'code1sprint_banner');

        if (empty($atts['id'])) {
            return '';
        }

        $banner = $this->db->get_banner(intval($atts['id']));
        if (!$banner || $banner->status !== 'published') {
            return '';
        }

        ob_start();
        $this->render_banner($banner);
        return ob_get_clean();
    }

    /**
     * Render single banner
     */
    private function render_banner($banner)
    {
        $classes = array(
            'code1sprint-banner',
            'code1sprint-banner-' . $banner->position,
            'code1sprint-animation-' . $banner->animation
        );

        if ($banner->banner_type === 'discount') {
            $classes[] = 'code1sprint-banner-discount';
        }

        $style = 'background-color: ' . esc_attr($banner->background_color) . ';';
        if (!empty($banner->image_url)) {
            $style .= ' background-image: url(' . esc_url($banner->image_url) . ');';
        }

        $banner_data = array(
            'id' => $banner->id,
            'endDate' => $banner->end_date
        );

?>
        <div class="<?php echo esc_attr(implode(' ', $classes)); ?>"
            style="<?php echo esc_attr($style); ?>"
            data-banner='<?php echo esc_attr(json_encode($banner_data)); ?>'>

            <div class="code1sprint-banner-content">
                <?php if (!empty($banner->title)): ?>
                    <h3 class="code1sprint-banner-title"><?php echo esc_html($banner->title); ?></h3>
                <?php endif; ?>

                <div class="code1sprint-banner-text">
                    <?php echo wp_kses_post($banner->content); ?>
                </div>

                <?php if ($banner->banner_type === 'discount' && !empty($banner->discount_code)): ?>
                    <div class="code1sprint-banner-discount-code">
                        <?php echo esc_html($banner->discount_code); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($banner->end_date)): ?>
                    <div class="code1sprint-banner-countdown" data-end="<?php echo esc_attr($banner->end_date); ?>"></div>
                <?php endif; ?>

                <?php if (!empty($banner->link_url)): ?>
                    <a href="<?php echo esc_url($banner->link_url); ?>"
                        class="code1sprint-banner-link"
                        data-banner-id="<?php echo esc_attr($banner->id); ?>"
                        target="_blank"
                        rel="noopener">
                        <?php _e('Learn More', 'code1sprint-banner'); ?>
                    </a>
                <?php endif; ?>
            </div>

            <button class="code1sprint-banner-close">&times;</button>
        </div>
<?php
    }

    /**
     * Track banner click
     */
    public function track_banner_click()
    {
        check_ajax_referer('code1sprint_banner_nonce', 'nonce');

        $banner_id = intval($_POST['banner_id']);
        $result = $this->db->track_click($banner_id);

        wp_send_json_success($result);
    }

    /**
     * Get banner for A/B testing
     */
    private function get_ab_test_banner($banners)
    {
        // Get or create visitor ID from cookie
        $visitor_id = isset($_COOKIE['code1sprint_visitor_id']) ?
            sanitize_text_field($_COOKIE['code1sprint_visitor_id']) :
            wp_generate_password(12, false);

        if (!isset($_COOKIE['code1sprint_visitor_id'])) {
            setcookie('code1sprint_visitor_id', $visitor_id, time() + (86400 * 30), '/');
        }

        // Use visitor ID to consistently show same variant
        $hash = crc32($visitor_id . '_' . $banners[0]->position);
        $variant_index = $hash % count($banners);

        return $banners[$variant_index];
    }

    /**
     * Enqueue slideshow assets
     */
    private function enqueue_slideshow_assets()
    {
        wp_enqueue_style(
            $this->plugin_name . '-slideshow',
            plugin_dir_url(__FILE__) . 'css/code1sprint-banner-slideshow.css',
            array(),
            $this->version
        );

        wp_enqueue_script(
            $this->plugin_name . '-slideshow',
            plugin_dir_url(__FILE__) . 'js/code1sprint-banner-slideshow.js',
            array('jquery'),
            $this->version,
            true
        );
    }
}
