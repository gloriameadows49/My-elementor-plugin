<?php

declare(strict_types=1);

/**
 * Plugin Name: Custom Builder
 * Plugin URI: https://example.com
 * Description: Modular WordPress Page Builder (No Elementor Dependency)
 * Version: 1.0.0
 * Requires at least: 6.7
 * Requires PHP: 8.2
 * Author: Custom Builder Team
 * Text Domain: custom-builder
 */

defined('ABSPATH') || exit;

define('CB_PLUGIN_FILE', __FILE__);

/*
|--------------------------------------------------------------------------
| Bootstrap
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/includes/Autoloader.php';
require_once __DIR__ . '/includes/Constants.php';

CustomBuilder\Includes\Autoloader::register();
CustomBuilder\Includes\Constants::define();

use CustomBuilder\Includes\Plugin;

/*
|--------------------------------------------------------------------------
| Activation
|--------------------------------------------------------------------------
*/

register_activation_hook(
    CB_PLUGIN_FILE,
    static function (): void {

        $plugin = new Plugin();

        $plugin->activate();

        update_option(
            'cb_plugin_version',
            CB_VERSION,
            false
        );
    }
);

/*
|--------------------------------------------------------------------------
| Deactivation
|--------------------------------------------------------------------------
*/

register_deactivation_hook(
    CB_PLUGIN_FILE,
    static function (): void {

        $plugin = new Plugin();

        $plugin->deactivate();

        delete_option('cb_plugin_temp_data');
    }
);

/*
|--------------------------------------------------------------------------
| Bootstrap Plugin
|--------------------------------------------------------------------------
*/

add_action(
    'plugins_loaded',
    static function (): void {

        if (version_compare(PHP_VERSION, CB_MINIMUM_PHP, '<')) {
            return;
        }

        (new Plugin())->init();
    }
);