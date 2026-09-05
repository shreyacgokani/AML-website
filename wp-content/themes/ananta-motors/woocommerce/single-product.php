<?php
/**
 * Ananta Motors — Single Car Detail Page
 * Inspired by AutoTrader / Cinch UK car detail pages
 */

defined('ABSPATH') || exit;
get_header();

while (have_posts()) { the_post(); }

global $product;
if (!$product || !is_a($product, 'WC_Product')) {
    $product = wc_get_product(get_the_ID());
}
if (!$product) { get_footer(); return; }

$id         = $product->get_id();
$specs      = ananta_get_vehicle_specs($id);
$wa_url     = ananta_build_wa_message($id);
$bk_url     = ananta_get_booking_url($product->get_name());
$gallery    = $product->get_gallery_image_ids();
$desc       = $product->get_description();
$images_360 = function_exists('ananta_get_360_images') ? ananta_get_360_images($id) : [];

$all_images = [];
if ($product->get_image_id()) {
    $all_images[] = wp_get_attachment_image_url($product->get_image_id(), 'full');
}
foreach ($gallery as $gid) {
    $url = wp_get_attachment_image_url($gid, 'full');
    if ($url) $all_images[] = $url;
}
if (empty($all_images)) {
    $all_images[] = 'https://placehold.co/800x500/f5f5f7/9ca3af?text=Coming+Soon';
}

$quick_specs = array_filter([
    ['label' => 'Mileage',      'value' => ananta_spec_has_value($specs['mileage']) ? number_format((int) $specs['mileage']) . ' mi' : '', 'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>'],
    ['label' => 'Fuel',         'value' => $specs['fuel_type'], 'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h8"/><path d="M14 2v6h6"/><path d="M20 8v8.5a2.5 2.5 0 0 1-5 0V12"/></svg>'],
    ['label' => 'Transmission', 'value' => $specs['transmission'], 'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="6" cy="6" r="2"/><circle cx="18" cy="6" r="2"/><circle cx="6" cy="18" r="2"/><path d="M6 8v10M18 8v4a2 2 0 0 1-2 2H8"/></svg>'],
    ['label' => 'Year',         'value' => $specs['reg_year'], 'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>'],
    ['label' => 'Body type',    'value' => $specs['body_type'], 'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 17h14M7.5 17l1-6h7l1 6M4 17l-1 2h18l-1-2"/><circle cx="7.5" cy="19.5" r="1.5"/><circle cx="16.5" cy="19.5" r="1.5"/></svg>'],
    ['label' => 'Engine size',  'value' => $specs['engine_size'], 'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 6V4M18 6V4M6 18v2M18 18v2M10 10h4M12 8v4"/></svg>'],
], function ($s) { return ananta_spec_has_value($s['value']); });

$full_specs_raw = [
    'Make'               => $specs['make'],
    'Model'              => $specs['model'],
    'Year'               => $specs['reg_year'],
    'Reg'                => $specs['plate_id'],
    'Mileage'            => ananta_spec_has_value($specs['mileage']) ? number_format((int) $specs['mileage']) . ' miles' : '',
    'Fuel'               => $specs['fuel_type'],
    'Transmission'       => $specs['transmission'],
    'Body type'          => $specs['body_type'],
    'Engine size'        => $specs['engine_size'],
    'Colour'             => $specs['colour'],
    'Number of keepers'  => ananta_spec_has_value($specs['prev_keepers']) ? (string) (int) $specs['prev_keepers'] : '',
    'ULEZ'               => ananta_format_tri_spec($specs['ulez'], 'Compliant', 'Not compliant'),
    'MOT'                => !empty($specs['mot_expiry']) ? date('d/m/Y', strtotime($specs['mot_expiry'])) : '',
    'Service History'    => $specs['service_history'],
    'HPI'                => ananta_format_tri_spec($specs['hpi_clear'], 'Clear', 'Not clear'),
    'V5C'                => ananta_format_tri_spec($specs['v5c_present'], 'Present', 'Not present'),
];
$full_specs = array_filter($full_specs_raw, 'ananta_spec_has_value');

$trust_items = array_filter([
    $specs['hpi_clear'] === '1' ? 'HPI Clear' : '',
    $specs['ulez'] === '1' ? 'ULEZ Compliant' : '',
    $specs['v5c_present'] === '1' ? 'V5C Present' : '',
    $specs['service_history'] === 'Full' ? 'Full Service History' : '',
]);
?>

<article class="ananta-car-detail" id="product-<?php echo esc_attr($id); ?>">

    <!-- ═══ BREADCRUMB ═══ -->
    <div class="ananta-car-detail__breadcrumb">
        <div class="ananta-container">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <span>/</span>
            <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>">Cars</a>
            <span>/</span>
            <span><?php the_title(); ?></span>
        </div>
    </div>

    <!-- ═══ MAIN CONTENT ═══ -->
    <div class="ananta-container">
        <div class="ananta-car-detail__grid">

            <!-- LEFT COLUMN: Gallery + Details -->
            <div class="ananta-car-detail__left">

                <!-- Gallery -->
                <div class="ananta-car-detail__gallery">
                    <?php if (!empty($images_360)) : ?>
                    <div class="ananta-sc__gallery-tabs">
                        <button class="ananta-sc__tab active" data-tab="photos">Photos (<?php echo count($all_images); ?>)</button>
                        <button class="ananta-sc__tab" data-tab="360view">360° View</button>
                    </div>
                    <?php endif; ?>

                    <div class="ananta-sc__photos" id="anantaPhotos">
                        <div class="swiper ananta-gallery-main" id="anantaGalleryMain">
                            <div class="swiper-wrapper">
                                <?php foreach ($all_images as $idx => $img_url) : ?>
                                <div class="swiper-slide">
                                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($product->get_name()); ?>"<?php echo $idx === 0 ? ' loading="eager" fetchpriority="high"' : ''; ?>>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="ananta-gallery-count">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                                <?php echo count($all_images); ?> photos
                            </div>
                        </div>
                        <?php if (count($all_images) > 1) : ?>
                        <div class="swiper ananta-gallery-thumbs" id="anantaGalleryThumbs">
                            <div class="swiper-wrapper">
                                <?php foreach ($all_images as $img_url) : ?>
                                <div class="swiper-slide">
                                    <img src="<?php echo esc_url($img_url); ?>" alt="" loading="lazy">
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($images_360)) : ?>
                    <div class="ananta-sc__360" id="ananta360View" style="display:none;">
                        <div class="ananta-360-viewer" id="ananta360Viewer" data-images='<?php echo wp_json_encode($images_360); ?>'>
                            <canvas id="ananta360Canvas"></canvas>
                            <div class="ananta-360-viewer__hint">Drag to rotate</div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Key Specs Bar (below gallery, desktop visible) -->
                <?php if (!empty($quick_specs)) : ?>
                <div class="ananta-car-detail__specs-bar" data-animate="fade-up">
                    <?php foreach ($quick_specs as $qs) : ?>
                    <div class="ananta-spec-chip">
                        <span class="ananta-spec-chip__icon"><?php echo $qs['icon']; ?></span>
                        <span class="ananta-spec-chip__text">
                            <span class="ananta-spec-chip__value"><?php echo esc_html($qs['value']); ?></span>
                            <span class="ananta-spec-chip__label"><?php echo esc_html($qs['label']); ?></span>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Description -->
                <?php if (!empty($desc)) : ?>
                <div class="ananta-car-detail__section" data-animate="fade-up">
                    <h2 class="ananta-car-detail__section-title">About This Vehicle</h2>
                    <div class="ananta-car-detail__description">
                        <?php echo wpautop(wptexturize($desc)); ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Full Specifications -->
                <?php if (!empty($full_specs)) : ?>
                <div class="ananta-car-detail__section" data-animate="fade-up">
                    <h2 class="ananta-car-detail__section-title">Full Specifications</h2>
                    <div class="ananta-car-detail__specs-table">
                        <?php foreach ($full_specs as $label => $value) : ?>
                        <div class="ananta-spec-row">
                            <span class="ananta-spec-row__label"><?php echo esc_html($label); ?></span>
                            <span class="ananta-spec-row__value"><?php echo esc_html($value); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Trust & Safety -->
                <?php if (!empty($trust_items)) : ?>
                <div class="ananta-car-detail__section" data-animate="fade-up">
                    <h2 class="ananta-car-detail__section-title">Trust &amp; Safety</h2>
                    <div class="ananta-trust-checks">
                        <?php foreach ($trust_items as $item) : ?>
                        <div class="ananta-trust-check">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--am-green-600)" stroke-width="2"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span><?php echo esc_html($item); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

            </div>

            <!-- RIGHT COLUMN: Sticky sidebar -->
            <aside class="ananta-car-detail__sidebar">
                <div class="ananta-car-detail__sidebar-inner">

                    <!-- Price Card -->
                    <div class="ananta-price-card">
                        <h1 class="ananta-price-card__title"><?php the_title(); ?></h1>
                        <div class="ananta-price-card__price">
                            <?php echo $specs['price'] ? '£' . number_format((int)$specs['price']) : 'Price on Application'; ?>
                        </div>

                        <?php if (!empty($trust_items)) : ?>
                        <div class="ananta-price-card__badges">
                            <?php foreach (array_slice($trust_items, 0, 3) as $badge) : ?>
                            <span class="ananta-price-card__badge">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="var(--am-green-600)" stroke="none"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                                <?php echo esc_html($badge); ?>
                            </span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <!-- CTA Buttons -->
                        <div class="ananta-price-card__actions">
                            <a href="<?php echo esc_url($wa_url); ?>" class="ananta-cta-btn ananta-cta-btn--whatsapp" target="_blank" rel="noopener">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.5.5 0 00.611.611l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-2.352 0-4.55-.764-6.336-2.063l-.442-.332-3.262 1.093 1.093-3.262-.332-.442A9.96 9.96 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
                                Chat on WhatsApp
                            </a>
                            <a href="<?php echo esc_url($bk_url); ?>" class="ananta-cta-btn ananta-cta-btn--booking" target="_blank" rel="noopener">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                Book a Viewing
                            </a>
                        </div>

                        <p class="ananta-price-card__note">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                            Or call us: <a href="tel:+447377980555">+44 7377 980555</a>
                        </p>
                    </div>

                    <!-- Finance Teaser -->
                    <div class="ananta-finance-card">
                        <h3>Finance Available</h3>
                        <p>PCP &amp; HP options available. Subject to status.</p>
                        <a href="<?php echo esc_url($wa_url); ?>" class="ananta-finance-card__link" target="_blank" rel="noopener">Enquire about finance &rarr;</a>
                    </div>

                    <!-- Delivery Info -->
                    <div class="ananta-delivery-card">
                        <div class="ananta-delivery-card__icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--am-green-600)" stroke-width="1.5"><rect x="1" y="3" width="15" height="13" rx="2"/><path d="M16 8h4l3 4v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                        </div>
                        <div>
                            <h4>Nationwide Delivery</h4>
                            <p>Free within M25 &middot; UK-wide from &pound;149</p>
                        </div>
                    </div>
                </div>
            </aside>

        </div>
    </div>

    <!-- ═══ RELATED CARS ═══ -->
    <?php
    $related_ids = wc_get_related_products($id, 3);
    if (!empty($related_ids)) :
        $related = array_map('wc_get_product', $related_ids);
    ?>
    <section class="ananta-section ananta-section--alt" style="margin-top: var(--am-space-3xl);">
        <div class="ananta-container">
            <div class="ananta-section__header" style="text-align:center; margin-bottom: var(--am-space-2xl);" data-animate="fade-up">
                <span class="ananta-section__label">You May Also Like</span>
                <h2 class="ananta-section__title">Similar Vehicles</h2>
            </div>
            <div class="ananta-featured-grid" data-animate="stagger-up">
                <?php foreach ($related as $rp) :
                    if (!$rp) continue;
                    $rid   = $rp->get_id();
                    $rspec = ananta_get_vehicle_specs($rid);
                    $rimg  = wp_get_attachment_image_url($rp->get_image_id(), 'medium_large') ?: 'https://placehold.co/600x400/f5f5f7/9ca3af?text=Coming+Soon';
                    $rwa   = ananta_get_whatsapp_url($rp->get_name());
                ?>
                <article class="ananta-car-card">
                    <a href="<?php echo esc_url(get_permalink($rid)); ?>" class="ananta-car-card__img-wrap">
                        <img src="<?php echo esc_url($rimg); ?>" alt="<?php echo esc_attr($rp->get_name()); ?>" loading="lazy">
                    </a>
                    <div class="ananta-car-card__body">
                        <h3 class="ananta-car-card__title"><a href="<?php echo esc_url(get_permalink($rid)); ?>"><?php echo esc_html($rp->get_name()); ?></a></h3>
                        <div class="ananta-car-card__meta">
                            <?php if ($rspec['mileage']) : ?><span><?php echo number_format((int)$rspec['mileage']); ?> mi</span><?php endif; ?>
                            <?php if ($rspec['transmission']) : ?><span><?php echo esc_html($rspec['transmission']); ?></span><?php endif; ?>
                            <?php if ($rspec['fuel_type']) : ?><span><?php echo esc_html($rspec['fuel_type']); ?></span><?php endif; ?>
                        </div>
                        <div class="ananta-car-card__footer">
                            <span class="ananta-car-card__price"><?php echo $rspec['price'] ? '£' . number_format((int)$rspec['price']) : 'POA'; ?></span>
                            <div class="ananta-car-card__actions">
                                <a href="<?php echo esc_url($rwa); ?>" class="ananta-wa-btn ananta-wa-btn--card" target="_blank" rel="noopener">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.5.5 0 00.611.611l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-2.352 0-4.55-.764-6.336-2.063l-.442-.332-3.262 1.093 1.093-3.262-.332-.442A9.96 9.96 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
                                    Enquire
                                </a>
                                <a href="<?php echo esc_url(get_permalink($rid)); ?>" class="ananta-btn-view">View</a>
                            </div>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Sticky Mobile Bar -->
    <div class="ananta-sticky-bar" id="anantaStickyBar">
        <div class="ananta-sticky-bar__price">
            <?php echo $specs['price'] ? '£' . number_format((int)$specs['price']) : 'POA'; ?>
        </div>
        <div class="ananta-sticky-bar__actions">
            <a href="<?php echo esc_url($wa_url); ?>" class="ananta-sticky-btn ananta-sticky-btn--wa" target="_blank" rel="noopener">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.5.5 0 00.611.611l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-2.352 0-4.55-.764-6.336-2.063l-.442-.332-3.262 1.093 1.093-3.262-.332-.442A9.96 9.96 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
                WhatsApp
            </a>
            <a href="<?php echo esc_url($bk_url); ?>" class="ananta-sticky-btn ananta-sticky-btn--book" target="_blank" rel="noopener">Book Viewing</a>
        </div>
    </div>
</article>

<?php get_footer(); ?>
