<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain\Exceptions;

use Throwable;

use function sprintf;

/**
 * Exception thrown during widget discovery.
 *
 * This exception represents failures while discovering,
 * validating or loading widget classes from one or more
 * discovery sources.
 *
 * Discovery failures are considered infrastructure/domain
 * integration errors rather than runtime rendering errors.
 *
 * This exception is intended for use by:
 *
 * - WidgetDiscovery
 * - ManifestGenerator
 * - WidgetFactory
 * - WidgetServiceProvider
 *
 * @package CustomBuilder\Widgets\Domain\Exceptions
 */
final class WidgetDiscoveryException extends WidgetException
{
    /**
     * Widget class does not exist.
     */
    public static function classNotFound(
        string $className,
    ): self {
        return new self(
            sprintf(
                'Widget class "%s" could not be found.',
                $className,
            ),
        );
    }

    /**
     * Widget class does not implement the required contract.
     */
    public static function invalidWidgetClass(
        string $className,
        string $expectedInterface,
    ): self {
        return new self(
            sprintf(
                'Widget class "%1$s" must implement "%2$s".',
                $className,
                $expectedInterface,
            ),
        );
    }

    /**
     * Widget class cannot be instantiated.
     */
    public static function notInstantiable(
        string $className,
    ): self {
        return new self(
            sprintf(
                'Widget class "%s" is not instantiable.',
                $className,
            ),
        );
    }

    /**
     * Widget discovery directory does not exist.
     */
    public static function directoryNotFound(
        string $directory,
    ): self {
        return new self(
            sprintf(
                'Widget discovery directory "%s" does not exist.',
                $directory,
            ),
        );
    }

    /**
     * Widget discovery directory is not readable.
     */
    public static function directoryNotReadable(
        string $directory,
    ): self {
        return new self(
            sprintf(
                'Widget discovery directory "%s" is not readable.',
                $directory,
            ),
        );
    }

    /**
     * Invalid widget file encountered during discovery.
     */
    public static function invalidWidgetFile(
        string $file,
    ): self {
        return new self(
            sprintf(
                'The widget file "%s" is invalid.',
                $file,
            ),
        );
    }

    /**
     * Duplicate widget discovered.
     */
    public static function duplicateWidget(
        string $widgetName,
    ): self {
        return new self(
            sprintf(
                'Multiple widget implementations were discovered for "%s".',
                $widgetName,
            ),
        );
    }

    /**
     * Widget manifest could not be generated.
     */
    public static function manifestGenerationFailed(
        string $widgetClass,
        ?Throwable $previous = null,
    ): self {
        return new self(
            sprintf(
                'Failed to generate manifest for widget "%s".',
                $widgetClass,
            ),
            previous: $previous,
        );
    }

    /**
     * Widget registration failed.
     */
    public static function registrationFailed(
        string $widgetName,
        ?Throwable $previous = null,
    ): self {
        return new self(
            sprintf(
                'Failed to register widget "%s".',
                $widgetName,
            ),
            previous: $previous,
        );
    }

    /**
     * Generic discovery failure.
     */
    public static function discoveryFailed(
        string $reason,
        ?Throwable $previous = null,
    ): self {
        return new self(
            sprintf(
                'Widget discovery failed: %s',
                $reason,
            ),
            previous: $previous,
        );
    }
}