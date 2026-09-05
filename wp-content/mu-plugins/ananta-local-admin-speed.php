<?php
/**
 * Plugin Name: Ananta Local Admin Speed
 * Description: Blocks slow WooCommerce / WordPress.org outbound HTTP on local so wp-admin does not time out.
 * Author: Ananta Motors
 */

defined('ABSPATH') || exit;

/**
 * Short-circuit remote calls that commonly hang on localhost.
 */
add_filter('pre_http_request', function ($preempt, $args, $url) {
    if (!is_string($url) || $url === '') {
        return $preempt;
    }

    $blocked_hosts = [
        'woocommerce.com',
        'api.wordpress.org',
        'downloads.wordpress.org',
        'planet.wordpress.org',
        'public-api.wordpress.com',
        'jetpack.wordpress.com',
    ];

    foreach ($blocked_hosts as $host) {
        if (stripos($url, $host) !== false) {
            return [
                'headers'  => [],
                'body'     => '',
                'response' => [
                    'code'    => 200,
                    'message' => 'OK',
                ],
                'cookies'  => [],
                'filename' => null,
            ];
        }
    }

    return $preempt;
}, 1, 3);

// Soften helper / update checks on local.
add_filter('woocommerce_helper_suppress_admin_notices', '__return_true');
add_filter('woocommerce_allow_marketplace_suggestions', '__return_false');
add_filter('pre_site_transient_update_plugins', function ($value) {
    return (object) ['last_checked' => time(), 'response' => [], 'translations' => [], 'no_update' => []];
});
add_filter('pre_site_transient_update_themes', function ($value) {
    return (object) ['last_checked' => time(), 'response' => [], 'translations' => [], 'no_update' => []];
});
add_filter('pre_site_transient_update_core', function ($value) {
    return (object) [
        'updates' => [],
        'version_checked' => get_bloginfo('version'),
        'last_checked' => time(),
    ];
});
