<?php

declare(strict_types=1);

namespace CustomBuilder\Schema;

defined('ABSPATH') || exit;

final class PageSanitizer
{
    /**
     * Sanitize complete builder schema.
     */
    public static function sanitize(array $data): array
    {
        return self::sanitizeValue($data);
    }

    /**
     * Recursively sanitize arrays.
     */
    private static function sanitizeValue(mixed $value): mixed
    {
        if (is_array($value)) {
            $sanitized = [];

            foreach ($value as $key => $item) {
                $sanitized[sanitize_key((string) $key)] = self::sanitizeValue($item);
            }

            return $sanitized;
        }

        if (is_string($value)) {
            return sanitize_text_field($value);
        }

        if (is_int($value)) {
            return absint($value);
        }

        if (is_float($value)) {
            return (float) $value;
        }

        if (is_bool($value)) {
            return $value;
        }

        if ($value === null) {
            return null;
        }

        return '';
    }

    /**
     * Sanitize builder JSON before storage.
     */
    public static function sanitizeForStorage(array $data): array
    {
        $data = self::sanitize($data);

        $data['layout'] ??= [];
        $data['widgets'] ??= [];
        $data['settings'] ??= [];
        $data['version'] ??= VersionManager::CURRENT_VERSION;

        return $data;
    }
}