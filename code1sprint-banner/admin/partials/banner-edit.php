<?php

/**
 * Banner edit form
 */
$is_new = empty($banner);
$title = $is_new ? __('Add New Banner', 'code1sprint-banner') : __('Edit Banner', 'code1sprint-banner');
?>
<div class="wrap code1sprint-banner-admin-wrap">
    <h1><?php echo esc_html($title); ?></h1>

    <form id="code1sprint-banner-form" class="code1sprint-banner-form">
        <?php if (!$is_new): ?>
            <input type="hidden" name="id" value="<?php echo esc_attr($banner->id); ?>">
        <?php endif; ?>

        <div class="code1sprint-banner-preview"></div>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="banner_title"><?php _e('Title', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <input type="text" id="banner_title" name="title" class="regular-text"
                        value="<?php echo $is_new ? '' : esc_attr($banner->title); ?>" required>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="banner_content"><?php _e('Content', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <?php
                    wp_editor(
                        $is_new ? '' : $banner->content,
                        'banner_content',
                        array(
                            'textarea_name' => 'content',
                            'media_buttons' => false,
                            'textarea_rows' => 5
                        )
                    );
                    ?>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="banner_type"><?php _e('Banner Type', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <select id="banner_type" name="banner_type">
                        <option value="advertisement" <?php selected(!$is_new && $banner->banner_type === 'advertisement'); ?>>
                            <?php _e('Advertisement', 'code1sprint-banner'); ?>
                        </option>
                        <option value="discount" <?php selected(!$is_new && $banner->banner_type === 'discount'); ?>>
                            <?php _e('Discount', 'code1sprint-banner'); ?>
                        </option>
                    </select>
                </td>
            </tr>

            <tr class="discount-code-row" style="display: none;">
                <th scope="row">
                    <label for="discount_code"><?php _e('Discount Code', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <input type="text" id="discount_code" name="discount_code" class="regular-text"
                        value="<?php echo $is_new ? '' : esc_attr($banner->discount_code); ?>">
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="link_url"><?php _e('Link URL', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <input type="url" id="link_url" name="link_url" class="regular-text"
                        value="<?php echo $is_new ? '' : esc_attr($banner->link_url); ?>">
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label><?php _e('Banner Image', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <div class="code1sprint-media-preview">
                        <?php if (!$is_new && !empty($banner->image_url)): ?>
                            <img src="<?php echo esc_url($banner->image_url); ?>" alt="Preview" style="max-width:200px;height:auto;">
                        <?php endif; ?>
                    </div>
                    <input type="hidden" class="code1sprint-media-input" name="image_url"
                        value="<?php echo $is_new ? '' : esc_attr($banner->image_url); ?>">
                    <div class="code1sprint-image-buttons">
                        <button type="button" class="button code1sprint-upload-button">
                            <?php _e('Upload Image', 'code1sprint-banner'); ?>
                        </button>
                        <button type="button" class="button code1sprint-remove-image" style="<?php echo $is_new || empty($banner->image_url) ? 'display:none;' : ''; ?>">
                            <?php _e('Remove Image', 'code1sprint-banner'); ?>
                        </button>
                    </div>
                    <p class="description">
                        <?php _e('Supported formats: JPG, PNG, GIF, WebP', 'code1sprint-banner'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="background_color"><?php _e('Background Color', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <input type="text" id="background_color" name="background_color" class="code1sprint-color-picker"
                        value="<?php echo $is_new ? '#ffffff' : esc_attr($banner->background_color); ?>">
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label><?php _e('Position', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <div class="code1sprint-position-selector">
                        <?php
                        $positions = array(
                            'top' => __('Top', 'code1sprint-banner'),
                            'corner-left-top' => __('Top Left', 'code1sprint-banner'),
                            'corner-right-top' => __('Top Right', 'code1sprint-banner'),
                            'corner-left-bottom' => __('Bottom Left', 'code1sprint-banner'),
                            'corner-right-bottom' => __('Bottom Right', 'code1sprint-banner'),
                            'bottom' => __('Bottom', 'code1sprint-banner')
                        );
                        foreach ($positions as $value => $label):
                            $selected = !$is_new && $banner->position === $value;
                        ?>
                            <div class="code1sprint-position-option <?php echo $selected ? 'selected' : ''; ?>"
                                data-position="<?php echo esc_attr($value); ?>">
                                <?php echo esc_html($label); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="banner_position" name="position"
                        value="<?php echo $is_new ? 'top' : esc_attr($banner->position); ?>">
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="animation"><?php _e('Animation', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <select id="banner_animation" name="animation">
                        <?php
                        $animations = array(
                            'fade' => __('Fade', 'code1sprint-banner'),
                            'slide' => __('Slide', 'code1sprint-banner'),
                            'bounce' => __('Bounce', 'code1sprint-banner'),
                            'zoom' => __('Zoom', 'code1sprint-banner')
                        );
                        foreach ($animations as $value => $label):
                            $selected = !$is_new && $banner->animation === $value;
                        ?>
                            <option value="<?php echo esc_attr($value); ?>" <?php selected($selected); ?>>
                                <?php echo esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="is_permanent"><?php _e('Duration', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <label>
                        <input type="checkbox" id="is_permanent" name="is_permanent" value="1"
                            <?php checked(!$is_new && $banner->is_permanent); ?>>
                        <?php _e('Show permanently', 'code1sprint-banner'); ?>
                    </label>

                    <div class="date-inputs" style="margin-top: 10px;">
                        <label style="display: block; margin-bottom: 5px;">
                            <?php _e('Start Date:', 'code1sprint-banner'); ?>
                            <input type="text" class="code1sprint-date-picker jalali" name="start_date"
                                value="<?php echo $is_new ? '' : esc_attr($banner->start_date); ?>">
                        </label>

                        <label style="display: block;">
                            <?php _e('End Date:', 'code1sprint-banner'); ?>
                            <input type="text" class="code1sprint-date-picker jalali" name="end_date"
                                value="<?php echo $is_new ? '' : esc_attr($banner->end_date); ?>">
                        </label>
                    </div>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="page_restriction"><?php _e('Page Restriction', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <div class="code1sprint-page-restrictions">
                        <?php
                        $pages = get_pages();
                        $selected_pages = !$is_new ? json_decode($banner->page_restriction, true) : array();
                        foreach ($pages as $page):
                        ?>
                            <label style="display: block;">
                                <input type="checkbox" name="page_restriction[]" value="<?php echo $page->ID; ?>"
                                    <?php checked(in_array($page->ID, (array)$selected_pages)); ?>>
                                <?php echo esc_html($page->post_title); ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <p class="description">
                        <?php _e('Leave unchecked to show on all pages', 'code1sprint-banner'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="ab_test_enabled"><?php _e('A/B Testing', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <label>
                        <input type="checkbox" id="ab_test_enabled" name="ab_test_enabled" value="1"
                            <?php checked(!$is_new && $banner->ab_test_enabled); ?>>
                        <?php _e('Enable A/B testing', 'code1sprint-banner'); ?>
                    </label>
                    <p class="description">
                        <?php _e('When multiple banners are active in the same position, they will be shown randomly to different visitors for testing.', 'code1sprint-banner'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="status"><?php _e('Status', 'code1sprint-banner'); ?></label>
                </th>
                <td>
                    <select id="status" name="status">
                        <option value="draft" <?php selected(!$is_new && $banner->status === 'draft'); ?>>
                            <?php _e('Draft', 'code1sprint-banner'); ?>
                        </option>
                        <option value="published" <?php selected(!$is_new && $banner->status === 'published'); ?>>
                            <?php _e('Published', 'code1sprint-banner'); ?>
                        </option>
                    </select>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" class="button button-primary" value="<?php _e('Save Banner', 'code1sprint-banner'); ?>">
        </p>
    </form>

    <?php if (!$is_new): ?>
        <div class="code1sprint-banner-stats">
            <h2><?php _e('Banner Statistics', 'code1sprint-banner'); ?></h2>
            <canvas id="statsChart" data-banner-id="<?php echo esc_attr($banner->id); ?>"></canvas>
        </div>
    <?php endif; ?>
</div>