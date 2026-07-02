<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets;

defined('ABSPATH') || exit;

final class WidgetRegistry
{
    /**
     * Registered widgets.
     *
     * @var array<string,string>
     */
    private static array $widgets = [];

    /**
     * Register widget class.
     */
    public static function register(string $widgetClass): void
    {
        if (! class_exists($widgetClass)) {
            return;
        }

        if (! method_exists($widgetClass, 'getType')) {
            return;
        }

        if (! method_exists($widgetClass, 'render')) {
            return;
        }

        $type = $widgetClass::getType();

        if (! is_string($type) || $type === '') {
            return;
        }

        self::$widgets[$type] = $widgetClass;
    }

    /**
     * Register multiple widgets.
     *
     * @param array<int,string> $widgets
     */
    public static function registerMany(array $widgets): void
    {
        foreach ($widgets as $widgetClass) {
            self::register($widgetClass);
        }
    }

    /**
     * Check widget exists.
     */
    public static function has(string $type): bool
    {
        return isset(self::$widgets[$type]);
    }

    /**
     * Get widget class.
     */
    public static function get(string $type): ?string
    {
        return self::$widgets[$type] ?? null;
    }

    /**
     * Return all widgets.
     *
     * @return array<string,string>
     */
    public static function all(): array
    {
        return self::$widgets;
    }

    /**
     * Render widget.
     */
    public static function render(string $type, array $settings = []): string
    {
        if (! self::has($type)) {
            return '';
        }

        $widget = self::get($type);

        if ($widget === null) {
            return '';
        }

        $output = $widget::render($settings);

        return is_string($output) ? $output : '';
    }

    /**
     * Remove all widgets.
     */
    public static function flush(): void
    {
        self::$widgets = [];
    }
}