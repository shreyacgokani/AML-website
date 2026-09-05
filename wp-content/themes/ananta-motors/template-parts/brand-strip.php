<?php
/**
 * Ananta Motors — Brand Trust Strip (above footer, site-wide)
 */
defined('ABSPATH') || exit;

$shop_url = get_permalink(wc_get_page_id('shop'));
$wa_url   = 'https://wa.me/' . ANANTA_WHATSAPP_NUMBER . '?text=' . rawurlencode('Hi Ananta Motors, I\'d like to know about your latest offers.');
?>

<section class="ananta-brand-strip">
    <div class="ananta-container">
        <div class="ananta-brand-strip__grid">
            <a href="<?php echo esc_url(home_url('/about')); ?>" class="ananta-brand-pillar">
                <div class="ananta-brand-pillar__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div class="ananta-brand-pillar__text">
                    <strong>London's Trusted Dealer</strong>
                    <span>Premium pre-owned vehicles, every car HPI-cleared</span>
                </div>
            </a>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="ananta-brand-pillar">
                <div class="ananta-brand-pillar__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                </div>
                <div class="ananta-brand-pillar__text">
                    <strong>Expert Guidance</strong>
                    <span>Honest advice from our UK car specialists</span>
                </div>
            </a>
            <a href="<?php echo esc_url($wa_url); ?>" class="ananta-brand-pillar" target="_blank" rel="noopener">
                <div class="ananta-brand-pillar__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                </div>
                <div class="ananta-brand-pillar__text">
                    <strong>Exclusive Offers</strong>
                    <span>Part-exchange deals &amp; seasonal savings</span>
                </div>
            </a>
            <a href="<?php echo esc_url($shop_url); ?>" class="ananta-brand-pillar">
                <div class="ananta-brand-pillar__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                </div>
                <div class="ananta-brand-pillar__text">
                    <strong>Finance &amp; Insurance</strong>
                    <span>PCP, HP &amp; insurance support arranged</span>
                </div>
            </a>
            <a href="<?php echo esc_url(home_url('/delivery-collection')); ?>" class="ananta-brand-pillar">
                <div class="ananta-brand-pillar__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="3" width="15" height="13" rx="2"/><path d="M16 8h4l3 4v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                </div>
                <div class="ananta-brand-pillar__text">
                    <strong>Nationwide Delivery</strong>
                    <span>Free within M25 &mdash; collect or deliver UK-wide</span>
                </div>
            </a>
        </div>
    </div>
</section>
