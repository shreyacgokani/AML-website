<?php
/**
 * Ananta Motors — Car Listing Page (Shop Archive)
 * AJAX-filterable sidebar, card grid, sorting, pagination.
 */

defined('ABSPATH') || exit;
get_header();

$makes         = get_terms(['taxonomy' => 'car_make', 'hide_empty' => false]);
$body_types    = get_terms(['taxonomy' => 'body_type', 'hide_empty' => false]);
$fuel_types    = get_terms(['taxonomy' => 'fuel_type', 'hide_empty' => false]);
$transmissions = get_terms(['taxonomy' => 'transmission_type', 'hide_empty' => false]);

$filter_make    = isset($_GET['car_make'])   ? sanitize_text_field($_GET['car_make'])   : '';
$filter_body    = isset($_GET['body_type'])  ? sanitize_text_field($_GET['body_type'])  : '';
$filter_fuel    = isset($_GET['fuel_type'])  ? sanitize_text_field($_GET['fuel_type'])  : '';
$filter_trans   = isset($_GET['transmission_type']) ? sanitize_text_field($_GET['transmission_type']) : '';
$filter_price   = isset($_GET['max_price']) ? absint($_GET['max_price']) : 0;

$paged = max(1, get_query_var('paged'));
$query_args = [
    'post_type'      => 'product',
    'post_status'    => 'publish',
    'posts_per_page' => 12,
    'paged'          => $paged,
    'orderby'        => 'date',
    'order'          => 'DESC',
];

$tax_query = [];
if ($filter_make) $tax_query[] = ['taxonomy' => 'car_make', 'field' => 'slug', 'terms' => $filter_make];
if ($filter_body) $tax_query[] = ['taxonomy' => 'body_type', 'field' => 'slug', 'terms' => $filter_body];
if ($filter_fuel) $tax_query[] = ['taxonomy' => 'fuel_type', 'field' => 'slug', 'terms' => $filter_fuel];
if ($filter_trans) $tax_query[] = ['taxonomy' => 'transmission_type', 'field' => 'slug', 'terms' => $filter_trans];
if (!empty($tax_query)) {
    $tax_query['relation'] = 'AND';
    $query_args['tax_query'] = $tax_query;
}
if ($filter_price) {
    $query_args['meta_query'] = [['key' => '_price', 'value' => $filter_price, 'compare' => '<=', 'type' => 'NUMERIC']];
}

$car_query = new WP_Query($query_args);
$total_found = $car_query->found_posts;
?>

<section class="ananta-listing-hero">
    <div class="ananta-container">
        <span class="ananta-section__label" data-animate="fade-up">Our Collection</span>
        <h1 data-animate="fade-up">Browse Our Cars</h1>
        <p class="ananta-listing-hero__sub" data-animate="fade-up">Every vehicle is HPI-cleared, fully inspected, and ready to drive away. Use the filters to find your perfect match.</p>
    </div>
</section>

<section class="ananta-listing">
    <div class="ananta-container ananta-listing__wrap">

        <!-- ═══ FILTER CHIPS BAR ═══ -->
        <div class="ananta-filters" id="anantaFilters">
            <div class="ananta-filters__header">
                <h3>Filter Cars</h3>
                <button type="button" class="ananta-filters__reset" id="anantaResetFilters">Reset All</button>
            </div>

            <div class="ananta-filters__row">
                <div class="ananta-filter-group">
                    <select name="car_make" class="ananta-filter-select" data-filter="car_make">
                        <option value="">Any Make</option>
                        <?php if (!is_wp_error($makes)) : foreach ($makes as $t) : ?>
                            <option value="<?php echo esc_attr($t->slug); ?>"<?php selected($filter_make, $t->slug); ?>><?php echo esc_html($t->name); ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>

                <div class="ananta-filter-group">
                    <select name="body_type" class="ananta-filter-select" data-filter="body_type">
                        <option value="">Any Style</option>
                        <?php if (!is_wp_error($body_types)) : foreach ($body_types as $t) : ?>
                            <option value="<?php echo esc_attr($t->slug); ?>"<?php selected($filter_body, $t->slug); ?>><?php echo esc_html($t->name); ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>

                <div class="ananta-filter-group">
                    <select name="fuel_type" class="ananta-filter-select" data-filter="fuel_type">
                        <option value="">Any Fuel</option>
                        <?php if (!is_wp_error($fuel_types)) : foreach ($fuel_types as $t) : ?>
                            <option value="<?php echo esc_attr($t->slug); ?>"<?php selected($filter_fuel, $t->slug); ?>><?php echo esc_html($t->name); ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>

                <div class="ananta-filter-group">
                    <select name="transmission_type" class="ananta-filter-select" data-filter="transmission_type">
                        <option value="">Transmission</option>
                        <?php if (!is_wp_error($transmissions)) : foreach ($transmissions as $t) : ?>
                            <option value="<?php echo esc_attr($t->slug); ?>"<?php selected($filter_trans, $t->slug); ?>><?php echo esc_html($t->name); ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>

                <?php $price_options = [10000, 20000, 30000, 50000, 75000, 100000]; ?>
                <div class="ananta-filter-group">
                    <select name="max_price" class="ananta-filter-select" data-filter="max_price">
                        <option value="">Any Budget</option>
                        <?php foreach ($price_options as $pv) : ?>
                            <option value="<?php echo $pv; ?>"<?php selected($filter_price, $pv); ?>>Up to &pound;<?php echo number_format($pv); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="button" class="ananta-btn ananta-btn--primary ananta-filters__apply" id="anantaApplyFilters">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Search
                </button>
            </div>
        </div>

        <!-- ═══ MAIN GRID ═══ -->
        <div class="ananta-listing__main">

            <div class="ananta-listing__toolbar">
                <div class="ananta-listing__count" id="anantaResultCount">
                    <?php printf('%d car%s found', $total_found, $total_found !== 1 ? 's' : ''); ?>
                </div>
                <div class="ananta-listing__sort">
                    <label>Sort by</label>
                    <select id="anantaSortBy" class="ananta-filter-select">
                        <option value="date">Newest Listed</option>
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                        <option value="mileage_asc">Mileage: Low to High</option>
                    </select>
                </div>
                <button class="ananta-listing__filter-toggle" id="anantaFilterToggle" aria-label="Toggle filters">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/><circle cx="8" cy="6" r="2" fill="currentColor"/><circle cx="16" cy="12" r="2" fill="currentColor"/><circle cx="10" cy="18" r="2" fill="currentColor"/></svg>
                    Filters
                </button>
            </div>

            <div class="ananta-listing__grid" id="anantaCarGrid">
                <?php if ($car_query->have_posts()) :
                    while ($car_query->have_posts()) : $car_query->the_post();
                        $product_obj = wc_get_product(get_the_ID());
                        if (!$product_obj) continue;
                        $id    = $product_obj->get_id();
                        $specs = ananta_get_vehicle_specs($id);
                        $img   = wp_get_attachment_image_url($product_obj->get_image_id(), 'medium_large') ?: 'https://placehold.co/600x400/f5f5f7/9ca3af?text=Coming+Soon';
                        $wa    = ananta_get_whatsapp_url($product_obj->get_name());
                ?>
                <article class="ananta-car-card">
                    <a href="<?php the_permalink(); ?>" class="ananta-car-card__img-wrap">
                        <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($product_obj->get_name()); ?>" loading="lazy">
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
                <?php endwhile; else : ?>
                    <div class="ananta-listing__empty">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <h3>No cars match your filters</h3>
                        <p>Try adjusting your search criteria or <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>">view all cars</a>.</p>
                    </div>
                <?php endif; wp_reset_postdata(); ?>
            </div>

            <div class="ananta-listing__pagination" id="anantaPagination">
                <?php
                echo paginate_links([
                    'total'     => $car_query->max_num_pages,
                    'current'   => $paged,
                    'prev_text' => '&larr; Previous',
                    'next_text' => 'Next &rarr;',
                    'type'      => 'list',
                ]);
                ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
