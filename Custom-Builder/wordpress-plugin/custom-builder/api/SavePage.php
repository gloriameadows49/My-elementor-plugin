<?php

namespace CustomBuilder\Api;

use CustomBuilder\Api\Validators\PageValidator;
use CustomBuilder\Api\Sanitizers\PageSanitizer;

class SavePage {

    public function register() {

        register_rest_route('custom-builder/v1', '/save-page', [
            'methods'  => 'POST',
            'callback' => [$this, 'handle'],
            'permission_callback' => [$this, 'permission']
        ]);
    }

    public function permission() {

        return current_user_can('edit_cb_pages');
    }

    public function handle($request) {

        $nonce = $request->get_header('x-wp-nonce');

        if (!wp_verify_nonce($nonce, 'wp_rest')) {
            return new \WP_Error('invalid_nonce', 'Invalid nonce', ['status' => 403]);
        }

        $params = $request->get_json_params();

        if (!PageValidator::validate($params['data'] ?? null)) {
            return new \WP_Error('invalid_data', 'Invalid page structure', ['status' => 400]);
        }

        $clean = PageSanitizer::sanitize($params['data']);

        $post_id = intval($params['post_id']);

        $clean['version'] = '1.0';

        update_post_meta(
            $post_id,
            '_cb_builder_data',
            wp_json_encode($clean)
        );

        return rest_ensure_response([
            'success' => true,
            'message' => 'Page saved successfully'
        ]);
    }
}