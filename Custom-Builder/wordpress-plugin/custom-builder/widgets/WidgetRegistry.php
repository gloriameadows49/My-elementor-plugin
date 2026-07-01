<?php

namespace CustomBuilder\Widgets;

class WidgetRegistry {

    private static array $widgets = [];

    public static function register($widgetClass) {
        self::$widgets[] = $widgetClass;
    }

    public static function getWidgets() {
        return self::$widgets;
    }

    public static function render($type, $settings) {

        foreach (self::$widgets as $widgetClass) {

            if ($widgetClass::getType() === $type) {
                return $widgetClass::render($settings);
            }
        }

        return '';
    }
}