<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain;

/**
 * Immutable widget asset container.
 *
 * Holds resolved frontend dependencies for a widget.
 *
 * @package CustomBuilder\Widgets\Domain
 */
final readonly class WidgetAssets
{
    /**
     * @param array<int, string> $styles
     * @param array<int, string> $scripts
     * @param array<string, mixed> $inline
     */
    public function __construct(
        private array $styles = [],
        private array $scripts = [],
        private array $inline = [],
    ) {
    }

    /**
     * @return array<int, string>
     */
    public function styles(): array
    {
        return $this->styles;
    }

    /**
     * @return array<int, string>
     */
    public function scripts(): array
    {
        return $this->scripts;
    }

    /**
     * @return array<string, mixed>
     */
    public function inline(): array
    {
        return $this->inline;
    }

    public function isEmpty(): bool
    {
        return $this->styles === []
            && $this->scripts === []
            && $this->inline === [];
    }

    /**
     * Export assets for caching / debug.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'styles'  => $this->styles,
            'scripts' => $this->scripts,
            'inline'  => $this->inline,
        ];
    }
}