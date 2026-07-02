<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Contracts;

use CustomBuilder\Widgets\Domain\WidgetAssets;

/**
 * Defines widget frontend asset requirements.
 *
 * @package CustomBuilder\Widgets\Contracts
 */
interface AssetAwareInterface
{
    /**
     * Returns widget assets.
     */
    public function getAssets(): WidgetAssets;
}