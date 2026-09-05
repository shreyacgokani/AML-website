<?php
/**
 * Ananta Motors — Homepage Template
 * Section copy loads from private WP pages (IDs in ananta_home_section_ids).
 * Featured cars stay WooCommerce. Testimonials come from the plugin.
 */
get_header();

$shop_url = get_permalink(wc_get_page_id('shop'));
$wa_url   = 'https://wa.me/' . ANANTA_WHATSAPP_NUMBER . '?text=' . rawurlencode('Hi Ananta Motors, I\'d like to browse your latest stock.');

$makes      = get_terms(['taxonomy' => 'car_make', 'hide_empty' => false]);
$body_types = get_terms(['taxonomy' => 'body_type', 'hide_empty' => false]);
$fuel_types = get_terms(['taxonomy' => 'fuel_type', 'hide_empty' => false]);

$banner   = ananta_get_home_section('banner');
$trust    = ananta_get_home_section('trust');
$feat_hdr = ananta_get_home_section('featured_header');
$how      = ananta_get_home_section('how_it_works');
$stats    = ananta_get_home_section('stats');
$cta      = ananta_get_home_section('cta');

$featured = wc_get_products([
    'limit'    => 6,
    'status'   => 'publish',
    'orderby'  => 'date',
    'order'    => 'DESC',
    'featured' => true,
]);
if (empty($featured)) {
    $featured = wc_get_products([
        'limit'   => 6,
        'status'  => 'publish',
        'orderby' => 'date',
        'order'   => 'DESC',
    ]);
}

$testimonials = function_exists('ananta_get_testimonials')
    ? ananta_get_testimonials(6)
    : [];

$banner_img = ($banner && !empty($banner['image']))
    ? $banner['image']
    : 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=900&q=85';
$banner_html = ($banner && !empty($banner['content']))
    ? apply_filters('the_content', $banner['content'])
    : '';
?>

<!-- ═══════ HERO ═══════ -->
<section class="ananta-hero">
    <div class="ananta-hero__bg"></div>
    <div class="ananta-hero__glow" id="anantaHeroGlow" aria-hidden="true"></div>
    <div class="ananta-container ananta-hero__content">
        <div class="ananta-hero__grid">
            <div class="ananta-hero__text">
                <?php
                if ($banner_html) {
                    echo $banner_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtered via the_content
                } else {
                    ?>
                    <span class="ananta-hero__label ananta-section__label">London's Premium Pre-Owned Dealership</span>
                    <h1 class="ananta-hero__title">Find Your Perfect<br><span class="ananta-hero__title-accent">Drive</span></h1>
                    <p class="ananta-hero__subtitle">Hand-picked, HPI-clear vehicles with full inspection reports. Part-exchange welcome. Finance available (PCP &amp; HP).</p>
                    <div class="ananta-hero__cta">
                        <a href="<?php echo esc_url($shop_url); ?>" class="ananta-btn ananta-btn--primary ananta-magnetic">Browse Our Stock</a>
                        <a href="<?php echo esc_url($wa_url); ?>" class="ananta-btn ananta-btn--outline ananta-magnetic" target="_blank" rel="noopener">Chat with Us</a>
                    </div>
                    <?php
                }
                ?>
            </div>
            <div class="ananta-hero__image">
                <img src="<?php echo esc_url($banner_img); ?>" alt="<?php echo esc_attr($banner && $banner['post'] ? $banner['post']->post_title : 'Ananta Motors'); ?>" loading="eager">
            </div>
        </div>

        <form class="ananta-hero__search" action="<?php echo esc_url($shop_url); ?>" method="GET">
            <div class="ananta-search-bar">
                <div class="ananta-search-bar__field">
                    <label>Make</label>
                    <select name="car_make">
                        <option value="">Any Make</option>
                        <?php if (!is_wp_error($makes)) : foreach ($makes as $term) : ?>
                            <option value="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
                <div class="ananta-search-bar__field">
                    <label>Body Type</label>
                    <select name="body_type">
                        <option value="">Any Style</option>
                        <?php if (!is_wp_error($body_types)) : foreach ($body_types as $term) : ?>
                            <option value="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
                <div class="ananta-search-bar__field">
                    <label>Fuel Type</label>
                    <select name="fuel_type">
                        <option value="">Any Fuel</option>
                        <?php if (!is_wp_error($fuel_types)) : foreach ($fuel_types as $term) : ?>
                            <option value="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
                <div class="ananta-search-bar__field">
                    <label>Budget</label>
                    <select name="max_price">
                        <option value="">Any Budget</option>
                        <option value="10000">Up to £10,000</option>
                        <option value="20000">Up to £20,000</option>
                        <option value="30000">Up to £30,000</option>
                        <option value="50000">Up to £50,000</option>
                        <option value="75000">Up to £75,000</option>
                        <option value="100000">Up to £100,000</option>
                    </select>
                </div>
                <button type="submit" class="ananta-search-bar__btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Search
                </button>
            </div>
        </form>
    </div>
</section>


<!-- ═══════ TRUST PILLARS ═══════ -->
<section class="ananta-section ananta-trust-strip">
    <div class="ananta-container">
        <div class="ananta-trust-strip__grid" data-animate="stagger-up">
            <?php for ($i = 1; $i <= 4; $i++) :
                $t_title = ananta_section_meta($trust, "_am_trust_{$i}_title");
                $t_text  = ananta_section_meta($trust, "_am_trust_{$i}_text");
                if (!$t_title && !$t_text) {
                    continue;
                }
            ?>
            <div class="ananta-trust-card">
                <div class="ananta-trust-card__icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                </div>
                <h4><?php echo esc_html($t_title); ?></h4>
                <p><?php echo esc_html($t_text); ?></p>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>


<!-- ═══════ FEATURED VEHICLES (cars stay WooCommerce) ═══════ -->
<section class="ananta-section">
    <div class="ananta-container">
        <div class="ananta-section__header" data-animate="fade-up">
            <h2 class="ananta-section__title"><?php echo esc_html(ananta_section_meta($feat_hdr, '_am_title', 'Featured Vehicles')); ?></h2>
            <p class="ananta-section__subtitle"><?php echo esc_html(ananta_section_meta($feat_hdr, '_am_subtitle', 'Our latest arrivals — inspected, HPI-cleared, and ready to drive away.')); ?></p>
        </div>

        <div class="ananta-featured-grid" data-animate="stagger-up">
            <?php foreach ($featured as $product) :
                $id    = $product->get_id();
                $specs = ananta_get_vehicle_specs($id);
                $img   = wp_get_attachment_image_url($product->get_image_id(), 'medium_large') ?: 'https://placehold.co/600x400/f5f5f7/9ca3af?text=Coming+Soon';
                $wa    = ananta_get_whatsapp_url($product->get_name());
            ?>
            <article class="ananta-car-card ananta-tilt">
                <a href="<?php echo esc_url(get_permalink($id)); ?>" class="ananta-car-card__img-wrap">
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
                        <a href="<?php echo esc_url(get_permalink($id)); ?>"><?php echo esc_html($product->get_name()); ?></a>
                    </h3>
                    <div class="ananta-car-card__meta">
                        <?php if ($specs['mileage']) : ?>
                            <span><?php echo number_format((int)$specs['mileage']); ?> mi</span>
                        <?php endif; ?>
                        <?php if ($specs['transmission']) : ?>
                            <span><?php echo esc_html($specs['transmission']); ?></span>
                        <?php endif; ?>
                        <?php if ($specs['fuel_type']) : ?>
                            <span><?php echo esc_html($specs['fuel_type']); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="ananta-car-card__footer">
                        <span class="ananta-car-card__price">
                            <?php echo $specs['price'] ? '£' . number_format((int)$specs['price']) : 'POA'; ?>
                        </span>
                        <a href="<?php echo esc_url($wa); ?>" class="ananta-wa-btn ananta-wa-btn--card" target="_blank" rel="noopener">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.5.5 0 00.611.611l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-2.352 0-4.55-.764-6.336-2.063l-.442-.332-3.262 1.093 1.093-3.262-.332-.442A9.96 9.96 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
                            Enquire
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center; margin-top: var(--am-space-2xl);" data-animate="fade-up">
            <a href="<?php echo esc_url($shop_url); ?>" class="ananta-btn ananta-btn--outline ananta-magnetic">
                <?php echo esc_html(ananta_section_meta($feat_hdr, '_am_cta_primary', 'View All Cars')); ?>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
    </div>
</section>


<!-- ═══════ HOW IT WORKS ═══════ -->
<section class="ananta-section ananta-section--alt">
    <div class="ananta-container">
        <div class="ananta-section__header" data-animate="fade-up" style="text-align:center; margin-bottom: var(--am-space-3xl);">
            <h2 class="ananta-section__title"><?php echo esc_html(ananta_section_meta($how, '_am_title', 'How It Works')); ?></h2>
            <p class="ananta-section__subtitle" style="margin: 0 auto;"><?php echo esc_html(ananta_section_meta($how, '_am_subtitle', 'From browsing to driving — we make buying your next car effortless.')); ?></p>
        </div>

        <div class="ananta-steps" data-animate="stagger-up">
            <?php
            $step_shown = 0;
            for ($i = 1; $i <= 4; $i++) :
                $s_title = ananta_section_meta($how, "_am_step_{$i}_title");
                $s_text  = ananta_section_meta($how, "_am_step_{$i}_text");
                if (!$s_title && !$s_text) {
                    continue;
                }
                if ($step_shown > 0) :
            ?>
            <div class="ananta-step__connector"><svg width="40" height="2"><line x1="0" y1="1" x2="40" y2="1" stroke="currentColor" stroke-dasharray="4"/></svg></div>
            <?php endif; ?>
            <div class="ananta-step">
                <div class="ananta-step__number"><?php echo esc_html(str_pad((string) $i, 2, '0', STR_PAD_LEFT)); ?></div>
                <h4 class="ananta-step__title"><?php echo esc_html($s_title); ?></h4>
                <p><?php echo esc_html($s_text); ?></p>
            </div>
            <?php
                $step_shown++;
            endfor;
            ?>
        </div>
    </div>
</section>


<!-- ═══════ STATS ═══════ -->
<section class="ananta-section ananta-section--green">
    <div class="ananta-container">
        <div class="ananta-section__header" style="text-align:center; margin-bottom: var(--am-space-2xl);" data-animate="fade-up">
            <h2 class="ananta-section__title" style="color: var(--am-white);"><?php echo esc_html(ananta_section_meta($stats, '_am_title', 'Trusted by London Drivers')); ?></h2>
            <p class="ananta-section__subtitle" style="margin: 0 auto; color: var(--am-green-200);"><?php echo esc_html(ananta_section_meta($stats, '_am_subtitle', 'Premium pre-owned vehicles with full transparency, expert guidance, and nationwide delivery.')); ?></p>
        </div>
        <div class="ananta-stats" data-animate="stagger-up">
            <?php for ($i = 1; $i <= 4; $i++) :
                $n = ananta_section_meta($stats, "_am_stat_{$i}_number");
                $sfx = ananta_section_meta($stats, "_am_stat_{$i}_suffix");
                $lab = ananta_section_meta($stats, "_am_stat_{$i}_label");
                if ($n === '' && $lab === '') {
                    continue;
                }
            ?>
            <div class="ananta-stat">
                <span class="ananta-stat__number ananta-counter" data-target="<?php echo esc_attr($n); ?>" data-suffix="<?php echo esc_attr($sfx); ?>">0</span>
                <span class="ananta-stat__label"><?php echo esc_html($lab); ?></span>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>


<!-- ═══════ TESTIMONIALS (plugin CPT) ═══════ -->
<section class="ananta-section">
    <div class="ananta-container">
        <div class="ananta-section__header" data-animate="fade-up" style="text-align:center; margin-bottom: var(--am-space-3xl);">
            <h2 class="ananta-section__title">What Our Clients Say</h2>
        </div>

        <?php if (!empty($testimonials)) : ?>
        <div class="ananta-testimonials" data-animate="stagger-up">
            <?php foreach ($testimonials as $tm) :
                $stars = (int) $tm['stars'];
            ?>
            <div class="ananta-testimonial">
                <div class="ananta-testimonial__stars"><?php echo esc_html(str_repeat('★', $stars) . str_repeat('☆', max(0, 5 - $stars))); ?></div>
                <p class="ananta-testimonial__text">"<?php echo esc_html($tm['text']); ?>"</p>
                <div class="ananta-testimonial__author">
                    <span class="ananta-testimonial__name"><?php echo esc_html($tm['name'] ?: $tm['title']); ?></span>
                    <?php if (!empty($tm['location'])) : ?>
                        <span class="ananta-testimonial__location"><?php echo esc_html($tm['location']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else : ?>
        <p style="text-align:center;color:var(--am-text-secondary);">Add testimonials from <strong>WP Admin → Testimonials</strong>.</p>
        <?php endif; ?>
    </div>
</section>


<!-- ═══════ FINAL CTA ═══════ -->
<section class="ananta-section ananta-section--green" style="text-align:center; background: linear-gradient(135deg, var(--am-green-800) 0%, var(--am-green-900) 100%);">
    <div class="ananta-container" data-animate="fade-up">
        <h2 class="ananta-section__title" style="color: var(--am-white); margin-bottom: var(--am-space-lg);"><?php echo esc_html(ananta_section_meta($cta, '_am_title', 'Start Your Journey Today')); ?></h2>
        <p class="ananta-section__subtitle" style="margin: 0 auto var(--am-space-xl); color: var(--am-green-200);"><?php echo esc_html(ananta_section_meta($cta, '_am_subtitle', 'Browse our collection or message us on WhatsApp for personalised recommendations.')); ?></p>
        <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
            <a href="<?php echo esc_url($shop_url); ?>" class="ananta-btn ananta-btn--outline-white ananta-magnetic"><?php echo esc_html(ananta_section_meta($cta, '_am_cta_primary', 'Browse Cars')); ?></a>
            <a href="<?php echo esc_url($wa_url); ?>" class="ananta-btn ananta-btn--whatsapp ananta-magnetic" target="_blank" rel="noopener" style="flex:unset; min-width:unset;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.5.5 0 00.611.611l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-2.352 0-4.55-.764-6.336-2.063l-.442-.332-3.262 1.093 1.093-3.262-.332-.442A9.96 9.96 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
                <?php echo esc_html(ananta_section_meta($cta, '_am_cta_secondary', 'WhatsApp Us')); ?>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
