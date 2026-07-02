<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain;

/**
 * Immutable widget capability flags.
 *
 * Defines runtime behavior capabilities of a widget.
 *
 * @package CustomBuilder\Widgets\Domain
 */
final readonly class WidgetSupport
{
    public function __construct(
        private bool $children = false,
        private bool $responsive = true,
        private bool $dynamicTags = false,
        private bool $customCss = true,
        private bool $customJs = false,
        private bool $visibilityConditions = false,
        private bool $animations = false,
    ) {
    }

    public function children(): bool
    {
        return $this->children;
    }

    public function responsive(): bool
    {
        return $this->responsive;
    }

    public function dynamicTags(): bool
    {
        return $this->dynamicTags;
    }

    public function customCss(): bool
    {
        return $this->customCss;
    }

    public function customJs(): bool
    {
        return $this->customJs;
    }

    public function visibilityConditions(): bool
    {
        return $this->visibilityConditions;
    }

    public function animations(): bool
    {
        return $this->animations;
    }

    /**
     * Export support flags.
     *
     * @return array<string,bool>
     */
    public function toArray(): array
    {
        return [
            'children'              => $this->children,
            'responsive'            => $this->responsive,
            'dynamicTags'           => $this->dynamicTags,
            'customCss'             => $this->customCss,
            'customJs'              => $this->customJs,
            'visibilityConditions'  => $this->visibilityConditions,
            'animations'            => $this->animations,
        ];
    }
}