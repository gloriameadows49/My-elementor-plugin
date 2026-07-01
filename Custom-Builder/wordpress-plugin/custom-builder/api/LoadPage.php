<?php

namespace CustomBuilder\Api;

class LoadPage {

    public function register() {

        register_rest_route('custom-builder/v1', '/load-page', [
            'methods'  => 'GET',
            'callback' => [$this, 'handle'],
            'permission_callback' => [$this, 'permission']
        ]);
    }

    public function permission() {
        return current_user_can('edit_cb_pages');
    }

    public function handle($request) {

        $post_id = intval($request->get_param('post_id'));

        $data = get_post_meta($post_id, '_cb_builder_data', true);

        return rest_ensure_response([
            'success' => true,
            'data' => json_decode($data, true)
        ]);
    }
}