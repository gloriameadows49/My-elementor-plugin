<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Core;

use CustomBuilder\Widgets\Contracts\WidgetInterface;
use CustomBuilder\Widgets\Domain\ControlCollection;
use CustomBuilder\Widgets\Domain\WidgetAssets;
use CustomBuilder\Widgets\Domain\WidgetManifest;
use CustomBuilder\Widgets\Domain\WidgetSchema;
use CustomBuilder\Widgets\Domain\WidgetSupport;

/**
 * Base implementation for all widgets.
 *
 * This class provides lazy initialization and caching of all
 * immutable widget definition objects.
 *
 * Child widgets must only implement the protected factory
 * methods. They must never override the public getters.
 *
 * Benefits:
 *
 * - Eliminates duplicated widget boilerplate
 * - Guarantees immutable object reuse
 * - Reduces memory allocations
 * - Future DI compatible
 * - Marketplace friendly
 * - Theme Builder ready
 * * WooCommerce ready
 *
 * @package CustomBuilder\Widgets\Core
 */
abstract class AbstractWidget implements WidgetInterface
{
    private ?WidgetManifest $manifest = null;

    private ?WidgetSchema $schema = null;

    private ?ControlCollection $controls = null;

    private ?WidgetAssets $assets = null;

    private ?WidgetSupport $support = null;

    final public function getManifest(): WidgetManifest
    {
        if ($this->manifest === null) {
            $this->manifest = $this->createManifest();
        }

        return $this->manifest;
    }

    final public function getSchema(): WidgetSchema
    {
        if ($this->schema === null) {
            $this->schema = $this->createSchema();
        }

        return $this->schema;
    }

    final public function getControls(): ControlCollection
    {
        if ($this->controls === null) {
            $this->controls = $this->createControls();
        }

        return $this->controls;
    }

    final public function getAssets(): WidgetAssets
    {
        if ($this->assets === null) {
            $this->assets = $this->createAssets();
        }

        return $this->assets;
    }

    final public function getSupport(): WidgetSupport
    {
        if ($this->support === null) {
            $this->support = $this->createSupport();
        }

        return $this->support;
    }

    /**
     * Creates widget manifest.
     */
    abstract protected function createManifest(): WidgetManifest;

    /**
     * Creates widget schema.
     */
    abstract protected function createSchema(): WidgetSchema;

    /**
     * Creates widget controls.
     */
    abstract protected function createControls(): ControlCollection;

    /**
     * Creates widget assets.
     */
    abstract protected function createAssets(): WidgetAssets;

    /**
     * Creates widget support flags.
     */
    abstract protected function createSupport(): WidgetSupport;
}