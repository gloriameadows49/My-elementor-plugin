<?php

namespace CustomBuilder\Widgets\Heading;

use CustomBuilder\Widgets\BaseWidget;

class Heading extends BaseWidget {

    public static function getType() {
        return 'heading';
    }

    public static function render($settings) {

        $settings = self::sanitize($settings);

        $text = $settings['text'] ?? 'Heading';

        return '<h2 class="cb-heading">' . esc_html($text) . '</h2>';
    }
}