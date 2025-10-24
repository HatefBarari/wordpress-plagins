<?php

/**
 * Settings page display
 */
?>
<div class="wrap code1sprint-banner-admin-wrap">
    <h1><?php _e('Banner Settings', 'code1sprint-banner'); ?></h1>

    <form method="post" action="options.php">
        <?php settings_fields('code1sprint_banner_settings'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="default_position"><?php _e('Default Position', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <select name="code1sprint_banner_default_position" id="default_position">
                        <option value="top" <?php selected($settings['default_position'], 'top'); ?>>
                            <?php _e('Top', 'code1sprint-banner'); ?>
                        </option>
                        <option value="bottom" <?php selected($settings['default_position'], 'bottom'); ?>>
                            <?php _e('Bottom', 'code1sprint-banner'); ?>
                        </option>
                        <option value="corner-left-top" <?php selected($settings['default_position'], 'corner-left-top'); ?>>
                            <?php _e('Top Left Corner', 'code1sprint-banner'); ?>
                        </option>
                        <option value="corner-right-top" <?php selected($settings['default_position'], 'corner-right-top'); ?>>
                            <?php _e('Top Right Corner', 'code1sprint-banner'); ?>
                        </option>
                        <option value="corner-left-bottom" <?php selected($settings['default_position'], 'corner-left-bottom'); ?>>
                            <?php _e('Bottom Left Corner', 'code1sprint-banner'); ?>
                        </option>
                        <option value="corner-right-bottom" <?php selected($settings['default_position'], 'corner-right-bottom'); ?>>
                            <?php _e('Bottom Right Corner', 'code1sprint-banner'); ?>
                        </option>
                    </select>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="default_animation"><?php _e('Default Animation', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <select name="code1sprint_banner_default_animation" id="default_animation">
                        <option value="fade" <?php selected($settings['default_animation'], 'fade'); ?>>
                            <?php _e('Fade', 'code1sprint-banner'); ?>
                        </option>
                        <option value="slide" <?php selected($settings['default_animation'], 'slide'); ?>>
                            <?php _e('Slide', 'code1sprint-banner'); ?>
                        </option>
                        <option value="bounce" <?php selected($settings['default_animation'], 'bounce'); ?>>
                            <?php _e('Bounce', 'code1sprint-banner'); ?>
                        </option>
                        <option value="zoom" <?php selected($settings['default_animation'], 'zoom'); ?>>
                            <?php _e('Zoom', 'code1sprint-banner'); ?>
                        </option>
                    </select>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="default_background"><?php _e('Default Background Color', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <input type="text" name="code1sprint_banner_default_background" id="default_background"
                        class="code1sprint-color-picker" value="<?php echo esc_attr($settings['default_background']); ?>">
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="slideshow_interval"><?php _e('Slideshow Interval (ms)', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <input type="number" name="code1sprint_banner_slideshow_interval" id="slideshow_interval"
                        value="<?php echo esc_attr($settings['slideshow_interval']); ?>" min="1000" step="500">
                    <p class="description">
                        <?php _e('Time in milliseconds between slides when multiple banners are displayed (minimum 1000ms)', 'code1sprint-banner'); ?>
                    </p>
                </td>
            </tr>
        </table>

        <?php submit_button(); ?>
    </form>
</div>