<?php
/**
 * Ananta Motors — Generic Page Template
 * Routes to specific templates based on page slug.
 */
get_header();

$slug = get_post_field('post_name', get_the_ID());

$template_map = [
    'about'                 => 'page-about',
    'contact'               => 'page-contact',
    'privacy-policy'        => 'page-legal',
    'terms-and-conditions'  => 'page-legal',
    'delivery-and-collection' => 'page-legal',
];

if (isset($template_map[$slug])) {
    get_template_part('template-parts/' . $template_map[$slug], null, ['slug' => $slug]);
} else {
    // Default page rendering
    ?>
    <section class="ananta-section" style="padding-top: var(--am-space-4xl);">
        <div class="ananta-container" style="max-width: 800px;">
            <?php while (have_posts()) : the_post(); ?>
                <h1 data-animate="fade-up"><?php the_title(); ?></h1>
                <div class="ananta-page-content" data-animate="fade-up">
                    <?php the_content(); ?>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php
}

get_footer();
