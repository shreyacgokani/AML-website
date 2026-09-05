<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="ananta-loader" id="anantaLoader">
    <img src="<?php echo esc_url(content_url('/uploads/2026/08/ananta_logo_transparent.png')); ?>" alt="Ananta Motors" class="ananta-loader__logo">
</div>

<div id="page" class="ananta-site">

<?php get_template_part('template-parts/header', 'custom'); ?>

<main id="content" class="ananta-main">
