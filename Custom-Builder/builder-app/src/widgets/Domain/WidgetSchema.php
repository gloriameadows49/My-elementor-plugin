<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain;

use InvalidArgumentException;

/**
 * Immutable widget schema definition.
 *
 * Schema is a pure data contract used by validation layer.
 *
 * @package CustomBuilder\Widgets\Domain
 */
final readonly class WidgetSchema
{
    /**
     * @param array<string, mixed> $definition
     */
    public function __construct(
        private int $version,
        private array $definition,
    ) {
        $this->validate();
    }

    public function version(): int
    {
        return $this->version;
    }

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return $this->definition;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->definition);
    }

    /**
     * @return mixed
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->definition[$key] ?? $default;
    }

    /**
     * Export schema.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'version'    => $this->version,
            'definition' => $this->definition,
        ];
    }

    /**
     * Strict validation at construction time.
     */
    private function validate(): void
    {
        if ($this->version < 1) {
            throw new InvalidArgumentException('Schema version must be >= 1.');
        }

        if ($this->definition === []) {
            throw new InvalidArgumentException('Schema definition cannot be empty.');
        }

        if (! is_array($this->definition)) {
            throw new InvalidArgumentException('Schema definition must be an array.');
        }
    }
}