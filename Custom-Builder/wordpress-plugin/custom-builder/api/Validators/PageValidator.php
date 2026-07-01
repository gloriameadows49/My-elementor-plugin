<?php

namespace CustomBuilder\Api\Validators;

class PageValidator {

    public static function validate($data) {

        if (!is_array($data)) {
            return false;
        }

        if (!isset($data['layout']) || !isset($data['widgets'])) {
            return false;
        }

        if (!is_array($data['widgets'])) {
            return false;
        }

        foreach ($data['widgets'] as $widget) {

            if (!isset($widget['id'], $widget['type'], $widget['settings'])) {
                return false;
            }

            if (!is_string($widget['id']) || !is_string($widget['type'])) {
                return false;
            }
        }

        return true;
    }
}