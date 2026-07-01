<?php

namespace CustomBuilder\Frontend;

use CustomBuilder\Widgets\WidgetRegistry;

class Renderer {

    public function render($json) {

        $data = json_decode($json, true);

        if (!is_array($data)) return '';

        return $this->render_nodes($data['widgets'] ?? []);
    }

    private function render_nodes($nodes) {

        $html = '';

        foreach ($nodes as $node) {

            $type = $node['type'] ?? '';
            $settings = $node['settings'] ?? [];

            $html .= WidgetRegistry::render($type, $settings);
        }

        return $html;
    }



<?php

class Renderer {

    public function render(int $post_id): string {

        $tree_json = get_post_meta($post_id, '_builder_tree', true);

        if (empty($tree_json)) {
            return '';
        }

        $tree = json_decode($tree_json, true);

        if (!is_array($tree)) {
            return '';
        }

        // Cache key
        $cache_key = 'builder_assets_' . $post_id;
        $cached = get_transient($cache_key);

        if ($cached) {
            $this->enqueue($cached);
            return $this->render_tree($tree);
        }

        $builder = new AssetBuilder(
            new TreeScanner(),
            new WidgetResolver(),
            new AssetRegistry()
        );

        $assets = $builder->build($tree);

        set_transient($cache_key, $assets, HOUR_IN_SECONDS);

        $this->enqueue($assets);

        return $this->render_tree($tree);
    }

    private function enqueue(AssetRegistry $assets): void {

        foreach ($assets->get_css() as $asset) {
            wp_enqueue_style(
                'builder-' . md5($asset['src']),
                $asset['src'],
                [],
                BUILDER_VERSION
            );
        }

        foreach ($assets->get_js() as $asset) {
            wp_enqueue_script(
                'builder-' . md5($asset['src']),
                $asset['src'],
                [],
                BUILDER_VERSION,
                true
            );
        }
    }

    private function render_tree(array $tree): string {
        return ''; // existing renderer logic stays unchanged
    }
}