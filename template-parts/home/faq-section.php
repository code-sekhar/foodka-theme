<?php

if (!defined('ABSPATH')) {
    exit;
}


/**
 * Check if FAQ section is enabled.
 */
$enabled = get_theme_mod(
    'foodka_faq_enabled',
    true
);

if (!$enabled) {
    return;
}


/**
 * Section Kicker.
 */
$kicker = get_theme_mod(
    'foodka_faq_kicker',
    'Foodka Global · Frequently asked questions'
);


/**
 * Section Heading.
 */
$heading = get_theme_mod(
    'foodka_faq_heading',
    'Get to know Foodka.'
);


/**
 * Number of FAQs.
 */
$posts_per_page = max(
    1,
    min(
        100,
        absint(
            get_theme_mod(
                'foodka_faq_posts_per_page',
                10
            )
        )
    )
);


/**
 * Open first FAQ by default.
 */
$open_first = get_theme_mod(
    'foodka_faq_open_first',
    false
);


/**
 * Fetch FAQ Posts.
 */
$faq_query = new WP_Query(
    array(

        'post_type'      => 'foodka_faq',
        'post_status'    => 'publish',
        'posts_per_page' => $posts_per_page,

        'orderby' => array(
            'menu_order' => 'ASC',
            'date'       => 'DESC',
        ),

        'no_found_rows' => true,

    )
);


/**
 * Hide empty section on public website.
 */
if (
    !$faq_query->have_posts() &&
    !is_customize_preview()
) {
    return;
}

?>

<section class="pad event-faq" id="foodka-page-context">

    <!-- Section Kicker -->

    <?php if ($kicker) : ?>

        <span class="kicker">

            <?php echo esc_html($kicker); ?>

        </span>

    <?php endif; ?>


    <!-- Section Heading -->

    <?php if ($heading) : ?>

        <h2>

            <?php echo esc_html($heading); ?>

        </h2>

    <?php endif; ?>


    <!-- Dynamic FAQ Items -->

    <?php if ($faq_query->have_posts()) : ?>

        <?php $index = 0; ?>

        <?php while ($faq_query->have_posts()) : ?>

            <?php

            $faq_query->the_post();

            $index++;

            ?>

            <details
                id="faq-<?php echo esc_attr($index); ?>"
                <?php if ($open_first && $index === 1) : ?>
                    open
                <?php endif; ?>
            >

                <!-- FAQ Question -->

                <summary>

                    <?php echo esc_html(get_the_title()); ?>

                </summary>


                <!-- FAQ Answer -->

                <?php the_content(); ?>

            </details>

        <?php endwhile; ?>


    <?php elseif (is_customize_preview()) : ?>

        <p>
            No FAQs found. Please add FAQs from
            the WordPress Dashboard.
        </p>

    <?php endif; ?>

</section>

<?php wp_reset_postdata(); ?>