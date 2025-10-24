<?php

/**
 * Plugin Name: Code1 Sprint Banner Plugin
 * Description: This plugin show fixed banner in the website
 * Author: Hatef Barari
 */

define('CODE1SPRINT_IMAGES_URL', plugin_dir_url(__FILE__) . 'assets/images/');

function code1sprint_show_banner()
{
    $banner_url = CODE1SPRINT_IMAGES_URL . 'asiatech-advertise.gif';
    $banner_link = 'https://www.asiatech.ir/';
?>
    <style>
        a.code1sprint-banner {
            display: block;
            position: fixed;
            left: 10px;
            bottom: 10px;
            z-index: 9;
            box-shadow: 0 3px 6px #00000030;
        }
    </style>
    <a href="<?php echo $banner_link; ?>" class="code1sprint-banner" target="_blank">
        <img src="<?php echo $banner_url; ?>" alt="Advertise" width="240" height="90">
    </a>
<?php
}

add_action('wp_footer', 'code1sprint_show_banner');
