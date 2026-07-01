<?php

namespace CustomBuilder\Api;

use CustomBuilder\Api\Validators\PageValidator;
use CustomBuilder\Api\Sanitizers\PageSanitizer;

class UpdatePage {

    public function register() {

        register_rest_route('custom-builder/v1', '/update-page', [
            'methods'  => 'POST',
            'callback' => [$this, 'handle'],
            'permission_callback' => [$this, 'permission']
        ]);
    }

    public function permission() {
        return current_user_can('edit_cb_pages');
    }

    public function handle($request) {

        $params = $request->get_json_params();

        $post_id = intval($params['post_id']);

        $data = $params['data'] ?? [];

        if (!PageValidator::validate($data)) {
            return new \WP_Error('invalid_data', 'Invalid data', ['status' => 400]);
        }

        $clean = PageSanitizer::sanitize($data);

        update_post_meta($post_id, '_cb_builder_data', wp_json_encode($clean));

        return rest_ensure_response([
            'success' => true,
            'message' => 'Updated successfully'
        ]);
    }
}