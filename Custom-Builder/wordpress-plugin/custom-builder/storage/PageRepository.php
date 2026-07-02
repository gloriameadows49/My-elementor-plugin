<?php

declare(strict_types=1);

namespace CustomBuilder\Storage;

use JsonException;

defined('ABSPATH') || exit;

final class PageRepository
{
    public const META_KEY = '_cb_builder_data';

    /**
     * Save builder data.
     */
    public function save(int $postId, array $data): bool
    {
        try {
            $json = wp_json_encode(
                $data,
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES |
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException) {
            return false;
        }

        if (! is_string($json) || $json === '') {
            return false;
        }

        return update_post_meta(
            $postId,
            self::META_KEY,
            $json
        ) !== false;
    }

    /**
     * Load builder data.
     */
    public function load(int $postId): ?array
    {
        $json = get_post_meta(
            $postId,
            self::META_KEY,
            true
        );

        if (! is_string($json) || $json === '') {
            return null;
        }

        try {
            $data = json_decode(
                $json,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException) {
            return null;
        }

        return is_array($data) ? $data : null;
    }

    /**
     * Delete builder data.
     */
    public function delete(int $postId): bool
    {
        return delete_post_meta(
            $postId,
            self::META_KEY
        );
    }

    /**
     * Check if builder data exists.
     */
    public function exists(int $postId): bool
    {
        return metadata_exists(
            'post',
            $postId,
            self::META_KEY
        );
    }
}