<?php

/**
 * Plugin Name: Code1Sprint Team To-Do
 * Plugin URI:  https://example.com/
 * Description: A structured OOP Team To-Do plugin for Editors and Authors. Tasks are a CPT with AJAX status toggling.
 * Version:     1.0.0
 * Author:      Code1Sprint
 * Text Domain: code1sprint-team-todo
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define plugin paths
define('CODE1SPRINT_TODO_DIR', plugin_dir_path(__FILE__));
define('CODE1SPRINT_TODO_URL', plugin_dir_url(__FILE__));

// Includes
require_once CODE1SPRINT_TODO_DIR . 'includes/class-code1sprint-team-todo.php';

// Initialize plugin
function code1sprint_team_todo_init()
{
    $plugin = new Code1Sprint_Team_Todo();
}
add_action('plugins_loaded', 'code1sprint_team_todo_init');

// Activation: add capabilities to Editor and Author roles
function code1sprint_team_todo_activate()
{
    $caps = array(
        'publish_code1sprint_tasks',
        'edit_code1sprint_tasks',
        'edit_others_code1sprint_tasks',
        'delete_code1sprint_tasks',
        'delete_others_code1sprint_tasks',
        'read_private_code1sprint_tasks',
        'edit_code1sprint_task',
        'delete_code1sprint_task',
        'read_code1sprint_task',
    );

    $roles = array('administrator', 'editor', 'author');
    foreach ($roles as $role_name) {
        $role = get_role($role_name);
        if ($role) {
            foreach ($caps as $cap) {
                $role->add_cap($cap);
            }
        }
    }
}
register_activation_hook(__FILE__, 'code1sprint_team_todo_activate');

// Deactivation: remove capabilities
function code1sprint_team_todo_deactivate()
{
    $caps = array(
        'publish_code1sprint_tasks',
        'edit_code1sprint_tasks',
        'edit_others_code1sprint_tasks',
        'delete_code1sprint_tasks',
        'delete_others_code1sprint_tasks',
        'read_private_code1sprint_tasks',
        'edit_code1sprint_task',
        'delete_code1sprint_task',
        'read_code1sprint_task',
    );

    $roles = array('administrator', 'editor', 'author');
    foreach ($roles as $role_name) {
        $role = get_role($role_name);
        if ($role) {
            foreach ($caps as $cap) {
                $role->remove_cap($cap);
            }
        }
    }
}
register_deactivation_hook(__FILE__, 'code1sprint_team_todo_deactivate');

// Ensure administrators have capabilities even if plugin was activated earlier
function code1sprint_team_todo_admin_sync_caps()
{
    if (!is_admin()) return;
    $caps = array(
        'publish_code1sprint_tasks',
        'edit_code1sprint_tasks',
        'edit_others_code1sprint_tasks',
        'delete_code1sprint_tasks',
        'delete_others_code1sprint_tasks',
        'read_private_code1sprint_tasks',
        'edit_code1sprint_task',
        'delete_code1sprint_task',
        'read_code1sprint_task',
    );
    $role = get_role('administrator');
    if ($role) {
        foreach ($caps as $cap) {
            if (!$role->has_cap($cap)) {
                $role->add_cap($cap);
            }
        }
    }
}
add_action('admin_init', 'code1sprint_team_todo_admin_sync_caps');
