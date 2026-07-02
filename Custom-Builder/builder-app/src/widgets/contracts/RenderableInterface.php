<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Contracts;

use CustomBuilder\Widgets\Domain\RenderContext;
use CustomBuilder\Widgets\Domain\WidgetInstance;

/**
 * Responsible only for rendering widget output.
 *
 * No business logic, no state mutation.
 *
 * @package CustomBuilder\Widgets\Contracts
 */
interface RenderableInterface
{
    /**
     * Render widget HTML output.
     */
    public function render(
        WidgetInstance $instance,
        RenderContext $context
    ): string;
}