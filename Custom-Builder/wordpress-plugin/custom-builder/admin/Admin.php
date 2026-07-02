<?php

declare(strict_types=1);

namespace CustomBuilder\Admin;

defined('ABSPATH') || exit;

final class Admin
{
    /**
     * Initialize admin module.
     */
    public function init(): void
    {
        add_action(
            'admin_menu',
            [$this, 'registerMenu']
        );

        add_action(
            'admin_enqueue_scripts',
            [$this, 'enqueueAssets']
        );
    }

    /**
     * Register builder admin menu.
     */
    public function registerMenu(): void
    {
        add_menu_page(
            __('Custom Builder', 'custom-builder'),
            __('Builder', 'custom-builder'),
            'edit_cb_pages',
            'custom-builder',
            [$this, 'render'],
            'dashicons-layout',
            58
        );
    }

    /**
     * Load assets only on builder screen.
     */
    public function enqueueAssets(string $hookSuffix): void
    {
        if ($hookSuffix !== 'toplevel_page_custom-builder') {
            return;
        }

        wp_enqueue_style(
            'cb-admin',
            CB_ASSETS_URL . 'admin/css/admin.css',
            [],
            CB_VERSION
        );

        wp_enqueue_script(
            'cb-builder',
            CB_ASSETS_URL . 'admin/js/builder.js',
            [
                'wp-api-fetch',
                'wp-element',
                'wp-components',
                'wp-i18n',
            ],
            CB_VERSION,
            true
        );

        wp_localize_script(
            'cb-builder',
            'CB_DATA',
            [
                'restUrl' => esc_url_raw(
                    rest_url(CB_REST_NAMESPACE)
                ),
                'nonce' => wp_create_nonce('wp_rest'),
                'version' => CB_VERSION,
            ]
        );
    }

    /**
     * Render builder page.
     */
    public function render(): void
    {
        $view = CB_PLUGIN_DIR . 'admin/views/builder.php';

        if (is_readable($view)) {
            require $view;
        }
    }
}