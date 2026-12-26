<?php

/**
 * Remove the focal points this plugin stored on each site that asked for that
 * under Settings > Media. They are kept by default: points set by hand cannot
 * be detected again, and deleting the plugin to reinstall it must not lose them.
 *
 * Thumbnails that were already cropped stay as they are. Focal points imported
 * from Theia Smart Thumbnails remain in Theia's own field.
 */

declare(strict_types=1);

if (! defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

foreach (is_multisite() ? get_sites(['fields' => 'ids', 'number' => 0]) : [0] as $zirkel_image_focus_site) {
    if ($zirkel_image_focus_site !== 0) {
        switch_to_blog((int) $zirkel_image_focus_site);
    }

    $zirkel_image_focus_delete = get_option('zirkel_image_focus_delete_data') === '1';

    delete_option('zirkel_image_focus_delete_data');

    if ($zirkel_image_focus_delete) {
        delete_metadata('post', 0, '_auto_focal_point', '', true);
        delete_metadata('post', 0, '_auto_focal_point_rev', '', true);
        delete_metadata('post', 0, '_auto_focal_point_lock', '', true);
    }

    if ($zirkel_image_focus_site !== 0) {
        restore_current_blog();
    }
}
