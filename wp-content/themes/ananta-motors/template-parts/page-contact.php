<?php
/**
 * Ananta Motors — Contact Page
 */
defined('ABSPATH') || exit;

$wa_url = 'https://wa.me/' . ANANTA_WHATSAPP_NUMBER . '?text=' . rawurlencode("Hi Ananta Motors, I have a query.");
?>

<!-- Hero -->
<section class="ananta-page-hero">
    <div class="ananta-container">
        <span class="ananta-section__label">Get in Touch</span>
        <h1 class="ananta-page-hero__title">We'd Love to<br>Hear From You</h1>
        <p class="ananta-page-hero__sub">Whether you have a question about a vehicle, want to arrange a viewing, or just fancy a chat — our team is ready to help.</p>
    </div>
</section>

<!-- Contact Cards + Map -->
<section class="ananta-section">
    <div class="ananta-container">
        <div class="ananta-contact-grid" data-animate="fade-up">

            <!-- Contact Methods -->
            <div class="ananta-contact-methods">
                <div class="ananta-contact-card">
                    <div class="ananta-contact-card__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--am-green-600)" stroke-width="1.5"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <h3>Call Us</h3>
                    <p><a href="tel:+447377980555">+44 7377 980555</a></p>
                    <p class="ananta-contact-card__note">Mon–Fri: 9am–7pm &middot; Sat: 10am–5pm</p>
                </div>

                <a href="<?php echo esc_url($wa_url); ?>" class="ananta-contact-card ananta-contact-card--wa" target="_blank" rel="noopener">
                    <div class="ananta-contact-card__icon ananta-contact-card__icon--wa">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.5.5 0 00.611.611l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-2.352 0-4.55-.764-6.336-2.063l-.442-.332-3.262 1.093 1.093-3.262-.332-.442A9.96 9.96 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
                    </div>
                    <h3>WhatsApp</h3>
                    <p>Fastest way to reach us — tap to chat now</p>
                    <span class="ananta-contact-card__cta">Open WhatsApp &rarr;</span>
                </a>

                <div class="ananta-contact-card">
                    <div class="ananta-contact-card__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--am-green-600)" stroke-width="1.5"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h3>Email</h3>
                    <p><a href="mailto:info@anantamotors.co.uk">info@anantamotors.co.uk</a></p>
                    <p class="ananta-contact-card__note">We typically respond within 2 hours</p>
                </div>

                <div class="ananta-contact-card">
                    <div class="ananta-contact-card__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--am-green-600)" stroke-width="1.5"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3>Visit Our Showroom</h3>
                    <p>226 Charlton Road<br>Harrow<br>HA3 9HJ</p>
                    <p class="ananta-contact-card__note">Free parking available for viewings</p>
                </div>
            </div>

            <!-- Map -->
            <div class="ananta-contact-map">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2478.580661927426!2d-0.29727402383043117!3d51.59424840435566!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x487613f9e3392e89%3A0xc821bab870ff696e!2s226%20Charlton%20Rd%2C%20Harrow%20HA3%209HJ%2C%20UK!5e0!3m2!1sen!2sin!4v1785959606624!5m2!1sen!2sin"
                    width="100%"
                    height="500"
                    style="border:0; display:block;"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>
            </div>

        </div>
    </div>
</section>

<!-- Opening Hours -->
<section class="ananta-section ananta-section--alt">
    <div class="ananta-container" style="max-width: 700px; text-align: center;">
        <div class="ananta-section__header" style="margin-bottom: var(--am-space-2xl);" data-animate="fade-up">
            <span class="ananta-section__label">When to Visit</span>
            <h2 class="ananta-section__title">Opening Hours</h2>
        </div>
        <div class="ananta-hours-table" data-animate="fade-up">
            <div class="ananta-hours-row">
                <span>Monday – Friday</span><span>9:00 AM – 7:00 PM</span>
            </div>
            <div class="ananta-hours-row">
                <span>Saturday</span><span>10:00 AM – 5:00 PM</span>
            </div>
            <div class="ananta-hours-row">
                <span>Sunday</span><span>By Appointment Only</span>
            </div>
            <div class="ananta-hours-row">
                <span>Bank Holidays</span><span>Closed</span>
            </div>
        </div>
        <p style="margin-top: var(--am-space-lg); color: var(--am-text-secondary); font-size: var(--am-text-sm);">
            Viewings outside of regular hours can be arranged by contacting us in advance.
        </p>
    </div>
</section>
