<?php

declare(strict_types=1);

namespace CustomBuilder\Includes;

defined('ABSPATH') || exit;

final class Autoloader
{
    private const PREFIX = 'CustomBuilder\\';

    public static function register(): void
    {
        spl_autoload_register(
            [self::class, 'autoload'],
            true,
            true
        );
    }

    private static function autoload(string $class): void
    {
        if (!str_starts_with($class, self::PREFIX)) {
            return;
        }

        $relative = substr($class, strlen(self::PREFIX));

        if ($relative === false) {
            return;
        }

        $relative = str_replace('\\', DIRECTORY_SEPARATOR, $relative);

        $file = CB_PLUGIN_DIR . $relative . '.php';

        if (is_readable($file)) {
            require_once $file;
        }
    }
}