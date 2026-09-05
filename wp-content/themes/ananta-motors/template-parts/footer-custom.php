<?php
/**
 * Ananta Motors — Custom Footer
 */
defined('ABSPATH') || exit;
?>

<footer class="ananta-footer ananta-noise">
    <div class="ananta-footer__top">
        <div class="ananta-container">
            <div class="ananta-footer__grid">

                <div class="ananta-footer__col" data-animate="fade-up">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="ananta-footer__logo">
                        <img src="<?php echo esc_url(content_url('/uploads/2026/08/ananta_shield_transparent.png')); ?>" alt="Ananta Motors Ltd" width="200" height="88">
                    </a>
                    <p class="ananta-footer__tagline">Driven by Trust | Built for Tomorrow</p>
                    <p class="ananta-footer__desc">London's trusted destination for premium pre-owned vehicles. Every car undergoes our rigorous 100-point inspection and comes with complete HPI clearance.</p>
                    <div class="ananta-footer__badges">
                        <span class="ananta-badge ananta-badge--green">FCA Regulated</span>
                        <span class="ananta-badge ananta-badge--green">HPI Clear</span>
                    </div>
                </div>

                <div class="ananta-footer__col" data-animate="fade-up">
                    <h4 class="ananta-footer__heading">Quick Links</h4>
                    <ul class="ananta-footer__links">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                        <li><a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>">Browse Cars</a></li>
                        <li><a href="<?php echo esc_url(home_url('/about')); ?>">About Us</a></li>
                        <li><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
                        <li><a href="<?php echo esc_url(home_url('/privacy-policy')); ?>">Privacy Policy</a></li>
                        <li><a href="<?php echo esc_url(home_url('/terms-and-conditions')); ?>">Terms &amp; Conditions</a></li>
                        <li><a href="<?php echo esc_url(home_url('/delivery-collection')); ?>">Delivery &amp; Collection</a></li>
                    </ul>
                </div>

                <div class="ananta-footer__col" data-animate="fade-up">
                    <h4 class="ananta-footer__heading">Visit Us</h4>
                    <address class="ananta-footer__address">
                        <p>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            226 Charlton Road<br>Harrow<br>HA3 9HJ
                        </p>
                        <p>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                            <a href="tel:+447377980555">+44 7377 980555</a>
                        </p>
                    </address>

                    <h4 class="ananta-footer__heading ananta-footer__heading--hours">Opening Hours</h4>
                    <ul class="ananta-footer__hours">
                        <li><span>Monday – Friday</span><span>9:00 AM – 7:00 PM</span></li>
                        <li><span>Saturday</span><span>10:00 AM – 5:00 PM</span></li>
                        <li><span>Sunday</span><span>By Appointment</span></li>
                    </ul>
                </div>

                <div class="ananta-footer__col" data-animate="fade-up">
                    <h4 class="ananta-footer__heading">Find Us</h4>
                    <div class="ananta-footer__map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2478.580661927426!2d-0.29727402383043117!3d51.59424840435566!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x487613f9e3392e89%3A0xc821bab870ff696e!2s226%20Charlton%20Rd%2C%20Harrow%20HA3%209HJ%2C%20UK!5e0!3m2!1sen!2sin!4v1785959606624!5m2!1sen!2sin"
                            width="100%"
                            height="180"
                            style="border:0; border-radius: 12px;"
                            allowfullscreen=""
                            loading="lazy">
                        </iframe>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="ananta-line"></div>

    <div class="ananta-footer__bottom">
        <div class="ananta-container ananta-footer__bottom-inner">
            <p>&copy; <?php echo date('Y'); ?> Ananta Motors Ltd. All rights reserved. Registered in England &amp; Wales.</p>
            <p>Driven by Trust | Built for Tomorrow</p>
        </div>
    </div>
</footer>
