<?php

namespace CustomBuilder\Admin;

class Admin {

    public function init() {
        add_action('admin_menu', [$this, 'menu']);
    }

    public function menu() {

        add_menu_page(
            'Custom Builder',
            'Builder',
            'edit_cb_pages',
            'custom-builder',
            [$this, 'render'],
            'dashicons-layout'
        );
    }

    public function render() {
        include plugin_dir_path(__FILE__) . 'views/builder.php';
    }
}