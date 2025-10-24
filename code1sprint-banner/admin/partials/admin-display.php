<?php

/**
 * Admin main page display
 */
?>
<div class="wrap code1sprint-banner-admin-wrap">
    <h1 class="wp-heading-inline"><?php _e('Banners', 'code1sprint-banner'); ?></h1>
    <a href="<?php echo admin_url('admin.php?page=code1sprint-banner-new'); ?>" class="page-title-action">
        <?php _e('Add New', 'code1sprint-banner'); ?>
    </a>
    <hr class="wp-header-end">

    <?php if (empty($banners)): ?>
        <div class="notice notice-info">
            <p><?php _e('No banners found. Click "Add New" to create your first banner!', 'code1sprint-banner'); ?></p>
        </div>
    <?php else: ?>
        <table class="wp-list-table widefat fixed striped code1sprint-banner-table">
            <thead>
                <tr>
                    <th><?php _e('Title', 'code1sprint-banner'); ?></th>
                    <th><?php _e('Type', 'code1sprint-banner'); ?></th>
                    <th><?php _e('Position', 'code1sprint-banner'); ?></th>
                    <th><?php _e('Status', 'code1sprint-banner'); ?></th>
                    <th><?php _e('Duration', 'code1sprint-banner'); ?></th>
                    <th><?php _e('Clicks', 'code1sprint-banner'); ?></th>
                    <th><?php _e('Actions', 'code1sprint-banner'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($banners as $banner): ?>
                    <tr>
                        <td>
                            <strong>
                                <a href="<?php echo admin_url('admin.php?page=code1sprint-banner-new&id=' . $banner->id); ?>">
                                    <?php echo esc_html($banner->title); ?>
                                </a>
                            </strong>
                        </td>
                        <td><?php echo esc_html(ucfirst($banner->banner_type)); ?></td>
                        <td><?php echo esc_html($banner->position); ?></td>
                        <td>
                            <span class="code1sprint-status-<?php echo $banner->status; ?>">
                                <?php echo esc_html(ucfirst($banner->status)); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($banner->is_permanent): ?>
                                <?php _e('Permanent', 'code1sprint-banner'); ?>
                            <?php else: ?>
                                <?php
                                $start = $banner->start_date ? mysql2date('Y-m-d', $banner->start_date) : __('Now', 'code1sprint-banner');
                                $end = $banner->end_date ? mysql2date('Y-m-d', $banner->end_date) : __('No end date', 'code1sprint-banner');
                                echo esc_html("$start - $end");
                                ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            $clicks = $wpdb->get_var($wpdb->prepare(
                                "SELECT COUNT(*) FROM {$wpdb->prefix}code1sprint_banner_clicks WHERE banner_id = %d",
                                $banner->id
                            ));
                            echo number_format_i18n($clicks);
                            ?>
                        </td>
                        <td>
                            <a href="<?php echo admin_url('admin.php?page=code1sprint-banner-new&id=' . $banner->id); ?>"
                                class="button button-small">
                                <?php _e('Edit', 'code1sprint-banner'); ?>
                            </a>
                            <button class="button button-small button-link-delete code1sprint-delete-banner"
                                data-id="<?php echo esc_attr($banner->id); ?>">
                                <?php _e('Delete', 'code1sprint-banner'); ?>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>