<?php

if (!defined('ABSPATH')) {
    exit;
}

$prefix = 'foodka_academy_testimonials_';

$kicker = get_theme_mod(
    $prefix . 'text_1',
    'FOODKA ACADEMY · LEARNER PERSPECTIVES'
);

$heading = get_theme_mod(
    $prefix . 'heading_1',
    "A little learning.\nA new perspective."
);

$disclosure_label = get_theme_mod(
    $prefix . 'text_2',
    'Sample testimonials'
);

$disclosure_description = get_theme_mod(
    $prefix . 'description_1',
    'Illustrative quotes for this website prototype. These are not verified learner reviews.'
);


/**
 * Fetch published Testimonials.
 */
$testimonials = new WP_Query(array(
    'post_type'      => 'foodka_testimonial',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'no_found_rows'  => true,

    'orderby' => array(
        'menu_order' => 'ASC',
        'date'       => 'DESC',
    ),
));

?>

<?php if ($testimonials->have_posts() || is_customize_preview()) : ?>

<section
    class="pad testimonials-section testimonials-academy"
    id="testimonials"
    aria-labelledby="testimonials-heading"
>

    <div class="section-top">

        <div>

            <span class="kicker">
                <?php echo esc_html($kicker); ?>
            </span>

            <h2 id="testimonials-heading">
                <?php echo nl2br(esc_html($heading)); ?>
            </h2>

        </div>

        <?php if ($disclosure_label || $disclosure_description) : ?>

            <div class="testimonial-disclosure">

                <?php if ($disclosure_label) : ?>

                    <span class="sample-label">
                        <?php echo esc_html($disclosure_label); ?>
                    </span>

                <?php endif; ?>

                <?php if ($disclosure_description) : ?>

                    <p>
                        <?php echo esc_html($disclosure_description); ?>
                    </p>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>


    <div class="testimonial-grid">

        <?php if ($testimonials->have_posts()) : ?>

            <?php while ($testimonials->have_posts()) : ?>

                <?php

                $testimonials->the_post();

                $post_id = get_the_ID();

                $name = get_the_title();

                $designation = get_post_meta(
                    $post_id,
                    '_foodka_testimonial_designation',
                    true
                );

                $avatar = get_post_meta(
                    $post_id,
                    '_foodka_testimonial_avatar',
                    true
                );

                $label = get_post_meta(
                    $post_id,
                    '_foodka_testimonial_label',
                    true
                );

                if (!$avatar) {
                    $avatar = wp_html_excerpt($name, 1, '');
                }

                $content = get_the_content();

                ?>

                <figure class="testimonial-card">

                    <span
                        class="testimonial-quote-mark"
                        aria-hidden="true"
                    >
                        “
                    </span>

                    <?php if ($label) : ?>

                        <figcaption class="sample-label">
                            <?php echo esc_html($label); ?>
                        </figcaption>

                    <?php endif; ?>


                    <blockquote>

                        <?php
                        echo wp_kses_post(
                            wpautop(
                                wp_strip_all_tags($content)
                            )
                        );
                        ?>

                    </blockquote>


                    <div class="testimonial-person">

                        <span
                            class="testimonial-avatar"
                            aria-hidden="true"
                        >
                            <?php echo esc_html($avatar); ?>
                        </span>

                        <div>

                            <strong>
                                <?php echo esc_html($name); ?>
                            </strong>

                            <?php if ($designation) : ?>

                                <span>
                                    <?php echo esc_html($designation); ?>
                                </span>

                            <?php endif; ?>

                        </div>

                    </div>

                </figure>

            <?php endwhile; ?>

        <?php elseif (is_customize_preview()) : ?>

            <p>
                No testimonials found.
                Please add testimonials from the WordPress Dashboard.
            </p>

        <?php endif; ?>

    </div>

</section>

<?php endif; ?>

<?php wp_reset_postdata(); ?>