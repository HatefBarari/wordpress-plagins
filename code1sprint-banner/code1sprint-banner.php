<?php

/**
 * Plugin Name: بنر ساز حرفه‌ای
 * Plugin URI: https://code1sprint.com/plugins/banner
 * Description: پلاگین مدیریت بنر حرفه‌ای برای نمایش بنرهای تبلیغاتی و تخفیفی با امکانات پیشرفته مانند A/B تست، تقویم جلالی، آمارگیری و انیمیشن‌های جذاب
 * Version: 1.0.0
 * Requires at least: 5.0
 * Requires PHP: 7.2
 * Author: Code1Sprint
 * Author URI: https://code1sprint.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: code1sprint-banner
 * Domain Path: /languages
 */

// اگر مستقیم به این فایل دسترسی پیدا شد، اجازه اجرا ندهد
if (!defined('ABSPATH')) {
    exit;
}

// تعریف ثابت‌های پلاگین
define('CODE1SPRINT_BANNER_VERSION', '1.0.0');
define('CODE1SPRINT_BANNER_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CODE1SPRINT_BANNER_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CODE1SPRINT_BANNER_BASENAME', plugin_basename(__FILE__));

// لود کردن فایل‌های مورد نیاز
require_once CODE1SPRINT_BANNER_PLUGIN_DIR . 'includes/class-code1sprint-banner.php';
require_once CODE1SPRINT_BANNER_PLUGIN_DIR . 'includes/class-code1sprint-banner-activator.php';
require_once CODE1SPRINT_BANNER_PLUGIN_DIR . 'includes/class-code1sprint-banner-deactivator.php';

// هوک‌های فعال‌سازی و غیرفعال‌سازی پلاگین
register_activation_hook(__FILE__, array('Code1Sprint_Banner_Activator', 'activate'));
register_deactivation_hook(__FILE__, array('Code1Sprint_Banner_Deactivator', 'deactivate'));

/**
 * شروع اجرای پلاگین
 */
function run_code1sprint_banner()
{
    $plugin = new Code1Sprint_Banner();
    $plugin->run();
}

/**
 * اجرای پلاگین
 */
run_code1sprint_banner();
