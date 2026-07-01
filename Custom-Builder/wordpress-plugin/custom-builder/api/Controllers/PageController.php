<?php

namespace CustomBuilder\Api\Controllers;

use CustomBuilder\Storage\PageRepository;
use CustomBuilder\Schema\SchemaValidator;
use CustomBuilder\Schema\VersionManager;

class PageController {

    private $repo;

    public function __construct() {
        $this->repo = new PageRepository();
    }

    public function register_routes() {

        register_rest_route('custom-builder/v1', '/page', [
            [
                'methods'  => 'POST',
                'callback' => [$this, 'save'],
                'permission_callback' => [$this, 'permission']
            ],
            [
                'methods'  => 'GET',
                'callback' => [$this, 'load'],
                'permission_callback' => [$this, 'permission']
            ]
        ]);
    }

    public function permission() {
        return current_user_can('edit_cb_pages');
    }

    public function save($request) {

        $nonce = $request->get_header('x-wp-nonce');

        if (!wp_verify_nonce($nonce, 'wp_rest')) {
            return new \WP_Error('invalid_nonce', 'Invalid nonce', ['status' => 403]);
        }

        $params = $request->get_json_params();

        if (!SchemaValidator::validate($params['data'])) {
            return new \WP_Error('invalid_schema', 'Invalid schema', ['status' => 400]);
        }

        $data = VersionManager::upgrade($params['data']);

        $this->repo->save($params['post_id'], $data);

        return rest_ensure_response([
            'success' => true
        ]);
    }

    public function load($request) {

        $post_id = intval($request->get_param('post_id'));

        $data = $this->repo->load($post_id);

        if (!$data) {
            return rest_ensure_response([
                'success' => false,
                'data' => null
            ]);
        }

        $data = VersionManager::upgrade($data);

        return rest_ensure_response([
            'success' => true,
            'data' => $data
        ]);
    }
}