<?php

namespace CustomBuilder\Includes;

class Capabilities {

    public static function register() {

        add_role('cb_builder', 'Builder User', [
            'read' => true,
            'edit_cb_pages' => true,
            'delete_cb_pages' => true,
            'publish_cb_pages' => true
        ]);
    }
}