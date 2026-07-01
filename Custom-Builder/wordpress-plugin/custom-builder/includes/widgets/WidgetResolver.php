<?php

class WidgetResolver {

    private array $registry = [];

    public function register(string $class): void {

        if (!class_exists($class)) {
            return;
        }

        if (!method_exists($class, 'get_type')) {
            return;
        }

        $type = $class::get_type();

        $this->registry[$type] = $class;
    }

    public function get_assets(string $type): array {

        if (!isset($this->registry[$type])) {
            return [];
        }

        $class = $this->registry[$type];

        if (!method_exists($class, 'get_assets')) {
            return [];
        }

        $assets = $class::get_assets();

        return is_array($assets) ? $assets : [];
    }
}