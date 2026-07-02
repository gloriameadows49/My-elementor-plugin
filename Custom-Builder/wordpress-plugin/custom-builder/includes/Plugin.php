<?php

declare(strict_types=1);

namespace CustomBuilder\Includes;

use CustomBuilder\Admin\Admin;
use CustomBuilder\Api\RestApi;
use CustomBuilder\Frontend\Frontend;

defined('ABSPATH') || exit;

final class Plugin
{
    public function init(): void
    {
        $this->loadModules();
    }

    private function loadModules(): void
    {
        (new Admin())->init();
        (new Frontend())->init();
        (new RestApi())->register();
    }

    public function activate(): void
    {
        Capabilities::register();
    }

    public function deactivate(): void
{
    Capabilities::unregister();
}
}