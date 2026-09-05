<?php
/**
 * Ananta Motors — Custom Header
 */
defined('ABSPATH') || exit;

$wa_url = 'https://wa.me/' . ANANTA_WHATSAPP_NUMBER . '?text=' . rawurlencode('Hi Ananta Motors, I have a query.');
?>

<header class="ananta-header" id="anantaHeader">
    <div class="ananta-header__top-bar">
        <div class="ananta-container ananta-header__top-inner">
            <div class="ananta-header__top-left">
                <span class="ananta-header__top-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    226 Charlton Road, Harrow HA3 9HJ
                </span>
                <span class="ananta-header__top-item ananta-header__top-divider">|</span>
                <span class="ananta-header__top-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Mon–Sat: 9AM – 7PM
                </span>
            </div>
            <div class="ananta-header__top-right">
                <a href="tel:+447377980555" class="ananta-header__top-item ananta-header__top-link">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    +44 7377 980555
                </a>
            </div>
        </div>
    </div>

    <nav class="ananta-header__main">
        <div class="ananta-container ananta-header__main-inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="ananta-header__logo">
                <img src="<?php echo esc_url(content_url('/uploads/2026/08/ananta_logo_horizontal.png')); ?>" alt="Ananta Motors Ltd" width="280" height="80">
            </a>

            <div class="ananta-header__nav" id="anantaNav">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'ananta-nav',
                    'fallback_cb'    => function () {
                        echo '<ul class="ananta-nav">';
                        echo '<li class="ananta-nav__item"><a href="' . esc_url(home_url('/')) . '">Home</a></li>';
                        echo '<li class="ananta-nav__item"><a href="' . esc_url(get_permalink(wc_get_page_id('shop'))) . '">Our Cars</a></li>';
                        echo '<li class="ananta-nav__item"><a href="' . esc_url(home_url('/about')) . '">About</a></li>';
                        echo '<li class="ananta-nav__item"><a href="' . esc_url(home_url('/contact')) . '">Contact</a></li>';
                        echo '</ul>';
                    },
                ]);
                ?>
            </div>

            <div class="ananta-header__actions">
                <a href="<?php echo esc_url($wa_url); ?>" class="ananta-btn ananta-btn--primary ananta-header__cta ananta-magnetic" target="_blank" rel="noopener">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.5.5 0 00.611.611l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-2.352 0-4.55-.764-6.336-2.063l-.442-.332-3.262 1.093 1.093-3.262-.332-.442A9.96 9.96 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
                    WhatsApp
                </a>

                <button class="ananta-header__burger" id="anantaBurger" aria-label="Toggle menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </nav>
</header>
