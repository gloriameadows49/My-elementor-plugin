<?php

namespace CustomBuilder\Api\Sanitizers;

class PageSanitizer {

    public static function sanitize($data) {

        if (!is_array($data)) {
            return [];
        }

        $clean = [];

        $clean['layout'] = $data['layout'] ?? [];

        $clean['settings'] = $data['settings'] ?? [];

        $clean['version'] = isset($data['version']) ? sanitize_text_field($data['version']) : '1.0';

        $clean['widgets'] = [];

        if (!empty($data['widgets']) && is_array($data['widgets'])) {

            foreach ($data['widgets'] as $widget) {

                $clean['widgets'][] = [
                    'id' => sanitize_text_field($widget['id'] ?? ''),
                    'type' => sanitize_text_field($widget['type'] ?? ''),
                    'settings' => self::sanitize_settings($widget['settings'] ?? [])
                ];
            }
        }

        return $clean;
    }

    private static function sanitize_settings($settings) {

        if (!is_array($settings)) return [];

        $clean = [];

        foreach ($settings as $key => $value) {

            if (is_string($value)) {
                $clean[$key] = sanitize_text_field($value);
            } elseif (is_numeric($value)) {
                $clean[$key] = $value;
            } elseif (is_array($value)) {
                $clean[$key] = self::sanitize_settings($value);
            }
        }

        return $clean;
    }
}