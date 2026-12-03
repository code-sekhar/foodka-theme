<?php

if (!defined('ABSPATH')) {
    exit;
}

// Section Kicker.
$kicker = get_theme_mod(
    'foodka_universe_kicker',
    'THERE’S MORE TO FOODKA'
);

// Section Heading.
$heading = get_theme_mod(
    'foodka_universe_heading',
    'Keep exploring.'
);

// Section Link Text.
$link_text = get_theme_mod(
    'foodka_universe_link_text',
    'See the full Foodka universe'
);

// Section Link URL.
$link_url = get_theme_mod(
    'foodka_universe_link_url',
    home_url('/ecosystem/')
);


// Universe Cards Query.
$universe_query = new WP_Query(
    array(

        'post_type'      => 'foodka_universe',
        'post_status'    => 'publish',
        'posts_per_page' => -1,

        'orderby' => array(
            'menu_order' => 'ASC',
            'date'       => 'DESC',
        ),

        'no_found_rows' => true,

    )
);

?>

<section class="pad more-section" id="universe">

    <!-- Section Heading -->

    <div class="section-top">

        <div>

            <?php if ($kicker) : ?>

                <span class="kicker">
                    <?php echo esc_html($kicker); ?>
                </span>

            <?php endif; ?>

            <?php if ($heading) : ?>

                <h2>
                    <?php echo esc_html($heading); ?>
                </h2>

            <?php endif; ?>

        </div>

        <?php if ($link_text && $link_url) : ?>

            <a
                class="text-link"
                href="<?php echo esc_url($link_url); ?>"
            >
                <?php echo esc_html($link_text); ?>
            </a>

        <?php endif; ?>

    </div>


    <!-- Universe Cards -->

    <div class="more-grid">

        <?php if ($universe_query->have_posts()) : ?>

            <?php while ($universe_query->have_posts()) : ?>

                <?php

                $universe_query->the_post();

                $post_id = get_the_ID();

                $card_type = get_post_meta(
                    $post_id,
                    '_foodka_universe_type',
                    true
                );

                $badge = get_post_meta(
                    $post_id,
                    '_foodka_universe_badge',
                    true
                );

                $card_heading = get_post_meta(
                    $post_id,
                    '_foodka_universe_heading',
                    true
                );

                $description = get_post_meta(
                    $post_id,
                    '_foodka_universe_description',
                    true
                );

                $card_link_text = get_post_meta(
                    $post_id,
                    '_foodka_universe_link_text',
                    true
                );

                $card_url = get_post_meta(
                    $post_id,
                    '_foodka_universe_link_url',
                    true
                );

                $background = sanitize_hex_color(
                    get_post_meta(
                        $post_id,
                        '_foodka_universe_background',
                        true
                    )
                );

                if (!$card_heading) {
                    $card_heading = get_the_title();
                }

                if (!$background) {
                    $background = '#e1e9d9';
                }

                if (!$card_link_text) {
                    $card_link_text = 'Explore more';
                }

                $card_url = esc_url(
                    $card_url,
                    array('http', 'https')
                );

                if (!$card_url) {
                    continue;
                }

                ?>


                <?php if ($card_type === 'image') : ?>

                    <!-- Image Card -->

                    <a
                        class="more-card archive-card"
                        href="<?php echo esc_url($card_url); ?>"
                    >

                        <?php if (has_post_thumbnail()) : ?>

                            <?php
                            the_post_thumbnail(
                                'large',
                                array(
                                    'loading'  => 'lazy',
                                    'decoding' => 'async',
                                )
                            );
                            ?>

                        <?php endif; ?>

                        <div>

                            <?php if ($badge) : ?>

                                <span class="kicker">
                                    <?php echo esc_html($badge); ?>
                                </span>

                            <?php endif; ?>

                            <h3>
                                <?php
                                echo nl2br(
                                    esc_html($card_heading)
                                );
                                ?>
                            </h3>

                            <?php if ($description) : ?>

                                <p>
                                    <?php
                                    echo nl2br(
                                        esc_html($description)
                                    );
                                    ?>
                                </p>

                            <?php endif; ?>

                            <span class="text-link">
                                <?php echo esc_html($card_link_text); ?>
                            </span>

                        </div>

                    </a>


                <?php else : ?>

                    <!-- Text Card -->

                    <a
                        class="more-card"
                        href="<?php echo esc_url($card_url); ?>"
                        style="background-color: <?php echo esc_attr($background); ?>;"
                    >

                        <?php if ($badge) : ?>

                            <span class="demo-tag">
                                <?php echo esc_html($badge); ?>
                            </span>

                        <?php endif; ?>

                        <h3>
                            <?php
                            echo nl2br(
                                esc_html($card_heading)
                            );
                            ?>
                        </h3>

                        <?php if ($description) : ?>

                            <p>
                                <?php
                                echo nl2br(
                                    esc_html($description)
                                );
                                ?>
                            </p>

                        <?php endif; ?>

                        <span class="text-link">
                            <?php echo esc_html($card_link_text); ?>
                        </span>

                    </a>

                <?php endif; ?>

            <?php endwhile; ?>

        <?php elseif (is_customize_preview()) : ?>

            <p>
                No Universe Cards found.
                Please add cards from the WordPress Dashboard.
            </p>

        <?php endif; ?>

    </div>

</section>

<?php wp_reset_postdata(); ?>