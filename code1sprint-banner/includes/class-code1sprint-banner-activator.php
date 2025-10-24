<?php

/**
 * Plugin Activator Class
 */
class Code1Sprint_Banner_Activator
{
    /**
     * Create necessary database tables on plugin activation
     */
    public static function activate()
    {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        // Banners table
        $table_banners = $wpdb->prefix . 'code1sprint_banners';
        $sql_banners = "CREATE TABLE IF NOT EXISTS $table_banners (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            title varchar(255) NOT NULL,
            content text NOT NULL,
            banner_type varchar(50) NOT NULL DEFAULT 'advertisement',
            image_url varchar(255),
            link_url varchar(255),
            discount_code varchar(100),
            background_color varchar(20) DEFAULT '#ffffff',
            position varchar(50) DEFAULT 'top',
            position_x varchar(20) DEFAULT 'center',
            position_y varchar(20) DEFAULT 'top',
            animation varchar(50) DEFAULT 'fade',
            display_mode varchar(50) DEFAULT 'single',
            status varchar(20) DEFAULT 'draft',
            is_permanent tinyint(1) DEFAULT 0,
            start_date datetime,
            end_date datetime,
            page_restriction text,
            ab_test_enabled tinyint(1) DEFAULT 0,
            ab_test_group varchar(1),
            ordering int(11) DEFAULT 0,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        // Clicks tracking table
        $table_clicks = $wpdb->prefix . 'code1sprint_banner_clicks';
        $sql_clicks = "CREATE TABLE IF NOT EXISTS $table_clicks (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            banner_id bigint(20) NOT NULL,
            user_ip varchar(45),
            user_agent text,
            clicked_at datetime DEFAULT CURRENT_TIMESTAMP,
            ab_test_group varchar(1),
            PRIMARY KEY  (id),
            KEY banner_id (banner_id)
        ) $charset_collate;";

        // Settings table
        $table_settings = $wpdb->prefix . 'code1sprint_banner_settings';
        $sql_settings = "CREATE TABLE IF NOT EXISTS $table_settings (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            setting_name varchar(100) NOT NULL,
            setting_value text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY setting_name (setting_name)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_banners);
        dbDelta($sql_clicks);
        dbDelta($sql_settings);

        // Insert default settings
        $default_settings = array(
            'default_position' => 'top',
            'default_animation' => 'fade',
            'default_background' => '#ffffff',
            'default_display_mode' => 'slideshow',
            'slideshow_interval' => '5000'
        );

        foreach ($default_settings as $name => $value) {
            $wpdb->replace(
                $table_settings,
                array(
                    'setting_name' => $name,
                    'setting_value' => $value
                ),
                array('%s', '%s')
            );
        }
    }
}
