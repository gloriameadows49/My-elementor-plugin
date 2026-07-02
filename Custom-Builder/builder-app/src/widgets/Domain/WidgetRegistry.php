<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain;

use InvalidArgumentException;

/**
 * Central registry for resolved widget definitions.
 *
 * This registry holds only immutable WidgetDefinition objects.
 * It does NOT perform discovery, scanning, or rendering.
 *
 * @package CustomBuilder\Widgets\Domain
 */
final class WidgetRegistry
{
    /**
     * @var array<string, WidgetDefinition>
     */
    private array $widgets = [];

    /**
     * Registers a widget definition.
     */
    public function register(WidgetDefinition $definition): void
    {
        $name = $definition->manifest()->name();

        if (isset($this->widgets[$name])) {
            throw DuplicateWidgetException::becauseNameAlreadyExists($name);
        }

        $this->widgets[$name] = $definition;
    }

    /**
     * Returns a widget definition by name.
     */
    public function get(string $name): ?WidgetDefinition
    {
        return $this->widgets[$name] ?? null;
    }

    /**
     * Checks if widget exists.
     */
    public function has(string $name): bool
    {
        return isset($this->widgets[$name]);
    }

    /**
     * Returns all registered widgets.
     *
     * @return array<string, WidgetDefinition>
     */
    public function all(): array
    {
        return $this->widgets;
    }

    /**
     * Clears registry (used for testing or re-init only).
     */
    public function clear(): void
    {
        $this->widgets = [];
    }
}