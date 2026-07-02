<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Contracts;

use CustomBuilder\Widgets\Domain\WidgetSchema;

/**
 * Provides widget schema definition.
 *
 * @package CustomBuilder\Widgets\Contracts
 */
interface SchemaAwareInterface
{
    /**
     * Returns widget schema.
     */
    public function getSchema(): WidgetSchema;
}