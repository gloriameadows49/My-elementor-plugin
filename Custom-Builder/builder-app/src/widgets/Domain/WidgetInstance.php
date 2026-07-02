<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain;

use InvalidArgumentException;

/**
 * Immutable widget instance.
 *
 * Represents a widget placed inside a page tree.
 *
 * @package CustomBuilder\Widgets\Domain
 */
final readonly class WidgetInstance
{
    /**
     * @param array<string,mixed> $settings
     * @param array<int,WidgetInstance> $children
     */
    public function __construct(
        private string $id,
        private string $widgetName,
        private array $settings = [],
        private array $children = [],
    ) {
        $this->validate();
    }

    public function id(): string
    {
        return $this->id;
    }

    public function widgetName(): string
    {
        return $this->widgetName;
    }

    /**
     * @return array<string,mixed>
     */
    public function settings(): array
    {
        return $this->settings;
    }

    /**
     * @return array<int,WidgetInstance>
     */
    public function children(): array
    {
        return $this->children;
    }

    public function hasChildren(): bool
    {
        return $this->children !== [];
    }

    /**
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        return [
            'id'         => $this->id,
            'widgetName' => $this->widgetName,
            'settings'   => $this->settings,
            'children'   => array_map(
                static fn (WidgetInstance $child) => $child->toArray(),
                $this->children
            ),
        ];
    }

    private function validate(): void
    {
        if ($this->id === '') {
            throw new InvalidArgumentException('Widget instance ID cannot be empty.');
        }

        if (! preg_match('/^[a-zA-Z0-9\-_]+$/', $this->id)) {
            throw new InvalidArgumentException('Invalid widget instance ID format.');
        }

        if ($this->widgetName === '') {
            throw new InvalidArgumentException('Widget name cannot be empty.');
        }

        if (! preg_match('/^[a-z0-9\-_]+$/', $this->widgetName)) {
            throw new InvalidArgumentException('Invalid widget name format.');
        }
    }
}