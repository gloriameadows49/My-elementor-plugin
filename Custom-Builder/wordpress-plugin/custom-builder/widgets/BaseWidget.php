<?php

namespace CustomBuilder\Widgets;

abstract class BaseWidget {

    abstract public static function getType();

    abstract public static function render($settings);

    public static function sanitize($settings) {
        return array_map('sanitize_text_field', $settings);
    }
}