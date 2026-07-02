<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain\Exceptions;

use Throwable;

use function sprintf;

/**
 * Exception thrown when a Category violates
 * the Widget Domain contract.
 *
 * This exception is exclusively responsible for
 * Category validation failures and must not be
 * reused for Manifest, Discovery or Registry
 * related errors.
 *
 * Typical use cases:
 *
 * - Invalid category identifier
 * - Empty title
 * - Empty icon
 * - Invalid sort order
 * - Duplicate category registration
 * - Invalid category configuration
 *
 * @package CustomBuilder\Widgets\Domain\Exceptions
 */
final class InvalidCategoryException extends WidgetException
{
    /**
     * Category field is missing.
     */
    public static function missingField(
        string $field,
    ): self {
        return new self(
            sprintf(
                'Category field "%s" is required.',
                $field,
            ),
        );
    }

    /**
     * Category field is empty.
     */
    public static function emptyField(
        string $field,
    ): self {
        return new self(
            sprintf(
                'Category field "%s" cannot be empty.',
                $field,
            ),
        );
    }

    /**
     * Category field contains an invalid value.
     */
    public static function invalidField(
        string $field,
        string $reason,
    ): self {
        return new self(
            sprintf(
                'Invalid value for category field "%1$s": %2$s',
                $field,
                $reason,
            ),
        );
    }

    /**
     * Category identifier already exists.
     */
    public static function duplicateId(
        string $id,
    ): self {
        return new self(
            sprintf(
                'Category "%s" has already been registered.',
                $id,
            ),
        );
    }

    /**
     * Category does not exist.
     */
    public static function notFound(
        string $id,
    ): self {
        return new self(
            sprintf(
                'Category "%s" is not registered.',
                $id,
            ),
        );
    }

    /**
     * Invalid category identifier.
     */
    public static function invalidIdentifier(
        string $id,
    ): self {
        return new self(
            sprintf(
                'Category identifier "%s" is invalid. Only lowercase letters, numbers, hyphens and underscores are allowed.',
                $id,
            ),
        );
    }

    /**
     * Invalid sort order.
     */
    public static function invalidSortOrder(
        int $sortOrder,
    ): self {
        return new self(
            sprintf(
                'Category sort order "%d" is invalid. The value must be greater than or equal to zero.',
                $sortOrder,
            ),
        );
    }

    /**
     * Generic custom exception.
     */
    public static function custom(
        string $message,
        ?Throwable $previous = null,
    ): self {
        return new self(
            message: $message,
            previous: $previous,
        );
    }
}