<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain\Exceptions;

use CustomBuilder\Widgets\Domain\WidgetDefinition;
use Throwable;

use function sprintf;

/**
 * Thrown when attempting to register a widget whose
 * unique name has already been registered.
 *
 * This is a domain-level exception and must only be used
 * by the Widget Domain. Infrastructure layers should
 * translate this exception where appropriate instead of
 * exposing it directly.
 *
 * @package CustomBuilder\Widgets\Domain\Exceptions
 */
final class DuplicateWidgetException extends WidgetException
{
    /**
     * Creates an exception for a duplicate widget name.
     *
     * @param string $widgetName Unique widget identifier.
     */
    public static function becauseNameAlreadyExists(
        string $widgetName,
    ): self {
        return new self(
            message: sprintf(
                'A widget with the name "%s" has already been registered.',
                $widgetName,
            ),
        );
    }

    /**
     * Creates an exception from an existing widget definition.
     */
    public static function becauseDefinitionAlreadyRegistered(
        WidgetDefinition $definition,
    ): self {
        return self::becauseNameAlreadyExists(
            $definition
                ->manifest()
                ->name(),
        );
    }

    /**
     * Creates a custom duplicate widget exception.
     *
     * Useful for future discovery implementations where
     * duplicate definitions may originate from multiple
     * sources (plugin, theme, marketplace package, etc.).
     */
    public static function withMessage(
        string $message,
        ?Throwable $previous = null,
    ): self {
        return new self(
            message: $message,
            previous: $previous,
        );
    }
}