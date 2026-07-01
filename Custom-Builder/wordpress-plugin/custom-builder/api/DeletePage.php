<?php

namespace CustomBuilder\Api;

class DeletePage {

    public function register() {

        register_rest_route('custom-builder/v1', '/delete-page', [
            'methods'  => 'POST',
            'callback' => [$this, 'handle'],
            'permission_callback' => [$this, 'permission']
        ]);
    }

    public function permission() {
        return current_user_can('edit_cb_pages');
    }

    public function handle($request) {

        $post_id = intval($request->get_param('post_id'));

        delete_post_meta($post_id, '_cb_builder_data');

        return rest_ensure_response([
            'success' => true,
            'message' => 'Deleted successfully'
        ]);
    }
}