<?php

declare(strict_types=1);

namespace ZirkelDesign\AutoFocalPoint;

use ZirkelDesign\AutoFocalPoint\Admin\FocalPointField;
use ZirkelDesign\AutoFocalPoint\Admin\UninstallSetting;
use ZirkelDesign\AutoFocalPoint\Cli\ImportCommand;
use ZirkelDesign\AutoFocalPoint\Crop\CacheBust;
use ZirkelDesign\AutoFocalPoint\Crop\CropHooks;
use ZirkelDesign\AutoFocalPoint\Crop\Recrop;
use ZirkelDesign\AutoFocalPoint\Crop\RestRecrop;
use ZirkelDesign\AutoFocalPoint\Editor\CoreBlocks;
use ZirkelDesign\AutoFocalPoint\Editor\Elementor;
use ZirkelDesign\AutoFocalPoint\Frontend\ObjectPosition;

final class Plugin
{
    public static function boot(): void
    {
        add_action('init', [FocalPointStore::class, 'register']);

        // The browser resizer cannot apply the focal point hooks used by the server editor.
        add_filter('wp_client_side_media_processing_enabled', static function (bool $enabled): bool {
            return $enabled && ! apply_filters('zirkel_image_focus_force_server_media_processing', true);
        });

        FocalPointField::register();
        UninstallSetting::register();
        CropHooks::register();
        CacheBust::register();
        Recrop::register();
        RestRecrop::register();
        ObjectPosition::register();
        CoreBlocks::register();
        Elementor::register();

        if (defined('WP_CLI') && WP_CLI) {
            \WP_CLI::add_command('zirkel-image-focus import', ImportCommand::class);
        }
    }
}
