<?php
if (!defined('ABSPATH')) {
    exit;
}

class Code1Sprint_Team_Todo
{

    const CPT = 'code1sprint_task';
    const NONCE_ACTION = 'code1sprint_toggle_status';
    const NONCE_NAME = 'code1sprint_todo_nonce';

    public function __construct()
    {
        // Register CPT
        add_action('init', array($this, 'register_cpt'));

        // Add admin menu
        add_action('admin_menu', array($this, 'add_admin_menu'));

        // Add meta boxes
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post_' . self::CPT, array($this, 'save_task_meta'));

        // Enqueue assets
        add_action('admin_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));

        // Shortcode
        add_shortcode('code1sprint_team_todo', array($this, 'shortcode_render'));

        // AJAX (authenticated users only)
        add_action('wp_ajax_code1sprint_toggle_status', array($this, 'ajax_toggle_status'));
    }

    public function register_cpt()
    {
        $labels = array(
            'name' => __('Team Tasks', 'code1sprint-team-todo'),
            'singular_name' => __('Task', 'code1sprint-team-todo'),
            'add_new_item' => __('Add New Task', 'code1sprint-team-todo'),
            'edit_item' => __('Edit Task', 'code1sprint-team-todo'),
        );


        $capabilities = array(
            'publish_posts' => 'publish_code1sprint_tasks',
            'edit_posts' => 'edit_code1sprint_tasks',
            'edit_others_posts' => 'edit_others_code1sprint_tasks',
            'delete_posts' => 'delete_code1sprint_tasks',
            'delete_others_posts' => 'delete_others_code1sprint_tasks',
            'read_private_posts' => 'read_private_code1sprint_tasks',
        );

        $args = array(
            'labels' => $labels,
            'public' => false,
            'show_ui' => true,
            'show_in_menu' => false,
            'capability_type' => 'post',
            'capabilities' => $capabilities,
            'map_meta_cap' => true,
            'supports' => array('title', 'editor'),
            'has_archive' => false,
        );

        register_post_type(self::CPT, $args);
    }

    public function add_admin_menu()
    {
        add_menu_page(
            __('Team Tasks', 'code1sprint-team-todo'),
            __('Team Tasks', 'code1sprint-team-todo'),
            'edit_posts',
            'edit.php?post_type=' . self::CPT,
            '',
            'dashicons-clipboard'
        );
    }

    public function add_meta_boxes()
    {
        add_meta_box(
            'code1sprint_task_details',
            __('Task Details', 'code1sprint-team-todo'),
            array($this, 'render_meta_box'),
            self::CPT,
            'normal',
            'high'
        );
    }

    public function render_meta_box($post)
    {
        // Capability: only Editor or Author can edit
        if (!current_user_can('edit_posts')) {
            echo '<p>' . esc_html__('You do not have permission to edit this task.', 'code1sprint-team-todo') . '</p>';
            return;
        }

        $due = get_post_meta($post->ID, '_code1sprint_due_date', true);
        $status = get_post_meta($post->ID, '_code1sprint_status', true);
        wp_nonce_field('save_code1sprint_task', 'code1sprint_task_nonce');

        $due = esc_attr($due);
        $status = esc_attr($status);

        echo '<p><label for="code1sprint_due">' . esc_html__('Due Date', 'code1sprint-team-todo') . '</label><br />';
        echo '<input type="date" id="code1sprint_due" name="code1sprint_due" value="' . $due . '" class="widefat" /></p>';

        echo '<p><label for="code1sprint_status">' . esc_html__('Status', 'code1sprint-team-todo') . '</label><br />';
        echo '<select id="code1sprint_status" name="code1sprint_status">';
        echo '<option value="in_progress"' . selected($status, 'in_progress', false) . '>' . esc_html__('In Progress', 'code1sprint-team-todo') . '</option>';
        echo '<option value="completed"' . selected($status, 'completed', false) . '>' . esc_html__('Completed', 'code1sprint-team-todo') . '</option>';
        echo '</select></p>';
    }

    public function save_task_meta($post_id)
    {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (!isset($_POST['code1sprint_task_nonce']) || !wp_verify_nonce($_POST['code1sprint_task_nonce'], 'save_code1sprint_task')) return;

        // Capability: only Editor or Author
        if (!current_user_can('edit_post', $post_id)) return;

        if (isset($_POST['code1sprint_due'])) {
            $due = sanitize_text_field($_POST['code1sprint_due']);
            update_post_meta($post_id, '_code1sprint_due_date', $due);
        }

        if (isset($_POST['code1sprint_status'])) {
            $status = sanitize_text_field($_POST['code1sprint_status']);
            update_post_meta($post_id, '_code1sprint_status', $status);
        }
    }

    public function enqueue_assets($hook = '')
    {
        // Frontend
        if (!is_admin()) {
            wp_enqueue_style('code1sprint_todo_css', CODE1SPRINT_TODO_URL . 'assets/css/style.css');
            wp_enqueue_script('code1sprint_todo_js', CODE1SPRINT_TODO_URL . 'assets/js/frontend.js', array('jquery'), false, true);
            wp_localize_script('code1sprint_todo_js', 'code1sprint_todo_ajax', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce(self::NONCE_ACTION),
            ));
        }

        // Admin
        if (is_admin()) {
            wp_enqueue_style('code1sprint_todo_admin_css', CODE1SPRINT_TODO_URL . 'assets/css/style.css');
        }
    }

    public function shortcode_render($atts = array())
    {
        // Query tasks
        $args = array(
            'post_type' => self::CPT,
            'post_status' => 'publish',
            'posts_per_page' => -1,
        );

        $query = new WP_Query($args);

        ob_start();
        echo '<div class="code1sprint-todo">';

        // Visibility note: which roles can see/manage tasks
        echo '<div class="code1sprint-visibility-note">' . esc_html__('Visible to:', 'code1sprint-team-todo') . ' <strong>Administrator, Editor, Author</strong></div>';

        if ($query->have_posts()) {
            echo '<ul class="code1sprint-todo-list">';
            while ($query->have_posts()) {
                $query->the_post();
                $id = get_the_ID();
                $title = get_the_title();
                $content = get_the_content();
                $due = get_post_meta($id, '_code1sprint_due_date', true);
                $status = get_post_meta($id, '_code1sprint_status', true) ?: 'in_progress';

                $title = esc_html($title);
                // show short excerpt (first 140 chars)
                $content_clean = wp_strip_all_tags($content);
                $excerpt = mb_substr($content_clean, 0, 140);
                if (mb_strlen($content_clean) > 140) {
                    $excerpt .= '...';
                }
                $content = esc_html($excerpt);
                $due = esc_attr($due);
                $status = esc_attr($status);

                $item_class = 'code1sprint-todo-item code1sprint-status-' . $status;

                echo '<li class="' . $item_class . '" data-task-id="' . esc_attr($id) . '">';
                echo '<h4 class="code1sprint-todo-title">' . $title . '</h4>';
                echo '<div class="code1sprint-todo-content">' . $content . '</div>';
                echo '<div class="code1sprint-todo-meta">' . esc_html__('Due:', 'code1sprint-team-todo') . ' <span class="code1sprint-due">' . $due . '</span></div>';
                echo '<button class="code1sprint-toggle-status" data-status="' . $status . '">' . ($status === 'completed' ? esc_html__('Mark In Progress', 'code1sprint-team-todo') : esc_html__('Mark Completed', 'code1sprint-team-todo')) . '</button>';
                echo '</li>';
            }
            wp_reset_postdata();
            echo '</ul>';
        } else {
            echo '<p>' . esc_html__('No tasks found.', 'code1sprint-team-todo') . '</p>';
        }

        echo '</div>'; // .code1sprint-todo

        return ob_get_clean();
    }

    public function ajax_toggle_status()
    {
        // Expect POST with task_id and nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field($_POST['nonce']), self::NONCE_ACTION)) {
            wp_send_json_error(array('message' => 'Invalid nonce'), 400);
        }

        $task_id = isset($_POST['task_id']) ? intval($_POST['task_id']) : 0;
        if (!$task_id) {
            wp_send_json_error(array('message' => 'Invalid task ID'), 400);
        }

        $current_user = wp_get_current_user();
        if (!in_array('editor', (array) $current_user->roles, true) && !in_array('author', (array) $current_user->roles, true) && !in_array('administrator', (array) $current_user->roles, true)) {
            wp_send_json_error(array('message' => 'Insufficient permissions'), 403);
        }

        $status = get_post_meta($task_id, '_code1sprint_status', true) ?: 'in_progress';
        $new_status = $status === 'completed' ? 'in_progress' : 'completed';

        update_post_meta($task_id, '_code1sprint_status', $new_status);

        wp_send_json_success(array('new_status' => $new_status));
    }
}
