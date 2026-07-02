<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets;

use CustomBuilder\Widgets\Contracts\AssetAwareInterface;
use CustomBuilder\Widgets\Contracts\RenderableInterface;
use CustomBuilder\Widgets\Contracts\SchemaAwareInterface;
use CustomBuilder\Widgets\Contracts\WidgetInterface;

/**
 * Base class for all widgets.
 *
 * @package CustomBuilder
 */
abstract class AbstractWidget implements
    WidgetInterface,
    RenderableInterface,
    SchemaAwareInterface,
    AssetAwareInterface {

    /**
     * {@inheritDoc}
     */
    public function getVersion(): string
    {
        return '1.0.0';
    }

    /**
     * {@inheritDoc}
     */
    public function getSchemaVersion(): int
    {
        return 1;
    }

    /**
     * {@inheritDoc}
     */
    public function getKeywords(): array
    {
        return [];
    }

    /**
     * {@inheritDoc}
     */
    public function getDefaultSettings(): array
    {
        return [];
    }

    /**
     * {@inheritDoc}
     */
    public function supportsChildren(): bool
    {
        return false;
    }

    /**
     * {@inheritDoc}
     */
    public function isContainer(): bool
    {
        return false;
    }

    /**
     * {@inheritDoc}
     */
    public function getStyleDependencies(): array
    {
        return [];
    }

    /**
     * {@inheritDoc}
     */
    public function getScriptDependencies(): array
    {
        return [];
    }

    /**
     * {@inheritDoc}
     */
    public function getInlineStyles(array $settings = []): string
    {
        return '';
    }

    /**
     * {@inheritDoc}
     */
    public function getInlineScripts(array $settings = []): string
    {
        return '';
    }

    /**
     * {@inheritDoc}
     */
    public function validateSettings(array $settings): bool
    {
        return true;
    }

    /**
     * {@inheritDoc}
     */
    abstract public function getName(): string;

    /**
     * {@inheritDoc}
     */
    abstract public function getTitle(): string;

    /**
     * {@inheritDoc}
     */
    abstract public function getIcon(): string;

    /**
     * {@inheritDoc}
     */
    abstract public function getCategory(): string;

    /**
     * {@inheritDoc}
     */
    abstract public function getSchema(): array;

    /**
     * {@inheritDoc}
     */
    abstract public function getControls(): array;

    /**
     * {@inheritDoc}
     */
    abstract public function render(array $settings, array $children = []): string;
}