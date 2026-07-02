<?php

declare(strict_types=1);

namespace CustomBuilder\Frontend;

use CustomBuilder\Renderer\Renderer;

defined('ABSPATH') || exit;

final class Frontend
{
    /**
     * Initialize frontend hooks.
     */
    public function init(): void
    {
        add_filter(
            'the_content',
            [$this, 'render'],
            20
        );
    }

    /**
     * Render builder content.
     */
    public function render(string $content): string
    {
        if (
            ! is_singular() ||
            ! in_the_loop() ||
            ! is_main_query()
        ) {
            return $content;
        }

        $postId = get_the_ID();

        if (! is_int($postId) || $postId <= 0) {
            return $content;
        }

        $json = get_post_meta(
            $postId,
            '_cb_builder_data',
            true
        );

        if (! is_string($json) || $json === '') {
            return $content;
        }

        try {
            $data = json_decode(
                $json,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (\JsonException) {
            return $content;
        }

        if (! is_array($data)) {
            return $content;
        }

        $renderer = new Renderer();

        return $renderer->render($data);
    }
}