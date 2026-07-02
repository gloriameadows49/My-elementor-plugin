<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain;

/**
 * Fully resolved widget definition used at runtime.
 *
 * This is a compiled representation of a widget combining:
 * - Manifest
 * - Schema
 * - Controls
 * - Assets
 * - Support flags
 *
 * This object is immutable and safe for caching.
 *
 * @package CustomBuilder\Widgets\Domain
 */
final readonly class WidgetDefinition
{
    public function __construct(
        private WidgetManifest $manifest,
        private WidgetSchema $schema,
        private ControlCollection $controls,
        private WidgetAssets $assets,
        private WidgetSupport $support,
    ) {
    }

    public function manifest(): WidgetManifest
    {
        return $this->manifest;
    }

    public function schema(): WidgetSchema
    {
        return $this->schema;
    }

    public function controls(): ControlCollection
    {
        return $this->controls;
    }

    public function assets(): WidgetAssets
    {
        return $this->assets;
    }

    public function support(): WidgetSupport
    {
        return $this->support;
    }

    /**
     * Export definition for caching / debugging.
     *
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        return [
            'manifest' => $this->manifest->toArray(),
            'schema'   => $this->schema->toArray(),
            'controls' => $this->controls->toArray(),
            'assets'   => [
                'styles'  => $this->assets->styles(),
                'scripts' => $this->assets->scripts(),
            ],
            'support'  => $this->support->toArray(),
        ];
    }
}