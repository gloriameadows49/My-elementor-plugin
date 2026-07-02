<?php

declare(strict_types=1);

defined('ABSPATH') || exit;
?>

<div class="wrap cb-builder-page">

    <h1 class="wp-heading-inline">
        <?php esc_html_e('Custom Builder', 'custom-builder'); ?>
    </h1>

    <hr class="wp-header-end">

    <div
        id="cb-builder-root"
        data-rest-url="<?php echo esc_url(rest_url(CB_REST_NAMESPACE)); ?>"
        data-post-id="<?php echo esc_attr((string) absint($_GET['post'] ?? 0)); ?>"
        data-nonce="<?php echo esc_attr(wp_create_nonce('wp_rest')); ?>"
        data-version="<?php echo esc_attr(CB_VERSION); ?>">
    </div>

</div>