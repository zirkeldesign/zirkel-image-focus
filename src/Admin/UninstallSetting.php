<?php

declare(strict_types=1);

namespace ZirkelDesign\AutoFocalPoint\Admin;

/**
 * One checkbox on Settings > Media: whether deleting the plugin removes the
 * focal points too. Off by default, because points set by hand cannot be
 * detected again, and deleting a plugin to reinstall it must not lose them.
 */
final class UninstallSetting
{
    /** Read by uninstall.php. */
    public const OPTION = 'zirkel_image_focus_delete_data';

    public static function register(): void
    {
        add_action('admin_init', [self::class, 'registerSetting']);
    }

    public static function registerSetting(): void
    {
        register_setting('media', self::OPTION, [
            'type' => 'string',
            'sanitize_callback' => static fn (mixed $value): string => in_array($value, ['1', 1, true], true) ? '1' : '0',
        ]);

        add_settings_field(self::OPTION, __('Image Focus', 'zirkel-image-focus'), [self::class, 'render'], 'media', 'default');
    }

    public static function render(): void
    {
        printf(
            '<label><input type="hidden" name="%1$s" value="0"><input type="checkbox" name="%1$s" value="1"%2$s> %3$s</label><p class="description">%4$s</p>',
            esc_attr(self::OPTION),
            checked(get_option(self::OPTION) === '1', true, false),
            esc_html__('Remove all focal points when the plugin is deleted', 'zirkel-image-focus'),
            esc_html__('Off by default: the focal points stay on the images, so they are back when the plugin is installed again.', 'zirkel-image-focus')
        );
    }
}
