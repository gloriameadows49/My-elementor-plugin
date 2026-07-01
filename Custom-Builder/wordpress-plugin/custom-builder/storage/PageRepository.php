<?php

namespace CustomBuilder\Storage;

class PageRepository {

    const META_KEY = '_cb_builder_data';

    public function save($post_id, $data) {

        return update_post_meta(
            $post_id,
            self::META_KEY,
            wp_json_encode($data)
        );
    }

    public function load($post_id) {

        $data = get_post_meta($post_id, self::META_KEY, true);

        return $data ? json_decode($data, true) : null;
    }

    public function delete($post_id) {

        return delete_post_meta($post_id, self::META_KEY);
    }
}