<?php
/**
 * Ananta Motors — Legal Pages (Privacy, Terms, Delivery)
 */
defined('ABSPATH') || exit;

$slug = $args['slug'] ?? get_post_field('post_name', get_the_ID());

$legal_content = [];

// ─── Privacy Policy ──────────────────────────────────────────────
$legal_content['privacy-policy'] = [
    'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--am-green-600)" stroke-width="1.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>',
    'subtitle' => 'Your privacy matters to us. This policy explains how we collect, use, and protect your personal information.',
    'updated' => '1 July 2026',
    'sections' => [
        ['title' => '1. Information We Collect', 'content' => '
            <p>We may collect the following personal information when you interact with our website or services:</p>
            <ul>
                <li><strong>Contact Information:</strong> Name, email address, telephone number, postal address</li>
                <li><strong>Vehicle Enquiry Data:</strong> Details about vehicles you\'re interested in, viewing preferences</li>
                <li><strong>Financial Information:</strong> Only when required for finance applications, processed by our FCA-regulated partners</li>
                <li><strong>Website Usage Data:</strong> IP address, browser type, pages visited, referring site (via cookies)</li>
                <li><strong>Communication Records:</strong> WhatsApp messages, emails, and phone call records related to enquiries</li>
            </ul>
        '],
        ['title' => '2. How We Use Your Information', 'content' => '
            <p>We use your personal data for the following purposes:</p>
            <ul>
                <li>Responding to vehicle enquiries and booking viewings</li>
                <li>Processing part-exchange valuations</li>
                <li>Facilitating finance applications through our regulated partners</li>
                <li>Sending relevant vehicle recommendations (with your consent)</li>
                <li>Improving our website and services</li>
                <li>Complying with legal and regulatory obligations</li>
            </ul>
        '],
        ['title' => '3. Legal Basis for Processing', 'content' => '
            <p>We process your personal data under the following legal bases as defined by UK GDPR:</p>
            <ul>
                <li><strong>Consent:</strong> When you submit an enquiry or opt in to marketing communications</li>
                <li><strong>Contractual Necessity:</strong> When processing is required to fulfil a vehicle purchase or service agreement</li>
                <li><strong>Legitimate Interest:</strong> For improving our services and following up on genuine enquiries</li>
                <li><strong>Legal Obligation:</strong> For regulatory compliance, including FCA and HMRC requirements</li>
            </ul>
        '],
        ['title' => '4. Data Sharing', 'content' => '
            <p>We do not sell your personal data. We may share information with:</p>
            <ul>
                <li>FCA-regulated finance providers (for finance applications only)</li>
                <li>HPI/vehicle history check providers</li>
                <li>DVLA (for vehicle registration transfers)</li>
                <li>Our website hosting and analytics providers (anonymised data)</li>
                <li>Legal authorities when required by law</li>
            </ul>
        '],
        ['title' => '5. Data Retention', 'content' => '
            <p>We retain your personal data only for as long as necessary:</p>
            <ul>
                <li><strong>Vehicle enquiries:</strong> 24 months from last contact</li>
                <li><strong>Completed transactions:</strong> 7 years (HMRC requirement)</li>
                <li><strong>Marketing consent:</strong> Until you withdraw consent</li>
                <li><strong>Website analytics:</strong> 26 months (anonymised)</li>
            </ul>
        '],
        ['title' => '6. Your Rights', 'content' => '
            <p>Under UK GDPR, you have the right to:</p>
            <ul>
                <li>Access the personal data we hold about you</li>
                <li>Request correction of inaccurate data</li>
                <li>Request deletion of your data (right to be forgotten)</li>
                <li>Object to or restrict processing</li>
                <li>Data portability</li>
                <li>Withdraw consent at any time</li>
            </ul>
            <p>To exercise these rights, contact us at <a href="mailto:privacy@anantamotors.co.uk">privacy@anantamotors.co.uk</a> or call <a href="tel:+447377980555">+44 7377 980555</a>.</p>
        '],
        ['title' => '7. Cookies', 'content' => '
            <p>Our website uses cookies to enhance your experience. These include:</p>
            <ul>
                <li><strong>Essential Cookies:</strong> Required for website functionality</li>
                <li><strong>Analytics Cookies:</strong> Help us understand how visitors use our site (Google Analytics)</li>
                <li><strong>Preference Cookies:</strong> Remember your filter and display preferences</li>
            </ul>
            <p>You can manage cookie preferences through your browser settings.</p>
        '],
        ['title' => '8. Contact', 'content' => '
            <p>For any privacy-related queries:</p>
            <p><strong>Ananta Motors Ltd</strong><br>226 Charlton Road, Harrow HA3 9HJ<br>Email: <a href="mailto:privacy@anantamotors.co.uk">privacy@anantamotors.co.uk</a><br>Phone: <a href="tel:+447377980555">+44 7377 980555</a></p>
            <p>You also have the right to lodge a complaint with the <a href="https://ico.org.uk" target="_blank" rel="noopener">Information Commissioner\'s Office (ICO)</a>.</p>
        '],
    ],
];

// ─── Terms & Conditions ──────────────────────────────────────────
$legal_content['terms-and-conditions'] = [
    'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--am-green-600)" stroke-width="1.5"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>',
    'subtitle' => 'Please read these terms carefully before using our website or purchasing a vehicle from Ananta Motors Ltd.',
    'updated' => '1 July 2026',
    'sections' => [
        ['title' => '1. Company Information', 'content' => '
            <p>Ananta Motors Ltd is registered in England and Wales. Our registered office is at 226 Charlton Road, Harrow HA3 9HJ. All vehicle sales are conducted in accordance with the Consumer Rights Act 2015 and the Consumer Contracts (Information, Cancellation and Additional Charges) Regulations 2013.</p>
        '],
        ['title' => '2. Vehicle Listings', 'content' => '
            <p>All vehicle descriptions, photographs, and specifications on this website are provided in good faith and are believed to be accurate at the time of publication. However:</p>
            <ul>
                <li>Colours may vary slightly from photographs due to screen settings</li>
                <li>Specifications should be verified at the point of sale</li>
                <li>Prices are subject to change without notice</li>
                <li>Vehicle availability is subject to prior sale</li>
            </ul>
            <p>All prices displayed are inclusive of VAT where applicable.</p>
        '],
        ['title' => '3. Vehicle Purchases', 'content' => '
            <p>A vehicle purchase is not complete until:</p>
            <ul>
                <li>A purchase agreement has been signed by both parties</li>
                <li>Full payment or approved finance has been confirmed</li>
                <li>All required documentation has been completed</li>
            </ul>
            <p>A holding deposit may be required to reserve a vehicle. Deposit terms will be clearly explained before payment.</p>
        '],
        ['title' => '4. Finance', 'content' => '
            <p>Finance is subject to status and is provided by FCA-regulated third-party lenders. Ananta Motors Ltd acts as a credit broker, not a lender. We may receive commission from lenders, which does not affect the amount you pay. You are under no obligation to accept any finance offer.</p>
        '],
        ['title' => '5. Part Exchange', 'content' => '
            <p>Part-exchange valuations are provided based on the information supplied and are subject to physical inspection. The final valuation may differ from any initial online estimate if the vehicle\'s condition differs from what was described.</p>
        '],
        ['title' => '6. Warranty', 'content' => '
            <p>All vehicles come with a minimum 3-month warranty covering major mechanical and electrical components. Extended warranty options are available at the point of sale. Warranty terms and exclusions will be provided in writing before purchase.</p>
        '],
        ['title' => '7. Returns & Cancellations', 'content' => '
            <p>For distance sales (where you have not visited our showroom), you have a 14-day cooling-off period from the date of delivery under the Consumer Contracts Regulations 2013. The vehicle must be returned in the same condition, with no more than reasonable mileage for inspection purposes.</p>
            <p>For in-person purchases, please discuss any concerns directly with our team.</p>
        '],
        ['title' => '8. Limitation of Liability', 'content' => '
            <p>Whilst we take every care to ensure the accuracy of information on this website, Ananta Motors Ltd shall not be liable for any indirect, incidental, or consequential damages arising from the use of this website. Nothing in these terms affects your statutory rights as a consumer.</p>
        '],
        ['title' => '9. Governing Law', 'content' => '
            <p>These terms and conditions are governed by the laws of England and Wales. Any disputes shall be subject to the exclusive jurisdiction of the courts of England and Wales.</p>
        '],
    ],
];

// ─── Delivery & Collection ───────────────────────────────────────
$legal_content['delivery-and-collection'] = [
    'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--am-green-600)" stroke-width="1.5"><rect x="1" y="3" width="15" height="13" rx="2"/><path d="M16 8h4l3 4v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
    'subtitle' => 'We offer flexible delivery and collection options to make your purchase as convenient as possible.',
    'updated' => '1 July 2026',
    'sections' => [
        ['title' => '1. Collection from Our Showroom', 'content' => '
            <p>You are welcome to collect your vehicle from our Harrow showroom. We\'ll arrange a handover appointment at a time that suits you, during which we\'ll:</p>
            <ul>
                <li>Walk you through all vehicle features and controls</li>
                <li>Complete all necessary paperwork</li>
                <li>Provide all keys, documents, service history, and HPI certificate</li>
                <li>Ensure the vehicle is fully valeted and fuelled</li>
            </ul>
            <p>Free parking is available for the duration of your handover appointment.</p>
        '],
        ['title' => '2. UK Mainland Delivery', 'content' => '
            <p>We offer fully insured, enclosed transport delivery across the UK mainland:</p>
            <table class="ananta-delivery-table">
                <thead><tr><th>Area</th><th>Estimated Cost</th><th>Timeframe</th></tr></thead>
                <tbody>
                    <tr><td>Greater London (within M25)</td><td>Free</td><td>1–2 working days</td></tr>
                    <tr><td>South East England</td><td>£149</td><td>2–3 working days</td></tr>
                    <tr><td>Midlands &amp; East Anglia</td><td>£249</td><td>3–5 working days</td></tr>
                    <tr><td>North England &amp; Wales</td><td>£349</td><td>3–5 working days</td></tr>
                    <tr><td>Scotland</td><td>£449</td><td>5–7 working days</td></tr>
                </tbody>
            </table>
            <p>All deliveries are fully insured and carried out by professional vehicle transport companies. Delivery charges are provided as a guide and may vary based on exact location.</p>
        '],
        ['title' => '3. Delivery Process', 'content' => '
            <ul>
                <li>Once your purchase is confirmed and payment cleared, we\'ll arrange a delivery date</li>
                <li>You\'ll receive tracking information and an estimated delivery window</li>
                <li>A driver will contact you on the day of delivery to confirm timing</li>
                <li>Upon delivery, you\'ll be asked to inspect the vehicle and sign a delivery receipt</li>
                <li>If you spot any issues, note them on the delivery receipt immediately</li>
            </ul>
        '],
        ['title' => '4. Distance Selling Regulations', 'content' => '
            <p>If you purchase a vehicle without visiting our showroom (distance sale), you are protected by the Consumer Contracts (Information, Cancellation and Additional Charges) Regulations 2013:</p>
            <ul>
                <li>You have a <strong>14-day cooling-off period</strong> from the date of delivery</li>
                <li>To cancel, notify us in writing within 14 days</li>
                <li>The vehicle must be returned in the same condition, with no more than 100 miles added for inspection</li>
                <li>We will arrange collection at our expense</li>
                <li>A full refund will be processed within 14 days of receiving the returned vehicle</li>
            </ul>
        '],
        ['title' => '5. Part-Exchange Collection', 'content' => '
            <p>If you\'re part-exchanging a vehicle, we can arrange collection at the same time as delivery of your new car. Your part-exchange vehicle will be inspected on collection, and the agreed valuation is subject to the vehicle\'s condition matching the information provided.</p>
        '],
        ['title' => '6. Contact Us', 'content' => '
            <p>For any delivery or collection queries, get in touch:</p>
            <p>Phone: <a href="tel:+447377980555">+44 7377 980555</a><br>WhatsApp: <a href="https://wa.me/447377980555">Chat with us</a><br>Email: <a href="mailto:delivery@anantamotors.co.uk">delivery@anantamotors.co.uk</a></p>
        '],
    ],
];

$page_data = $legal_content[$slug] ?? null;
if (!$page_data) {
    echo '<section class="ananta-section" style="text-align:center; min-height:50vh; display:flex; align-items:center;"><div class="ananta-container"><h1>Page Not Found</h1></div></section>';
    return;
}

$title = get_the_title();
?>

<!-- Hero -->
<section class="ananta-page-hero ananta-page-hero--compact">
    <div class="ananta-container">
        <div class="ananta-page-hero__icon"><?php echo $page_data['icon']; ?></div>
        <h1 class="ananta-page-hero__title"><?php echo esc_html($title); ?></h1>
        <p class="ananta-page-hero__sub"><?php echo esc_html($page_data['subtitle']); ?></p>
        <p class="ananta-page-hero__meta">Last updated: <?php echo esc_html($page_data['updated']); ?></p>
    </div>
</section>

<!-- Content -->
<section class="ananta-section">
    <div class="ananta-container ananta-legal-content">
        <?php foreach ($page_data['sections'] as $i => $section) : ?>
        <div class="ananta-legal-section" data-animate="fade-up">
            <h2><?php echo esc_html($section['title']); ?></h2>
            <?php echo $section['content']; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>
