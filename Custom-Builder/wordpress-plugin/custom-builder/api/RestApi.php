<?php

declare(strict_types=1);

namespace CustomBuilder\Api;

use CustomBuilder\Api\Controllers\PageController;

defined('ABSPATH') || exit;

final class RestApi
{
    /**
     * Register REST API.
     */
    public function register(): void
    {
        add_action(
            'rest_api_init',
            [$this, 'registerRoutes']
        );
    }

    /**
     * Register all REST routes.
     */
    public function registerRoutes(): void
    {
        (new PageController())->registerRoutes();
    }
}