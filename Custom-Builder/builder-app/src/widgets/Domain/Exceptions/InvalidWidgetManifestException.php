<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain\Exceptions;

use Throwable;

use function sprintf;

/**
 * Exception thrown when a widget manifest violates
 * the domain contract.
 *
 * This exception is intended for use by:
 *
 * - Widget Discovery
 * - Manifest Generator
 * - Widget Factory
 * - Widget Service Provider
 *
 * It must not be used for user input validation.
 * Instead, it represents developer or package
 * configuration errors.
 *
 * @package CustomBuilder\Widgets\Domain\Exceptions
 */
final class InvalidWidgetManifestException extends WidgetException
{
    /**
     * Creates an exception for a missing required field.
     */
    public static function missingField(
        string $field,
    ): self {
        return new self(
            sprintf(
                'Widget manifest is missing the required "%s" field.',
                $field,
            ),
        );
    }

    /**
     * Creates an exception for an empty required field.
     */
    public static function emptyField(
        string $field,
    ): self {
        return new self(
            sprintf(
                'Widget manifest field "%s" cannot be empty.',
                $field,
            ),
        );
    }

    /**
     * Creates an exception for an invalid field value.
     */
    public static function invalidField(
        string $field,
        string $reason,
    ): self {
        return new self(
            sprintf(
                'Invalid value for manifest field "%s": %s',
                $field,
                $reason,
            ),
        );
    }

    /**
     * Creates an exception for an invalid widget name.
     */
    public static function invalidWidgetName(
        string $name,
    ): self {
        return new self(
            sprintf(
                'The widget name "%s" is invalid. Widget names must contain only lowercase letters, numbers, hyphens, and underscores.',
                $name,
            ),
        );
    }

    /**
     * Creates an exception for an unsupported schema version.
     */
    public static function unsupportedSchemaVersion(
        int $version,
    ): self {
        return new self(
            sprintf(
                'Schema version "%d" is not supported.',
                $version,
            ),
        );
    }

    /**
     * Creates an exception for an invalid widget category.
     */
    public static function invalidCategory(
        string $category,
    ): self {
        return new self(
            sprintf(
                'The widget category "%s" is not registered.',
                $category,
            ),
        );
    }

    /**
     * Creates an exception for duplicate widget names
     * discovered during manifest generation.
     */
    public static function duplicateWidget(
        string $widgetName,
    ): self {
        return new self(
            sprintf(
                'Duplicate widget manifest detected for "%s".',
                $widgetName,
            ),
        );
    }

    /**
     * Creates a custom manifest exception.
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