<?php
/**
 * Ananta Motors — AJAX Car Filtering
 */

defined('ABSPATH') || exit;

add_action('wp_ajax_ananta_filter_cars', 'ananta_filter_cars');
add_action('wp_ajax_nopriv_ananta_filter_cars', 'ananta_filter_cars');

function ananta_filter_cars() {
    check_ajax_referer('ananta_nonce', 'nonce');

    $paged = isset($_POST['paged']) ? absint($_POST['paged']) : 1;

    $args = [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
        'paged'          => $paged,
    ];

    // Taxonomy filters
    $tax_query = [];
    $tax_filters = ['car_make', 'body_type', 'fuel_type', 'transmission_type'];

    foreach ($tax_filters as $tax) {
        if (!empty($_POST[$tax])) {
            $tax_query[] = [
                'taxonomy' => $tax,
                'field'    => 'slug',
                'terms'    => sanitize_text_field($_POST[$tax]),
            ];
        }
    }

    if (!empty($tax_query)) {
        $tax_query['relation'] = 'AND';
        $args['tax_query'] = $tax_query;
    }

    // Meta filters
    $meta_query = [];

    if (!empty($_POST['min_price']) || !empty($_POST['max_price'])) {
        $price_q = [
            'key'     => '_price',
            'type'    => 'NUMERIC',
        ];
        if (!empty($_POST['min_price']) && !empty($_POST['max_price'])) {
            $price_q['value']   = [absint($_POST['min_price']), absint($_POST['max_price'])];
            $price_q['compare'] = 'BETWEEN';
        } elseif (!empty($_POST['min_price'])) {
            $price_q['value']   = absint($_POST['min_price']);
            $price_q['compare'] = '>=';
        } else {
            $price_q['value']   = absint($_POST['max_price']);
            $price_q['compare'] = '<=';
        }
        $meta_query[] = $price_q;
    }

    if (!empty($_POST['min_mileage']) || !empty($_POST['max_mileage'])) {
        $mileage_q = [
            'key'     => '_ananta_mileage',
            'type'    => 'NUMERIC',
        ];
        if (!empty($_POST['min_mileage']) && !empty($_POST['max_mileage'])) {
            $mileage_q['value']   = [absint($_POST['min_mileage']), absint($_POST['max_mileage'])];
            $mileage_q['compare'] = 'BETWEEN';
        } elseif (!empty($_POST['min_mileage'])) {
            $mileage_q['value']   = absint($_POST['min_mileage']);
            $mileage_q['compare'] = '>=';
        } else {
            $mileage_q['value']   = absint($_POST['max_mileage']);
            $mileage_q['compare'] = '<=';
        }
        $meta_query[] = $mileage_q;
    }

    if (!empty($_POST['min_year']) || !empty($_POST['max_year'])) {
        $year_q = [
            'key'     => '_ananta_reg_year',
            'type'    => 'NUMERIC',
        ];
        if (!empty($_POST['min_year']) && !empty($_POST['max_year'])) {
            $year_q['value']   = [absint($_POST['min_year']), absint($_POST['max_year'])];
            $year_q['compare'] = 'BETWEEN';
        } elseif (!empty($_POST['min_year'])) {
            $year_q['value']   = absint($_POST['min_year']);
            $year_q['compare'] = '>=';
        } else {
            $year_q['value']   = absint($_POST['max_year']);
            $year_q['compare'] = '<=';
        }
        $meta_query[] = $year_q;
    }

    if (!empty($meta_query)) {
        $meta_query['relation'] = 'AND';
        $args['meta_query'] = $meta_query;
    }

    // Sorting
    $sort = isset($_POST['sort']) ? sanitize_text_field($_POST['sort']) : 'date';
    switch ($sort) {
        case 'price_asc':
            $args['meta_key'] = '_price';
            $args['orderby']  = 'meta_value_num';
            $args['order']    = 'ASC';
            break;
        case 'price_desc':
            $args['meta_key'] = '_price';
            $args['orderby']  = 'meta_value_num';
            $args['order']    = 'DESC';
            break;
        case 'mileage_asc':
            $args['meta_key'] = '_ananta_mileage';
            $args['orderby']  = 'meta_value_num';
            $args['order']    = 'ASC';
            break;
        default:
            $args['orderby'] = 'date';
            $args['order']   = 'DESC';
    }

    $query = new WP_Query($args);

    ob_start();

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            global $product;
            $id    = $product->get_id();
            $specs = ananta_get_vehicle_specs($id);
            $img   = wp_get_attachment_image_url($product->get_image_id(), 'medium_large') ?: 'https://placehold.co/600x400/1a1a1a/333?text=Coming+Soon';
            $wa    = ananta_get_whatsapp_url($product->get_name());
            ?>
            <article class="ananta-car-card">
                <a href="<?php the_permalink(); ?>" class="ananta-car-card__img-wrap">
                    <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" loading="lazy">
                    <?php if (!empty($specs['highlights'])) : ?>
                        <div class="ananta-car-card__tags">
                            <?php foreach (array_slice($specs['highlights'], 0, 2) as $hl) : ?>
                                <span class="ananta-highlight-tag"><?php echo esc_html($hl); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </a>
                <div class="ananta-car-card__body">
                    <h3 class="ananta-car-card__title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>
                    <div class="ananta-car-card__meta">
                        <?php if ($specs['mileage']) : ?><span><?php echo number_format((int)$specs['mileage']); ?> mi</span><?php endif; ?>
                        <?php if ($specs['transmission']) : ?><span><?php echo esc_html($specs['transmission']); ?></span><?php endif; ?>
                        <?php if ($specs['fuel_type']) : ?><span><?php echo esc_html($specs['fuel_type']); ?></span><?php endif; ?>
                    </div>
                    <div class="ananta-car-card__footer">
                        <span class="ananta-car-card__price">
                            <?php echo $specs['price'] ? '£' . number_format((int)$specs['price']) : 'POA'; ?>
                        </span>
                        <div class="ananta-car-card__actions">
                            <a href="<?php echo esc_url($wa); ?>" class="ananta-wa-btn ananta-wa-btn--card" target="_blank" rel="noopener">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.5.5 0 00.611.611l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-2.352 0-4.55-.764-6.336-2.063l-.442-.332-3.262 1.093 1.093-3.262-.332-.442A9.96 9.96 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
                                Enquire
                            </a>
                            <a href="<?php the_permalink(); ?>" class="ananta-btn-view">View</a>
                        </div>
                    </div>
                </div>
            </article>
        <?php endwhile;
    else : ?>
        <div class="ananta-listing__empty">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <h3>No cars match your filters</h3>
            <p>Try adjusting your search criteria.</p>
        </div>
    <?php endif;

    $html = ob_get_clean();
    wp_reset_postdata();

    wp_send_json_success([
        'html'       => $html,
        'found'      => $query->found_posts,
        'max_pages'  => $query->max_num_pages,
    ]);
}
