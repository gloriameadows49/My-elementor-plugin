<?php

class TreeScanner {

    private array $widgets = [];

    public function scan(array $tree): array {

        if (!is_array($tree)) {
            return [];
        }

        $this->walk($tree);

        return $this->widgets;
    }

    private function walk(array $node): void {

        if (!empty($node['type']) && is_string($node['type'])) {
            $this->widgets[$node['type']] = true;
        }

        if (!empty($node['children']) && is_array($node['children'])) {
            foreach ($node['children'] as $child) {
                if (is_array($child)) {
                    $this->walk($child);
                }
            }
        }
    }
}