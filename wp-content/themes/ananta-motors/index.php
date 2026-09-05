<?php
/**
 * Fallback template — shows basic post list or 404.
 */
get_header();
?>

<section class="ananta-page-hero">
    <div class="ananta-container" style="text-align:center;">
        <?php if (have_posts()) : ?>
            <h1 class="ananta-page-hero__title">Latest Posts</h1>
            </div></section>
            <section class="ananta-section"><div class="ananta-container" style="max-width:800px;">
            <?php while (have_posts()) : the_post(); ?>
                <article style="margin-bottom: var(--am-space-lg); padding: var(--am-space-xl); background: var(--am-white); border: 1px solid var(--am-border); border-radius: var(--am-radius-lg);">
                    <h2 style="margin-bottom: var(--am-space-sm);"><a href="<?php the_permalink(); ?>" style="color: var(--am-green-600); text-decoration:none;"><?php the_title(); ?></a></h2>
                    <div style="color: var(--am-text-secondary);"><?php the_excerpt(); ?></div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <h1 class="ananta-page-hero__title">Page Not Found</h1>
            <p class="ananta-page-hero__sub">The page you're looking for doesn't exist or has been moved.</p>
            <div style="margin-top: var(--am-space-xl);">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="ananta-btn ananta-btn--primary">Back to Home</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
