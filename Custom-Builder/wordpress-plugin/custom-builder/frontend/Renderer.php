<?php

declare(strict_types=1);

namespace CustomBuilder\Renderer;

use CustomBuilder\Widgets\WidgetRegistry;
use JsonException;

defined('ABSPATH') || exit;

final class Renderer
{
    /**
     * Render builder data.
     */
    public function render(array|string $data): string
    {
        if (is_string($data)) {
            try {
                $data = json_decode(
                    $data,
                    true,
                    512,
                    JSON_THROW_ON_ERROR
                );
            } catch (JsonException) {
                return '';
            }
        }

        if (! is_array($data)) {
            return '';
        }

        $widgets = $data['widgets'] ?? [];

        if (! is_array($widgets)) {
            return '';
        }

        return $this->renderNodes($widgets);
    }

    /**
     * Render widget tree.
     */
    private function renderNodes(array $nodes): string
    {
        $html = '';

        foreach ($nodes as $node) {

            if (! is_array($node)) {
                continue;
            }

            $type = $node['type'] ?? '';
            $settings = $node['settings'] ?? [];

            if (
                ! is_string($type) ||
                $type === '' ||
                ! is_array($settings)
            ) {
                continue;
            }

            $html .= WidgetRegistry::render(
                $type,
                $settings
            );
        }

        return $html;
    }
}