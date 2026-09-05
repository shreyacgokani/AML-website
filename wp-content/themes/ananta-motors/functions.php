<?php
/**
 * Ananta Motors — Standalone Theme Functions
 * No parent theme dependency.
 */

defined('ABSPATH') || exit;

// ─── Config Constants ────────────────────────────────────────────────
define('ANANTA_WHATSAPP_NUMBER', '447377980555');
define('ANANTA_VERSION', wp_get_theme()->get('Version'));
define('ANANTA_DIR', get_stylesheet_directory());
define('ANANTA_URI', get_stylesheet_directory_uri());

// ─── Includes ────────────────────────────────────────────────────────
require_once ANANTA_DIR . '/inc/metabox-fields.php';
require_once ANANTA_DIR . '/inc/ajax-filters.php';
require_once ANANTA_DIR . '/inc/home-sections.php';


// =====================================================================
//  THEME SETUP
// =====================================================================

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    register_nav_menus([
        'primary' => 'Primary Menu',
        'footer'  => 'Footer Menu',
    ]);
});


// =====================================================================
//  ENQUEUE: STYLES, FONTS, ANIMATION LIBRARIES
// =====================================================================

add_action('wp_enqueue_scripts', function () {

    // Google Fonts
    wp_enqueue_style(
        'ananta-google-fonts',
        'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap',
        [],
        null
    );

    // Theme CSS
    wp_enqueue_style('ananta-main', ANANTA_URI . '/assets/css/ananta-main.css', ['ananta-google-fonts'], ANANTA_VERSION);
    wp_enqueue_style('ananta-layout', ANANTA_URI . '/assets/css/ananta-layout.css', ['ananta-main'], ANANTA_VERSION);
    wp_enqueue_style('ananta-animations', ANANTA_URI . '/assets/css/ananta-animations.css', ['ananta-layout'], ANANTA_VERSION);
    wp_enqueue_style('ananta-pages', ANANTA_URI . '/assets/css/ananta-pages.css', ['ananta-animations'], ANANTA_VERSION);

    // GSAP
    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', [], '3.12.5', true);
    wp_enqueue_script('gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', ['gsap'], '3.12.5', true);

    // Swiper
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', [], '11');
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], '11', true);

    // Custom JS
    wp_enqueue_script('ananta-main-js', ANANTA_URI . '/assets/js/ananta-main.js', ['gsap', 'gsap-scrolltrigger', 'swiper-js'], ANANTA_VERSION, true);

    if (function_exists('is_shop') && (is_shop() || is_product_taxonomy())) {
        wp_enqueue_script('ananta-filters-js', ANANTA_URI . '/assets/js/ananta-filters.js', ['ananta-main-js'], ANANTA_VERSION, true);
    }

    if (is_singular('product')) {
        wp_enqueue_script('ananta-360-js', ANANTA_URI . '/assets/js/ananta-360.js', ['ananta-main-js'], ANANTA_VERSION, true);
    }

    wp_localize_script('ananta-main-js', 'anantaData', [
        'ajaxUrl'  => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('ananta_nonce'),
        'siteUrl'  => home_url('/'),
        'themeUrl' => ANANTA_URI,
        'whatsapp' => ANANTA_WHATSAPP_NUMBER,
    ]);

    // Kill WooCommerce cart fragments
    wp_dequeue_script('wc-cart-fragments');
    wp_deregister_script('wc-cart-fragments');

}, 20);


// =====================================================================
//  BODY CLASSES
// =====================================================================

add_filter('body_class', function ($classes) {
    $classes[] = 'ananta-theme';
    if (is_singular('product')) {
        $classes[] = 'ananta-single-car';
    }
    return $classes;
});


// =====================================================================
//  CATALOG MODE — DISABLE ALL E-COMMERCE
// =====================================================================

add_filter('woocommerce_is_purchasable', '__return_false');
remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
add_filter('woocommerce_loop_add_to_cart_link', '__return_empty_string', 99);

add_action('template_redirect', function () {
    if (!class_exists('WooCommerce')) return;
    if (function_exists('is_cart') && is_cart()
        || function_exists('is_checkout') && is_checkout()
        || function_exists('is_account_page') && is_account_page()
    ) {
        wp_safe_redirect(home_url('/'));
        exit;
    }
});

add_filter('woocommerce_get_cart_url', function () { return home_url('/'); });
add_filter('woocommerce_get_checkout_url', function () { return home_url('/'); });
add_filter('woocommerce_widget_cart_is_hidden', '__return_true');

add_action('widgets_init', function () {
    unregister_widget('WC_Widget_Cart');
}, 20);


// =====================================================================
//  WHATSAPP LEAD ENGINE
// =====================================================================

function ananta_get_whatsapp_url($product_title = '', $extra = '') {
    $message = "Hi Ananta Motors, I'm interested in the {$product_title}";
    if ($extra) $message .= " {$extra}";
    $message .= ". Is it still available?";
    return sprintf('https://wa.me/%s?text=%s', ANANTA_WHATSAPP_NUMBER, rawurlencode($message));
}

function ananta_get_booking_url($product_title = '') {
    $message = "Hi Ananta Motors, I'd like to book a viewing for the {$product_title}. When would be a good time?";
    return sprintf('https://wa.me/%s?text=%s', ANANTA_WHATSAPP_NUMBER, rawurlencode($message));
}

function ananta_build_wa_message($product_id) {
    $specs = ananta_get_vehicle_specs($product_id);
    $parts = [];
    if ($specs['reg_year']) $parts[] = $specs['reg_year'];
    if ($specs['make'])     $parts[] = $specs['make'];
    if ($specs['model'])    $parts[] = $specs['model'];
    $title = implode(' ', $parts);
    $extra_parts = [];
    if ($specs['mileage']) $extra_parts[] = 'with ' . number_format((int)$specs['mileage']) . ' miles';
    if ($specs['price'])   $extra_parts[] = 'listed at £' . number_format((int)$specs['price']);
    return ananta_get_whatsapp_url($title, implode(' ', $extra_parts));
}


// =====================================================================
//  CUSTOM TAXONOMIES
// =====================================================================

add_action('init', function () {
    $taxonomies = [
        'car_make'          => ['labels' => ['name' => 'Makes', 'singular_name' => 'Make', 'menu_name' => 'Car Makes']],
        'body_type'         => ['labels' => ['name' => 'Body Types', 'singular_name' => 'Body Type', 'menu_name' => 'Body Types']],
        'fuel_type'         => ['labels' => ['name' => 'Fuel Types', 'singular_name' => 'Fuel Type', 'menu_name' => 'Fuel Types']],
        'transmission_type' => ['labels' => ['name' => 'Transmissions', 'singular_name' => 'Transmission', 'menu_name' => 'Transmissions']],
    ];
    foreach ($taxonomies as $slug => $args) {
        register_taxonomy($slug, 'product', array_merge($args, [
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => ['slug' => str_replace('_', '-', $slug)],
        ]));
    }
});


// =====================================================================
//  VEHICLE SPECS HELPER
// =====================================================================

function ananta_get_vehicle_specs($product_id) {
    $meta = function ($key) use ($product_id) {
        return function_exists('rwmb_meta') ? rwmb_meta($key, [], $product_id) : get_post_meta($product_id, $key, true);
    };
    $tax = function ($taxonomy) use ($product_id) {
        $terms = wp_get_post_terms($product_id, $taxonomy, ['fields' => 'names']);
        return (!is_wp_error($terms) && !empty($terms)) ? implode(', ', $terms) : '';
    };
    $tri = function ($raw) {
        if ($raw === '' || $raw === null || $raw === false) {
            return '';
        }
        if ($raw === '1' || $raw === 1 || $raw === true || $raw === 'yes') {
            return '1';
        }
        if ($raw === '0' || $raw === 0 || $raw === 'no') {
            return '0';
        }
        return '';
    };

    $highlights_raw = $meta('_ananta_highlights');
    return [
        'make'            => $tax('car_make'),
        'model'           => $meta('_ananta_model'),
        'reg_year'        => $meta('_ananta_reg_year'),
        'plate_id'        => $meta('_ananta_plate_id'),
        'mileage'         => $meta('_ananta_mileage'),
        'transmission'    => $tax('transmission_type'),
        'fuel_type'       => $tax('fuel_type'),
        'body_type'       => $tax('body_type'),
        'engine_size'     => $meta('_ananta_engine_size'),
        'colour'          => $meta('_ananta_colour'),
        'prev_keepers'    => $meta('_ananta_prev_keepers'),
        'ulez'            => $tri($meta('_ananta_ulez')),
        'mot_expiry'      => $meta('_ananta_mot_expiry'),
        'service_history' => $meta('_ananta_service_history'),
        'hpi_clear'       => $tri($meta('_ananta_hpi_clear')),
        'v5c_present'     => $tri($meta('_ananta_v5c_present')),
        'highlights'      => is_array($highlights_raw) ? array_filter($highlights_raw) : [],
        'price'           => get_post_meta($product_id, '_price', true),
    ];
}

/**
 * True when a spec should be shown (0 keepers counts as set).
 */
function ananta_spec_has_value($value) {
    if (is_array($value)) {
        return !empty(array_filter($value));
    }
    return !($value === '' || $value === null || $value === false);
}

/**
 * Format Yes/No/Clear style tri-state specs for display.
 */
function ananta_format_tri_spec($value, $yes_label = 'Yes', $no_label = 'No') {
    if ($value === '1') {
        return $yes_label;
    }
    if ($value === '0') {
        return $no_label;
    }
    return '';
}

function ananta_get_360_images($product_id) {
    if (!function_exists('rwmb_meta')) return [];
    $images = rwmb_meta('_ananta_360_images', ['size' => 'large'], $product_id);
    if (empty($images) || !is_array($images)) return [];
    return array_values(array_map(function ($img) {
        return $img['url'] ?? $img['full_url'] ?? '';
    }, $images));
}


// =====================================================================
//  SCHEMA.ORG — VEHICLE STRUCTURED DATA
// =====================================================================

add_action('wp_head', function () {
    if (!is_singular('product')) return;
    global $product;
    if (!$product || !is_a($product, 'WC_Product')) {
        $product = wc_get_product(get_the_ID());
    }
    if (!$product) return;

    $id    = $product->get_id();
    $specs = ananta_get_vehicle_specs($id);
    $schema = [
        '@context'            => 'https://schema.org',
        '@type'               => 'Car',
        'name'                => $product->get_name(),
        'description'         => wp_strip_all_tags($product->get_short_description()),
        'url'                 => get_permalink($id),
        'brand'               => ['@type' => 'Brand', 'name' => $specs['make']],
        'model'               => $specs['model'],
        'vehicleModelDate'    => $specs['reg_year'],
        'mileageFromOdometer' => ['@type' => 'QuantitativeValue', 'value' => $specs['mileage'], 'unitCode' => 'SMI'],
        'fuelType'            => $specs['fuel_type'],
        'vehicleTransmission' => $specs['transmission'],
        'bodyType'            => $specs['body_type'],
        'color'               => $specs['colour'],
        'vehicleEngine'       => ['@type' => 'EngineSpecification', 'engineType' => $specs['engine_size']],
        'offers'              => [
            '@type'         => 'Offer',
            'priceCurrency' => 'GBP',
            'price'         => $specs['price'],
            'availability'  => 'https://schema.org/InStock',
            'seller'        => ['@type' => 'AutoDealer', 'name' => 'Ananta Motors Ltd', 'url' => home_url('/')],
        ],
    ];
    $img = wp_get_attachment_url($product->get_image_id());
    if ($img) $schema['image'] = $img;
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "</script>\n";
});
