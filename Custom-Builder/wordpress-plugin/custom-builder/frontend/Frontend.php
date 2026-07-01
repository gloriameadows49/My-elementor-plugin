<?php

namespace CustomBuilder\Frontend;

class Frontend {

    public function init() {
        add_filter('the_content', [$this, 'render']);
    }

    public function render($content) {

        if (!is_singular()) return $content;

        $data = get_post_meta(get_the_ID(), '_cb_builder_data', true);

        if (!$data) return $content;

        return $this->render_json(json_decode($data, true));
    }

    private function render_json($data) {

        if (!is_array($data)) return '';

        $html = '';

        foreach ($data['widgets'] ?? [] as $widget) {

            $html .= '<div class="cb-widget cb-' . esc_attr($widget['type']) . '">';
            $html .= esc_html($widget['settings']['text'] ?? '');
            $html .= '</div>';
        }

        return $html;
    }
}