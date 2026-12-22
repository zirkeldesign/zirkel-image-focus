<?php

declare(strict_types=1);

use ZirkelDesign\AutoFocalPoint\Admin\UninstallSetting;

if (! defined('WP_UNINSTALL_PLUGIN')) {
    define('WP_UNINSTALL_PLUGIN', 'zirkel-image-focus/zirkel-image-focus.php');
}

function afp_run_uninstall(): void
{
    require dirname(__DIR__, 2).'/uninstall.php';
}

beforeEach(function (): void {
    afp_reset_meta();
});

it('keeps the focal points by default', function (): void {
    afp_run_uninstall();

    expect($GLOBALS['__afp_deleted_meta'])->toBe([]);
});

it('keeps the focal points when the switch was turned off again, and removes the switch', function (): void {
    $GLOBALS['__afp_options'][UninstallSetting::OPTION] = '0';

    afp_run_uninstall();

    expect($GLOBALS['__afp_deleted_meta'])->toBe([])
        ->and($GLOBALS['__afp_options'])->toBe([]);
});

it('removes the focal points when the site asked for it', function (): void {
    $GLOBALS['__afp_options'][UninstallSetting::OPTION] = '1';

    afp_run_uninstall();

    expect($GLOBALS['__afp_deleted_meta'])->toBe([
        'post:_auto_focal_point:all',
        'post:_auto_focal_point_rev:all',
        'post:_auto_focal_point_lock:all',
    ])->and($GLOBALS['__afp_options'])->toBe([]);
});

it('follows the choice of each site on a network', function (): void {
    $GLOBALS['__afp_sites'] = [1, 2];
    $GLOBALS['__afp_site_options'] = [1 => [UninstallSetting::OPTION => '1'], 2 => [UninstallSetting::OPTION => '0']];

    afp_run_uninstall();

    expect($GLOBALS['__afp_site_options'])->toBe([1 => [], 2 => []])
        ->and($GLOBALS['__afp_deleted_meta'])->toBe([
            '1:post:_auto_focal_point:all',
            '1:post:_auto_focal_point_rev:all',
            '1:post:_auto_focal_point_lock:all',
        ]);
});
