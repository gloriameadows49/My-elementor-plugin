<?php

declare(strict_types=1);

namespace CustomBuilder\Widgets\Contracts;

use CustomBuilder\Widgets\Domain\ControlCollection;
use CustomBuilder\Widgets\Domain\WidgetAssets;
use CustomBuilder\Widgets\Domain\WidgetManifest;
use CustomBuilder\Widgets\Domain\WidgetSchema;
use CustomBuilder\Widgets\Domain\WidgetSupport;

/**
 * Core widget contract.
 *
 * A widget is responsible only for exposing its immutable
 * metadata and configuration.
 *
 * This contract intentionally contains no rendering logic,
 * discovery logic, registration logic or business rules.
 *
 * A WidgetDefinition is later composed from the immutable
 * value objects returned by this interface.
 *
 * @package CustomBuilder\Widgets\Contracts
 */
interface WidgetInterface
{
    /**
     * Returns immutable widget metadata.
     */
    public function getManifest(): WidgetManifest;

    /**
     * Returns immutable widget schema.
     */
    public function getSchema(): WidgetSchema;

    /**
     * Returns immutable control collection.
     */
    public function getControls(): ControlCollection;

    /**
     * Returns immutable asset definition.
     */
    public function getAssets(): WidgetAssets;

    /**
     * Returns immutable widget capability flags.
     *
     * These capabilities describe runtime behaviour such as:
     *
     * - Child support
     * - Responsive controls
     * - Dynamic tags
     * - Custom CSS
     * - Custom JavaScript
     * - Visibility conditions
     * - Animations
     *
     * The returned object must always be immutable.
     */
    public function getSupport(): WidgetSupport;
}