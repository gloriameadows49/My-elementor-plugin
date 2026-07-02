<?php

declare(strict_types=1);

namespace CustomBuilder\Schema;

defined('ABSPATH') || exit;

final class VersionManager
{
    /**
     * Current schema version.
     */
    public const CURRENT_VERSION = '1.0';

    /**
     * Upgrade builder schema to current version.
     */
    public static function upgrade(array $data): array
    {
        $version = (string) ($data['version'] ?? self::CURRENT_VERSION);

        if ($version === self::CURRENT_VERSION) {
            return $data;
        }

        $migrated = apply_filters(
            'cb_schema_migration',
            $data,
            $version,
            self::CURRENT_VERSION
        );

        if (! is_array($migrated)) {
            return self::defaultSchema();
        }

        $migrated['version'] = self::CURRENT_VERSION;

        if (! SchemaValidator::validate($migrated)) {
            return self::defaultSchema();
        }

        return $migrated;
    }

    /**
     * Return default builder schema.
     */
    public static function defaultSchema(): array
    {
        return [
            'layout'   => [],
            'widgets'  => [],
            'settings' => [],
            'version'  => self::CURRENT_VERSION,
        ];
    }
}