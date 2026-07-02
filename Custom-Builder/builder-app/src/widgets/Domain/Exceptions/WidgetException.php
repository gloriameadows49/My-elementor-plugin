<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Domain\Exceptions;

use RuntimeException;
use Throwable;

/**
 * Base exception for the Widget Domain.
 *
 * All widget-related domain exceptions must extend this class.
 *
 * Keeping a dedicated base exception provides:
 *
 * - Consistent exception hierarchy
 * - Easier exception handling
 * - Future logging integration
 * - Better API error mapping
 * - Clear separation from infrastructure exceptions
 *
 * This exception intentionally contains no business logic.
 *
 * @package CustomBuilder\Widgets\Domain\Exceptions
 */
class WidgetException extends RuntimeException
{
    /**
     * Create a new widget domain exception.
     *
     * @param string          $message  Human-readable exception message.
     * @param int             $code     Internal exception code.
     * @param Throwable|null  $previous Previous exception.
     */
    public function __construct(
        string $message = 'A widget domain exception has occurred.',
        int $code = 0,
        ?Throwable $previous = null,
    ) {
        parent::__construct(
            message: $message,
            code: $code,
            previous: $previous,
        );
    }
}