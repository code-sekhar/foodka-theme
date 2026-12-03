<?php

if (!defined('ABSPATH')) {
    exit;
}

// Section Kicker
$kicker = get_theme_mod(
    'foodka_brands_kicker',
    'BRANDS THAT HAVE SHARED OUR JOURNEY'
);

// Section Heading
$heading = get_theme_mod(
    'foodka_brands_heading',
    "Good stories.\nGreat collaborations."
);

// Description
$description = get_theme_mod(
    'foodka_brands_description',
    'From hospitality and food to lifestyle and beyond, we bring brands into stories people connect with.'
);

// Studio Link
$studio_link_text = get_theme_mod(
    'foodka_brands_studio_link_text',
    'Explore our Studio work'
);

$studio_link_url = get_theme_mod(
    'foodka_brands_studio_link_url',
    home_url('/studio/#work')
);

// Collaboration Count
$collaboration_count = get_theme_mod(
    'foodka_brands_count',
    50
);

$count_suffix = get_theme_mod(
    'foodka_brands_count_suffix',
    '+'
);

$count_label = get_theme_mod(
    'foodka_brands_count_label',
    'BRAND COLLABORATIONS'
);

$count_description = get_theme_mod(
    'foodka_brands_count_description',
    "Many brands.\nOne appetite for a good story."
);

// Bottom Description
$bottom_description = get_theme_mod(
    'foodka_brands_bottom_description',
    'A selection of collaborations across the Foodka journey.'
);

// Bottom Button
$button_text = get_theme_mod(
    'foodka_brands_button_text',
    'Make your brand part of the story'
);

$button_url = get_theme_mod(
    'foodka_brands_button_url',
    home_url('/studio/#studio-contact')
);


// Get Published Brands
$brands = new WP_Query(
    array(
        'post_type'      => 'foodka_brand',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'no_found_rows'  => true,

        'orderby' => array(
            'menu_order' => 'ASC',
            'ID'         => 'ASC',
        ),

        // Only brands with a featured image
        'meta_query' => array(
            array(
                'key'     => '_thumbnail_id',
                'compare' => 'EXISTS',
            ),
        ),
    )
);

?>

<section
    class="pad brand-collaborations"
    id="brand-collaborations"
>

    <!-- Brand Collaboration Heading -->
    <div class="brand-collab-heading">

        <div>

            <?php if ($kicker) : ?>

                <span class="kicker">
                    <?php echo esc_html($kicker); ?>
                </span>

            <?php endif; ?>


            <?php if ($heading) : ?>

                <h2>
                    <?php echo nl2br(esc_html($heading)); ?>
                </h2>

            <?php endif; ?>


            <?php if ($description) : ?>

                <p>
                    <?php echo nl2br(esc_html($description)); ?>
                </p>

            <?php endif; ?>


            <?php if ($studio_link_text && $studio_link_url) : ?>

                <a
                    class="text-link"
                    href="<?php echo esc_url($studio_link_url); ?>"
                >
                    <?php echo esc_html($studio_link_text); ?>
                </a>

            <?php endif; ?>

        </div>


        <!-- Brand Collaboration Count -->
        <div class="brand-collab-count">

            <strong>

                <?php echo esc_html(
                    number_format_i18n(
                        absint($collaboration_count)
                    )
                ); ?><span><?php echo esc_html($count_suffix); ?></span>

            </strong>


            <?php if ($count_label) : ?>

                <span>
                    <?php echo esc_html($count_label); ?>
                </span>

            <?php endif; ?>


            <?php if ($count_description) : ?>

                <p>
                    <?php echo nl2br(
                        esc_html($count_description)
                    ); ?>
                </p>

            <?php endif; ?>

        </div>

    </div>


    <!-- Dynamic Brand Logo Wall -->
    <?php if ($brands->have_posts()) : ?>

        <div
            class="brand-logo-wall"
            aria-label="Selected brand collaborations"
        >

            <?php while ($brands->have_posts()) : ?>

                <?php

                $brands->the_post();

                $brand_name = get_the_title();

                $brand_logo = get_the_post_thumbnail_url(
                    get_the_ID(),
                    'full'
                );

                ?>

                <?php if ($brand_logo) : ?>

                    <div>

                        <img
                            src="<?php echo esc_url($brand_logo); ?>"
                            alt="<?php echo esc_attr($brand_name); ?>"
                            title="<?php echo esc_attr($brand_name); ?>"
                            loading="lazy"
                            width="240"
                            height="120"
                        >

                    </div>

                <?php endif; ?>

            <?php endwhile; ?>

        </div>

    <?php endif; ?>

    <?php wp_reset_postdata(); ?>


    <!-- Brand Collaboration Bottom -->
    <div class="brand-collab-bottom">

        <?php if ($bottom_description) : ?>

            <p>
                <?php echo esc_html($bottom_description); ?>
            </p>

        <?php endif; ?>


        <?php if ($button_text && $button_url) : ?>

            <a
                class="btn outline"
                href="<?php echo esc_url($button_url); ?>"
            >
                <?php echo esc_html($button_text); ?>
            </a>

        <?php endif; ?>

    </div>

</section>