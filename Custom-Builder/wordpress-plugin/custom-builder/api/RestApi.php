<?php

namespace CustomBuilder\Api;

class RestApi {

    public function register() {
        add_action('rest_api_init', [$this, 'routes']);
    }

    public function routes() {

        (new SavePage())->register();
        (new LoadPage())->register();
        (new UpdatePage())->register();
        (new DeletePage())->register();
    }
}


<?php

namespace CustomBuilder\Api;

use CustomBuilder\Api\Controllers\PageController;

class RestApi {

    public function register() {

        add_action('rest_api_init', function () {

            (new PageController())->register_routes();
        });
    }
}