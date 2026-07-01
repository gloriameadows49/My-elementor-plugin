<?php

namespace CustomBuilder\Schema;

class VersionManager {

    const CURRENT_VERSION = '1.0';

    public static function upgrade($data) {

        $version = $data['version'] ?? '1.0';

        if ($version === self::CURRENT_VERSION) {
            return $data;
        }

        // Future migrations
        return apply_filters(
            'cb_schema_migration',
            $data,
            $version,
            self::CURRENT_VERSION
        );
    }
}