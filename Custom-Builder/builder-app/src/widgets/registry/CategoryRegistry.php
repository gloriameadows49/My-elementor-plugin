<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Registry;

use Countable;
use CustomBuilder\Widgets\Domain\Category;
use CustomBuilder\Widgets\Domain\Exceptions\InvalidCategoryException;
use IteratorAggregate;
use Traversable;

use function uasort;

/**
 * Immutable category registry.
 *
 * Responsible only for storing and exposing Category
 * value objects.
 *
 * Responsibilities:
 *
 * - Register categories
 * - Prevent duplicate registrations
 * - Lookup by identifier
 * - Sorted iteration
 *
 * Responsibilities intentionally excluded:
 *
 * - Widget registration
 * - Widget discovery
 * - Rendering
 * - Asset loading
 * - Caching
 *
 * @implements IteratorAggregate<string, Category>
 *
 * @package CustomBuilder\Widgets\Registry
 */
final class CategoryRegistry implements IteratorAggregate, Countable
{
    /**
     * @var array<string, Category>
     */
    private array $categories = [];

    /**
     * Registers a category.
     *
     * @throws InvalidCategoryException
     */
    public function register(Category $category): void
    {
        $id = $category->id();

        if (isset($this->categories[$id])) {
            throw InvalidCategoryException::duplicateId($id);
        }

        $this->categories[$id] = $category;

        $this->sort();
    }

    /**
     * Returns true when the category exists.
     */
    public function has(string $id): bool
    {
        return isset($this->categories[$id]);
    }

    /**
     * Returns a category or null.
     */
    public function get(string $id): ?Category
    {
        return $this->categories[$id] ?? null;
    }

    /**
     * Returns all registered categories.
     *
     * Returned in display order.
     *
     * @return array<string, Category>
     */
    public function all(): array
    {
        return $this->categories;
    }

    /**
     * Returns only visible categories.
     *
     * @return array<string, Category>
     */
    public function visible(): array
    {
        $visible = [];

        foreach ($this->categories as $id => $category) {
            if ($category->visible()) {
                $visible[$id] = $category;
            }
        }

        return $visible;
    }

    /**
     * Number of registered categories.
     */
    public function count(): int
    {
        return \count($this->categories);
    }

    /**
     * Iterator support.
     *
     * @return Traversable<string, Category>
     */
    public function getIterator(): Traversable
    {
        yield from $this->categories;
    }

    /**
     * Removes every registered category.
     *
     * Intended only for testing or controlled
     * application re-bootstrap.
     */
    public function clear(): void
    {
        $this->categories = [];
    }

    /**
     * Sort categories by display order and title.
     */
    private function sort(): void
    {
        uasort(
            $this->categories,
            static function (Category $left, Category $right): int {
                if ($left->sortOrder() === $right->sortOrder()) {
                    return strcasecmp(
                        $left->title(),
                        $right->title(),
                    );
                }

                return $left->sortOrder() <=> $right->sortOrder();
            }
        );
    }
}