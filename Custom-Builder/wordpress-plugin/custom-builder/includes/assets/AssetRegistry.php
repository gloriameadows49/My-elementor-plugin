<?php

class AssetRegistry {

    private array $css = [];
    private array $js = [];
    private array $hashes = [];

    /**
     * Register widget assets safely
     */
    public function register(array $assets): void {

        if (!is_array($assets)) {
            return;
        }

        $this->register_css($assets['css'] ?? []);
        $this->register_js($assets['js'] ?? []);
    }

    private function register_css(array $css): void {

        foreach ($css as $handle => $src) {

            $handle = sanitize_key($handle);
            $src    = esc_url_raw($src);

            if ($this->is_duplicate($src)) {
                continue;
            }

            $this->css[$handle] = [
                'src' => $src
            ];
        }
    }

    private function register_js(array $js): void {

        foreach ($js as $handle => $src) {

            $handle = sanitize_key($handle);
            $src    = esc_url_raw($src);

            if ($this->is_duplicate($src)) {
                continue;
            }

            $this->js[$handle] = [
                'src' => $src
            ];
        }
    }

    private function is_duplicate(string $src): bool {

        $hash = md5($src);

        if (isset($this->hashes[$hash])) {
            return true;
        }

        $this->hashes[$hash] = true;
        return false;
    }

    public function get_css(): array {
        return $this->css;
    }

    public function get_js(): array {
        return $this->js;
    }
}