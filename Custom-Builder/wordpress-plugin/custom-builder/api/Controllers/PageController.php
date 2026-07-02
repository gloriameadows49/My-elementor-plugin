<?php

declare(strict_types=1);

namespace CustomBuilder\Api\Controllers;

use CustomBuilder\Schema\SchemaValidator;
use CustomBuilder\Schema\VersionManager;
use CustomBuilder\Storage\PageRepository;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;

defined('ABSPATH') || exit;

final class PageController
{
    private PageRepository $repository;

    public function __construct()
    {
        $this->repository = new PageRepository();
    }

    /**
     * Register REST routes.
     */
    public function registerRoutes(): void
    {
        register_rest_route(
            CB_REST_NAMESPACE,
            '/page',
            [
                [
                    'methods'             => 'POST',
                    'callback'            => [$this, 'save'],
                    'permission_callback' => [$this, 'permission'],
                ],
                [
                    'methods'             => 'GET',
                    'callback'            => [$this, 'load'],
                    'permission_callback' => [$this, 'permission'],
                ],
            ]
        );
    }

    /**
     * Permission callback.
     */
    public function permission(): bool
    {
        return current_user_can('edit_cb_pages');
    }

    /**
     * Save page.
     */
    public function save(WP_REST_Request $request): WP_REST_Response|WP_Error
    {
        if (! $this->verifyNonce($request)) {
            return new WP_Error(
                'invalid_nonce',
                __('Invalid REST nonce.', 'custom-builder'),
                [
                    'status' => 403,
                ]
            );
        }

        $params = $request->get_json_params();

        $postId = absint($params['post_id'] ?? 0);

        if ($postId <= 0) {
            return new WP_Error(
                'invalid_post',
                __('Invalid post.', 'custom-builder'),
                [
                    'status' => 400,
                ]
            );
        }

        if (! $this->ownsPost($postId)) {
            return new WP_Error(
                'permission_denied',
                __('You are not allowed to edit this page.', 'custom-builder'),
                [
                    'status' => 403,
                ]
            );
        }

        $data = $params['data'] ?? [];

        if (! SchemaValidator::validate($data)) {
            return new WP_Error(
                'invalid_schema',
                __('Invalid builder schema.', 'custom-builder'),
                [
                    'status' => 400,
                ]
            );
        }

        $data = VersionManager::upgrade($data);

        $this->repository->save(
            $postId,
            $data
        );

        return new WP_REST_Response(
            [
                'success' => true,
            ],
            200
        );
    }

    /**
     * Load page.
     */
    public function load(WP_REST_Request $request): WP_REST_Response|WP_Error
    {
        if (! $this->verifyNonce($request)) {
            return new WP_Error(
                'invalid_nonce',
                __('Invalid REST nonce.', 'custom-builder'),
                [
                    'status' => 403,
                ]
            );
        }

        $postId = absint($request->get_param('post_id'));

        if ($postId <= 0) {
            return new WP_Error(
                'invalid_post',
                __('Invalid post.', 'custom-builder'),
                [
                    'status' => 400,
                ]
            );
        }

        if (! $this->ownsPost($postId)) {
            return new WP_Error(
                'permission_denied',
                __('You are not allowed to view this page.', 'custom-builder'),
                [
                    'status' => 403,
                ]
            );
        }

        $data = $this->repository->load($postId);

        if ($data === null) {
            return new WP_REST_Response(
                [
                    'success' => false,
                    'data'    => null,
                ],
                404
            );
        }

        $data = VersionManager::upgrade($data);

        return new WP_REST_Response(
            [
                'success' => true,
                'data'    => $data,
            ],
            200
        );
    }

    /**
     * Verify REST nonce.
     */
    private function verifyNonce(WP_REST_Request $request): bool
    {
        $nonce = (string) $request->get_header('X-WP-Nonce');

        return wp_verify_nonce($nonce, 'wp_rest') === 1;
    }

    /**
     * Verify post ownership.
     */
    private function ownsPost(int $postId): bool
    {
        $post = get_post($postId);

        if ($post === null) {
            return false;
        }

        return (int) $post->post_author === get_current_user_id();
    }
}