<?php
/**
 * Plugin Name: Custom Builder
 * Description: Modular WordPress Page Builder (No Elementor Dependency)
 * Version: 1.0.0
 * Author: Custom Builder Team
 * Requires PHP: 8.2
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * -----------------------------
 * Plugin Constants
 * -----------------------------
 */
define('CB_PLUGIN_FILE', __FILE__);
define('CB_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CB_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * -----------------------------
 * PSR-4 Autoloader
 * -----------------------------
 */
require_once CB_PLUGIN_DIR . 'includes/Autoloader.php';
require_once CB_PLUGIN_DIR . 'includes/Constants.php';

use CustomBuilder\Core\Plugin;

/**
 * -----------------------------
 * Activation Hook
 * -----------------------------
 */
register_activation_hook(__FILE__, function () {
    update_option('cb_plugin_version', '1.0.0');
});

/**
 * -----------------------------
 * Deactivation Hook
 * -----------------------------
 */
register_deactivation_hook(__FILE__, function () {
    // Cleanup temporary caches if needed
    delete_option('cb_plugin_temp_data');
});

/**
 * -----------------------------
 * Bootstrap Plugin
 * -----------------------------
 */
add_action('plugins_loaded', function () {

    // Initialize core plugin
    $plugin = new Plugin();

    $plugin->init();
});


<?php
/**
 * Plugin Name: Custom Builder
 * Version: 1.0.0
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/includes/Autoloader.php';

use CustomBuilder\Includes\Plugin;

function run_custom_builder() {
    $plugin = new Plugin();
    $plugin->init();
}

run_custom_builder();