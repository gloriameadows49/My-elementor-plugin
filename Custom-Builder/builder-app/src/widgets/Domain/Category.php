<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain;

use CustomBuilder\Widgets\Domain\Exceptions\InvalidCategoryException;

use function preg_match;
use function trim;

/**
 * Immutable Widget Category Value Object.
 *
 * Represents a logical widget grouping within the builder.
 *
 * This object contains only category metadata and is completely
 * immutable, making it safe for:
 *
 * - Runtime caching
 * - Registry storage
 * - Dependency Injection
 * - Concurrent usage
 * - Future serialization
 *
 * This class intentionally contains no business logic.
 *
 * @package CustomBuilder\Widgets\Domain
 */
final readonly class Category
{
    public function __construct(
        private string $id,
        private string $title,
        private string $icon,
        private int $sortOrder = 100,
        private bool $visible = true,
    ) {
        $this->validate();
    }

    /**
     * Unique category identifier.
     */
    public function id(): string
    {
        return $this->id;
    }

    /**
     * Display title.
     */
    public function title(): string
    {
        return $this->title;
    }

    /**
     * Icon identifier.
     *
     * The presentation layer decides how this identifier
     * should be resolved (Lucide, SVG, Dashicons, etc.).
     */
    public function icon(): string
    {
        return $this->icon;
    }

    /**
     * Determines ordering inside the editor.
     */
    public function sortOrder(): int
    {
        return $this->sortOrder;
    }

    /**
     * Indicates whether this category should be displayed.
     */
    public function visible(): bool
    {
        return $this->visible;
    }

    /**
     * Compares two category objects.
     */
    public function equals(Category $category): bool
    {
        return $this->id === $category->id();
    }

    /**
     * Export immutable data.
     *
     * @return array{
     *     id:string,
     *     title:string,
     *     icon:string,
     *     sortOrder:int,
     *     visible:bool
     * }
     */
    public function toArray(): array
    {
        return [
            'id'        => $this->id,
            'title'     => $this->title,
            'icon'      => $this->icon,
            'sortOrder' => $this->sortOrder,
            'visible'   => $this->visible,
        ];
    }

    /**
     * Validates all object invariants.
     */
    private function validate(): void
    {
        $id = trim($this->id);

        if ($id === '') {
            throw InvalidCategoryException::emptyField('id');
        }

        if (! preg_match('/^[a-z0-9_-]+$/', $id)) {
            throw InvalidCategoryException::invalidIdentifier($id);
        }

        if (trim($this->title) === '') {
            throw InvalidCategoryException::emptyField('title');
        }

        if (trim($this->icon) === '') {
            throw InvalidCategoryException::emptyField('icon');
        }

        if ($this->sortOrder < 0) {
            throw InvalidCategoryException::invalidSortOrder(
                $this->sortOrder,
            );
        }
    }
}