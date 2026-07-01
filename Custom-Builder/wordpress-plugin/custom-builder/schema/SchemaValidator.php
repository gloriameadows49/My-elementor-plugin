<?php

namespace CustomBuilder\Schema;

class SchemaValidator {

    public static function validate($data) {

        if (!is_array($data)) return false;

        if (!isset($data['widgets']) || !is_array($data['widgets'])) {
            return false;
        }

        foreach ($data['widgets'] as $widget) {

            if (!isset($widget['id'], $widget['type'])) {
                return false;
            }

            if (!is_string($widget['type'])) {
                return false;
            }
        }

        return true;
    }
}