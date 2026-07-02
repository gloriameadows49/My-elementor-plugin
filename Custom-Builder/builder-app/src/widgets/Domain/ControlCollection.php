<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain;

use ArrayIterator;
use Countable;
use IteratorAggregate;
use Traversable;

/**
 * Immutable collection of widget controls.
 *
 * Controls are schema-driven UI definitions.
 *
 * @implements IteratorAggregate<int, array<string, mixed>>
 *
 * @package CustomBuilder\Widgets\Domain
 */
final class ControlCollection implements IteratorAggregate, Countable
{
    /**
     * @param array<int, array<string, mixed>> $controls
     */
    public function __construct(
        private array $controls = [],
    ) {
        $this->validate();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(): array
    {
        return $this->controls;
    }

    public function count(): int
    {
        return count($this->controls);
    }

    public function isEmpty(): bool
    {
        return $this->controls === [];
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->controls);
    }

    /**
     * Export collection.
     *
     * @return array<int, array<string, mixed>>
     */
    public function toArray(): array
    {
        return $this->controls;
    }

    /**
     * Basic structural validation.
     */
    private function validate(): void
    {
        foreach ($this->controls as $control) {
            if (! is_array($control)) {
                throw new \InvalidArgumentException('Control must be an array.');
            }

            if (! isset($control['type'])) {
                throw new \InvalidArgumentException('Control missing required "type" key.');
            }

            if (! is_string($control['type']) || $control['type'] === '') {
                throw new \InvalidArgumentException('Control "type" must be a non-empty string.');
            }
        }
    }
}