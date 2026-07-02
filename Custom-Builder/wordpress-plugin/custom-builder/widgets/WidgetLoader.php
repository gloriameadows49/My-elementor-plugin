<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

defined('ABSPATH') || exit;

final class WidgetLoader
{
    /**
     * Widget directory.
     */
    private string $widgetDirectory;

    public function __construct(?string $widgetDirectory = null)
    {
        $this->widgetDirectory = $widgetDirectory ?? CB_PLUGIN_DIR . 'widgets/';
    }

    /**
     * Discover and register widgets.
     */
    public function load(): void
    {
        if (! is_dir($this->widgetDirectory)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(
                $this->widgetDirectory,
                RecursiveDirectoryIterator::SKIP_DOTS
            )
        );

        foreach ($iterator as $file) {

            if (! $file->isFile()) {
                continue;
            }

            if ($file->getFilename() !== 'render.php') {
                continue;
            }

            $relative = str_replace(
                $this->widgetDirectory,
                '',
                $file->getPath()
            );

            $relative = str_replace(
                DIRECTORY_SEPARATOR,
                '\\',
                $relative
            );

            $class = sprintf(
                'CustomBuilder\\Widgets\\%s\\Render',
                $relative
            );

            if (! class_exists($class)) {
                continue;
            }

            WidgetRegistry::register($class);
        }
    }
}