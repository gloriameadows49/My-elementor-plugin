<?php

declare(strict_types=1);

namespace CustomBuilder\Includes;

defined('ABSPATH') || exit;

final class Capabilities
{
    /**
     * Custom capabilities.
     *
     * @var string[]
     */
    private const CAPABILITIES = [
        'edit_cb_pages',
        'delete_cb_pages',
        'publish_cb_pages',
    ];

    /**
     * Register capabilities.
     */
    public static function register(): void
    {
        self::addCapabilitiesToAdministrator();
        self::addCapabilitiesToEditor();
    }

    /**
     * Remove capabilities.
     */
    public static function unregister(): void
    {
        self::removeCapabilities('administrator');
        self::removeCapabilities('editor');
    }

    /**
     * Add capabilities.
     */
    private static function addCapabilitiesToAdministrator(): void
    {
        $role = get_role('administrator');

        if (! $role instanceof \WP_Role) {
            return;
        }

        foreach (self::CAPABILITIES as $capability) {
            $role->add_cap($capability);
        }
    }

    /**
     * Add capabilities.
     */
    private static function addCapabilitiesToEditor(): void
    {
        $role = get_role('editor');

        if (! $role instanceof \WP_Role) {
            return;
        }

        foreach (self::CAPABILITIES as $capability) {
            $role->add_cap($capability);
        }
    }

    /**
     * Remove capabilities.
     */
    private static function removeCapabilities(string $roleName): void
    {
        $role = get_role($roleName);

        if (! $role instanceof \WP_Role) {
            return;
        }

        foreach (self::CAPABILITIES as $capability) {
            $role->remove_cap($capability);
        }
    }
}