<?php
/**
 * Homepage section pages — create, lean Meta Box fields, load helpers.
 * Front page pulls content from private WP pages by stored IDs.
 *
 * Banner: page editor (left) + featured image (right) — no custom fields.
 * Other sections: only the inputs needed for on-site display.
 */
defined('ABSPATH') || exit;

function ananta_home_section_defs() {
    return [
        'banner'          => 'Home — Banner',
        'trust'           => 'Home — Trust Pillars',
        'featured_header' => 'Home — Featured Vehicles Header',
        'how_it_works'    => 'Home — How It Works',
        'stats'           => 'Home — Stats',
        'cta'             => 'Home — Final CTA',
    ];
}

/** Section keys that use the page editor (not Meta Box text). */
function ananta_home_sections_using_editor() {
    return ['banner'];
}

function ananta_ensure_home_section_pages() {
    $ids   = get_option('ananta_home_section_ids', []);
    $defs  = ananta_home_section_defs();
    $dirty = false;

    foreach ($defs as $key => $title) {
        if (!empty($ids[$key]) && get_post($ids[$key])) {
            continue;
        }
        $page_id = wp_insert_post([
            'post_title'   => $title,
            'post_name'    => 'home-section-' . str_replace('_', '-', $key),
            'post_status'  => 'private',
            'post_type'    => 'page',
            'post_content' => '',
        ], true);

        if (!is_wp_error($page_id) && $page_id) {
            $ids[$key] = (int) $page_id;
            $dirty     = true;
            ananta_seed_home_section($key, (int) $page_id);
        }
    }

    if ($dirty) {
        update_option('ananta_home_section_ids', $ids, false);
    }

    // Drop obsolete testimonials header page (title is hardcoded on the front page).
    if (!empty($ids['testimonials_hdr'])) {
        $old_id = (int) $ids['testimonials_hdr'];
        if ($old_id && get_post($old_id)) {
            wp_delete_post($old_id, true);
        }
        unset($ids['testimonials_hdr']);
        update_option('ananta_home_section_ids', $ids, false);
    }

    ananta_migrate_banner_content();

    return $ids;
}

/**
 * One-time: move old banner meta into the page editor.
 */
function ananta_migrate_banner_content() {
    if (get_option('ananta_banner_content_migrated')) {
        return;
    }

    $id = ananta_get_home_section_id('banner');
    if (!$id) {
        return;
    }

    $post = get_post($id);
    if (!$post) {
        return;
    }

    if (trim((string) $post->post_content) === '') {
        $shop = function_exists('wc_get_page_id') ? get_permalink(wc_get_page_id('shop')) : home_url('/shop/');
        $wa   = 'https://wa.me/' . (defined('ANANTA_WHATSAPP_NUMBER') ? ANANTA_WHATSAPP_NUMBER : '447377980555');

        $label    = get_post_meta($id, '_am_label', true) ?: "London's Premium Pre-Owned Dealership";
        $title    = get_post_meta($id, '_am_title', true) ?: 'Find Your Perfect';
        $accent   = get_post_meta($id, '_am_title_accent', true) ?: 'Drive';
        $subtitle = get_post_meta($id, '_am_subtitle', true) ?: 'Hand-picked, HPI-clear vehicles with full inspection reports. Part-exchange welcome. Finance available (PCP & HP).';
        $cta1     = get_post_meta($id, '_am_cta_primary', true) ?: 'Browse Our Stock';
        $cta2     = get_post_meta($id, '_am_cta_secondary', true) ?: 'Chat with Us';

        $html = '<span class="ananta-hero__label ananta-section__label">' . esc_html($label) . '</span>' . "\n"
            . '<h1 class="ananta-hero__title">' . esc_html($title) . '<br><span class="ananta-hero__title-accent">' . esc_html($accent) . '</span></h1>' . "\n"
            . '<p class="ananta-hero__subtitle">' . esc_html($subtitle) . '</p>' . "\n"
            . '<div class="ananta-hero__cta">'
            . '<a class="ananta-btn ananta-btn--primary ananta-magnetic" href="' . esc_url($shop) . '">' . esc_html($cta1) . '</a>'
            . '<a class="ananta-btn ananta-btn--outline ananta-magnetic" href="' . esc_url($wa) . '" target="_blank" rel="noopener">' . esc_html($cta2) . '</a>'
            . '</div>';

        wp_update_post([
            'ID'           => $id,
            'post_content' => $html,
        ]);
    }

    // Drop obsolete banner meta keys.
    foreach (['_am_label', '_am_title', '_am_title_accent', '_am_subtitle', '_am_cta_primary', '_am_cta_secondary'] as $k) {
        delete_post_meta($id, $k);
    }

    update_option('ananta_banner_content_migrated', 1, false);
}

function ananta_seed_home_section($key, $page_id) {
    if ($key === 'banner') {
        $shop = function_exists('wc_get_page_id') ? get_permalink(wc_get_page_id('shop')) : home_url('/shop/');
        $wa   = 'https://wa.me/' . (defined('ANANTA_WHATSAPP_NUMBER') ? ANANTA_WHATSAPP_NUMBER : '447377980555');
        $html = '<span class="ananta-hero__label ananta-section__label">London\'s Premium Pre-Owned Dealership</span>' . "\n"
            . '<h1 class="ananta-hero__title">Find Your Perfect<br><span class="ananta-hero__title-accent">Drive</span></h1>' . "\n"
            . '<p class="ananta-hero__subtitle">Hand-picked, HPI-clear vehicles with full inspection reports. Part-exchange welcome. Finance available (PCP &amp; HP).</p>' . "\n"
            . '<div class="ananta-hero__cta">'
            . '<a class="ananta-btn ananta-btn--primary ananta-magnetic" href="' . esc_url($shop) . '">Browse Our Stock</a>'
            . '<a class="ananta-btn ananta-btn--outline ananta-magnetic" href="' . esc_url($wa) . '" target="_blank" rel="noopener">Chat with Us</a>'
            . '</div>';
        wp_update_post(['ID' => $page_id, 'post_content' => $html]);
        return;
    }

    $defaults = [
        'trust' => [
            '_am_trust_1_title' => 'HPI Clear',
            '_am_trust_1_text'  => 'Every vehicle comes with a comprehensive HPI check — no outstanding finance, no write-offs, no stolen flags.',
            '_am_trust_2_title' => 'FCA Regulated',
            '_am_trust_2_text'  => 'Fully authorised and regulated by the Financial Conduct Authority for your peace of mind.',
            '_am_trust_3_title' => '100-Point Inspection',
            '_am_trust_3_text'  => 'Every car passes our rigorous multi-point inspection before it reaches the showroom floor.',
            '_am_trust_4_title' => 'Part-Exchange Welcome',
            '_am_trust_4_text'  => "We'll value your current vehicle and put it towards your next purchase. Quick, fair, and hassle-free.",
        ],
        'featured_header' => [
            '_am_title'       => 'Featured Vehicles',
            '_am_subtitle'    => 'Our latest arrivals — inspected, HPI-cleared, and ready to drive away.',
            '_am_cta_primary' => 'View All Cars',
        ],
        'how_it_works' => [
            '_am_title'        => 'How It Works',
            '_am_subtitle'     => 'From browsing to driving — we make buying your next car effortless.',
            '_am_step_1_title' => 'Browse & Choose',
            '_am_step_1_text'  => 'Explore our curated collection of premium used vehicles. Filter by make, budget, or body style to find your match.',
            '_am_step_2_title' => 'Enquire via WhatsApp',
            '_am_step_2_text'  => 'Message us directly with one tap. Get instant answers about any vehicle, request extra photos, or ask about finance options.',
            '_am_step_3_title' => 'Book a Viewing',
            '_am_step_3_text'  => 'Visit our showroom at a time that suits you. Every car is ready for test drives and thorough inspections.',
            '_am_step_4_title' => 'Drive Away',
            '_am_step_4_text'  => 'Complete your purchase with confidence. Part-exchange, PCP, and HP finance options available. Nationwide delivery offered.',
        ],
        'stats' => [
            '_am_title'         => 'Trusted by London Drivers',
            '_am_subtitle'      => 'Premium pre-owned vehicles with full transparency, expert guidance, and nationwide delivery.',
            '_am_stat_1_number' => '500',
            '_am_stat_1_suffix' => '+',
            '_am_stat_1_label'  => 'Cars Sold',
            '_am_stat_2_number' => '98',
            '_am_stat_2_suffix' => '%',
            '_am_stat_2_label'  => 'Customer Satisfaction',
            '_am_stat_3_number' => '15',
            '_am_stat_3_suffix' => '+',
            '_am_stat_3_label'  => 'Years Experience',
            '_am_stat_4_number' => '100',
            '_am_stat_4_suffix' => '',
            '_am_stat_4_label'  => 'Point Inspection',
        ],
        'cta' => [
            '_am_title'         => 'Start Your Journey Today',
            '_am_subtitle'      => 'Browse our collection or message us on WhatsApp for personalised recommendations.',
            '_am_cta_primary'   => 'Browse Cars',
            '_am_cta_secondary' => 'WhatsApp Us',
        ],
    ];

    if (empty($defaults[$key])) {
        return;
    }

    foreach ($defaults[$key] as $meta_key => $value) {
        if (get_post_meta($page_id, $meta_key, true) === '' || get_post_meta($page_id, $meta_key, true) === false) {
            update_post_meta($page_id, $meta_key, $value);
        }
    }
}

function ananta_get_home_section_id($key) {
    $ids = get_option('ananta_home_section_ids', []);
    return !empty($ids[$key]) ? (int) $ids[$key] : 0;
}

function ananta_get_home_section($key) {
    $id = ananta_get_home_section_id($key);
    if (!$id) {
        return null;
    }
    $post = get_post($id);
    if (!$post) {
        return null;
    }

    $meta = [];
    $all  = get_post_meta($id);
    foreach ($all as $k => $vals) {
        if (strpos($k, '_am_') === 0) {
            $meta[$k] = maybe_unserialize($vals[0]);
        }
    }

    return [
        'id'      => $id,
        'post'    => $post,
        'meta'    => $meta,
        'content' => $post->post_content,
        'image'   => get_the_post_thumbnail_url($id, 'large'),
    ];
}

function ananta_section_meta($section, $key, $fallback = '') {
    if (!$section || empty($section['meta'][$key])) {
        return $fallback;
    }
    return $section['meta'][$key];
}

add_action('after_setup_theme', function () {
    ananta_ensure_home_section_pages();
}, 20);

add_action('admin_init', function () {
    ananta_ensure_home_section_pages();
});

/**
 * Hide the block editor on structured section pages (keep it for Banner only).
 */
add_action('load-post.php', 'ananta_home_section_editor_toggle');
add_action('load-post-new.php', 'ananta_home_section_editor_toggle');
function ananta_home_section_editor_toggle() {
    $post_id = isset($_GET['post']) ? (int) $_GET['post'] : 0;
    if (!$post_id) {
        return;
    }
    $ids = get_option('ananta_home_section_ids', []);
    if (empty($ids) || !in_array($post_id, array_map('intval', $ids), true)) {
        return;
    }
    $banner_id = !empty($ids['banner']) ? (int) $ids['banner'] : 0;
    if ($post_id !== $banner_id) {
        remove_post_type_support('page', 'editor');
    }
}

add_action('admin_notices', function () {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->id !== 'dashboard') {
        return;
    }
    $ids = get_option('ananta_home_section_ids', []);
    if (empty($ids)) {
        return;
    }
    echo '<div class="notice notice-info"><p><strong>Homepage sections</strong> — edit: ';
    $links = [];
    foreach (ananta_home_section_defs() as $key => $title) {
        if (empty($ids[$key])) {
            continue;
        }
        $links[] = '<a href="' . esc_url(get_edit_post_link($ids[$key], 'raw')) . '">' . esc_html(str_replace('Home — ', '', $title)) . '</a>';
    }
    echo implode(' · ', $links) . '</p></div>';
});

/**
 * Lean Meta Boxes — only fields that appear on the front end.
 * Banner has no Meta Box (editor + featured image only).
 *
 * Note: free Meta Box ignores `include`/`exclude` (paid extension).
 * Visibility is enforced via rwmb_show_* filters below.
 */
add_filter('rwmb_meta_boxes', function ($meta_boxes) {
    $ids = get_option('ananta_home_section_ids', []);
    if (empty($ids)) {
        return $meta_boxes;
    }

    if (!empty($ids['trust'])) {
        $fields = [];
        for ($i = 1; $i <= 4; $i++) {
            $fields[] = ['id' => "_am_trust_{$i}_title", 'name' => "Pillar {$i} title", 'type' => 'text'];
            $fields[] = ['id' => "_am_trust_{$i}_text", 'name' => "Pillar {$i} text", 'type' => 'textarea', 'rows' => 2];
        }
        $meta_boxes[] = [
            'id'         => 'am_home_trust',
            'title'      => 'Trust pillars',
            'post_types' => ['page'],
            'fields'     => $fields,
        ];
    }

    if (!empty($ids['featured_header'])) {
        $meta_boxes[] = [
            'id'         => 'am_home_featured',
            'title'      => 'Featured header',
            'post_types' => ['page'],
            'fields'     => [
                ['id' => '_am_title', 'name' => 'Title', 'type' => 'text'],
                ['id' => '_am_subtitle', 'name' => 'Subtitle', 'type' => 'textarea', 'rows' => 2],
                ['id' => '_am_cta_primary', 'name' => 'Button text', 'type' => 'text'],
            ],
        ];
    }

    if (!empty($ids['how_it_works'])) {
        $fields = [
            ['id' => '_am_title', 'name' => 'Title', 'type' => 'text'],
            ['id' => '_am_subtitle', 'name' => 'Subtitle', 'type' => 'textarea', 'rows' => 2],
        ];
        for ($i = 1; $i <= 4; $i++) {
            $fields[] = ['id' => "_am_step_{$i}_title", 'name' => "Step {$i} title", 'type' => 'text'];
            $fields[] = ['id' => "_am_step_{$i}_text", 'name' => "Step {$i} text", 'type' => 'textarea', 'rows' => 2];
        }
        $meta_boxes[] = [
            'id'         => 'am_home_steps',
            'title'      => 'How it works',
            'post_types' => ['page'],
            'fields'     => $fields,
        ];
    }

    if (!empty($ids['stats'])) {
        $fields = [
            ['id' => '_am_title', 'name' => 'Title', 'type' => 'text'],
            ['id' => '_am_subtitle', 'name' => 'Subtitle', 'type' => 'textarea', 'rows' => 2],
        ];
        for ($i = 1; $i <= 4; $i++) {
            $fields[] = ['id' => "_am_stat_{$i}_number", 'name' => "Stat {$i} number", 'type' => 'text', 'columns' => 4];
            $fields[] = ['id' => "_am_stat_{$i}_suffix", 'name' => 'Suffix', 'type' => 'text', 'columns' => 4];
            $fields[] = ['id' => "_am_stat_{$i}_label", 'name' => 'Label', 'type' => 'text', 'columns' => 4];
        }
        $meta_boxes[] = [
            'id'         => 'am_home_stats',
            'title'      => 'Stats',
            'post_types' => ['page'],
            'fields'     => $fields,
        ];
    }

    if (!empty($ids['cta'])) {
        $meta_boxes[] = [
            'id'         => 'am_home_cta',
            'title'      => 'Final CTA',
            'post_types' => ['page'],
            'fields'     => [
                ['id' => '_am_title', 'name' => 'Title', 'type' => 'text'],
                ['id' => '_am_subtitle', 'name' => 'Subtitle', 'type' => 'textarea', 'rows' => 2],
                ['id' => '_am_cta_primary', 'name' => 'Browse button text', 'type' => 'text'],
                ['id' => '_am_cta_secondary', 'name' => 'WhatsApp button text', 'type' => 'text'],
            ],
        ];
    }

    return $meta_boxes;
});

/**
 * Current post ID in the admin editor (for Meta Box visibility).
 */
function ananta_admin_editing_post_id() {
    if (!empty($_GET['post'])) {
        return (int) $_GET['post'];
    }
    if (!empty($_POST['post_ID'])) {
        return (int) $_POST['post_ID'];
    }
    return 0;
}

/**
 * Show each home-section Meta Box only on its matching private page.
 */
add_filter('rwmb_show', function ($show, $meta_box) {
    static $map = [
        'am_home_trust'    => 'trust',
        'am_home_featured' => 'featured_header',
        'am_home_steps'    => 'how_it_works',
        'am_home_stats'    => 'stats',
        'am_home_cta'      => 'cta',
    ];

    $box_id = isset($meta_box['id']) ? $meta_box['id'] : '';
    if (!isset($map[$box_id])) {
        return $show;
    }

    $ids      = get_option('ananta_home_section_ids', []);
    $section  = $map[$box_id];
    $target   = !empty($ids[$section]) ? (int) $ids[$section] : 0;
    $editing  = ananta_admin_editing_post_id();

    return $target > 0 && $editing === $target;
}, 10, 2);