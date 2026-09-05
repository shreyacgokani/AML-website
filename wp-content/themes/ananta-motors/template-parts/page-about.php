<?php
/**
 * Ananta Motors — About Us Page
 */
defined('ABSPATH') || exit;

$wa_url = 'https://wa.me/' . ANANTA_WHATSAPP_NUMBER . '?text=' . rawurlencode("Hi Ananta Motors, I'd like to learn more about your dealership.");
$shop_url = get_permalink(wc_get_page_id('shop'));
?>

<!-- Hero -->
<section class="ananta-page-hero">
    <div class="ananta-container">
        <span class="ananta-section__label">Our Story</span>
        <h1 class="ananta-page-hero__title">Driven by Trust.<br>Built for Tomorrow.</h1>
        <p class="ananta-page-hero__sub">Friends first, dealers second — helping London drivers find the right car for their needs.</p>
    </div>
</section>

<!-- Story Section -->
<section class="ananta-section">
    <div class="ananta-container">
        <div class="ananta-about-grid" data-animate="fade-up">
            <div class="ananta-about-grid__img">
                <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=800&q=85" alt="Ananta Motors London showroom" loading="lazy">
            </div>
            <div class="ananta-about-grid__text">
                <span class="ananta-section__label">Who We Are</span>
                <h2>A Different Kind of Dealership</h2>
                <p>At Ananta Motors, we're friends looking forward to serving you — taking the time to understand what you need, then finding the car that fits your life, not just a price tag.</p>
                <p>Ananta Motors was founded with a simple belief: buying a pre-owned car should feel just as exciting and reassuring as buying new. Based in the heart of London, we specialise in sourcing the finest pre-owned luxury and performance vehicles from across the UK and Europe.</p>
                <p>Every vehicle in our collection is hand-picked by our team, undergoes a rigorous 100-point inspection, and comes with complete HPI clearance. We don't just sell cars — we build lasting relationships with our clients.</p>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="ananta-section ananta-section--alt">
    <div class="ananta-container">
        <div class="ananta-section__header" style="text-align:center; margin-bottom: var(--am-space-3xl);" data-animate="fade-up">
            <span class="ananta-section__label">Our Values</span>
            <h2 class="ananta-section__title">What Sets Us Apart</h2>
        </div>
        <div class="ananta-values-grid">
            <div class="ananta-value-card" data-animate="fade-up">
                <div class="ananta-value-card__icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--am-green-600)" stroke-width="1.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3>100-Point Inspection</h3>
                <p>Every vehicle undergoes our comprehensive mechanical, electrical, and cosmetic inspection before it reaches our showroom floor.</p>
            </div>
            <div class="ananta-value-card" data-animate="fade-up">
                <div class="ananta-value-card__icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--am-green-600)" stroke-width="1.5"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <h3>Full Transparency</h3>
                <p>Complete service history, HPI reports, MOT records, and V5C documentation provided upfront — no hidden surprises, ever.</p>
            </div>
            <div class="ananta-value-card" data-animate="fade-up">
                <div class="ananta-value-card__icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--am-green-600)" stroke-width="1.5"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h3>Customer First</h3>
                <p>We're here as friends as much as advisors — listening to your needs and matching you with the right car, then supporting you long after you drive away.</p>
            </div>
            <div class="ananta-value-card" data-animate="fade-up">
                <div class="ananta-value-card__icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--am-green-600)" stroke-width="1.5"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3>Flexible Finance</h3>
                <p>We offer competitive PCP and HP finance options through FCA-regulated partners, tailored to suit your individual circumstances.</p>
            </div>
        </div>
    </div>
</section>

<!-- Numbers Section -->
<section class="ananta-section ananta-section--green">
    <div class="ananta-container">
        <div class="ananta-stats-row" data-animate="fade-up">
            <div class="ananta-stat">
                <span class="ananta-stat__number" data-count="500">0</span><span class="ananta-stat__suffix">+</span>
                <span class="ananta-stat__label">Cars Sold</span>
            </div>
            <div class="ananta-stat">
                <span class="ananta-stat__number" data-count="98">0</span><span class="ananta-stat__suffix">%</span>
                <span class="ananta-stat__label">Customer Satisfaction</span>
            </div>
            <div class="ananta-stat">
                <span class="ananta-stat__number" data-count="15">0</span><span class="ananta-stat__suffix">+</span>
                <span class="ananta-stat__label">Years Experience</span>
            </div>
            <div class="ananta-stat">
                <span class="ananta-stat__number" data-count="100">0</span><span class="ananta-stat__suffix">pt</span>
                <span class="ananta-stat__label">Inspection Standard</span>
            </div>
        </div>
    </div>
</section>

<!-- Team / Showroom Gallery -->
<section class="ananta-section ananta-section--alt">
    <div class="ananta-container">
        <div class="ananta-about-grid ananta-about-grid--reverse" data-animate="fade-up">
            <div class="ananta-about-grid__text">
                <span class="ananta-section__label">Our Showroom</span>
                <h2>Visit Us in London</h2>
                <p>Our showroom on Charlton Road, Harrow offers a relaxed, pressure-free environment where you can take your time exploring our curated collection. Whether you're looking for a weekend sports car or a family SUV, we'll help you find the perfect match for your needs — no hard sell, just honest guidance from people who care.</p>
                <p>We also offer nationwide delivery across the UK, so you can enjoy the Ananta Motors experience wherever you are.</p>
                <div style="margin-top: var(--am-space-xl); display: flex; gap: var(--am-space-md); flex-wrap: wrap;">
                    <a href="<?php echo esc_url($shop_url); ?>" class="ananta-btn ananta-btn--primary">Browse Our Stock</a>
                    <a href="<?php echo esc_url($wa_url); ?>" class="ananta-btn ananta-btn--outline" target="_blank" rel="noopener">Get in Touch</a>
                </div>
            </div>
            <div class="ananta-about-grid__img">
                <img src="https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?w=800&q=85" alt="Premium cars in Ananta Motors showroom" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="ananta-section ananta-section--green" style="text-align:center;">
    <div class="ananta-container" style="max-width:700px;">
        <h2 class="ananta-section__title" style="color: var(--am-white);" data-animate="fade-up">Ready to Find Your Next Car?</h2>
        <p style="color: rgba(255,255,255,0.8); margin-bottom: var(--am-space-xl);" data-animate="fade-up">Browse our curated collection or chat with our team — we're here to help.</p>
        <div style="display:flex; gap:var(--am-space-md); justify-content:center; flex-wrap:wrap;" data-animate="fade-up">
            <a href="<?php echo esc_url($shop_url); ?>" class="ananta-btn ananta-btn--outline-white">Browse Cars</a>
            <a href="<?php echo esc_url($wa_url); ?>" class="ananta-btn ananta-btn--outline-white" target="_blank" rel="noopener">Chat on WhatsApp</a>
        </div>
    </div>
</section>
