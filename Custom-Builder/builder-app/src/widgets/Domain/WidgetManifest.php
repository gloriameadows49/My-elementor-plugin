<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain;

use InvalidArgumentException;

/**
 * Immutable widget manifest.
 *
 * Contains only widget metadata.
 *
 * @package CustomBuilder\Widgets\Domain
 */
final readonly class WidgetManifest
{
    /**
     * @param array<int,string> $keywords
     */
    public function __construct(
        private string $name,
        private string $title,
        private string $icon,
        private string $category,
        private string $version,
        private int $schemaVersion,
        private array $keywords = [],
        private bool $supportsChildren = false,
        private bool $isContainer = false,
    ) {
        $this->validate();
    }

    public function name(): string
    {
        return $this->name;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function icon(): string
    {
        return $this->icon;
    }

    public function category(): string
    {
        return $this->category;
    }

    public function version(): string
    {
        return $this->version;
    }

    public function schemaVersion(): int
    {
        return $this->schemaVersion;
    }

    /**
     * @return array<int,string>
     */
    public function keywords(): array
    {
        return $this->keywords;
    }

    public function supportsChildren(): bool
    {
        return $this->supportsChildren;
    }

    public function isContainer(): bool
    {
        return $this->isContainer;
    }

    /**
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        return [
            'name'              => $this->name,
            'title'             => $this->title,
            'icon'              => $this->icon,
            'category'          => $this->category,
            'version'           => $this->version,
            'schemaVersion'     => $this->schemaVersion,
            'keywords'          => $this->keywords,
            'supportsChildren'  => $this->supportsChildren,
            'isContainer'       => $this->isContainer,
        ];
    }

    private function validate(): void
    {
        if ($this->name === '') {
            throw new InvalidArgumentException('Widget name cannot be empty.');
        }

        if (! preg_match('/^[a-z0-9\-_]+$/', $this->name)) {
            throw new InvalidArgumentException(
                'Widget name contains invalid characters.'
            );
        }

        if ($this->title === '') {
            throw new InvalidArgumentException('Widget title cannot be empty.');
        }

        if ($this->version === '') {
            throw new InvalidArgumentException('Widget version cannot be empty.');
        }

        if ($this->schemaVersion < 1) {
            throw new InvalidArgumentException(
                'Schema version must be greater than zero.'
            );
        }
    }
}