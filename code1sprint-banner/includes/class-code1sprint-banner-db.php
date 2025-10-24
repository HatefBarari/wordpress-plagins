<?php

/**
 * Database operations handler
 */
class Code1Sprint_Banner_DB
{
    private $wpdb;
    private $table_banners;
    private $table_clicks;
    private $table_settings;

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->table_banners = $wpdb->prefix . 'code1sprint_banners';
        $this->table_clicks = $wpdb->prefix . 'code1sprint_banner_clicks';
        $this->table_settings = $wpdb->prefix . 'code1sprint_banner_settings';
    }

    /**
     * Get all banners or filter by conditions
     */
    public function get_banners($args = array())
    {
        $defaults = array(
            'status' => 'published',
            'position' => '',
            'page_id' => '',
            'orderby' => 'ordering',
            'order' => 'ASC',
            'limit' => -1
        );

        $args = wp_parse_args($args, $defaults);
        $where = array('1=1');
        $where_values = array();

        if (!empty($args['status'])) {
            $where[] = 'status = %s';
            $where_values[] = $args['status'];
        }

        if (!empty($args['position'])) {
            $where[] = 'position = %s';
            $where_values[] = $args['position'];
        }

        // Check if banner should be displayed based on date.
        // Treat empty or NULL start_date/end_date as no restriction (always valid).
        $current_date = current_time('mysql');
        $where[] = "(is_permanent = 1 OR ((start_date IS NULL OR start_date = '' OR start_date <= %s) AND (end_date IS NULL OR end_date = '' OR end_date >= %s)))";
        $where_values[] = $current_date;
        $where_values[] = $current_date;

        // Page restriction check
        if (!empty($args['page_id'])) {
            $where[] = "(page_restriction = '' OR page_restriction LIKE %s)";
            $where_values[] = '%"' . $args['page_id'] . '"%';
        }

        $query = "SELECT * FROM {$this->table_banners} WHERE " . implode(' AND ', $where);

        if (!empty($args['orderby'])) {
            $query .= " ORDER BY {$args['orderby']} {$args['order']}";
        }

        if ($args['limit'] > 0) {
            $query .= " LIMIT %d";
            $where_values[] = $args['limit'];
        }

        if (!empty($where_values)) {
            $query = $this->wpdb->prepare($query, $where_values);
        }

        return $this->wpdb->get_results($query);
    }

    /**
     * Save banner data
     */
    public function save_banner($data)
    {
        $defaults = array(
            'title' => '',
            'content' => '',
            'banner_type' => 'advertisement',
            'image_url' => '',
            'link_url' => '',
            'discount_code' => '',
            'background_color' => '#ffffff',
            'position' => 'top',
            'position_x' => 'center',
            'position_y' => 'top',
            'animation' => 'fade',
            'display_mode' => 'single',
            'status' => 'draft',
            'is_permanent' => 0,
            'start_date' => null,
            'end_date' => null,
            'page_restriction' => '',
            'ab_test_enabled' => 0,
            'ab_test_group' => '',
            'ordering' => 0
        );

        $data = wp_parse_args($data, $defaults);

        // Sanitize data
        // Sanitize each field but keep content and page_restriction handling safe for arrays/strings.
        foreach ($data as $k => $v) {
            if (in_array($k, array('content', 'page_restriction', 'start_date', 'end_date'))) {
                // handled below or allowed to be empty
                continue;
            }
            $data[$k] = sanitize_text_field($v);
        }

        $data['content'] = isset($data['content']) ? wp_kses_post($data['content']) : '';

        if (is_array($data['page_restriction'])) {
            $data['page_restriction'] = json_encode(array_map('intval', $data['page_restriction']));
        } else {
            // keep as-is (string) or empty string
            $data['page_restriction'] = sanitize_text_field($data['page_restriction']);
        }

        if (isset($data['id'])) {
            // Update
            $result = $this->wpdb->update(
                $this->table_banners,
                $data,
                array('id' => $data['id']),
                array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%d', '%s', '%d'),
                array('%d')
            );
        } else {
            // Insert
            $result = $this->wpdb->insert(
                $this->table_banners,
                $data,
                array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%d', '%s', '%d')
            );
            $data['id'] = $this->wpdb->insert_id;
        }

        if ($result === false) {
            return new WP_Error('db_error', $this->wpdb->last_error);
        }

        return $data;
    }

    /**
     * Track banner click
     */
    public function track_click($banner_id)
    {
        $data = array(
            'banner_id' => $banner_id,
            'user_ip' => $this->get_client_ip(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT']
        );

        $banner = $this->get_banner($banner_id);
        if ($banner && $banner->ab_test_enabled) {
            $data['ab_test_group'] = $banner->ab_test_group;
        }

        return $this->wpdb->insert($this->table_clicks, $data);
    }

    /**
     * Get banner statistics
     */
    public function get_banner_stats($banner_id, $days = 30)
    {
        $query = $this->wpdb->prepare(
            "SELECT DATE(clicked_at) as date, COUNT(*) as clicks,
            ab_test_group
            FROM {$this->table_clicks}
            WHERE banner_id = %d
            AND clicked_at >= DATE_SUB(NOW(), INTERVAL %d DAY)
            GROUP BY DATE(clicked_at), ab_test_group
            ORDER BY date ASC",
            $banner_id,
            $days
        );

        return $this->wpdb->get_results($query);
    }

    /**
     * Get a single banner
     */
    public function get_banner($banner_id)
    {
        return $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT * FROM {$this->table_banners} WHERE id = %d",
                $banner_id
            )
        );
    }

    /**
     * Delete a banner
     */
    public function delete_banner($banner_id)
    {
        return $this->wpdb->delete(
            $this->table_banners,
            array('id' => $banner_id),
            array('%d')
        );
    }

    /**
     * Get plugin settings
     */
    public function get_settings()
    {
        $results = $this->wpdb->get_results(
            "SELECT setting_name, setting_value FROM {$this->table_settings}"
        );

        $settings = array();
        foreach ($results as $row) {
            $settings[$row->setting_name] = $row->setting_value;
        }

        return $settings;
    }

    /**
     * Update plugin settings
     */
    public function update_settings($settings)
    {
        foreach ($settings as $name => $value) {
            $this->wpdb->replace(
                $this->table_settings,
                array(
                    'setting_name' => $name,
                    'setting_value' => $value
                ),
                array('%s', '%s')
            );
        }
    }

    /**
     * Get client IP address
     */
    private function get_client_ip()
    {
        $ipaddress = '';

        if (isset($_SERVER['HTTP_CLIENT_IP']))
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        else if (isset($_SERVER['HTTP_X_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        else if (isset($_SERVER['HTTP_X_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        else if (isset($_SERVER['HTTP_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        else if (isset($_SERVER['HTTP_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        else if (isset($_SERVER['REMOTE_ADDR']))
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        else
            $ipaddress = 'UNKNOWN';

        return $ipaddress;
    }
}
