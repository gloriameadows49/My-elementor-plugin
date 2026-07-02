<?php

declare(strict_types=1);

namespace CustomBuilder\Schema;

defined('ABSPATH') || exit;

final class SchemaValidator
{
    /**
     * Supported schema version.
     */
    private const SCHEMA_VERSION = '1.0';

    /**
     * Allowed widget types.
     * This will later be replaced by WidgetRegistry.
     *
     * @var string[]
     */
    private const ALLOWED_WIDGETS = [
        'heading',
        'text',
        'image',
        'button',
        'container',
        'columns',
        'spacer',
        'divider',
    ];

    /**
     * Validate builder schema.
     */
    public static function validate(mixed $data): bool
    {
        if (! is_array($data)) {
            return false;
        }

        if (
            ! isset($data['layout']) ||
            ! is_array($data['layout'])
        ) {
            return false;
        }

        if (
            ! isset($data['widgets']) ||
            ! is_array($data['widgets'])
        ) {
            return false;
        }

        if (
            ! isset($data['settings']) ||
            ! is_array($data['settings'])
        ) {
            return false;
        }

        if (
            ! isset($data['version']) ||
            ! is_string($data['version'])
        ) {
            return false;
        }

        if ($data['version'] !== self::SCHEMA_VERSION) {
            return false;
        }

        foreach ($data['widgets'] as $widget) {

            if (! self::validateWidget($widget)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Validate single widget.
     */
    private static function validateWidget(mixed $widget): bool
    {
        if (! is_array($widget)) {
            return false;
        }

        if (
            ! isset($widget['id']) ||
            ! is_string($widget['id']) ||
            $widget['id'] === ''
        ) {
            return false;
        }

        if (
            ! isset($widget['type']) ||
            ! is_string($widget['type'])
        ) {
            return false;
        }

        if (
            ! in_array(
                $widget['type'],
                self::ALLOWED_WIDGETS,
                true
            )
        ) {
            return false;
        }

        if (
            ! isset($widget['settings']) ||
            ! is_array($widget['settings'])
        ) {
            return false;
        }

        return true;
    }
}