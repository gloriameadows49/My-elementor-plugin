<?php

declare(strict_types=1);

namespace CustomBuilder\Includes;

defined('ABSPATH') || exit;

final class Constants
{
    public static function define(): void
    {
        self::constant('CB_VERSION', '1.0.0');
        self::constant('CB_PLUGIN_FILE', CB_PLUGIN_FILE);
        self::constant('CB_PLUGIN_DIR', plugin_dir_path(CB_PLUGIN_FILE));
        self::constant('CB_PLUGIN_URL', plugin_dir_url(CB_PLUGIN_FILE));
        self::constant('CB_PLUGIN_BASENAME', plugin_basename(CB_PLUGIN_FILE));
        self::constant('CB_ASSETS_URL', plugin_dir_url(CB_PLUGIN_FILE) . 'assets/');
        self::constant('CB_REST_NAMESPACE', 'custom-builder/v1');
        self::constant('CB_MINIMUM_PHP', '8.2');
    }

    private static function constant(string $name, mixed $value): void
    {
        if (!defined($name)) {
            define($name, $value);
        }
    }
}