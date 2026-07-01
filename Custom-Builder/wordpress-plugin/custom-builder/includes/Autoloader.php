<?php

namespace CustomBuilder\Includes;

class Autoloader {

    public static function register() {
        spl_autoload_register([self::class, 'load']);
    }

    public static function load($class) {

        if (strpos($class, 'CustomBuilder') !== 0) {
            return;
        }

        $class = str_replace('CustomBuilder\\', '', $class);
        $class = str_replace('\\', '/', $class);

        $path = plugin_dir_path(__DIR__) . $class . '.php';

        if (file_exists($path)) {
            require_once $path;
        }
    }
}