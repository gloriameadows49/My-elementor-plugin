<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain;

/**
 * Immutable rendering context.
 *
 * Carries runtime information required by the renderer.
 * This object intentionally contains no rendering logic.
 *
 * @package CustomBuilder\Widgets\Domain
 */
final readonly class RenderContext
{
    /**
     * @param array<string,mixed> $environment
     * @param array<string,mixed> $designTokens
     * @param array<string,mixed> $breakpoints
     */
    public function __construct(
        private int $postId,
        private bool $preview,
        private array $environment = [],
        private array $designTokens = [],
        private array $breakpoints = [],
    ) {
    }

    /**
     * Returns current post ID.
     */
    public function postId(): int
    {
        return $this->postId;
    }

    /**
     * Returns preview state.
     */
    public function isPreview(): bool
    {
        return $this->preview;
    }

    /**
     * Returns environment variables.
     *
     * @return array<string,mixed>
     */
    public function environment(): array
    {
        return $this->environment;
    }

    /**
     * Returns design tokens.
     *
     * @return array<string,mixed>
     */
    public function designTokens(): array
    {
        return $this->designTokens;
    }

    /**
     * Returns responsive breakpoints.
     *
     * @return array<string,mixed>
     */
    public function breakpoints(): array
    {
        return $this->breakpoints;
    }
}