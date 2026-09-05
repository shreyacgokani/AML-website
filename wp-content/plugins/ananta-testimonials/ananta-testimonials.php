<?php
/**
 * Plugin Name: Ananta Testimonials
 * Description: Manage customer testimonials with name, location, review text, and star rating for the Ananta Motors homepage.
 * Version: 1.0.0
 * Author: Ananta Motors
 * Text Domain: ananta-testimonials
 */

defined('ABSPATH') || exit;

final class Ananta_Testimonials_Plugin {

    const CPT   = 'ananta_testimonial';
    const META_NAME     = '_am_client_name';
    const META_LOCATION = '_am_client_location';
    const META_STARS    = '_am_star_rating';

    public static function init() {
        add_action('init', [__CLASS__, 'register_cpt']);
        add_action('add_meta_boxes', [__CLASS__, 'add_meta_boxes']);
        add_action('save_post_' . self::CPT, [__CLASS__, 'save_meta'], 10, 2);
        add_filter('manage_' . self::CPT . '_posts_columns', [__CLASS__, 'columns']);
        add_action('manage_' . self::CPT . '_posts_custom_column', [__CLASS__, 'column_content'], 10, 2);
        add_action('admin_enqueue_scripts', [__CLASS__, 'admin_assets']);
    }

    public static function register_cpt() {
        register_post_type(self::CPT, [
            'labels' => [
                'name'               => 'Testimonials',
                'singular_name'      => 'Testimonial',
                'add_new'            => 'Add New',
                'add_new_item'       => 'Add New Testimonial',
                'edit_item'          => 'Edit Testimonial',
                'new_item'           => 'New Testimonial',
                'view_item'          => 'View Testimonial',
                'search_items'       => 'Search Testimonials',
                'not_found'          => 'No testimonials found',
                'not_found_in_trash' => 'No testimonials in trash',
                'menu_name'          => 'Testimonials',
                'all_items'          => 'All Testimonials',
            ],
            'public'              => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'menu_position'       => 25,
            'menu_icon'           => 'dashicons-star-filled',
            'supports'            => ['title', 'editor'],
            'has_archive'         => false,
            'exclude_from_search' => true,
            'publicly_queryable'  => false,
            'capability_type'     => 'post',
        ]);
    }

    public static function add_meta_boxes() {
        add_meta_box(
            'ananta_testimonial_details',
            'Testimonial Details',
            [__CLASS__, 'render_meta_box'],
            self::CPT,
            'normal',
            'high'
        );
    }

    public static function render_meta_box($post) {
        wp_nonce_field('ananta_testimonial_save', 'ananta_testimonial_nonce');

        $name     = get_post_meta($post->ID, self::META_NAME, true);
        $location = get_post_meta($post->ID, self::META_LOCATION, true);
        $stars    = (int) get_post_meta($post->ID, self::META_STARS, true);
        if ($stars < 1 || $stars > 5) {
            $stars = 5;
        }
        ?>
        <style>
            .am-tm-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 8px; }
            .am-tm-field label { display: block; font-weight: 600; margin-bottom: 6px; }
            .am-tm-field input[type="text"] { width: 100%; }
            .am-tm-stars { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
            .am-tm-stars label.am-star-opt {
                display: inline-flex; align-items: center; gap: 4px;
                padding: 8px 12px; border: 1px solid #c3c4c7; border-radius: 6px;
                cursor: pointer; background: #fff;
            }
            .am-tm-stars label.am-star-opt.is-active {
                border-color: #dba617; background: #fff8e5;
            }
            .am-tm-stars input { margin: 0; }
            .am-tm-preview { margin-top: 10px; font-size: 22px; color: #dba617; letter-spacing: 2px; }
            .am-tm-hint { color: #646970; font-size: 12px; margin-top: 8px; }
        </style>
        <p class="am-tm-hint">
            Use the <strong>Title</strong> as an internal label (e.g. “James — BMW X5”).
            Put the review text in the main editor above. Fill name, location, and stars below.
        </p>
        <div class="am-tm-grid">
            <div class="am-tm-field">
                <label for="am_client_name">Client Name (subtitle)</label>
                <input type="text" id="am_client_name" name="am_client_name" value="<?php echo esc_attr($name); ?>" placeholder="e.g. James R.">
            </div>
            <div class="am-tm-field">
                <label for="am_client_location">Location (subtitle)</label>
                <input type="text" id="am_client_location" name="am_client_location" value="<?php echo esc_attr($location); ?>" placeholder="e.g. Kensington, London">
            </div>
        </div>
        <div class="am-tm-field" style="margin-top:16px;">
            <label>Star Rating</label>
            <div class="am-tm-stars" id="amStarWidget">
                <?php for ($i = 1; $i <= 5; $i++) : ?>
                    <label class="am-star-opt<?php echo $stars === $i ? ' is-active' : ''; ?>">
                        <input type="radio" name="am_star_rating" value="<?php echo $i; ?>" <?php checked($stars, $i); ?>>
                        <?php echo $i; ?> ★
                    </label>
                <?php endfor; ?>
            </div>
            <div class="am-tm-preview" id="amStarPreview" aria-hidden="true"><?php echo str_repeat('★', $stars) . str_repeat('☆', 5 - $stars); ?></div>
        </div>
        <script>
        (function () {
            var wrap = document.getElementById('amStarWidget');
            var preview = document.getElementById('amStarPreview');
            if (!wrap) return;
            wrap.addEventListener('change', function (e) {
                if (!e.target.matches('input[type=radio]')) return;
                var n = parseInt(e.target.value, 10);
                wrap.querySelectorAll('.am-star-opt').forEach(function (el) {
                    el.classList.toggle('is-active', el.querySelector('input').value == String(n));
                });
                preview.textContent = '★'.repeat(n) + '☆'.repeat(5 - n);
            });
        })();
        </script>
        <?php
    }

    public static function save_meta($post_id, $post) {
        if (!isset($_POST['ananta_testimonial_nonce']) || !wp_verify_nonce($_POST['ananta_testimonial_nonce'], 'ananta_testimonial_save')) {
            return;
        }
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        $name = isset($_POST['am_client_name']) ? sanitize_text_field(wp_unslash($_POST['am_client_name'])) : '';
        $location = isset($_POST['am_client_location']) ? sanitize_text_field(wp_unslash($_POST['am_client_location'])) : '';
        $stars = isset($_POST['am_star_rating']) ? (int) $_POST['am_star_rating'] : 5;
        $stars = max(1, min(5, $stars));

        update_post_meta($post_id, self::META_NAME, $name);
        update_post_meta($post_id, self::META_LOCATION, $location);
        update_post_meta($post_id, self::META_STARS, $stars);
    }

    public static function columns($cols) {
        $new = [];
        foreach ($cols as $key => $label) {
            $new[$key] = $label;
            if ($key === 'title') {
                $new['am_client'] = 'Client';
                $new['am_location'] = 'Location';
                $new['am_stars'] = 'Stars';
            }
        }
        return $new;
    }

    public static function column_content($col, $post_id) {
        if ($col === 'am_client') {
            echo esc_html(get_post_meta($post_id, self::META_NAME, true) ?: '—');
        }
        if ($col === 'am_location') {
            echo esc_html(get_post_meta($post_id, self::META_LOCATION, true) ?: '—');
        }
        if ($col === 'am_stars') {
            $n = (int) get_post_meta($post_id, self::META_STARS, true);
            $n = max(1, min(5, $n ?: 5));
            echo '<span style="color:#dba617;letter-spacing:1px;">' . esc_html(str_repeat('★', $n)) . '</span>';
        }
    }

    public static function admin_assets($hook) {
        // Meta box styles are inline; nothing required.
    }

    /**
     * Query published testimonials for the front end.
     */
    public static function get_testimonials($limit = 6) {
        $q = new WP_Query([
            'post_type'      => self::CPT,
            'post_status'    => 'publish',
            'posts_per_page' => (int) $limit,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        ]);

        $items = [];
        foreach ($q->posts as $post) {
            $stars = (int) get_post_meta($post->ID, self::META_STARS, true);
            $stars = max(1, min(5, $stars ?: 5));
            $items[] = [
                'id'       => $post->ID,
                'title'    => get_the_title($post),
                'text'     => wp_strip_all_tags($post->post_content),
                'name'     => get_post_meta($post->ID, self::META_NAME, true),
                'location' => get_post_meta($post->ID, self::META_LOCATION, true),
                'stars'    => $stars,
            ];
        }
        return $items;
    }
}

Ananta_Testimonials_Plugin::init();

/**
 * Theme helper wrapper.
 */
function ananta_get_testimonials($limit = 6) {
    if (!class_exists('Ananta_Testimonials_Plugin')) {
        return [];
    }
    return Ananta_Testimonials_Plugin::get_testimonials($limit);
}
