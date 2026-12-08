<?php
/* Template Name: Foodka Academy */
if (!defined('ABSPATH')) exit;
get_header();
?>
<main id="main">

    <?php
    get_template_part('template-parts/academy/hero');
    ?>

    <?php
    get_template_part('template-parts/academy/featured-course');
    ?>

    <?php
    get_template_part('template-parts/academy/learning');
    ?>

    <?php
    get_template_part('template-parts/academy/testimonials');
    ?>
    <?php
    get_template_part('template-parts/home/contact-section');

    get_template_part(
        'template-parts/home/faq-section'
    );
    ?>
</main>

<?php get_footer(); ?>