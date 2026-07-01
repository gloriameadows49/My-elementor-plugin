<?php

namespace CustomBuilder\Includes;

use CustomBuilder\Includes\Capabilities;

class Plugin {

    public function init() {

        Autoloader::register();

        register_activation_hook(__FILE__, [$this, 'activate']);

        $this->load_modules();
    }

    public function activate() {

        Capabilities::register();
    }

    private function load_modules() {

        (new \CustomBuilder\Admin\Admin())->init();
        (new \CustomBuilder\Frontend\Frontend())->init();
        (new \CustomBuilder\Api\RestApi())->register();
    }
}